<?php

namespace App\Services;

use App\Models\User;
use App\Models\Notification;
use Illuminate\Support\Facades\Validator;

class NotificationService
{
    /**
     * إرسال إشعار إلى مستخدم.
     */
    public function send(
        User $user,
        string $type,
        string $title,
        string $message
    ): Notification {

        $validated = Validator::make(
            [
                'type' => $type,
                'title' => trim($title),
                'message' => trim($message),
            ],
            [
                'type' => 'required|in:team,supervisor,project,stage,activity,file',
                'title' => 'required|string|max:255',
                'message' => 'required|string',
            ]
        )->validate();

        return $user->capstoneNotifications()->create([
            'type' => $validated['type'],
            'title' => $validated['title'],
            'message' => $validated['message'],
            'is_read' => false,
        ]);
    }


    /**
     * تحديد إشعار كمقروء.
     */
    public function markAsRead(
        User $user,
        int $notificationId
    ): Notification {

        $notification = $user->capstoneNotifications()
            ->findOrFail($notificationId);

        $notification->update([
            'is_read' => true,
        ]);

        return $notification;
    }


    /**
     * تحديد إشعار كغير مقروء.
     */
    public function markAsUnread(
        User $user,
        int $notificationId
    ): Notification {

        $notification = $user->capstoneNotifications()
            ->findOrFail($notificationId);

        $notification->update([
            'is_read' => false,
        ]);

        return $notification;
    }


    /**
     * تحديد جميع الإشعارات كمقروءة.
     */
    public function markAllAsRead(User $user): int
    {
        return $user->capstoneNotifications()
            ->where('is_read', false)
            ->update([
                'is_read' => true,
            ]);
    }


    /**
     * حذف إشعار واحد.
     */
    public function delete(
        User $user,
        int $notificationId
    ): void {

        $notification = $user->capstoneNotifications()
            ->findOrFail($notificationId);

        $notification->delete();
    }


    /**
     * حذف جميع إشعارات المستخدم.
     */
    public function deleteAll(User $user): int
    {
        return $user->capstoneNotifications()
            ->delete();
    }


    /**
     * حساب عدد الإشعارات غير المقروءة.
     */
    public function unreadCount(User $user): int
    {
        return $user->capstoneNotifications()
            ->where('is_read', false)
            ->count();
    }
}
