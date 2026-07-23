<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class ReminderController extends Controller
{
    public function index()
    {
        $orders = Order::where(DB::raw('DATEDIFF(deadline, NOW())'), '<=', 2)
                        ->where(DB::raw('DATEDIFF(deadline, NOW())'), '>=', 0)
                        ->get();

        return view('layouts.index', ['orders' => $orders]);
    }
}
