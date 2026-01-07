<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\ProjectChat;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class ChatController extends Controller
{
    /**
     * Get list of projects that current user can chat.
     */
    public function getProjects(): JsonResponse
    {
        $user = auth()->user();
        $isAdmin = $user->hasRole('admin');
        
        $query = Project::with(['teknisi', 'admin'])
            ->whereIn('status', ['Pending', 'On Progress']); // Only active projects
        
        if ($isAdmin) {
            // Admin sees projects they own (as support)
            $query->where('admin_id', $user->id);
        } else {
            // Teknisi sees projects assigned to them
            $query->where('teknisi_id', $user->id);
        }
        
        $projects = $query->latest()->get()->map(function ($project) use ($user) {
            // Get last message
            $lastMessage = $project->chats()->with('sender')->latest()->first();
            
            // Get unread count (messages not from current user and not read)
            $unreadCount = $project->chats()
                ->where('sender_id', '!=', $user->id)
                ->where('is_read', false)
                ->count();
            
            return [
                'id' => $project->id,
                'customer_name' => $project->customer_name,
                'wilayah' => $project->wilayah,
                'jenis_pekerjaan' => $project->jenis_pekerjaan,
                'status' => $project->status,
                'teknisi' => $project->teknisi ? [
                    'id' => $project->teknisi->id,
                    'name' => $project->teknisi->name,
                ] : null,
                'admin' => $project->admin ? [
                    'id' => $project->admin->id,
                    'name' => $project->admin->name,
                ] : null,
                'last_message' => $lastMessage ? [
                    'message' => $lastMessage->message,
                    'sender_name' => $lastMessage->sender->name,
                    'created_at' => $lastMessage->created_at->diffForHumans(),
                ] : null,
                'unread_count' => $unreadCount,
            ];
        });
        
        return response()->json([
            'success' => true,
            'projects' => $projects,
        ]);
    }

    /**
     * Get messages for a specific project.
     */
    public function getMessages(Project $project): JsonResponse
    {
        $user = auth()->user();
        
        // Check if user can access this chat
        if (!$project->canChat($user->id)) {
            return response()->json([
                'success' => false,
                'message' => 'Anda tidak memiliki akses ke chat ini.',
            ], 403);
        }
        
        // Mark messages as read (messages not from current user)
        $project->chats()
            ->where('sender_id', '!=', $user->id)
            ->where('is_read', false)
            ->update(['is_read' => true]);
        
        // Get all messages
        $messages = $project->chats()
            ->with('sender')
            ->orderBy('created_at', 'asc')
            ->get()
            ->map(function ($chat) use ($user) {
                return [
                    'id' => $chat->id,
                    'message' => $chat->message,
                    'sender_id' => $chat->sender_id,
                    'sender_name' => $chat->sender->name,
                    'is_mine' => $chat->sender_id === $user->id,
                    'created_at' => $chat->created_at->format('H:i'),
                    'date' => $chat->created_at->format('d M Y'),
                ];
            });
        
        // Project info for header
        $isAdmin = $user->hasRole('admin');
        $chatPartner = $isAdmin ? $project->teknisi : $project->admin;
        
        return response()->json([
            'success' => true,
            'project' => [
                'id' => $project->id,
                'customer_name' => $project->customer_name,
                'wilayah' => $project->wilayah,
                'jenis_pekerjaan' => $project->jenis_pekerjaan,
                'status' => $project->status,
                'chat_partner' => $chatPartner ? [
                    'id' => $chatPartner->id,
                    'name' => $chatPartner->name,
                    'role' => $isAdmin ? 'Teknisi' : 'Support',
                ] : null,
            ],
            'messages' => $messages,
        ]);
    }

    /**
     * Send a message.
     */
    public function sendMessage(Request $request, Project $project): JsonResponse
    {
        $user = auth()->user();
        
        // Check if user can access this chat
        if (!$project->canChat($user->id)) {
            return response()->json([
                'success' => false,
                'message' => 'Anda tidak memiliki akses ke chat ini.',
            ], 403);
        }
        
        $request->validate([
            'message' => 'required|string|max:1000',
        ]);
        
        $chat = ProjectChat::create([
            'project_id' => $project->id,
            'sender_id' => $user->id,
            'message' => $request->message,
            'is_read' => false,
        ]);
        
        return response()->json([
            'success' => true,
            'message' => [
                'id' => $chat->id,
                'message' => $chat->message,
                'sender_id' => $chat->sender_id,
                'sender_name' => $user->name,
                'is_mine' => true,
                'created_at' => $chat->created_at->format('H:i'),
                'date' => $chat->created_at->format('d M Y'),
            ],
        ]);
    }

    /**
     * Get total unread messages count for current user.
     */
    public function getUnreadCount(): JsonResponse
    {
        $user = auth()->user();
        $isAdmin = $user->hasRole('admin');

        // Get project IDs that user can access
        if ($isAdmin) {
            $projectIds = Project::where('admin_id', $user->id)
                ->whereIn('status', ['Pending', 'On Progress'])
                ->pluck('id');
        } else {
            $projectIds = Project::where('teknisi_id', $user->id)
                ->whereIn('status', ['Pending', 'On Progress'])
                ->pluck('id');
        }

        // Count unread messages
        $unreadCount = ProjectChat::whereIn('project_id', $projectIds)
            ->where('sender_id', '!=', $user->id)
            ->where('is_read', false)
            ->count();

        return response()->json([
            'success' => true,
            'unread_count' => $unreadCount,
        ]);
    }
}

