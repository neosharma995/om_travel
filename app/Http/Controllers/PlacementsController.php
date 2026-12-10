<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePlacementApplicationRequest;
use App\Models\PlacementApplication;
use App\Models\PlacementJob;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PlacementsController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->string('q')->trim()->toString();
        $department = $request->string('department')->trim()->toString();
        $jobType = $request->string('job_type')->trim()->toString();
        $workMode = $request->string('work_mode')->trim()->toString();

        $query = PlacementJob::query()
            ->open()
            ->withCount('applications')
            ->ordered();

        if ($search !== '') {
            $query->where(function ($sub) use ($search): void {
                $sub->where('title', 'like', '%'.$search.'%')
                    ->orWhere('company_name', 'like', '%'.$search.'%')
                    ->orWhere('location', 'like', '%'.$search.'%')
                    ->orWhere('department', 'like', '%'.$search.'%');
            });
        }

        if ($department !== '') {
            $query->where('department', $department);
        }

        if ($jobType !== '') {
            $query->where('job_type', $jobType);
        }

        if ($workMode !== '') {
            $query->where('work_mode', $workMode);
        }

        $jobs = $query->paginate(9)->withQueryString();

        $departments = PlacementJob::query()
            ->open()
            ->select('department')
            ->distinct()
            ->orderBy('department')
            ->pluck('department');

        $placedHighlights = PlacementApplication::query()
            ->with('job')
            ->where('status', 'placed')
            ->latest('updated_at')
            ->limit(6)
            ->get(['id', 'placement_job_id', 'full_name', 'qualification', 'institution', 'placed_company', 'placed_package', 'updated_at']);

        $stats = [
            'open_roles' => PlacementJob::query()->open()->count(),
            'total_openings' => (int) PlacementJob::query()->open()->sum('openings_count'),
            'partner_companies' => PlacementJob::query()->open()->distinct('company_name')->count('company_name'),
            'placed_count' => PlacementApplication::query()->where('status', 'placed')->count(),
        ];

        return view('placements.index', [
            'jobs' => $jobs,
            'departments' => $departments,
            'placedHighlights' => $placedHighlights,
            'stats' => $stats,
            'filters' => [
                'q' => $search,
                'department' => $department,
                'job_type' => $jobType,
                'work_mode' => $workMode,
            ],
        ]);
    }

    public function show(PlacementJob $placementJob): View
    {
        abort_unless($placementJob->isAcceptingApplications(), 404);

        $placementJob->loadCount('applications');

        $relatedJobs = PlacementJob::query()
            ->open()
            ->where('id', '!=', $placementJob->id)
            ->where('department', $placementJob->department)
            ->ordered()
            ->limit(3)
            ->get();

        return view('placements.show', [
            'job' => $placementJob,
            'relatedJobs' => $relatedJobs,
        ]);
    }

    public function apply(Request $request): View
    {
        $openJobs = PlacementJob::query()->open()->ordered()->get();

        $selectedJobSlug = $request->string('job')->trim()->toString();
        $selectedJob = $selectedJobSlug !== ''
            ? $openJobs->firstWhere('slug', $selectedJobSlug)
            : null;

        return view('placements.apply', [
            'openJobs' => $openJobs,
            'selectedJob' => $selectedJob,
        ]);
    }

    public function store(StorePlacementApplicationRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $jobId = isset($validated['placement_job_id']) ? (int) $validated['placement_job_id'] : null;

        if ($jobId !== null) {
            $jobExists = PlacementJob::query()->open()->whereKey($jobId)->exists();
            if (! $jobExists) {
                return back()
                    ->withInput()
                    ->withErrors(['placement_job_id' => 'This placement drive is closed or no longer accepting applications.']);
            }
        }

        $resume = $request->file('resume');
        $resumePath = Storage::disk('local')->putFile('resumes', $resume);

        $application = PlacementApplication::query()->create([
            'placement_job_id' => $jobId,
            'user_id' => $request->user()?->id,
            'application_code' => PlacementApplication::generateApplicationCode(),
            'full_name' => $validated['full_name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'city' => $validated['city'] ?? null,
            'qualification' => $validated['qualification'],
            'institution' => $validated['institution'] ?? null,
            'graduation_year' => $validated['graduation_year'] ?? null,
            'experience_years' => $validated['experience_years'] ?? null,
            'current_role' => $validated['current_role'] ?? null,
            'skills' => $validated['skills'] ?? null,
            'portfolio_url' => $validated['portfolio_url'] ?? null,
            'linkedin_url' => $validated['linkedin_url'] ?? null,
            'cover_letter' => $validated['cover_letter'] ?? null,
            'resume_path' => $resumePath,
            'resume_original_name' => $resume->getClientOriginalName() ?: 'resume.pdf',
            'resume_size' => (int) ($resume->getSize() ?? 0),
            'status' => 'submitted',
        ]);

        if ($request->user() !== null) {
            return redirect()
                ->route('placements.my-applications')
                ->with('success', "Application {$application->application_code} submitted successfully with your resume.");
        }

        return redirect()
            ->route('placements.track', ['code' => $application->application_code, 'email' => $application->email])
            ->with('submitted_application_code', $application->application_code)
            ->with('success', "Your application ({$application->application_code}) and resume have been received.");
    }

    public function track(Request $request): View
    {
        $code = strtoupper($request->string('code')->trim()->toString());
        $email = strtolower($request->string('email')->trim()->toString());

        $application = null;
        $searched = $code !== '' || $email !== '';

        if ($code !== '' && $email !== '') {
            $application = PlacementApplication::query()
                ->with('job')
                ->where('application_code', $code)
                ->whereRaw('LOWER(email) = ?', [$email])
                ->first();
        }

        return view('placements.track', [
            'application' => $application,
            'searched' => $searched,
            'code' => $code,
            'email' => $email,
        ]);
    }

    public function myApplications(Request $request): View
    {
        $user = $request->user();

        $applications = PlacementApplication::query()
            ->with('job')
            ->forApplicant($user)
            ->latest('id')
            ->paginate(10);

        $summary = [
            'total' => PlacementApplication::query()->forApplicant($user)->count(),
            'shortlisted' => PlacementApplication::query()->forApplicant($user)->whereIn('status', ['shortlisted', 'interview_scheduled'])->count(),
            'placed' => PlacementApplication::query()->forApplicant($user)->where('status', 'placed')->count(),
        ];

        return view('placements.my-applications', [
            'applications' => $applications,
            'summary' => $summary,
        ]);
    }

    public function withdraw(Request $request, PlacementApplication $application): RedirectResponse
    {
        abort_unless($application->belongsToUser($request->user()), 403);

        if ($application->status !== 'submitted') {
            return back()->with('error', 'Only applications still in Submitted status can be withdrawn.');
        }

        if ($application->resume_path !== '' && $application->resume_path !== 'resumes/sample-omtravel-candidate.pdf') {
            Storage::disk('local')->delete(ltrim($application->resume_path, '/'));
        }

        $code = $application->application_code;
        $application->delete();

        return redirect()
            ->route('placements.my-applications')
            ->with('success', "Application {$code} has been withdrawn.");
    }

    public function downloadResume(Request $request, PlacementApplication $application): StreamedResponse
    {
        abort_unless($application->belongsToUser($request->user()), 403);
        abort_unless($application->hasStoredResume(), 404);

        return Storage::disk('local')->download(
            $application->resume_path,
            $application->resume_original_name ?: 'resume.pdf'
        );
    }
}
