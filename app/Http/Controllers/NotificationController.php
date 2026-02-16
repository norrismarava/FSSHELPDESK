<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Notifications\DatabaseNotification;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class NotificationController extends Controller
{
    use AuthorizesRequests;

    /**
     * Display a paginated list of all notifications for the authenticated user.
     */
    public function index()
    {
        $notifications = Auth::user()->notifications()->paginate(15);

        return view('notifications.index', compact('notifications'));
    }

  /**
 * Mark a single notification as read.
 */
public function markAsRead($notificationId)
{
    try {
        $user = Auth::user();
        
        // Find the notification
        $notification = $user->notifications()->find($notificationId);
        
        if (!$notification) {
            Log::warning('Notification not found', [
                'user_id' => $user->id,
                'notification_id' => $notificationId,
                'timestamp' => now()->toDateTimeString(),
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Notification not found',
            ], 404);
        }

        // Ensure the notification belongs to this user
        if ($notification->notifiable_id !== $user->id) {
            Log::warning('Unauthorized notification access attempt', [
                'user_id' => $user->id,
                'notification_id' => $notification->id,
                'notification_owner' => $notification->notifiable_id,
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized',
            ], 403);
        }

        if ($notification->read_at == null) {
            $notification->markAsRead();
            
            Log::info('Notification marked as read', [
                'user_id' => $user->id,
                'notification_id' => $notification->id,
                'notification_type' => $notification->type,
                'timestamp' => now()->toDateTimeString(),
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Notification marked as read',
            'notification' => [
                'id' => $notification->id,
                'read_at' => $notification->read_at,
            ]
        ]);

    } catch (\Exception $e) {
        Log::error('Failed to mark notification as read', [
            'user_id' => Auth::id(),
            'notification_id' => $notificationId,
            'error' => $e->getMessage(),
            'trace' => $e->getTraceAsString(),
            'timestamp' => now()->toDateTimeString(),
        ]);

        return response()->json([
            'success' => false,
            'message' => 'Failed to mark notification as read',
            'error' => $e->getMessage(),
        ], 500);
    }
}

    /**
     * Mark all unread notifications as read.
     */
    public function markAllAsRead()
{
    try {
        $user = Auth::user();
        $unread = $user->unreadNotifications;

        $unreadCount = $unread->count();

        if ($unreadCount > 0) {
            $unread->each(function ($notification) {
                $notification->markAsRead();
            });
        }

        Log::info('Marked all notifications as read', [
            'user_id' => $user->id,
            'unread_count_before' => $unreadCount,
            'timestamp' => now()->toDateTimeString(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'All notifications marked as read',
            'unread_count_before' => $unreadCount,
        ]);
    } catch (\Exception $e) {
        Log::error('Failed to mark all notifications as read', [
            'user_id' => Auth::id(),
            'error' => $e->getMessage(),
            'trace' => $e->getTraceAsString(),
            'timestamp' => now()->toDateTimeString(),
        ]);

        return response()->json([
            'success' => false,
            'message' => 'Failed to mark all notifications as read',
            'error' => $e->getMessage(),
        ], 500);
    }
}


    /**
     * Redirect to the appropriate page based on notification type and mark as read.
     */
    public function redirect(string $notificationId)
    {
        $user = Auth::user();

        try {
            $notification = $user->notifications()->findOrFail($notificationId);

            if ($notification->read_at == null) {
                $notification->markAsRead();
            }

            $redirectUrl = $this->determineRedirectUrl($notification);

            return redirect($redirectUrl);
        } catch (\Exception $e) {
            Log::error('Error in notification redirect', [
                'user_id' => $user->id,
                'notification_id' => $notificationId,
                'error' => $e->getMessage(),
            ]);

            return redirect()->route('notifications.index')
                ->with('error', 'Notification not found or inaccessible.');
        }
    }

    /**
     * Determine redirect URL based on notification type and data
     */
    private function determineRedirectUrl(DatabaseNotification $notification): string
    {
        $data = $notification->data;
        $type = $notification->type;

        if (str_contains($type, 'TicketAssigned') || (isset($data['ticket_id']) || ($data['type'] ?? '') == 'ticket_assigned')) {
            $ticketId = $data['ticket_id'] ?? ($data['ticket']['id'] ?? null);
            if ($ticketId) {
                return route('admin.tickets.show', $ticketId);
            }
        }

        if (isset($data['job_id'])) {
            return route('admin.call-logs.show', $data['job_id']);
        }

        if (isset($data['action_url'])) {
            return $data['action_url'];
        }

        if (isset($data['url'])) {
            return $data['url'];
        }

        return route('notifications.index');
    }

    /**
     * Get unread notification count for API/AJAX requests.
     */
    public function getUnreadCount()
    {
        $count = Auth::user()->unreadNotifications()->count();

        return response()->json(['count' => $count]);
    }

    /**
     * Get recent notifications for dropdown or dashboard panel.
     */
    public function getRecent()
    {
        try {
            $rawNotifications = Auth::user()->notifications()->latest()->take(10)->get();

            // Ensure each notification is a DatabaseNotification instance
            $notifications = $rawNotifications->map(function (DatabaseNotification $notification) {
                return $this->mapNotificationForFrontend($notification);
            });

            return response()->json($notifications);
        } catch (\Exception $e) {
            Log::error('Error retrieving recent notifications', [
                'user_id' => Auth::id(),
                'error' => $e->getMessage(),
            ]);

            return response()->json([], 500);
        }
    }

    /**
     * Get ticket-specific notifications for tickets panel.
     */
    public function getTicketNotifications()
    {
        try {
            $ticketNotifications = Auth::user()->notifications()
                ->where(function ($query) {
                    $query->where('type', 'like', '%Ticket%')
                        ->orWhereJsonContains('data->type', 'ticket_assigned')
                        ->orWhereJsonContains('data->ticket_id', '!=', null);
                })
                ->latest()
                ->take(5)
                ->get();

            // Ensure each notification is a DatabaseNotification instance
            $notifications = $ticketNotifications->map(function ($notification) {
                if (!$notification instanceof \Illuminate\Notifications\DatabaseNotification) {
                    $notification = DatabaseNotification::find($notification->id);
                }
                return $this->mapTicketNotificationForPanel($notification);
            });

            return response()->json([
                'success' => true,
                'notifications' => $notifications,
                'count' => $notifications->count(),
            ]);
        } catch (\Exception $e) {
            Log::error('Error retrieving ticket notifications', [
                'user_id' => Auth::id(),
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'notifications' => [],
                'count' => 0,
            ], 500);
        }
    }

    /**
     * Map notification data for frontend.
     */
    private function mapNotificationForFrontend(DatabaseNotification $notification): array
    {
        $data = $notification->data;
        $type = $this->getNotificationType($notification);

        return [
            'id' => $notification->id,
            'type' => $type,
            'title' => $data['title'] ?? $this->getDefaultTitle($type),
            'message' => $data['message'] ?? '',
            'url' => route('notifications.redirect', $notification->id),
            'read_at' => $notification->read_at,
            'created_at' => $notification->created_at->diffForHumans(),
            'priority' => $data['priority'] ?? ($data['ticket']['priority'] ?? 'normal'),
            'icon' => $data['icon'] ?? $this->getDefaultIcon($type),
            'color' => $data['color'] ?? $this->getDefaultColor($type),
            'is_unread' => is_null($notification->read_at),
            'ticket_id' => $data['ticket_id'] ?? ($data['ticket']['id'] ?? null),
            'job_card' => $data['job_card'] ?? null,
            'customer_name' => $data['customer_name'] ?? ($data['ticket']['company'] ?? null),
        ];
    }

    /**
     * Map ticket notification for tickets panel.
     */
    private function mapTicketNotificationForPanel(DatabaseNotification $notification): array
    {
        $data = $notification->data;
        $ticketData = $data['ticket'] ?? [];

        return [
            'id' => $notification->id,
            'ticket_id' => $data['ticket_id'] ?? ($ticketData['id'] ?? null),
            'title' => $data['title'] ?? 'Ticket Notification',
            'message' => $data['message'] ?? '',
            'subject' => $ticketData['subject'] ?? 'No subject',
            'company' => $ticketData['company'] ?? 'Not specified',
            'priority' => $ticketData['priority'] ?? 'low',
            'status' => $ticketData['status'] ?? 'pending',
            'url' => route('notifications.redirect', $notification->id),
            'created_at' => $notification->created_at->diffForHumans(),
            'is_unread' => is_null($notification->read_at),
            'icon' => $data['icon'] ?? 'fas fa-ticket-alt',
            'color' => $data['color'] ?? $this->getPriorityColor($ticketData['priority'] ?? 'low'),
        ];
    }

    /**
     * Determine notification type.
     */
    private function getNotificationType(DatabaseNotification $notification): string
    {
        $dataType = $notification->data['type'] ?? null;

        if ($dataType) {
            return $dataType;
        }

        $type = $notification->type;

        if (str_contains($type, 'TicketAssigned')) {
            return 'ticket_assigned';
        }
        if (str_contains($type, 'Ticket')) {
            return 'ticket';
        }
        if (str_contains($type, 'Job')) {
            return 'job';
        }

        return 'general';
    }

    /**
     * Default titles based on notification type.
     */
    private function getDefaultTitle(string $type): string
    {
        return match ($type) {
            'ticket_assigned' => 'New Ticket Assigned',
            'ticket' => 'Ticket Notification',
            'job' => 'Job Notification',
            default => 'Notification',
        };
    }

    /**
     * Default icon based on notification type.
     */
    private function getDefaultIcon(string $type): string
    {
        return match ($type) {
            'ticket_assigned', 'ticket' => 'fas fa-ticket-alt',
            'job' => 'fas fa-briefcase',
            default => 'fas fa-bell',
        };
    }

    /**
     * Default color based on notification type.
     */
    private function getDefaultColor(string $type): string
    {
        return match ($type) {
            'ticket_assigned' => 'primary',
            'ticket' => 'info',
            'job' => 'success',
            default => 'secondary',
        };
    }

    /**
     * Priority color for tickets.
     */
    private function getPriorityColor(string $priority): string
    {
        return match ($priority) {
            'high' => 'danger',
            'medium' => 'warning',
            'low' => 'info',
            default => 'secondary',
        };
    }

    /**
     * Delete a notification.
     */
    public function destroy(DatabaseNotification $notification)
    {
        $user = Auth::user();

        // Ensure the notification belongs to this user
        if ($notification->notifiable_id !== $user->id) {
            Log::warning('Unauthorized notification deletion attempt', [
                'user_id' => $user->id,
                'notification_id' => $notification->id,
                'notification_owner' => $notification->notifiable_id,
            ]);
            abort(403, 'Unauthorized');
        }

        $notification->delete();

        return response()->json([
            'success' => true,
            'message' => 'Notification deleted',
        ]);
    }
}


