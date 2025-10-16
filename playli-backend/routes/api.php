<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\Admin\SportTypeController;
use App\Http\Controllers\Api\User\ProfileController;
use App\Http\Controllers\Api\User\EventController;
use App\Http\Controllers\Api\User\TeamController;
use App\Http\Controllers\Api\User\ChatController;
use App\Http\Controllers\Api\User\ConversationController;
use App\Http\Controllers\Api\User\MessageController;
use App\Http\Controllers\Api\User\ReportController;
use App\Http\Controllers\Api\User\UserManagementController;
use App\Http\Controllers\Api\Admin\ReportController as AdminReportController;
use App\Http\Controllers\Api\Admin\UserController as AdminUserController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

// Public routes (no authentication required)
Route::prefix('auth')->group(function () {
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);
    Route::post('/forgot-password', [AuthController::class, 'forgotPassword']);
    Route::post('/reset-password', [AuthController::class, 'resetPassword']);
});

// Public routes (using different controller for public access)
Route::get('/sport-types', [App\Http\Controllers\Api\Public\SportTypeController::class, 'index']);
Route::get('/sport-types/popular', [App\Http\Controllers\Api\Public\SportTypeController::class, 'popular']);
Route::get('/sport-types/{id}', [App\Http\Controllers\Api\Public\SportTypeController::class, 'show']);

