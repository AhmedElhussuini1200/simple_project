<?php

namespace App\Repositories\Dashboard\Eloquent;

use App\Models\Setting;
use App\Repositories\Dashboard\Contracts\NotificationRepositoryInterface;

class NotificationRepository implements NotificationRepositoryInterface
{
    public function markAsRead($id)
    {
        $notification = auth()->user()->notifications->where('id', $id)->first();
        return $notification;
    }

    public function markAllAsRead()
    {
        $notification = auth()->user()->unreadNotifications->markAsRead();
        return $notification;
    }

    public function loadMore($type, $next)
    {
        if ($type == 'unread-load-more')
            // $notifications = Admin::first()->unreadNotifications();
            $notifications = auth()->user()->unreadNotifications();
        else
            $notifications = auth()->user()->notifications();

        $notifications = $notifications->skip($next)->take(10)->get()->map(function ($notification) {
            return [
                'id' => $notification->id,
                'color' => $notification->data['color'],
                'icon' => $notification->data['icon'],
                'title_ar' => $notification->data['title_ar'],
                'title_en' => $notification->data['title_en'],
                'description_ar' => $notification->data['description_ar'],
                'description_en' => $notification->data['description_en'],
                'created_at' => $notification->created_at->diffForHumans(),
            ];
        });


        return $notifications;
    }

    public function saveToken($request)
    {
        return auth()->user()->update(['device_token' => $request->token]);
    }

    public function changeSoundStatus($request)
    {
        Setting::setExtraColumns([
            'user_id' => auth()->id()
        ]);

        setting(['notification_status' => $request->status == "true"])->save();

        if (setting('notification_status')) {
            return "تم تفعيل صوت الاشعارات بنجاح";
        } else {
            return "تم إيقاف صوت الاشعارات بنجاح";
        }
    }
}
