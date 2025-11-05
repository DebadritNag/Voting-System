<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\ChatResponse;

class ChatResponseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $responses = [
            [
                'keyword' => 'register',
                'response' => 'To register as a voter, click on the "Register" button on the landing page. Fill in your name, email, and password. You\'ll receive a verification email. Once verified, you can log in and start voting!'
            ],
            [
                'keyword' => 'vote',
                'response' => 'To cast a vote, go to your dashboard and find an active election. Click "Cast Vote" to view the candidates. Select your preferred candidate and submit. Remember, you can only vote once per election!'
            ],
            [
                'keyword' => 'result',
                'response' => 'View election results on the election details page. You\'ll see real-time vote counts for each candidate displayed as percentages and in a progress bar. Results update instantly as new votes are recorded.'
            ],
            [
                'keyword' => 'election',
                'response' => 'Elections are managed by administrators. Each election has a title, description, start date, and end date. Voters can only participate in active elections. Once closed, only results are visible.'
            ],
            [
                'keyword' => 'admin',
                'response' => 'Administrators can create elections, add candidates, view analytics, manage reports, and configure the chat assistant. The admin dashboard shows participation metrics and detailed voting statistics.'
            ],
            [
                'keyword' => 'contact',
                'response' => 'If you have issues or feedback, use the Report Issue button available on all pages. Fill in your details and description - our team will review and respond to your report.'
            ],
            [
                'keyword' => 'help',
                'response' => 'I\'m E-Vortex AI, your election assistant! I can help you with questions about registering, voting, viewing results, election management, and more. Just ask me anything!'
            ],
            [
                'keyword' => 'how',
                'response' => 'Feel free to ask me about: "how to register", "how to vote", "how to see results", "how to report issues", or any other questions. I\'m here to help!'
            ],
            [
                'keyword' => 'password',
                'response' => 'Your password is securely encrypted using industry-standard hashing. Never share your password with anyone. If you forget it, use the password reset link on the login page.'
            ],
            [
                'keyword' => 'security',
                'response' => 'Voter\'s Club uses multiple security measures: encrypted passwords, CSRF protection, secure sessions, and database constraints to ensure one vote per person. Your privacy and data are protected.'
            ],
        ];

        foreach ($responses as $response) {
            ChatResponse::create($response);
        }
    }
}
