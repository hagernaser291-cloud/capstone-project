<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\NotificationService;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    public function __construct(
        private NotificationService $notificationService
    ) {
    }


    // عرض إشعارات الطالب

    public function index()
    {
        $user = $this->currentUser();

        $notifications = $user->capstoneNotifications()
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->get();

        $totalNotifications = $notifications->count();

        $unreadNotifications = $notifications
            ->where('is_read', false)
            ->count();

        $readNotifications = $totalNotifications
            - $unreadNotifications;

        return view('student.alerts', [
            'dashboardRole' => 'student',
            'notifications' => $notifications,
            'totalNotifications' => $totalNotifications,
            'unreadNotifications' => $unreadNotifications,
            'readNotifications' => $readNotifications,
        ]);
    }


    // تحديد إشعار كمقروء

    public function markAsRead(int $notification)
    {
        $user = $this->currentUser();

        $this->notificationService->markAsRead(
            $user,
            $notification
        );

        return redirect()
            ->route('student.notifications')
            ->with('success', 'تم تحديد الإشعار كمقروء.');
    }


    // تحديد إشعار كغير مقروء

    public function markAsUnread(int $notification)
    {
        $user = $this->currentUser();

        $this->notificationService->markAsUnread(
            $user,
            $notification
        );

        return redirect()
            ->route('student.notifications')
            ->with('success', 'تم تحديد الإشعار كغير مقروء.');
    }


    // تحديد جميع الإشعارات كمقروءة

    public function markAllAsRead()
    {
        $user = $this->currentUser();

        $this->notificationService->markAllAsRead($user);

        return redirect()
            ->route('student.notifications')
            ->with('success', 'تم تحديد جميع الإشعارات كمقروءة.');
    }


    // حذف إشعار محدد

    public function destroy(int $notification)
    {
        $user = $this->currentUser();

        $this->notificationService->delete(
            $user,
            $notification
        );

        return redirect()
            ->route('student.notifications')
            ->with('success', 'تم حذف الإشعار بنجاح.');
    }


    // حذف جميع الإشعارات

    public function destroyAll()
    {
        $user = $this->currentUser();

        $this->notificationService->deleteAll($user);

        return redirect()
            ->route('student.notifications')
            ->with('success', 'تم حذف جميع الإشعارات بنجاح.');
    }


    // التحقق من المستخدم الحالي

    private function currentUser(): User
    {
        $user = Auth::user();

        abort_unless(
            $user instanceof User
            && $user->role === 'student'
            && $user->is_active
            && $user->student()->exists(),
            403,
            'ليس لديك صلاحية الوصول إلى هذه الصفحة.'
        );

        return $user;
    }
}
