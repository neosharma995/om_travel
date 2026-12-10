<?php

use App\Models\PlacementApplication;
use App\Models\PlacementJob;
use App\Models\TrashItem;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

test('main website renders placements portal button without altering travel layout', function () {
    $response = $this->get(route('home'));

    $response->assertOk()
        ->assertSee('is-home-page', false)
        ->assertSee(route('placements.index'), false)
        ->assertSee('images/logos/omtravel-logo.png', false)
        ->assertSee('images/logos/omtravel-icon.png', false)
        ->assertSee('images/logos/placements-icon.png', false)
        ->assertDontSee('images/logos/placements-logo.png', false)
        ->assertSee('Placements');
});

test('placements portal uses dedicated layout separate from travel website and filters open jobs', function () {
    $opsJob = PlacementJob::factory()->create([
        'title' => 'Shimla Tour Operations Lead',
        'company_name' => 'OmTravel Holidays',
        'department' => 'Travel Operations',
        'job_type' => 'full-time',
        'work_mode' => 'on-site',
        'status' => 'open',
    ]);

    $hiddenDraft = PlacementJob::factory()->create([
        'title' => 'Hidden Draft Position',
        'status' => 'draft',
    ]);

    $closedJob = PlacementJob::factory()->create([
        'title' => 'Closed Seasonal Drive',
        'status' => 'closed',
    ]);

    $placedStudent = PlacementApplication::factory()->create([
        'placement_job_id' => $opsJob->id,
        'full_name' => 'Ananya Verma',
        'email' => 'private-ananya@example.com',
        'status' => 'placed',
        'placed_company' => 'Himalayan Heli Wings',
        'placed_package' => '₹4.8 LPA',
    ]);

    $response = $this->get(route('placements.index', ['department' => 'Travel Operations']));

    $response->assertOk()
        ->assertSee('css/placements.css')
        ->assertDontSee('css/website.css')
        ->assertDontSee('tailwindcss')
        ->assertDontSee('bootstrap')
        ->assertDontSee('Book Now')
        ->assertSee($opsJob->title)
        ->assertDontSee($hiddenDraft->title)
        ->assertDontSee($closedJob->title)
        ->assertSee($placedStudent->full_name)
        ->assertDontSee($placedStudent->email);

    $this->get(route('placements.show', $opsJob))->assertOk()->assertSee($opsJob->title);
    $this->get(route('placements.show', $hiddenDraft))->assertNotFound();
    $this->get(route('placements.show', $closedJob))->assertNotFound();
});

test('candidate can submit resume application to local private disk and track status safely', function () {
    Storage::fake('local');

    $job = PlacementJob::factory()->create(['status' => 'open']);
    $resume = UploadedFile::fake()->create('rohit-resume.pdf', 250, 'application/pdf');

    $response = $this->post(route('placements.store'), [
        'placement_job_id' => $job->id,
        'full_name' => 'Rohit Sharma',
        'email' => 'rohit.sharma@example.com',
        'phone' => '+91 98160 11223',
        'city' => 'Shimla',
        'qualification' => 'MBA Tourism Management',
        'institution' => 'HPU Shimla',
        'graduation_year' => 2025,
        'experience_years' => '0-1 Years',
        'skills' => 'Itinerary Planning, Guest Care',
        'resume' => $resume,
    ]);

    $application = PlacementApplication::query()->firstWhere('email', 'rohit.sharma@example.com');

    expect($application)->not->toBeNull();
    expect($application->placement_job_id)->toBe($job->id);
    expect($application->resume_original_name)->toBe('rohit-resume.pdf');
    expect($application->status)->toBe('submitted');

    Storage::disk('local')->assertExists($application->resume_path);

    $response->assertRedirect(route('placements.track', [
        'code' => $application->application_code,
        'email' => $application->email,
    ]));

    $this->get(route('placements.track', [
        'code' => $application->application_code,
        'email' => $application->email,
    ]))
        ->assertOk()
        ->assertSee($application->application_code)
        ->assertSee('Rohit Sharma');

    // Wrong email must not disclose candidate application
    $this->get(route('placements.track', [
        'code' => $application->application_code,
        'email' => 'wrong@example.com',
    ]))
        ->assertOk()
        ->assertDontSee('Rohit Sharma')
        ->assertSee('No matching application found');
});

test('resume upload validation rejects invalid mime types and closed job submissions', function () {
    Storage::fake('local');

    $closedJob = PlacementJob::factory()->create(['status' => 'closed']);
    $invalidFile = UploadedFile::fake()->create('script.png', 100, 'image/png');

    $this->post(route('placements.store'), [
        'placement_job_id' => $closedJob->id,
        'full_name' => 'Test Candidate',
        'email' => 'test@example.com',
        'phone' => '+91 98000 00000',
        'qualification' => 'B.Com',
        'resume' => $invalidFile,
    ])->assertSessionHasErrors(['resume']);

    $validResume = UploadedFile::fake()->create('cv.pdf', 150, 'application/pdf');
    $this->post(route('placements.store'), [
        'placement_job_id' => $closedJob->id,
        'full_name' => 'Test Candidate',
        'email' => 'test@example.com',
        'phone' => '+91 98000 00000',
        'qualification' => 'B.Com',
        'resume' => $validResume,
    ])->assertSessionHasErrors(['placement_job_id']);
});

