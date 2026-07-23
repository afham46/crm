<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function admin()
    {
        return view('layouts.index');
    }

    public function reminder()
    {
        $orders = Order::where(DB::raw('DATEDIFF(deadline, NOW())'), '<=', 7)
                        ->where(DB::raw('DATEDIFF(deadline, NOW())'), '>=', 0)
                        ->get();
        $notifications = Order::all();
        return view('layouts.index', ['orders' => $orders]);
    }
 

}
