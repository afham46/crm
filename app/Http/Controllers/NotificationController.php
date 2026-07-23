<?php

namespace App\Http\Controllers;

use Exception;
use App\Models\Order;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    public function showNotification()
    {
        return view('layouts.notification');
    }

    public function notify()
    {
        try {
            $orders = Order::all();

            if (!$orders) {
                return abort(404);
            }

            return view('layouts.notification', ['orders' => $orders]);
        } catch (\Exception $e) {
            Log::error('Error in notify method: ' . $e->getMessage());
            return response()->json(['error' => 'Internal Server Error'], 500);
        }
    }

    public function getNotificationCount()
    {
        $userResponsibility = Auth::user()->name;
        $notificationCount = Order::where('order_assign', $userResponsibility)
        ->count();
        return response()->json(['count' => $notificationCount]);
    }

    public function markAsRead()
    {
        $userResponsibility = Auth::user()->name;

        // Your logic to mark notifications as read goes here
        // For example, update the "is_read" column in your notifications table

        // After marking notifications as read, retrieve and return the updated notification count
        $notificationCount = Order::where('order_assign', $userResponsibility)
            ->count();

        return response()->json(['count' => $notificationCount]);
    }

}
