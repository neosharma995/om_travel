<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PlacementJobRequest;
use App\Models\PlacementJob;
use App\Models\TrashItem;
use App\Support\SeoPayload;
use App\Support\SlugGenerator;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PlacementJobController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->string('status')->trim()->toString();
        $search = $request->string('search')->trim()->toString();

        $query = PlacementJob::query()
            ->withCount('applications')
            ->ordered();

        if ($status !== '' && array_key_exists($status, PlacementJob::STATUSES)) {
            $query->where('status', $status);
        }

        if ($search !== '') {
            $query->where(function ($sub) use ($search): void {
                $sub->where('title', 'like', '%'.$search.'%')
                    ->orWhere('company_name', 'like', '%'.$search.'%')
                    ->orWhere('department', 'like', '%'.$search.'%')
                    ->orWhere('location', 'like', '%'.$search.'%');
            });
        }

        $jobs = $query->paginate(10)->withQueryString();

        return view('admin.placement-jobs.index', [
            'jobs' => $jobs,
            'currentStatus' => $status,
            'search' => $search,
        ]);
    }

    public function create(): View
    {
        return view('admin.placement-jobs.create', [
            'job' => new PlacementJob([
                'job_type' => 'full-time',
                'work_mode' => 'on-site',
                'status' => 'open',
                'openings_count' => 1,
                'sort_order' => 0,
            ]),
        ]);
    }

    public function store(PlacementJobRequest $request): RedirectResponse
    {
        $payload = $this->preparePayload($request);
        $job = PlacementJob::query()->create($payload);

        return redirect()
            ->route('admin.placement-jobs.index')
            ->with('success', "Placement job \"{$job->title}\" created successfully.");
    }

    public function show(PlacementJob $placementJob): View
    {
        $placementJob->loadCount('applications');
        $applications = $placementJob->applications()->latest('id')->paginate(10);

        return view('admin.placement-jobs.show', [
            'job' => $placementJob,
            'applications' => $applications,
        ]);
    }

    public function edit(PlacementJob $placementJob): View
    {
        return view('admin.placement-jobs.edit', [
            'job' => $placementJob,
        ]);
    }

    public function update(PlacementJobRequest $request, PlacementJob $placementJob): RedirectResponse
    {
        $payload = $this->preparePayload($request, $placementJob);
        $placementJob->update($payload);

        return redirect()
            ->route('admin.placement-jobs.index')
            ->with('success', "Placement job \"{$placementJob->title}\" updated successfully.");
    }

    public function destroy(PlacementJob $placementJob): RedirectResponse
    {
        TrashItem::trash($placementJob);

        return redirect()
            ->route('admin.placement-jobs.index')
            ->with('success', 'Placement job moved to Trash.');
    }

    public function bulkAction(Request $request): RedirectResponse
    {
        if ($request->isMethod('get')) {
            return redirect()->route('admin.placement-jobs.index');
        }

        $action = $request->string('action')->trim()->toString();
        $ids = array_filter((array) $request->input('ids', []));

        if (empty($ids)) {
            return back()->with('error', 'Please select at least one placement job.');
        }

        $jobs = PlacementJob::query()->whereIn('id', $ids)->get();

        if (in_array($action, ['open', 'closed', 'draft'], true)) {
            PlacementJob::query()->whereIn('id', $ids)->update(['status' => $action]);

            return back()->with('success', count($jobs).' job(s) marked as '.ucfirst($action).'.');
        }

        if ($action === 'trash') {
            foreach ($jobs as $job) {
                TrashItem::trash($job);
            }

            return back()->with('success', count($jobs).' placement job(s) moved to Trash.');
        }

        if ($action === 'delete') {
            foreach ($jobs as $job) {
                $job->delete();
            }

            return back()->with('success', count($jobs).' placement job(s) permanently deleted.');
        }

        return back()->with('error', 'Invalid action selected.');
    }

    /**
     * @return array<string, mixed>
     */
    private function preparePayload(PlacementJobRequest $request, ?PlacementJob $existing = null): array
    {
        $validated = $request->validated();
        $sourceSlug = filled($validated['slug'] ?? null) ? (string) $validated['slug'] : (string) $validated['title'];

        $skills = collect(explode(',', (string) ($validated['skills_text'] ?? '')))
            ->map(static fn (string $skill): string => trim($skill))
            ->filter(static fn (string $skill): bool => $skill !== '')
            ->values()
            ->all();

        unset($validated['skills_text']);

        return [
            ...$validated,
            ...SeoPayload::extract($validated),
            'slug' => SlugGenerator::unique('placement_jobs', $sourceSlug, $existing?->id),
            'skills' => $skills,
            'is_featured' => $request->boolean('is_featured'),
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
        ];
    }
}
