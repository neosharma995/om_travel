<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdatePlacementApplicationRequest;
use App\Models\PlacementApplication;
use App\Models\PlacementJob;
use App\Models\TrashItem;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PlacementApplicationController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->string('status')->trim()->toString();
        $jobId = $request->integer('job_id');
        $search = $request->string('search')->trim()->toString();

        $query = $this->filteredQuery($status, $jobId, $search);

        $applications = $query->paginate(12)->withQueryString();

        $jobs = PlacementJob::query()
            ->orderBy('title')
            ->get(['id', 'title', 'company_name']);

        $statusCounts = PlacementApplication::query()
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status')
            ->all();

        return view('admin.placement-applications.index', [
            'applications' => $applications,
            'jobs' => $jobs,
            'currentStatus' => $status,
            'currentJobId' => $jobId,
            'search' => $search,
            'statusCounts' => $statusCounts,
        ]);
    }

    public function show(PlacementApplication $placementApplication): View
    {
        $placementApplication->load(['job', 'user']);

        return view('admin.placement-applications.show', [
            'application' => $placementApplication,
        ]);
    }

    public function update(UpdatePlacementApplicationRequest $request, PlacementApplication $placementApplication): RedirectResponse
    {
        $validated = $request->validated();

        $placementApplication->update([
            'status' => $validated['status'],
            'interview_at' => $validated['interview_at'] ?? null,
            'interview_mode' => $validated['interview_mode'] ?? null,
            'placed_company' => $validated['placed_company'] ?? null,
            'placed_package' => $validated['placed_package'] ?? null,
            'admin_notes' => $validated['admin_notes'] ?? null,
        ]);

        return redirect()
            ->route('admin.placement-applications.show', $placementApplication)
            ->with('success', "Application {$placementApplication->application_code} updated successfully.");
    }

    public function destroy(PlacementApplication $placementApplication): RedirectResponse
    {
        TrashItem::trash($placementApplication);

        return redirect()
            ->route('admin.placement-applications.index')
            ->with('success', 'Placement application moved to Trash.');
    }

    public function bulkAction(Request $request): RedirectResponse
    {
        if ($request->isMethod('get')) {
            return redirect()->route('admin.placement-applications.index');
        }

        $action = $request->string('action')->trim()->toString();
        $ids = array_filter((array) $request->input('ids', []));

        if (empty($ids)) {
            return back()->with('error', 'Please select at least one application.');
        }

        $applications = PlacementApplication::query()->whereIn('id', $ids)->get();

        if (array_key_exists($action, PlacementApplication::STATUSES)) {
            PlacementApplication::query()->whereIn('id', $ids)->update(['status' => $action]);

            return back()->with('success', count($applications).' application(s) marked as '.PlacementApplication::STATUSES[$action].'.');
        }

        if ($action === 'trash') {
            foreach ($applications as $application) {
                TrashItem::trash($application);
            }

            return back()->with('success', count($applications).' application(s) moved to Trash.');
        }

        if ($action === 'delete') {
            foreach ($applications as $application) {
                if ($application->resume_path !== '' && $application->resume_path !== 'resumes/sample-omtravel-candidate.pdf') {
                    Storage::disk('local')->delete(ltrim($application->resume_path, '/'));
                }
                $application->delete();
            }

            return back()->with('success', count($applications).' application(s) permanently deleted.');
        }

        return back()->with('error', 'Invalid action selected.');
    }

    public function downloadResume(PlacementApplication $placementApplication): StreamedResponse
    {
        abort_unless($placementApplication->hasStoredResume(), 404);

        return Storage::disk('local')->download(
            $placementApplication->resume_path,
            $placementApplication->resume_original_name ?: 'resume.pdf'
        );
    }

    public function export(Request $request): StreamedResponse
    {
        $status = $request->string('status')->trim()->toString();
        $jobId = $request->integer('job_id');
        $search = $request->string('search')->trim()->toString();

        $applications = $this->filteredQuery($status, $jobId, $search)->get();

        $filename = 'omtravel-placements-'.now()->format('Y-m-d').'.csv';

        return response()->streamDownload(function () use ($applications): void {
            $handle = fopen('php://output', 'w');
            if ($handle === false) {
                return;
            }

            fputcsv($handle, [
                'Application Code',
                'Full Name',
                'Email',
                'Phone',
                'City',
                'Applied Role',
                'Qualification',
                'Institution',
                'Graduation Year',
                'Experience',
                'Skills',
                'Status',
                'Placed Company',
                'Placed Package',
                'Submitted At',
            ]);

            foreach ($applications as $application) {
                fputcsv($handle, [
                    $this->sanitizeCsvCell($application->application_code),
                    $this->sanitizeCsvCell($application->full_name),
                    $this->sanitizeCsvCell($application->email),
                    $this->sanitizeCsvCell($application->phone),
                    $this->sanitizeCsvCell($application->city ?? ''),
                    $this->sanitizeCsvCell($application->job?->title ?? 'General Talent Pool'),
                    $this->sanitizeCsvCell($application->qualification),
                    $this->sanitizeCsvCell($application->institution ?? ''),
                    $this->sanitizeCsvCell((string) ($application->graduation_year ?? '')),
                    $this->sanitizeCsvCell($application->experience_years ?? ''),
                    $this->sanitizeCsvCell($application->skills ?? ''),
                    $this->sanitizeCsvCell($application->statusLabel()),
                    $this->sanitizeCsvCell($application->placed_company ?? ''),
                    $this->sanitizeCsvCell($application->placed_package ?? ''),
                    $application->created_at?->format('Y-m-d H:i') ?? '',
                ]);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    /**
     * @return Builder<PlacementApplication>
     */
    private function filteredQuery(string $status, int $jobId, string $search): Builder
    {
        $query = PlacementApplication::query()
            ->with('job')
            ->latest('id');

        if ($status !== '' && array_key_exists($status, PlacementApplication::STATUSES)) {
            $query->where('status', $status);
        }

        if ($jobId > 0) {
            $query->where('placement_job_id', $jobId);
        }

        if ($search !== '') {
            $query->where(function ($sub) use ($search): void {
                $sub->where('application_code', 'like', '%'.$search.'%')
                    ->orWhere('full_name', 'like', '%'.$search.'%')
                    ->orWhere('email', 'like', '%'.$search.'%')
                    ->orWhere('qualification', 'like', '%'.$search.'%')
                    ->orWhere('skills', 'like', '%'.$search.'%');
            });
        }

        return $query;
    }

    private function sanitizeCsvCell(string $value): string
    {
        if ($value !== '' && in_array($value[0], ['=', '+', '-', '@', "\t", "\r"], true)) {
            return "'".$value;
        }

        return $value;
    }
}
