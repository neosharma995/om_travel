<?php

namespace Database\Seeders;

use App\Models\PlacementApplication;
use App\Models\PlacementJob;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class PlacementSeeder extends Seeder
{
    /**
     * Seed sample placement drives and student applications.
     */
    public function run(): void
    {
        PlacementApplication::query()->delete();
        PlacementJob::query()->delete();

        $sampleResumePath = 'resumes/sample-omtravel-candidate.pdf';
        if (! Storage::disk('local')->exists($sampleResumePath)) {
            Storage::disk('local')->put(
                $sampleResumePath,
                "%PDF-1.4\n1 0 obj << /Type /Catalog /Pages 2 0 R >> endobj\n2 0 obj << /Type /Pages /Kids [3 0 R] /Count 1 >> endobj\n3 0 obj << /Type /Page /Parent 2 0 R /MediaBox [0 0 612 792] >> endobj\ntrailer << /Root 1 0 R >>\n%%EOF\n"
            );
        }

        $jobs = [
            [
                'title' => 'Himalayan Tour Operations Executive',
                'slug' => 'himalayan-tour-operations-executive',
                'company_name' => 'OmTravel Holidays Pvt. Ltd.',
                'department' => 'Travel Operations',
                'job_type' => 'full-time',
                'work_mode' => 'on-site',
                'location' => 'Shimla, Himachal Pradesh',
                'salary_package' => '₹3.8 LPA – ₹5.4 LPA',
                'experience_level' => '0–2 Years (Freshers Welcome)',
                'eligibility' => 'BBA / MBA in Tourism, Hospitality Management or Any Graduate',
                'openings_count' => 4,
                'skills' => ['Itinerary Planning', 'Vendor Coordination', 'Hotel Contracting', 'Client Communication'],
                'summary' => 'Coordinate bespoke Himachal, Spiti, and Kinnaur tour departures, manage hotel allocations, and guide guests from arrival to farewell.',
                'description' => "We are hiring enthusiastic tourism graduates and early-career professionals to join our central Shimla operations desk.\n\nYou will plan day-by-day mountain circuits, liaise with boutique properties across Manali, Kasol, Dharamshala, and Spiti Valley, and ensure seamless on-ground guest hospitality.",
                'responsibilities' => "Coordinate confirmed guest itineraries, transport rosters, and hotel check-ins\nHandle pre-departure briefings and real-time ground support via phone and WhatsApp\nVerify supplier vouchers, cab permits, and seasonal mountain route updates\nCollaborate with senior tour captains to maintain a 4.9★ guest satisfaction score",
                'deadline' => now()->addDays(35)->toDateString(),
                'status' => 'open',
                'is_featured' => true,
                'sort_order' => 1,
            ],
            [
                'title' => 'Heli-Tourism & Charter Desk Coordinator',
                'slug' => 'heli-tourism-charter-desk-coordinator',
                'company_name' => 'Himalayan Heli Wings',
                'department' => 'Aviation & Helitours',
                'job_type' => 'full-time',
                'work_mode' => 'on-site',
                'location' => 'Sanjauli Helipad, Shimla',
                'salary_package' => '₹4.2 LPA – ₹6.0 LPA',
                'experience_level' => '1–3 Years / Aviation Trainees',
                'eligibility' => 'Aviation, Travel & Tourism Diploma or Graduate with strong English/Hindi fluency',
                'openings_count' => 2,
                'skills' => ['Passenger Handling', 'Flight Manifests', 'VIP Hospitality', 'Safety Briefing'],
                'summary' => 'Manage helipad guest check-in, weight & manifest sheets, weather coordination, and VIP boarding for scenic Himalayan helicopter charters.',
                'description' => "Step into high-altitude aviation hospitality with our partner heliport team in Shimla.\n\nThis role blends passenger relations, aviation dispatch coordination, and luxury concierge standards for scenic aerial tours.",
                'responsibilities' => "Prepare passenger manifests, boarding passes, and baggage weight logs\nCoordinate slot clearances and weather advisories with flight operations\nDeliver warm pre-flight lounge hospitality and safety escorts to guests",
                'deadline' => now()->addDays(28)->toDateString(),
                'status' => 'open',
                'is_featured' => true,
                'sort_order' => 2,
            ],
            [
                'title' => 'Guest Relations & Resort Experience Trainee',
                'slug' => 'guest-relations-resort-experience-trainee',
                'company_name' => 'Pinecrest Cedar Chalets',
                'department' => 'Hospitality & Resorts',
                'job_type' => 'internship',
                'work_mode' => 'on-site',
                'location' => 'Old Manali, Himachal Pradesh',
                'salary_package' => '₹18,000 – ₹24,000 / month + Stay',
                'experience_level' => 'Final Year / Fresh Graduate',
                'eligibility' => 'BHM, B.Sc Hospitality or Tourism students seeking PPO placement',
                'openings_count' => 6,
                'skills' => ['Front Office', 'Guest Concierge', 'PMS Software', 'Event Hosting'],
                'summary' => '6-month paid mountain hospitality placement with accommodation, meals, and fast-track full-time absorption.',
                'description' => "Ideal campus placement opportunity for hospitality students eager to learn luxury boutique resort management in Manali.\n\nTop-performing trainees receive a guaranteed Pre-Placement Offer (PPO) at the end of the 6-month cohort.",
                'responsibilities' => "Welcome incoming travelers and manage express villa check-ins\nCurate bonfire evenings, local orchard walks, and dining reservations\nAssist front-office leads with billing and concierge feedback tracking",
                'deadline' => now()->addDays(25)->toDateString(),
                'status' => 'open',
                'is_featured' => true,
                'sort_order' => 3,
            ],
            [
                'title' => 'Destination Sales & Holiday Advisor',
                'slug' => 'destination-sales-holiday-advisor',
                'company_name' => 'OmTravel Holidays Pvt. Ltd.',
                'department' => 'Sales & Advisory',
                'job_type' => 'full-time',
                'work_mode' => 'hybrid',
                'location' => 'Chandigarh / Shimla',
                'salary_package' => '₹3.5 LPA + Performance Incentives',
                'experience_level' => '0–2 Years',
                'eligibility' => 'Graduate in any stream with persuasive communication skills',
                'openings_count' => 5,
                'skills' => ['Consultative Sales', 'Package Costing', 'CRM', 'Follow-ups'],
                'summary' => 'Convert inbound mountain holiday inquiries into customized dream itineraries for families, honeymooners, and corporate groups.',
                'description' => "Work directly with warm inbound inquiries from travelers seeking Himachal, Ladakh, and Uttarakhand journeys.\n\nFull destination training, pricing templates, and mentorship provided during onboarding.",
                'responsibilities' => "Respond promptly to website and phone holiday inquiries\nCraft tailored quotes based on traveler preferences and budget\nMaintain pipeline hygiene in CRM and achieve monthly booking targets",
                'deadline' => now()->addDays(40)->toDateString(),
                'status' => 'open',
                'is_featured' => false,
                'sort_order' => 4,
            ],
            [
                'title' => 'Travel Content & Performance Marketing Associate',
                'slug' => 'travel-content-performance-marketing-associate',
                'company_name' => 'Summit Digital Studio (OmTravel Partner)',
                'department' => 'Digital Marketing',
                'job_type' => 'full-time',
                'work_mode' => 'remote',
                'location' => 'Remote / Himachal Preferred',
                'salary_package' => '₹3.4 LPA – ₹4.8 LPA',
                'experience_level' => '0–2 Years',
                'eligibility' => 'Graduates with portfolio in social reels, SEO blogs, or Meta Ads',
                'openings_count' => 2,
                'skills' => ['Social Media Reels', 'Travel Copywriting', 'Meta Ads', 'SEO'],
                'summary' => 'Create inspiring mountain campaign storytelling, destination guides, and high-converting lead campaigns for partner travel brands.',
                'description' => 'Bring the Himalayas to life online through crisp visual storytelling, destination SEO guides, and seasonal campaign launches.',
                'responsibilities' => "Publish weekly destination spotlights and seasonal reel calendars\nMonitor Meta & Google lead generation KPIs with weekly optimization notes\nCollaborate with tour managers to feature authentic guest stories",
                'deadline' => now()->addDays(22)->toDateString(),
                'status' => 'open',
                'is_featured' => false,
                'sort_order' => 5,
            ],
        ];

        $jobModels = [];
        foreach ($jobs as $jobData) {
            $jobModels[$jobData['slug']] = PlacementJob::query()->create($jobData);
        }

        $customer = User::query()->where('email', 'customer@omtravel.com')->first();

        if ($customer !== null && isset($jobModels['himalayan-tour-operations-executive'])) {
            PlacementApplication::query()->create([
                'placement_job_id' => $jobModels['himalayan-tour-operations-executive']->id,
                'user_id' => $customer->id,
                'application_code' => 'PLC-2612-AA101',
                'full_name' => $customer->name,
                'email' => $customer->email,
                'phone' => '+91 98765 43210',
                'city' => 'Shimla',
                'qualification' => 'MBA Tourism & Travel Management',
                'institution' => 'Himachal Pradesh University, Shimla',
                'graduation_year' => 2025,
                'experience_years' => '1-2 Years',
                'current_role' => 'Junior Travel Coordinator',
                'skills' => 'Itinerary Planning, Vendor Negotiation, GDS Basics, Client Relations',
                'cover_letter' => 'Passionate about designing memorable Himalayan road and heli-tour itineraries across Kinnaur and Spiti.',
                'resume_path' => $sampleResumePath,
                'resume_original_name' => 'Aarav_Mehta_Resume.pdf',
                'resume_size' => 148200,
                'status' => 'interview_scheduled',
                'interview_at' => now()->addDays(4)->setTime(11, 30),
                'interview_mode' => 'Video Call (Google Meet)',
                'admin_notes' => 'Strong Spiti operational knowledge. Panel round scheduled with Operations Lead.',
            ]);
        }

        if (isset($jobModels['heli-tourism-charter-desk-coordinator'])) {
            PlacementApplication::query()->create([
                'placement_job_id' => $jobModels['heli-tourism-charter-desk-coordinator']->id,
                'user_id' => null,
                'application_code' => 'PLC-2612-PR204',
                'full_name' => 'Priya Thakur',
                'email' => 'priya.thakur@example.com',
                'phone' => '+91 98160 22448',
                'city' => 'Solan',
                'qualification' => 'B.Sc Aviation & Hospitality',
                'institution' => 'IHM Shimla (Kufri)',
                'graduation_year' => 2025,
                'experience_years' => '0-1 Years',
                'current_role' => null,
                'skills' => 'Guest Boarding, Aviation Safety, Front Office, Bilingual Communication',
                'cover_letter' => 'Completed six months airport ground handling internship in Chandigarh and eager to join Shimla Heli Wings.',
                'resume_path' => $sampleResumePath,
                'resume_original_name' => 'Priya_Thakur_CV.pdf',
                'resume_size' => 162400,
                'status' => 'placed',
                'placed_company' => 'Himalayan Heli Wings',
                'placed_package' => '₹4.6 LPA',
                'admin_notes' => 'Selected in final panel interview. Joining batch confirmed.',
            ]);
        }

        if (isset($jobModels['guest-relations-resort-experience-trainee'])) {
            PlacementApplication::query()->create([
                'placement_job_id' => $jobModels['guest-relations-resort-experience-trainee']->id,
                'user_id' => null,
                'application_code' => 'PLC-2612-RK309',
                'full_name' => 'Rohan Kashyap',
                'email' => 'rohan.kashyap@example.com',
                'phone' => '+91 98055 77112',
                'city' => 'Dharamshala',
                'qualification' => 'BHM Hotel Management',
                'institution' => 'Chitkara School of Hospitality',
                'graduation_year' => 2026,
                'experience_years' => 'Fresher',
                'current_role' => null,
                'skills' => 'Front Office, Guest Hospitality, Food & Beverage Service',
                'cover_letter' => 'Looking forward to joining Pinecrest Cedar Chalets for the summer season cohort.',
                'resume_path' => $sampleResumePath,
                'resume_original_name' => 'Rohan_Kashyap_Resume.pdf',
                'resume_size' => 131000,
                'status' => 'shortlisted',
                'admin_notes' => 'Shortlisted by Pinecrest HR for Manali cohort.',
            ]);
        }
    }
}
