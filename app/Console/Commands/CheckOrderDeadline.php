<?php

// app/Console/Commands/CheckOrderDeadline.php

use App\Notifications\OrderDeadlineNotification;
use Illuminate\Console\Command;
use App\Models\Order;
use Carbon\Carbon;

class CheckOrderDeadline extends Command
{
    protected $signature = 'orders:check-deadline';
    protected $description = 'Check orders with a deadline within 7 days';

    public function handle()
    {
        $userId = auth()->id();

        // Get orders assigned to the logged-in user
        $assignedOrders = Order::where('user_responsible', $userId)->get();

        // Get orders with completion deadline within 7 days
        $deadlineOrders = Order::where('deadline', '<=', now()->addDays(7))->get();

        // Merge the two collections to avoid duplicate notifications
        $orders = $assignedOrders->merge($deadlineOrders);

        foreach ($orders as $order) {
            // Dispatch notification
            $order->userResponsible->notify(new OrderDeadlineNotification($order));

            // Update the order to mark it as notified
            $order->update(['is_notified' => true]);
        }
    }
}
