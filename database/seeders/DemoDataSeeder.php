<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Election;
use App\Models\Candidate;
use App\Models\Vote;
use App\Models\ChatResponse;
use App\Models\Report;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class DemoDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create Admin User (if not exists)
        $admin = User::firstOrCreate(
            ['email' => 'admin@votersclub.com'],
            [
                'name' => 'Admin User',
                'password' => bcrypt('password123'),
                'role' => 'admin',
                'email_verified_at' => now(),
            ]
        );

        // Create Voter Users (if not exists)
        $voters = [
            ['name' => 'Rajesh Kumar', 'email' => 'rajesh@example.com'],
            ['name' => 'Priya Singh', 'email' => 'priya@example.com'],
            ['name' => 'Amit Patel', 'email' => 'amit@example.com'],
            ['name' => 'Sneha Sharma', 'email' => 'sneha@example.com'],
            ['name' => 'Vikram Desai', 'email' => 'vikram@example.com'],
            ['name' => 'Ananya Mehta', 'email' => 'ananya@example.com'],
            ['name' => 'Rohan Gupta', 'email' => 'rohan@example.com'],
            ['name' => 'Deepika Roy', 'email' => 'deepika@example.com'],
        ];

        $voterUsers = [];
        foreach ($voters as $voter) {
            $voterUsers[] = User::firstOrCreate(
                ['email' => $voter['email']],
                [
                    'name' => $voter['name'],
                    'password' => bcrypt('password123'),
                    'role' => 'voter',
                    'email_verified_at' => now(),
                ]
            );
        }

        // Create Elections
        $elections = [
            [
                'title' => 'Municipal Corporation Elections 2025',
                'description' => 'Vote for your city council representatives. This election determines the leadership of your local municipal corporation for the next 5 years.',
                'start_date' => Carbon::now()->addDays(5),
                'end_date' => Carbon::now()->addDays(7),
                'status' => 'Upcoming',
            ],
            [
                'title' => 'State Assembly Elections',
                'description' => 'Choose your state representatives to form the state government. Your vote matters in shaping the future of the state.',
                'start_date' => Carbon::now()->subDays(2),
                'end_date' => Carbon::now()->addDays(3),
                'status' => 'Active',
            ],
            [
                'title' => 'General Elections 2024',
                'description' => 'National elections to elect members of parliament. This is one of the largest democratic exercises in the world.',
                'start_date' => Carbon::now()->subDays(30),
                'end_date' => Carbon::now()->subDays(25),
                'status' => 'Closed',
            ],
        ];

        $createdElections = [];
        foreach ($elections as $electionData) {
            $createdElections[] = Election::firstOrCreate(
                ['title' => $electionData['title']],
                $electionData
            );
        }

        // Create Candidates for each election
        $candidateData = [
            // Municipal Elections
            [
                'name' => 'Dr. Rajesh Kumar',
                'party' => 'National Democratic Alliance',
                'election_id' => 0, // First election
            ],
            [
                'name' => 'Ms. Priya Sharma',
                'party' => 'Indian National Congress',
                'election_id' => 0,
            ],
            [
                'name' => 'Mr. Vikram Singh',
                'party' => 'Regional People\'s Party',
                'election_id' => 0,
            ],
            // State Assembly Elections
            [
                'name' => 'Hon. Amit Desai',
                'party' => 'National Democratic Alliance',
                'election_id' => 1,
            ],
            [
                'name' => 'Dr. Sneha Patel',
                'party' => 'Indian National Congress',
                'election_id' => 1,
            ],
            [
                'name' => 'Mr. Rohit Gupta',
                'party' => 'Independent',
                'election_id' => 1,
            ],
            // General Elections
            [
                'name' => 'Mr. Suresh Reddy',
                'party' => 'National Democratic Alliance',
                'election_id' => 2,
            ],
            [
                'name' => 'Ms. Anjali Verma',
                'party' => 'Indian National Congress',
                'election_id' => 2,
            ],
            [
                'name' => 'Mr. Karthik Iyer',
                'party' => 'Left Front',
                'election_id' => 2,
            ],
        ];

        $createdCandidates = [];
        foreach ($candidateData as $data) {
            $electionId = $createdElections[$data['election_id']]->id;
            $createdCandidates[] = Candidate::firstOrCreate(
                ['name' => $data['name'], 'election_id' => $electionId],
                [
                    'party' => $data['party'],
                    'photo' => null,
                ]
            );
        }

        // Create Votes (only for closed/active elections)
        // For State Assembly Elections
        $stateElectionId = $createdElections[1]->id;
        if (Vote::where('election_id', $stateElectionId)->count() == 0) {
            $votersUsedState = [];
            foreach (range(1, 5) as $i) {
                $voter = $voterUsers[array_rand($voterUsers)];
                if (!in_array($voter->id, $votersUsedState)) {
                    $votersUsedState[] = $voter->id;
                    Vote::create([
                        'voter_id' => $voter->id,
                        'election_id' => $stateElectionId,
                        'candidate_id' => $createdCandidates[3 + array_rand([0, 1, 2])]->id,
                    ]);
                }
            }
        }

        // For General Elections
        $generalElectionId = $createdElections[2]->id;
        if (Vote::where('election_id', $generalElectionId)->count() == 0) {
            $votersUsedGeneral = [];
            foreach (range(1, 8) as $i) {
                $voter = $voterUsers[array_rand($voterUsers)];
                if (!in_array($voter->id, $votersUsedGeneral)) {
                    $votersUsedGeneral[] = $voter->id;
                    Vote::create([
                        'voter_id' => $voter->id,
                        'election_id' => $generalElectionId,
                        'candidate_id' => $createdCandidates[6 + array_rand([0, 1, 2])]->id,
                    ]);
                }
            }
        }

        // Create Chat Responses
        $chatResponses = [
            ['keyword' => 'voting', 'response' => 'Voting is the process of casting your choice in an election. You can vote for your preferred candidate to help them win.'],
            ['keyword' => 'election', 'response' => 'An election is a democratic process where citizens choose their representatives. Participate in elections to have your voice heard.'],
            ['keyword' => 'candidate', 'response' => 'A candidate is a person who is running for an elected position. You can view all candidates and their information on this platform.'],
            ['keyword' => 'results', 'response' => 'Election results show the number of votes each candidate received. Results are published after the voting period ends.'],
            ['keyword' => 'register', 'response' => 'To participate in voting, you need to register an account on our platform. Click on Register to create your account.'],
            ['keyword' => 'security', 'response' => 'Your vote is secure and encrypted. We use industry-standard security measures to protect your voting information.'],
            ['keyword' => 'problem', 'response' => 'If you face any issues, please report them using the Report Problem feature. Our team will assist you promptly.'],
            ['keyword' => 'support', 'response' => 'We are here to help! Contact our support team if you have any questions about the voting process or our platform.'],
        ];

        foreach ($chatResponses as $response) {
            ChatResponse::firstOrCreate(
                ['keyword' => $response['keyword']],
                ['response' => $response['response']]
            );
        }

        // Create Reports
        $reports = [
            [
                'user_id' => $voterUsers[0]->id,
                'name' => $voterUsers[0]->name,
                'email' => $voterUsers[0]->email,
                'category' => 'Technical Issue',
                'description' => 'Cannot cast vote - I am unable to submit my vote. The submit button is not responding.',
                'status' => 'Pending',
            ],
            [
                'user_id' => $voterUsers[1]->id,
                'name' => $voterUsers[1]->name,
                'email' => $voterUsers[1]->email,
                'category' => 'Feature Request',
                'description' => 'Add voting history - It would be helpful to see a history of elections I have voted in.',
                'status' => 'Reviewed',
            ],
            [
                'user_id' => $voterUsers[2]->id,
                'name' => $voterUsers[2]->name,
                'email' => $voterUsers[2]->email,
                'category' => 'General',
                'description' => 'Great platform - I really enjoy using this platform. Very user-friendly and secure!',
                'status' => 'Resolved',
            ],
        ];

        foreach ($reports as $report) {
            Report::create($report);
        }

        $this->command->info('Demo data seeded successfully!');
        $this->command->info('Admin Email: admin@votersclub.com | Password: password123');
        $this->command->info('Voter Email Examples: rajesh@example.com, priya@example.com | Password: password123');
    }
}
