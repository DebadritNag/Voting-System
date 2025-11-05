<?php

namespace App\Http\Controllers;

use App\Models\ChatResponse;
use App\Models\ChatLog;
use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Support\Facades\Auth;

class ChatController extends Controller
{
    use AuthorizesRequests;
    public function sendMessage(Request $request)
    {
        $validated = $request->validate([
            'message' => 'required|string|min:2|max:500',
        ]);

        $message = strtolower(trim($validated['message']));
        $response = $this->findResponse($message);

        // Log the chat interaction
        ChatLog::create([
            'user_id' => Auth::id() ?? null,
            'message' => $message,
            'response' => $response,
        ]);

        return response()->json([
            'message' => $message,
            'response' => $response,
        ]);
    }

    private function findResponse($message)
    {
        // Keyword-based responses with pattern matching
        $responses = [
            // Registration
            'register|sign up|create account|join' => "To register:\n1. Click 'Register' button\n2. Fill in your name and email\n3. Choose your role (Voter or Admin)\n4. Select security option (Normal or 2FA)\n5. Create a password\n6. Click 'Create Account'\n\nNeed more help? Contact support!",
            
            // Login
            'login|log in|sign in|access' => "To login:\n1. Go to the login page\n2. Enter your email and password\n3. Click 'Login to Account'\n\nForgot password? Use the 'Forgot Password' link on the login page.",
            
            // Voting
            'vote|cast|ballot|voting' => "To cast your vote:\n1. Go to 'Elections' from your dashboard\n2. Select an active election\n3. Review candidates carefully\n4. Click on your chosen candidate\n5. Confirm your vote\n\nNote: You can only vote once per election!",
            
            // Results
            'result|results|outcome|winner|who won' => "To view election results:\n1. Go to 'Elections'\n2. Select the election you want to see\n3. Results are displayed in real-time for active elections\n4. Final results are shown for closed elections\n\nResults include vote counts and percentages!",
            
            // Elections
            'election|elections|create election|manage' => "For Admins:\n✓ Create new elections\n✓ Add candidates\n✓ Set election status (Active/Closed)\n✓ View analytics and participation\n\nFor Voters:\n✓ Browse active elections\n✓ Cast votes\n✓ View results\n\nGo to 'Elections' section from your dashboard!",
            
            // Profile/Settings
            'profile|settings|account|password|update' => "To manage your profile:\n1. Click 'Profile Settings' in the sidebar\n2. Update your name, email, or password\n3. Change your preferences\n4. Save changes\n\nYour data is secure and encrypted!",
            
            // Support/Help
            'support|help|contact|issue|problem|bug' => "Need help? We're here for you!\n\n📧 Report a Problem:\nUse the 'Report Issue' button in your dashboard\n\n💬 Contact Support:\nEmail: support@votersclub.com\nResponse time: Within 24 hours\n\n🐛 Found a bug? Report it and help us improve!",
            
            // Report Problem
            'report|issue|error|broken|not working' => "To report a problem:\n1. Click your profile menu\n2. Select 'Report Issue'\n3. Describe the problem in detail\n4. Add screenshots if possible\n5. Submit the report\n\nOur team will review it within 24 hours!",
            
            // Security/2FA
            'security|2fa|verification|verify|email' => "Security Features:\n✓ Password encryption\n✓ 2FA email verification (optional)\n✓ One vote per user enforcement\n✓ Secure authentication\n\nFor 2FA users: Check your email for verification link after registration.",
            
            // Theme/Language
            'theme|dark mode|light mode|language|translation' => "Customization Options:\n🌓 Toggle dark/light mode using the theme button\n🌐 Change language (English, हिन्दी, বাংলা)\n\nSettings persist across sessions!",
            
            // Admin Features
            'admin|manage|analytics|dashboard' => "Admin Features:\n✓ Create and manage elections\n✓ Add/edit candidates\n✓ View detailed analytics\n✓ Monitor participation rates\n✓ Access voter statistics\n\nAccess all features from the Admin Dashboard!",
        ];

        // Check database responses first
        $chatResponse = ChatResponse::where('keyword', 'LIKE', "%{$message}%")
            ->orWhere('response', 'LIKE', "%{$message}%")
            ->first();

        if ($chatResponse) {
            return $chatResponse->response;
        }

        // Check keyword patterns
        foreach ($responses as $pattern => $response) {
            $keywords = explode('|', $pattern);
            foreach ($keywords as $keyword) {
                if (stripos($message, $keyword) !== false) {
                    return $response;
                }
            }
        }

        // Default helpful response
        return "👋 Hi! I'm E-Vortex AI, your election assistant!\n\nI can help you with:\n✓ Registration & Login\n✓ Voting process\n✓ Viewing results\n✓ Managing elections (Admins)\n✓ Profile settings\n✓ Technical support\n\nJust ask me anything! For example:\n• \"How do I vote?\"\n• \"How to register?\"\n• \"Report a problem\"\n• \"Contact support\"";
    }

    public function getChatResponses()
    {
        $responses = ChatResponse::all();
        return response()->json($responses);
    }

    public function adminAddResponse(Request $request)
    {
        $this->authorize('admin');

        $validated = $request->validate([
            'keyword' => 'required|string|max:255|unique:chat_responses,keyword',
            'response' => 'required|string|min:10',
        ]);

        ChatResponse::create($validated);
        return response()->json(['success' => 'Response added successfully!']);
    }

    public function adminUpdateResponse(Request $request, ChatResponse $chatResponse)
    {
        $this->authorize('admin');

        $validated = $request->validate([
            'keyword' => 'required|string|max:255|unique:chat_responses,keyword,' . $chatResponse->id,
            'response' => 'required|string|min:10',
        ]);

        $chatResponse->update($validated);
        return response()->json(['success' => 'Response updated successfully!']);
    }

    public function adminDeleteResponse(ChatResponse $chatResponse)
    {
        $this->authorize('admin');
        $chatResponse->delete();
        return response()->json(['success' => 'Response deleted successfully!']);
    }
}
