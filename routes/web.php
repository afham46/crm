<?php

use App\Models\lead;
use App\Models\Order;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UserController;
use App\Http\Middleware\CheckPermission;
use App\Http\Controllers\LeadsController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReminderController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Middleware\IPFilter;




Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class,'show'])->name('profile.show');
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::post('/profile/edit', [ProfileController::class, 'update'])->name('profile.update');
});



Route::get('/index', function () {
    return view('layouts.index');
});



Route::get('/layouts/admin', [DashboardController::class, 'admin'])->name('layouts.admin');
Route::get('/layouts/admin', [DashboardController::class, 'reminder'])->name('layouts.admin');
Route::get('/notification', [NotificationController::class, 'showNotification'])->name('notification');
Route::get('/notification', [NotificationController::class, 'notify'])->name('notification');
Route::get('/notification/count', [NotificationController::class, 'getNotificationCount'])->name('notification.count');
Route::post('/notification/mark-as-read', [NotificationController::class, 'markAsRead'])->name('notification.mark-as-read');


// ---------------------------------------------------------------------------


Route::group(['middleware' => ['CheckPermission:lead-list']], function () {
    Route::get('/leads', [LeadsController::class, 'index'])->name('leads.index');
    Route::get('/assign-leads', [LeadsController::class, 'assignlead'])->name('leads.assign');
    Route::get('/create', [LeadsController::class, 'create'])->name('leads.create');
    Route::post('/create', [LeadsController::class, 'store'])->name('leads.store');
    Route::match(['get', 'delete'],'/delete/{id}', [LeadsController::class, 'destroy'])->name('leads.destroy');
    Route::post('/assignleads', [LeadsController::class, 'assignLeads'])->name('leads.assign');
    Route::get('/showed/{id}', [LeadsController::class, 'show'])->name('leads.show');
    Route::get('/update/{id}', [LeadsController::class, 'edit'])->name('leads.edit');
    Route::post('/update/{id}', [LeadsController::class, 'update'])->name('leads.update');
    Route::get('file-import-export', [LeadsController::class, 'fileImportExport']);
    Route::post('file-import', [LeadsController::class, 'fileImport'])->name('file-import');
    Route::get('file-export', [LeadsController::class, 'fileExport'])->name('file-export');
    Route::get('/search', [SearchController::class, 'search'])->name('search');
    Route::post('/store/status', [LeadsController::class, 'store'])->name('store.status');

});

// ---------------------------------------------------------------------------

Route::group(['middleware' => ['CheckPermission:order-list']], function () {
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/index', [OrderController::class, 'reminder']);
    Route::get('/orders/create/{lead_id}', [OrderController::class, 'create'])->name('orders.create');
    Route::post('/orders/create/{lead_id}', [OrderController::class, 'store'])->name('orders.store');
    Route::match(['get', 'delete'],'/orders/{id}', [OrderController::class, 'destroy'])->name('orders.destroy');
    Route::get('/download-files/{projectId}', [OrderController::class, 'downloadFiles'])->name('download-files');
    Route::get('/detail/{id}', [OrderController::class, 'show'])->name('orders.show');
    Route::get('/edit/{order}', [OrderController::class, 'edit'])->name('orders.edit');
    Route::post('/edit/{id}', [OrderController::class, 'update'])->name('orders.update');
    Route::post('/comments/store/{order}', [CommentController::class, 'store'])->name('comments.store');
    Route::patch('/orders/{id}/update-status', [OrderController::class, 'updateStatus'])->name('orders.updateStatus');
    Route::patch('/update-remaining-time/{id}', [OrderController::class, 'updateRemainingTime'])->name('orders.updateRemainingTime');
    Route::get('/download-attachments/{attachmentId}', [CommentController::class, 'downloadFiles'])->name('download-attachments');
});

// ---------------------------------------------------------------------------

Route::group(['middleware' => ['CheckPermission:client-list']], function () {
    Route::get('/clients', [ClientController::class, 'index'])->name('clients.index');
    Route::get('/store', [ClientController::class, 'create'])->name('clients.create');
    Route::post('/store', [ClientController::class, 'store'])->name('clients.store');
    Route::get('/show/{id}', [ClientController::class, 'show'])->name('clients.show');
    Route::get('/edited/{id}', [ClientController::class, 'edit'])->name('clients.edit');
    Route::post('/edited/{id}', [ClientController::class, 'update'])->name('clients.update');
    Route::match(['get', 'delete'],'/clients/{id}', [ClientController::class, 'destroy'])->name('clients.destroy');
});

