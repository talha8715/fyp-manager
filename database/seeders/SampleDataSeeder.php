<?php

namespace Database\Seeders;

use App\Models\Announcement;
use App\Models\ConsultationSlot;
use App\Models\Deadline;
use App\Models\Document;
use App\Models\Evaluation;
use App\Models\Message;
use App\Models\Milestone;
use App\Models\Presentation;
use App\Models\PresentationPanel;
use App\Models\ProjectDomain;
use App\Models\Proposal;
use App\Models\ProposalFeedback;
use App\Models\Role;
use App\Models\Semester;
use App\Models\Team;
use App\Models\TeamMember;
use App\Models\TeamMilestone;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class SampleDataSeeder extends Seeder
{
    public function run(): void
    {
        $supervisorRole = Role::where('name', 'supervisor')->firstOrFail();
        $studentRole = Role::where('name', 'student')->firstOrFail();
        $adminRole = Role::where('name', 'admin')->firstOrFail();
        $semester = Semester::where('is_active', true)->firstOrFail();

        // ── Supervisors ──
        $supervisors = [];
        $supervisorData = [
            ['name' => 'Dr. Ahmed Khan', 'email' => 'ahmed.khan@vu.edu.pk', 'employee_id' => 'EMP-001'],
            ['name' => 'Dr. Fatima Noor', 'email' => 'fatima.noor@vu.edu.pk', 'employee_id' => 'EMP-002'],
            ['name' => 'Dr. Hassan Ali', 'email' => 'hassan.ali@vu.edu.pk', 'employee_id' => 'EMP-003'],
            ['name' => 'Dr. Sara Malik', 'email' => 'sara.malik@vu.edu.pk', 'employee_id' => 'EMP-004'],
        ];

        foreach ($supervisorData as $data) {
            $supervisors[] = User::firstOrCreate(
                ['email' => $data['email']],
                [
                    'name' => $data['name'],
                    'password' => Hash::make('password'),
                    'role_id' => $supervisorRole->id,
                    'employee_id' => $data['employee_id'],
                    'phone' => '03' . rand(10, 99) . '-' . rand(1000000, 9999999),
                    'is_active' => true,
                ]
            );
        }

        // ── Students ──
        $students = [];
        $studentData = [
            ['name' => 'Ali Raza', 'email' => 'ali.raza@vu.edu.pk', 'student_id' => 'BC210401234'],
            ['name' => 'Ayesha Siddiqui', 'email' => 'ayesha.siddiqui@vu.edu.pk', 'student_id' => 'BC210401235'],
            ['name' => 'Usman Tariq', 'email' => 'usman.tariq@vu.edu.pk', 'student_id' => 'BC210401236'],
            ['name' => 'Hira Fatima', 'email' => 'hira.fatima@vu.edu.pk', 'student_id' => 'BC210401237'],
            ['name' => 'Bilal Ahmed', 'email' => 'bilal.ahmed@vu.edu.pk', 'student_id' => 'BC210401238'],
            ['name' => 'Zainab Noor', 'email' => 'zainab.noor@vu.edu.pk', 'student_id' => 'BC210401239'],
            ['name' => 'Hamza Sheikh', 'email' => 'hamza.sheikh@vu.edu.pk', 'student_id' => 'BC210401240'],
            ['name' => 'Maryam Hassan', 'email' => 'maryam.hassan@vu.edu.pk', 'student_id' => 'BC210401241'],
            ['name' => 'Faisal Iqbal', 'email' => 'faisal.iqbal@vu.edu.pk', 'student_id' => 'BC210401242'],
            ['name' => 'Sana Akram', 'email' => 'sana.akram@vu.edu.pk', 'student_id' => 'BC210401243'],
            ['name' => 'Tariq Mehmood', 'email' => 'tariq.mehmood@vu.edu.pk', 'student_id' => 'BC210401244'],
            ['name' => 'Nadia Khan', 'email' => 'nadia.khan@vu.edu.pk', 'student_id' => 'BC210401245'],
        ];

        foreach ($studentData as $data) {
            $students[] = User::firstOrCreate(
                ['email' => $data['email']],
                [
                    'name' => $data['name'],
                    'password' => Hash::make('password'),
                    'role_id' => $studentRole->id,
                    'student_id' => $data['student_id'],
                    'phone' => '03' . rand(10, 99) . '-' . rand(1000000, 9999999),
                    'is_active' => true,
                ]
            );
        }

        // ── Teams ──
        $teams = [];
        $teamData = [
            ['name' => 'Team Alpha', 'supervisor' => 0, 'members' => [0, 1, 2], 'status' => 'active'],
            ['name' => 'Team Beta', 'supervisor' => 1, 'members' => [3, 4, 5], 'status' => 'active'],
            ['name' => 'Team Gamma', 'supervisor' => 2, 'members' => [6, 7, 8], 'status' => 'active'],
            ['name' => 'Team Delta', 'supervisor' => 3, 'members' => [9, 10, 11], 'status' => 'active'],
        ];

        foreach ($teamData as $data) {
            $team = Team::firstOrCreate(
                ['name' => $data['name'], 'semester_id' => $semester->id],
                [
                    'supervisor_id' => $supervisors[$data['supervisor']]->id,
                    'status' => $data['status'],
                ]
            );
            $teams[] = $team;

            // Add members
            foreach ($data['members'] as $index => $memberIdx) {
                TeamMember::firstOrCreate(
                    ['team_id' => $team->id, 'user_id' => $students[$memberIdx]->id],
                    [
                        'role' => $index === 0 ? 'leader' : 'member',
                        'status' => 'accepted',
                    ]
                );
            }
        }

        // ── Milestones ──
        $milestones = [];
        $milestoneData = [
            ['name' => 'Proposal Submission', 'description' => 'Submit the project proposal for review', 'due_date' => '2026-03-01', 'phase' => 'proposal'],
            ['name' => 'Requirements Document', 'description' => 'Complete SRS document', 'due_date' => '2026-03-15', 'phase' => 'proposal'],
            ['name' => 'Design Phase', 'description' => 'Submit system design and architecture', 'due_date' => '2026-04-01', 'phase' => 'development'],
            ['name' => 'Mid-term Presentation', 'description' => 'Present progress to the panel', 'due_date' => '2026-04-15', 'phase' => 'development'],
            ['name' => 'Implementation Phase', 'description' => 'Complete core implementation', 'due_date' => '2026-05-15', 'phase' => 'testing'],
            ['name' => 'Final Presentation', 'description' => 'Final project presentation and demo', 'due_date' => '2026-06-15', 'phase' => 'final'],
        ];

        foreach ($milestoneData as $data) {
            $milestones[] = Milestone::firstOrCreate(
                ['semester_id' => $semester->id, 'name' => $data['name']],
                [
                    'description' => $data['description'],
                    'due_date' => $data['due_date'],
                    'phase' => $data['phase'],
                ]
            );
        }

        // ── Deadlines ──
        $deadlineData = [
            ['name' => 'Team Registration Deadline', 'type' => 'team_formation', 'date' => '2026-02-20'],
            ['name' => 'Proposal Submission Deadline', 'type' => 'proposal', 'date' => '2026-03-01'],
            ['name' => 'SRS Document Deadline', 'type' => 'document', 'date' => '2026-03-15'],
            ['name' => 'Mid-term Presentation', 'type' => 'presentation', 'date' => '2026-04-15'],
            ['name' => 'Final Report Deadline', 'type' => 'document', 'date' => '2026-06-10'],
            ['name' => 'Final Presentation', 'type' => 'presentation', 'date' => '2026-06-15'],
        ];

        foreach ($deadlineData as $data) {
            Deadline::firstOrCreate(
                ['semester_id' => $semester->id, 'name' => $data['name']],
                ['type' => $data['type'], 'date' => $data['date']]
            );
        }

        // ── Proposals ──
        $domains = ProjectDomain::all();
        $proposalData = [
            [
                'team' => 0,
                'title' => 'AI-Powered Student Attendance System',
                'abstract' => 'A facial recognition-based attendance system using deep learning to automate student attendance tracking in university classrooms. The system will use real-time camera feeds to identify students and mark attendance automatically.',
                'tools' => 'Python, TensorFlow, OpenCV, Flask, PostgreSQL',
                'domain' => 'Artificial Intelligence',
                'status' => 'approved',
            ],
            [
                'team' => 1,
                'title' => 'E-Commerce Platform with Recommendation Engine',
                'abstract' => 'A full-featured e-commerce platform with an integrated machine learning recommendation engine that suggests products based on user behavior, purchase history, and collaborative filtering techniques.',
                'tools' => 'Laravel, Vue.js, MySQL, Python (scikit-learn), Redis',
                'domain' => 'Web Development',
                'status' => 'approved',
            ],
            [
                'team' => 2,
                'title' => 'IoT-Based Smart Home Automation',
                'abstract' => 'A comprehensive smart home system using IoT sensors and microcontrollers to automate lighting, temperature control, and security monitoring with a mobile app interface for remote control.',
                'tools' => 'Arduino, ESP32, React Native, Firebase, MQTT',
                'domain' => 'IoT',
                'status' => 'under_review',
            ],
            [
                'team' => 3,
                'title' => 'Cloud-Based Hospital Management System',
                'abstract' => 'A cloud-native hospital management system for managing patient records, appointments, billing, and inventory with role-based access for doctors, nurses, and administrators.',
                'tools' => 'React.js, Node.js, MongoDB, AWS, Docker',
                'domain' => 'Cloud Computing',
                'status' => 'submitted',
            ],
        ];

        foreach ($proposalData as $data) {
            $domain = $domains->where('name', $data['domain'])->first();
            Proposal::firstOrCreate(
                ['team_id' => $teams[$data['team']]->id],
                [
                    'title' => $data['title'],
                    'abstract' => $data['abstract'],
                    'domain_id' => $domain?->id,
                    'tools_technologies' => $data['tools'],
                    'status' => $data['status'],
                    'submitted_at' => now()->subDays(rand(5, 30)),
                ]
            );
        }

        // ── Proposal Feedbacks ──
        $proposals = Proposal::whereIn('team_id', collect($teams)->pluck('id'))->get();
        foreach ($proposals as $proposal) {
            if ($proposal->status === 'approved') {
                ProposalFeedback::firstOrCreate(
                    ['proposal_id' => $proposal->id, 'supervisor_id' => $proposal->team->supervisor_id],
                    [
                        'comments' => 'Well-structured proposal with clear objectives. Approved for development.',
                        'action' => 'approve',
                    ]
                );
            } elseif ($proposal->status === 'under_review') {
                ProposalFeedback::firstOrCreate(
                    ['proposal_id' => $proposal->id, 'supervisor_id' => $proposal->team->supervisor_id],
                    [
                        'comments' => 'Please provide more detail on the hardware components and budget estimation.',
                        'action' => 'revise',
                    ]
                );
            }
        }

        // ── Team Milestones ──
        foreach ($teams as $tIndex => $team) {
            foreach ($milestones as $mIndex => $milestone) {
                $status = 'pending';
                $completedAt = null;

                if ($tIndex < 2) { // First two teams have more progress
                    if ($mIndex <= 2) {
                        $status = 'completed';
                        $completedAt = now()->subDays(rand(5, 20));
                    } elseif ($mIndex === 3) {
                        $status = 'in_progress';
                    }
                } elseif ($tIndex === 2) {
                    if ($mIndex <= 1) {
                        $status = 'completed';
                        $completedAt = now()->subDays(rand(10, 25));
                    }
                }

                TeamMilestone::firstOrCreate(
                    ['team_id' => $team->id, 'milestone_id' => $milestone->id],
                    [
                        'status' => $status,
                        'completed_at' => $completedAt,
                        'remarks' => $status === 'completed' ? 'Submitted on time.' : null,
                    ]
                );
            }
        }

        // ── Announcements ──
        $admin = User::where('role_id', $adminRole->id)->first();
        $announcementData = [
            ['title' => 'Welcome to Spring 2026 Semester', 'body' => 'Welcome to the new semester! Please form your FYP teams and register before the deadline. All students must have a team of 2-3 members.', 'audience' => 'all'],
            ['title' => 'Proposal Submission Guidelines Updated', 'body' => 'The proposal submission guidelines have been updated. Please review the new format requirements on the documents page before submitting.', 'audience' => 'students'],
            ['title' => 'Mid-term Presentation Schedule', 'body' => 'The mid-term presentation schedule will be posted next week. Each team will have 15 minutes for presentation followed by 5 minutes Q&A.', 'audience' => 'all'],
            ['title' => 'Supervisor Meeting Hours', 'body' => 'All supervisors are requested to update their consultation slot availability for the upcoming weeks.', 'audience' => 'supervisors'],
            ['title' => 'FYP-I Final Submission Deadline Extended', 'body' => 'Due to multiple requests, the final report submission deadline has been extended by one week to June 17, 2026.', 'audience' => 'all'],
        ];

        foreach ($announcementData as $data) {
            Announcement::firstOrCreate(
                ['title' => $data['title']],
                [
                    'created_by' => $admin->id,
                    'body' => $data['body'],
                    'audience' => $data['audience'],
                    'is_published' => true,
                ]
            );
        }

        // ── Messages ──
        $messageData = [
            ['sender' => $students[0], 'receiver' => $supervisors[0], 'team' => $teams[0], 'subject' => 'Question about proposal scope', 'body' => 'Dear Sir, I wanted to clarify the scope of our facial recognition module. Should we limit it to one classroom or make it scalable to multiple rooms?'],
            ['sender' => $supervisors[0], 'receiver' => $students[0], 'team' => $teams[0], 'subject' => 'Re: Question about proposal scope', 'body' => 'Start with a single classroom implementation for FYP-I. We can discuss scalability in FYP-II. Focus on accuracy first.'],
            ['sender' => $students[3], 'receiver' => $supervisors[1], 'team' => $teams[1], 'subject' => 'Progress update', 'body' => 'Dear Maam, we have completed the initial database schema and user authentication module. Shall we schedule a meeting to discuss the recommendation engine?'],
            ['sender' => $supervisors[1], 'receiver' => $students[3], 'team' => $teams[1], 'subject' => 'Re: Progress update', 'body' => 'Great progress! Yes, please book a consultation slot for this week. Bring the architecture diagram.'],
            ['sender' => $students[6], 'receiver' => $supervisors[2], 'team' => $teams[2], 'subject' => 'Hardware components inquiry', 'body' => 'Sir, we need guidance on selecting appropriate sensors. Should we go with DHT22 or BME280 for temperature monitoring?'],
            ['sender' => $supervisors[2], 'receiver' => $students[6], 'team' => $teams[2], 'subject' => 'Re: Hardware components inquiry', 'body' => 'BME280 provides better accuracy and also measures humidity and pressure. I recommend going with that. Document your choices in the design document.'],
        ];

        foreach ($messageData as $data) {
            Message::firstOrCreate(
                ['sender_id' => $data['sender']->id, 'receiver_id' => $data['receiver']->id, 'subject' => $data['subject']],
                [
                    'team_id' => $data['team']->id,
                    'body' => $data['body'],
                    'is_read' => (bool) rand(0, 1),
                ]
            );
        }

        // ── Consultation Slots ──
        $days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'];
        foreach ($supervisors as $supervisor) {
            $selectedDays = array_rand(array_flip($days), 2);
            foreach ($selectedDays as $day) {
                ConsultationSlot::firstOrCreate(
                    ['supervisor_id' => $supervisor->id, 'day_of_week' => $day],
                    [
                        'start_time' => '10:00',
                        'end_time' => '12:00',
                        'is_available' => true,
                    ]
                );
            }
        }

        // ── Presentations ──
        $presentationData = [
            ['team' => 0, 'type' => 'progress', 'scheduled_at' => '2026-04-15 09:00:00', 'venue' => 'Room A-101'],
            ['team' => 1, 'type' => 'progress', 'scheduled_at' => '2026-04-15 10:00:00', 'venue' => 'Room A-101'],
            ['team' => 2, 'type' => 'progress', 'scheduled_at' => '2026-04-15 11:00:00', 'venue' => 'Room A-102'],
        ];

        $presentations = [];
        foreach ($presentationData as $data) {
            $presentations[] = Presentation::firstOrCreate(
                ['team_id' => $teams[$data['team']]->id, 'type' => $data['type']],
                [
                    'semester_id' => $semester->id,
                    'scheduled_at' => $data['scheduled_at'],
                    'venue_or_link' => $data['venue'],
                ]
            );
        }

        // ── Presentation Panels ──
        foreach ($presentations as $pIndex => $presentation) {
            // Assign 2 panel members per presentation
            $panelMembers = [$supervisors[($pIndex + 1) % 4], $supervisors[($pIndex + 2) % 4]];
            foreach ($panelMembers as $pmIndex => $panelMember) {
                PresentationPanel::firstOrCreate(
                    ['presentation_id' => $presentation->id, 'supervisor_id' => $panelMember->id],
                    ['role' => $pmIndex === 0 ? 'chair' : 'member']
                );
            }
        }

        // ── Evaluations (for completed presentations) ──
        foreach ([$presentations[0], $presentations[1]] as $presentation) {
            $panels = $presentation->panels;
            foreach ($panels as $panel) {
                Evaluation::firstOrCreate(
                    ['team_id' => $presentation->team_id, 'presentation_id' => $presentation->id, 'evaluator_id' => $panel->supervisor_id],
                    [
                        'type' => 'progress_review',
                        'marks' => rand(65, 90) + (rand(0, 99) / 100),
                        'total_marks' => 100,
                        'comments' => 'Good presentation. Students demonstrated clear understanding of their project.',
                    ]
                );
            }
        }

        // ── Documents ──
        $documentData = [
            ['team' => 0, 'type' => 'proposal_doc', 'original_name' => 'Team_Alpha_Proposal.pdf', 'uploaded_by' => $students[0]],
            ['team' => 0, 'type' => 'srs', 'original_name' => 'Team_Alpha_SRS.pdf', 'uploaded_by' => $students[1]],
            ['team' => 1, 'type' => 'proposal_doc', 'original_name' => 'Team_Beta_Proposal.pdf', 'uploaded_by' => $students[3]],
            ['team' => 1, 'type' => 'srs', 'original_name' => 'Team_Beta_SRS.pdf', 'uploaded_by' => $students[4]],
            ['team' => 2, 'type' => 'proposal_doc', 'original_name' => 'Team_Gamma_Proposal.pdf', 'uploaded_by' => $students[6]],
        ];

        foreach ($documentData as $data) {
            Document::firstOrCreate(
                ['team_id' => $teams[$data['team']]->id, 'type' => $data['type'], 'version' => 1],
                [
                    'proposal_id' => Proposal::where('team_id', $teams[$data['team']]->id)->first()?->id,
                    'file_path' => 'documents/' . strtolower(str_replace(' ', '_', $teams[$data['team']]->name)) . '/' . $data['original_name'],
                    'original_name' => $data['original_name'],
                    'uploaded_by' => $data['uploaded_by']->id,
                ]
            );
        }
    }
}
