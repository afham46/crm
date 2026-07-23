<?php

namespace App\Http\Controllers;


use Exception;
use App\Models\lead;
use App\Models\User;
use App\Models\Order;
use App\Models\Comment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use App\Notifications\OrderAssignedNotification;
use Illuminate\Support\Facades\Cache;


class OrderController extends Controller
{

    function __construct()
    {
         $this->middleware('permission:order-list|order-create|order-edit|order-delete', ['only' => ['index','store']]);
         $this->middleware('permission:order-create', ['only' => ['create','store']]);
         $this->middleware('permission:order-edit', ['only' => ['edit','update']]);
         $this->middleware('permission:order-delete', ['only' => ['destroy']]);
    }
    public function downloadFiles($projectId)
    {
        $project = Order::find($projectId);

    if (!$project) {
        abort(404, 'Project not found');
    }
    $filePaths = json_decode($project->file, true);
    $zipFileName = 'project_files_' . $project->id . '.zip';
    $zipFilePath = storage_path("app/public/{$zipFileName}");
    $zip = new \ZipArchive();
    $zip->open($zipFilePath, \ZipArchive::CREATE | \ZipArchive::OVERWRITE);

    foreach ($filePaths as $filePath) {
        $fileContent = Storage::disk('public')->get($filePath);
        $zip->addFromString(basename($filePath), $fileContent);
    }
    $zip->close();
    $headers = [
        'Content-Type' => 'application/zip',
        'Content-Disposition' => 'attachment; filename="' . $zipFileName . '"',
    ];
    return response()->streamDownload(function () use ($zipFilePath) {
        readfile($zipFilePath);
    }, $zipFileName, $headers);
    unlink($zipFilePath);
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
{
    $userResponsibility = Auth::user()->name;
    $orders = [];
    $ordersInProgress = $ordersRevision = $ordersCompleted = $ordersCancelled = [];
    if (auth()->user()->hasRole('Admin')) {
        $orders = Order::all();
        $ordersInProgress = Order::where('status', 'In progress')->get();
        $ordersRevision = Order::where('status', 'Revision')->get();
        $ordersCompleted = Order::where('status', 'Completed')->get();
        $ordersCancelled = Order::where('status', 'Cancelled')->get();
    } else {
        $ordersInProgress = Order::where('status', 'In progress')
            ->where('order_assign', $userResponsibility)
            ->get();

        $ordersRevision = Order::where('status', 'Revision')
            ->where('order_assign', $userResponsibility)
            ->get();

        $ordersCompleted = Order::where('status', 'Completed')
            ->where('order_assign', $userResponsibility)
            ->get();

        $ordersCancelled = Order::where('status', 'Cancelled')
            ->where('order_assign', $userResponsibility)
            ->get();
        $orders = $ordersInProgress->merge($ordersRevision)
            ->merge($ordersCompleted)
            ->merge($ordersCancelled)
            ->all();
    }
    $pageTitle = 'Orders';
    return view('orders.index', compact('orders', 'pageTitle','ordersInProgress','ordersRevision','ordersCompleted','ordersCancelled'));
}


    /**
     * Show the form for creating a new resource.
     */
    public function create($lead_id)
    {
        $users = User::where('status', 1)->get();
        $lead = lead::findOrFail($lead_id);

        return view('orders.create', compact('users', 'lead'));
    }
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required',
            'email' => 'required',
            'phone_number' => 'required',
            'or_num' => 'required',
            'word_count' => 'required',
            'deadline' => 'required',
            'comments' => 'required',
            'status' => 'required',
            'user' => 'required',
            'description' => 'required',
            'amount' => 'required',
            'paid' => 'required',
            'remaining' => 'required',
            'order_assign' => 'required',
            'files.*' => 'nullable|file|mimes:jpeg,png,jpg,pdf,docx,zip,rar,webp|max:4096',
        ]);
        $filePaths = [];
        foreach ($request->file('files') as $file) {
            if ($file) {
                $filePath = $file->store('storage', 'public');
                $filePaths[] = $filePath;
            }
        }
        $pro = new Order;
        $pro->name = $data['name'];
        $pro->email = $data['email'];
        $pro->phone_number = $data['phone_number'];
        $pro->order_number = $data['or_num'];
        $pro->word_count = $data['word_count'];
        $pro->deadline = $data['deadline'];
        $pro->comments = $data['comments'];
        $pro->status = $data['status'];
        $pro->user_responsible = $data['user'];
        $pro->order_assign = $data['order_assign'];
        $pro->description = $data['description'];
        $pro->total_amount = $data['amount'];
        $pro->amount_paid = $data['paid'];
        $pro->remaining_amount = $data['remaining'];
        $pro->file = json_encode($filePaths);
        $pro->save();



        return redirect()->route('orders.index')->with('success', 'Order created successfully.');
        }


    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $order = Order::find($id);
    if (!$order) {
        return abort(404);
    }
    $comments = Comment::where('order_id', $order->id)->get();
    $pageTitle = $order->title;
    return view('orders.detail', compact('order', 'pageTitle', 'comments'));
    }

    /**
     * Show the form for editing the specified resource.
     */


    public function edit(Order $order)
        {

            $users = User::all();
            return view('orders.edit', compact('order','users'));
        }
    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $data = $request->validate([
            'name' => 'required',
            'email' => 'required',
            'phone_number' => 'required',
            'or_num' => 'required',
            'word_count' => 'required',
            'deadline' => 'required',
            'comments' => 'required',
            'status' => 'required',
            'user' => 'required',
            'description' => 'required',
            'amount' => 'required',
            'paid' => 'required',
            'remaining' => 'required',
            'order_assign' => 'required',
            'files.*' => 'nullable|file|mimes:jpeg,png,jpg,pdf,docx,zip,rar,webp|max:4096',
        ]);
        $order = Order::findOrFail($id);
        $filePaths = [];
        if ($request->hasFile('files')) {
            foreach ($request->file('files') as $file) {
                if ($file) {
                    $filePath = $file->store('storage', 'public');
                    $filePaths[] = $filePath;
                }
            }
        }
        $order->name = $data['name'];
        $order->email = $data['email'];
        $order->phone_number = $data['phone_number'];
        $order->order_number = $data['or_num'];
        $order->word_count = $data['word_count'];
        $order->deadline = $data['deadline'];
        $order->comments = $data['comments'];
        $order->status = $data['status'];
        $order->user_responsible = $data['user'];
        $order->order_assign = $data['order_assign'];
        $order->description = $data['description'];
        $order->total_amount = $data['amount'];
        $order->amount_paid = $data['paid'];
        $order->remaining_amount = $data['remaining'];
        if (!empty($filePaths)) {
            $order->file = json_encode($filePaths);
        }
        $order->save();
        return redirect()->route('orders.index')->with('success', 'Order updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $orders = Order::find($id);
        if ($orders) {
            $orders->delete();
            return redirect()->route('orders.index')->with('success', 'Order deleted successfully');
        } else {
            return redirect()->route('orders.index')->with('error', 'Order not found');
        }
    }
    public function updateStatus(Request $request, $id)
    {
        // Validate the request
        $request->validate([
            'status' => 'required|in:In Progress,Revision,Completed,Cancelled',
        ]);

        // Update the order status in the database
        $order = Order::findOrFail($id);
        $order->status = $request->input('status');
        $order->save();

        return redirect()->back()->with('success', 'Order status updated successfully');
    }


    public function updateRemainingTime(Request $request, $id)
{
    try {
        $request->validate([
            'remaining_time' => 'required|string',
        ]);

        $order = Order::findOrFail($id);
        $order->update(['remaining_time' => $request->input('remaining_time')]);

        return response()->json(['message' => 'Remaining time updated successfully']);
    } catch (\Exception $e) {
        // Log the error
        Log::error('Error updating remaining time: ' . $e->getMessage());
        return response()->json(['error' => 'Failed to update remaining time'], 500);
    }
}


public function reminder()
    {
        $orders = Order::where(DB::raw('DATEDIFF(deadline, NOW())'), '<=', 7)
                        ->where(DB::raw('DATEDIFF(deadline, NOW())'), '>=', 0)
                        ->get();

        return view('layouts.index', ['orders' => $orders]);
    }




}