// ---------------------------------------------------------------------------

Route::group(['middleware' => ['CheckPermission:role-list']], function () {
    Route::get('/roles', [RoleController::class, 'index'])->name('roles.index');
    Route::get('/save', [RoleController::class, 'create'])->name('roles.create');
    Route::post('/save', [RoleController::class, 'store'])->name('roles.store');
    Route::get('/updated/{id}', [RoleController::class, 'edit'])->name('roles.edit');
    Route::post('/updated/{id}', [RoleController::class, 'update'])->name('roles.update');
    Route::match(['get', 'delete'],'/roles/{id}', [RoleController::class, 'destroy'])->name('roles.destroy');
});

// ---------------------------------------------------------------------------

Route::group(['middleware' => ['CheckPermission:user-list']], function () {
    Route::get('/register', [RegisterController::class, 'index'])->name('users.index');
    Route::get('/getform', [RegisterController::class, 'create'])->name('users.create');
    Route::post('/getform', [RegisterController::class, 'store'])->name('users.store');
    Route::get('/activate-user/{id}', [RegisterController::class, 'activateUser']);
    Route::get('/deactivate-user/{id}', [RegisterController::class, 'deactivateUser']);
    Route::get('/view/{id}', [RegisterController::class, 'show'])->name('users.show');
    Route::get('/modify/{user}', [RegisterController::class, 'edit'])->name('users.edit');
    Route::post('/modify/{id}', [RegisterController::class, 'update'])->name('users.update');
    Route::match(['get', 'delete'],'/register/{id}', [RegisterController::class, 'destroy'])->name('users.destroy');
    Route::delete('/delete-permission/{userId}/{permissionId}', [RegisterController::class, 'deletePermission'])->name('delete.permission');
});

// ---------------------------------------------------------------------------

Route::group(['middleware' => 'guest'], function () {
    Route::get('/', function () {
        return view('auth.login');
    });
    Route::post('/login', [LoginController::class, 'login'])->name('login');
});

Route::group(['middleware' => 'auth'], function () {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
});

// ---------------------------------------------------------------------------

Route::get('/leads-by-country', function () {
    $leads = lead::all();
    $groupedLeads = $leads->groupBy('country');
    $labels = $groupedLeads->keys();
    $values = $groupedLeads->values()->map->count();
    return response()->json([
        'labels' => $labels,
        'values' => $values,
    ]);
});

// ---------------------------------------------------------------------------

Route::get('/orders-by-year', function () {
    $orders = Order::all();
    $groupedOrders = $orders->groupBy(function ($order) {
        return $order->created_at->format('Y');
    });
    $labels = $groupedOrders->keys();
    $values = $groupedOrders->values()->map->count();
    return response()->json([
        'labels' => $labels,
        'values' => $values,
    ]);
});

// ---------------------------------------------------------------------------

Route::get('/leads-assigned-data', function () {
    $leads = lead::with('user')->get();
    $groupedLeads = $leads->groupBy('user_id');
    $labels = $groupedLeads->keys();
    $leadsAssigned = $groupedLeads->values()->map->count();
    $userNames = $groupedLeads->values()->map(function ($group) {
        return $group->first()->user->name ?? 'Unknown';
    });
    return response()->json([
        'labels' => $labels,
        'leadsAssigned' => $leadsAssigned,
        'userNames' => $userNames,
    ]);
});

// ---------------------------------------------------------------------------

Route::get('/order-status-count-data', function () {
    $orders = Order::all();
    $groupedOrders = $orders->groupBy('status');
    $labels = $groupedOrders->keys();
    $inProgress = $groupedOrders->values()->map(function ($group) {
        return $group->where('status', 'In progress')->count();
    });
    $revision = $groupedOrders->values()->map(function ($group) {
        return $group->where('status', 'Revision')->count();
    });
    $cancelled = $groupedOrders->values()->map(function ($group) {
        return $group->where('status', 'Cancelled')->count();
    });
    $completed = $groupedOrders->values()->map(function ($group) {
        return $group->where('status', 'Completed')->count();
    });
    return response()->json([
        'labels' => $labels,
        'inProgress' => $inProgress,
        'revision' => $revision,
        'cancelled' => $cancelled,
        'completed' => $completed,
    ]);
});