test('signed-in candidate sees only their own placement applications and cannot access others resumes', function () {
    Storage::fake('local');

    $user = User::factory()->create(['is_admin' => false, 'email' => 'student1@example.com']);
    $otherUser = User::factory()->create(['is_admin' => false, 'email' => 'student2@example.com']);

    $ownResumePath = Storage::disk('local')->putFile('resumes', UploadedFile::fake()->create('mine.pdf', 120, 'application/pdf'));
    $otherResumePath = Storage::disk('local')->putFile('resumes', UploadedFile::fake()->create('other.pdf', 120, 'application/pdf'));

    $ownApp = PlacementApplication::factory()->create([
        'user_id' => $user->id,
        'full_name' => 'Student One',
        'email' => 'student1@example.com',
        'resume_path' => $ownResumePath,
        'resume_original_name' => 'mine.pdf',
        'status' => 'submitted',
    ]);

    $otherApp = PlacementApplication::factory()->create([
        'user_id' => $otherUser->id,
        'full_name' => 'Student Two Private',
        'email' => 'student2@example.com',
        'resume_path' => $otherResumePath,
        'resume_original_name' => 'other.pdf',
        'status' => 'shortlisted',
    ]);

    // Guest is redirected to login
    $this->get(route('placements.my-applications'))->assertRedirect(route('login'));
    $this->get(route('placements.resume', $ownApp))->assertRedirect(route('login'));

    $this->actingAs($user);

    $this->get(route('placements.my-applications'))
        ->assertOk()
        ->assertSee($ownApp->application_code)
        ->assertDontSee($otherApp->application_code)
        ->assertDontSee('Student Two Private');

    $this->get(route('placements.resume', $ownApp))
        ->assertOk()
        ->assertDownload('mine.pdf');

    $this->get(route('placements.resume', $otherApp))->assertForbidden();
    $this->post(route('placements.withdraw', $otherApp))->assertForbidden();

    $this->post(route('placements.withdraw', $ownApp))
        ->assertRedirect(route('placements.my-applications'));

    expect(PlacementApplication::query()->find($ownApp->id))->toBeNull();
    Storage::disk('local')->assertMissing($ownResumePath);
});

test('admin can manage placement jobs, review applications, download resumes, trash restore, and export csv', function () {
    Storage::fake('local');

    $admin = User::factory()->create(['is_admin' => true]);
    $customer = User::factory()->create(['is_admin' => false]);

    // Non-admin blocked from admin placements endpoints
    $this->actingAs($customer)->get(route('admin.placement-jobs.index'))->assertForbidden();
    $this->actingAs($customer)->get(route('admin.placement-applications.index'))->assertForbidden();

    $this->actingAs($admin);

    // Admin creates a placement job
    $this->post(route('admin.placement-jobs.store'), [
        'title' => 'Executive Travel Consultant',
        'company_name' => 'OmTravel Holidays',
        'department' => 'Sales & Advisory',
        'job_type' => 'full-time',
        'work_mode' => 'hybrid',
        'location' => 'Shimla, Himachal Pradesh',
        'salary_package' => '₹4.5 LPA',
        'experience_level' => '0-2 Years',
        'eligibility' => 'Any Graduate',
        'openings_count' => 3,
        'skills_text' => 'Sales, CRM, Itinerary Costing',
        'summary' => 'Work directly on inbound luxury Himachal inquiries.',
        'description' => 'Full consultative sales role based in Shimla.',
        'responsibilities' => "Respond to leads\nPrepare tour quotes",
        'deadline' => now()->addDays(20)->toDateString(),
        'status' => 'open',
        'is_featured' => 1,
        'sort_order' => 1,
    ])->assertRedirect(route('admin.placement-jobs.index'));

    $job = PlacementJob::query()->firstWhere('title', 'Executive Travel Consultant');
    expect($job)->not->toBeNull();
    expect($job->skills)->toBe(['Sales', 'CRM', 'Itinerary Costing']);

    $resumePath = Storage::disk('local')->putFile('resumes', UploadedFile::fake()->create('candidate-cv.pdf', 140, 'application/pdf'));
    $application = PlacementApplication::factory()->create([
        'placement_job_id' => $job->id,
        'full_name' => '=SUM(A1:A2)',
        'resume_path' => $resumePath,
        'resume_original_name' => 'candidate-cv.pdf',
        'status' => 'submitted',
    ]);

    // Admin updates application to placed with interview & offer details
    $this->put(route('admin.placement-applications.update', $application), [
        'status' => 'placed',
        'interview_at' => now()->addDays(2)->format('Y-m-d H:i:s'),
        'interview_mode' => 'Google Meet',
        'placed_company' => 'OmTravel Holidays',
        'placed_package' => '₹4.5 LPA',
        'admin_notes' => 'Excellent mountain destination knowledge.',
    ])->assertRedirect(route('admin.placement-applications.show', $application));

    $application->refresh();
    expect($application->status)->toBe('placed');
    expect($application->placed_company)->toBe('OmTravel Holidays');

    // Admin downloads resume
    $this->get(route('admin.placement-applications.resume', $application))
        ->assertOk()
        ->assertDownload('candidate-cv.pdf');

    // Admin exports CSV cleanly with formula prefix neutralization
    $csvResponse = $this->get(route('admin.placement-applications.export'));
    $csvResponse->assertOk();
    expect($csvResponse->streamedContent())->toContain("'=SUM(A1:A2)");

    // Admin moves job to Trash and restores it
    $this->delete(route('admin.placement-jobs.destroy', $job))
        ->assertRedirect(route('admin.placement-jobs.index'));

    $trashItem = TrashItem::query()->where('item_type', 'placement_job')->first();
    expect($trashItem)->not->toBeNull();

    $this->post(route('admin.trash.restore', $trashItem))->assertRedirect();
    expect(PlacementJob::query()->where('title', 'Executive Travel Consultant')->exists())->toBeTrue();
});