// Protected routes (authentication required)
Route::middleware(['auth:api', 'api.auth'])->group(function () {
    // Auth routes
    Route::prefix('auth')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout']);
        Route::get('/user', [AuthController::class, 'user']);
        Route::post('/refresh', [AuthController::class, 'refresh']);
    });


    // User routes
    Route::prefix('user')->group(function () {
        // Profile management
        Route::get('/profile', [ProfileController::class, 'profile']);
        Route::post('/profile', [ProfileController::class, 'updateProfile']);
        Route::post('/profile/picture', [ProfileController::class, 'updateProfilePicture']);
        Route::post('/password', [ProfileController::class, 'updatePassword']);
        Route::delete('/account', [ProfileController::class, 'deleteAccount']);
        
        // User statistics
        Route::get('/statistics', [ProfileController::class, 'getStatistics']);
        
        // User's teams and events
        Route::get('/teams', [ProfileController::class, 'getTeams']);
        Route::get('/events', [ProfileController::class, 'getEvents']);
        
        // Events routes (under user prefix)
        Route::prefix('events')->group(function () {
            Route::get('/dashboard', [EventController::class, 'dashboard']);
            Route::get('/my-events', [EventController::class, 'myEvents']);
            Route::get('/participating', [EventController::class, 'participating']);
            Route::get('/requested', [EventController::class, 'requestedEvents']);
            Route::get('/received-invitations', [EventController::class, 'receivedInvitations']);
            
            Route::get('/', [EventController::class, 'index']);
            Route::get('/{id}', [EventController::class, 'show']);
            Route::post('/', [EventController::class, 'store']);
            Route::post('/{id}/update', [EventController::class, 'update']);
            Route::post('/{id}/join', [EventController::class, 'join']);
            Route::post('/{id}/cancel', [EventController::class, 'cancel']);
            Route::delete('/{id}', [EventController::class, 'destroy']);
            Route::post('/{id}/boost', [EventController::class, 'boost']);
            
            // Organizer management endpoints
            Route::get('/{id}/participants', [EventController::class, 'participants']);
            Route::get('/{id}/pending-requests', [EventController::class, 'pendingRequests']);
            Route::post('/{id}/participants/{participantId}/accept', [EventController::class, 'acceptRequest']);
            Route::post('/{id}/participants/{participantId}/reject', [EventController::class, 'rejectRequest']);
            Route::delete('/{id}/participants/{participantId}', [EventController::class, 'removeParticipant']);
            
            // Event invitations
            Route::post('/{id}/invite-users', [EventController::class, 'inviteUsers']);
            Route::get('/{id}/invitations', [EventController::class, 'getEventInvitations']);
            Route::post('/{eventId}/invitations/{invitationId}/accept', [EventController::class, 'acceptInvitation']);
            Route::post('/{eventId}/invitations/{invitationId}/reject', [EventController::class, 'rejectInvitation']);
            Route::delete('/{eventId}/invitations/{invitationId}', [EventController::class, 'cancelInvitation']);
            Route::post('/{eventId}/invitations/{invitationId}/resend', [EventController::class, 'resendInvitation']);
        });

        // Boost Plans routes (under user prefix)
        Route::prefix('boost-plans')->group(function () {
            Route::get('/', [App\Http\Controllers\Api\User\BoostPlanController::class, 'index']);
            Route::get('/{id}', [App\Http\Controllers\Api\User\BoostPlanController::class, 'show']);
        });

        // Teams routes
        Route::prefix('teams')->group(function () {
            // Team tabs
            Route::get('/', [TeamController::class, 'index']); // My Teams tab
            Route::get('/invited-players', [TeamController::class, 'invitedPlayers']); // Invited Players tab
            Route::get('/for-matches', [TeamController::class, 'forMatches']); // Match Results tab
            Route::get('/received-invitations', [TeamController::class, 'receivedInvitations']); // Received Invitations tab
            
            // Team CRUD
            Route::get('/{id}', [TeamController::class, 'show']);
            Route::post('/', [TeamController::class, 'store']); // Create Team
            Route::post('/{id}/update', [TeamController::class, 'update']); // Edit Team
            
            // Team invitations
            Route::post('/{id}/invite', [TeamController::class, 'inviteUsers']);
            Route::post('/invitations/{id}/accept', [TeamController::class, 'acceptInvitation']);
            Route::post('/invitations/{id}/reject', [TeamController::class, 'rejectInvitation']);
            
            // Match results
            Route::post('/{id}/matches', [TeamController::class, 'recordMatch']);
            Route::get('/{id}/matches', [TeamController::class, 'matchHistory']);
            
            // Internal events
            Route::get('/{id}/internal-events', [TeamController::class, 'internalEvents']);
            Route::post('/{id}/internal-events', [TeamController::class, 'createInternalEvent']);
            Route::post('/{teamId}/internal-events/{eventId}/respond', [TeamController::class, 'respondToInternalEvent']);
        });

        // Chat routes
        Route::prefix('chat')->group(function () {
            // Main chat interface
            Route::get('/dashboard', [ChatController::class, 'dashboard']);
            Route::get('/statistics', [ChatController::class, 'statistics']);
            Route::get('/conversations/{type}', [ChatController::class, 'conversationsByType']);
            Route::get('/conversations/{conversationId}/messages', [ChatController::class, 'getConversationWithMessages']);
            Route::get('/available-users', [ChatController::class, 'getAvailableUsers']);
            Route::get('/individual/{userId}', [ChatController::class, 'getOrCreateIndividualConversation']);
            Route::post('/conversations/{conversationId}/archive', [ChatController::class, 'archive']);
            Route::post('/conversations/{conversationId}/unarchive', [ChatController::class, 'unarchive']);
            
            // Event and Team specific conversations
            Route::get('/events/{eventId}/conversation', [ConversationController::class, 'getOrCreateEventConversation']);
            Route::get('/teams/{teamId}/conversation', [ConversationController::class, 'getOrCreateTeamConversation']);
        });

        // Conversation management
        Route::prefix('conversations')->group(function () {
            Route::get('/', [ConversationController::class, 'index']);
            Route::get('/{id}', [ConversationController::class, 'show']);
            Route::post('/', [ConversationController::class, 'store']);
            Route::post('/{id}/update', [ConversationController::class, 'update']);
            Route::post('/{id}/participants', [ConversationController::class, 'addParticipants']);
            Route::delete('/{id}/participants/{participantId}', [ConversationController::class, 'removeParticipant']);
            Route::post('/{id}/leave', [ConversationController::class, 'leave']);
            Route::get('/{id}/participants', [ConversationController::class, 'participants']);
        });

        // Message management
        Route::prefix('conversations/{conversationId}/messages')->group(function () {
            Route::get('/', [MessageController::class, 'index']);
            Route::get('/{messageId}', [MessageController::class, 'show']);
            Route::post('/', [MessageController::class, 'store']);
            Route::post('/{messageId}/update', [MessageController::class, 'update']);
            Route::delete('/{messageId}', [MessageController::class, 'destroy']);
            Route::post('/{messageId}/read', [MessageController::class, 'markAsRead']);
            Route::post('/mark-all-read', [MessageController::class, 'markAllAsRead']);
            Route::get('/unread-count', [MessageController::class, 'unreadCount']);
        });

        // Global message operations
        Route::prefix('messages')->group(function () {
            Route::get('/search', [MessageController::class, 'search']);
            Route::get('/search/{conversationId}', [MessageController::class, 'search']);
            Route::get('/total-unread-count', [MessageController::class, 'totalUnreadCount']);
        });

        // Reports routes
        Route::prefix('reports')->group(function () {
            Route::get('/', [ReportController::class, 'index']);
            Route::get('/statistics', [ReportController::class, 'statistics']);
            Route::get('/reportable-items', [ReportController::class, 'getReportableItems']);
            Route::post('/', [ReportController::class, 'store']);
            Route::get('/{id}', [ReportController::class, 'show']);
            Route::post('/{id}/update', [ReportController::class, 'update']);
            Route::delete('/{id}', [ReportController::class, 'destroy']);
        });

        // User Management routes (for users created by current user)
        Route::prefix('user-management')->group(function () {
            Route::get('/', [UserManagementController::class, 'index']);
            Route::get('/statistics', [UserManagementController::class, 'statistics']);
            Route::post('/', [UserManagementController::class, 'store']);
            Route::get('/{id}', [UserManagementController::class, 'show']);
            Route::post('/{id}/update', [UserManagementController::class, 'update']);
            Route::delete('/{id}', [UserManagementController::class, 'destroy']);
            Route::post('/{id}/activate', [UserManagementController::class, 'activate']);
            Route::post('/{id}/deactivate', [UserManagementController::class, 'deactivate']);
            Route::post('/{id}/reset-password', [UserManagementController::class, 'resetPassword']);
        });
    });

    // Admin routes (admin role required)
    Route::middleware('api.role:admin')->prefix('admin')->group(function () {
        Route::get('/dashboard', function () {
            return response()->json(['message' => 'Admin dashboard endpoint']);
        });
        
        // Sport Types management (admin only)
        Route::get('/sport-types', [SportTypeController::class, 'index']);
        Route::get('/sport-types/{id}', [SportTypeController::class, 'show']);
        Route::post('/sport-types', [SportTypeController::class, 'store']);
        Route::post('/sport-types/{id}/update', [SportTypeController::class, 'update']);
        Route::delete('/sport-types/{id}', [SportTypeController::class, 'destroy']);
        Route::get('/sport-types/pending-approval', [SportTypeController::class, 'pendingApproval']);
        Route::post('/sport-types/{id}/approve', [SportTypeController::class, 'approve']);
        
        // Future admin endpoints will be added here
        Route::prefix('users')->group(function () {
            Route::get('/', function () {
                return response()->json(['message' => 'Admin users management endpoint']);
            });
        });
        
        Route::prefix('boost-plans')->group(function () {
            Route::get('/', function () {
                return response()->json(['message' => 'Admin boost plans management endpoint']);
            });
        });

        // Admin Reports Management
        Route::prefix('reports')->group(function () {
            Route::get('/', [AdminReportController::class, 'index']);
            Route::get('/statistics', [AdminReportController::class, 'statistics']);
            Route::get('/unresolved', [AdminReportController::class, 'getUnresolved']);
            Route::get('/by-priority', [AdminReportController::class, 'getByPriority']);
            Route::get('/{id}', [AdminReportController::class, 'show']);
            Route::post('/{id}/status', [AdminReportController::class, 'updateStatus']);
            Route::post('/{id}/resolve', [AdminReportController::class, 'resolve']);
            Route::post('/{id}/dismiss', [AdminReportController::class, 'dismiss']);
            Route::post('/{id}/reopen', [AdminReportController::class, 'reopen']);
            Route::post('/bulk-update', [AdminReportController::class, 'bulkUpdate']);
        });

        // Admin User Management
        Route::prefix('users')->group(function () {
            Route::get('/', [AdminUserController::class, 'index']);
            Route::get('/statistics', [AdminUserController::class, 'statistics']);
            Route::get('/search', [AdminUserController::class, 'search']);
            Route::get('/{id}', [AdminUserController::class, 'show']);
            Route::post('/{id}/update', [AdminUserController::class, 'update']);
            Route::delete('/{id}', [AdminUserController::class, 'destroy']);
            Route::post('/{id}/activate', [AdminUserController::class, 'activate']);
            Route::post('/{id}/deactivate', [AdminUserController::class, 'deactivate']);
            Route::get('/{id}/reports', [AdminUserController::class, 'getUserReports']);
            Route::get('/{id}/reports-about', [AdminUserController::class, 'getReportsAboutUser']);
            Route::get('/{id}/events', [AdminUserController::class, 'getUserEvents']);
            Route::get('/{id}/teams', [AdminUserController::class, 'getUserTeams']);
            Route::post('/bulk-update', [AdminUserController::class, 'bulkUpdate']);
        });
    });
});

// Test route
Route::get('/test', function () {
    return response()->json([
        'message' => 'API is working!',
        'timestamp' => now(),
        'version' => '1.0.0'
    ]);
});
