<?php

namespace App\Http\Controllers;

use Exception;
use ZipArchive;
use App\Models\Order;
use App\Models\Comment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CommentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {

    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $order = Order::all();
            return view('orders.detail', compact('order'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
{
    $request->validate([
        'content' => 'nullable',
        'user_id' => 'required',
        'order_id' => 'required',
        'attachment.*' => 'nullable|file|mimes:jpeg,png,jpg,pdf,docx,zip,rar,webp|max:4096',
    ]);
    $filePaths = [];
    if ($request->hasFile('attachment')) {
        foreach ($request->file('attachment') as $file) {
            if ($file) {
                $filePath = $file->store('storage', 'public');
                $filePaths[] = $filePath;
            }
        }
    }
    $comment = new Comment();
    $comment->user_id = $request->user_id;
    $comment->order_id = $request->order_id;
    $comment->content = $request->content;
    if (!empty($filePaths)) {
        $comment->attachment = json_encode($filePaths);
    }
    $comment->save();
    return redirect()->back()->with('success', 'Comment added successfully.');
}

public function downloadFiles($attachmentId)
{
    $attachment = Comment::find($attachmentId);

    if (!$attachment) {
        abort(404, 'Attachment not found');
    }

    $filePaths = json_decode($attachment->attachment, true);
    $zipFileName = 'attachment_files_' . $attachment->id . '.zip';
    $zipFilePath = storage_path("app/public/{$zipFileName}");
    $zip = new \ZipArchive();
    $zip->open($zipFilePath, ZipArchive::CREATE | \ZipArchive::OVERWRITE);

    foreach ($filePaths as $filePath) {
        $fileContent = Storage::disk('public')->get($filePath);
        $zip->addFromString(basename($filePath), $fileContent);
    }

    $zip->close();

    $headers = [
        'Content-Type' => 'application/zip',
        'Content-Disposition' => 'attachment; filename="' . $zipFileName . '"',
    ];

    // Use download method to send the response with the zip file
    return response()->download($zipFilePath, $zipFileName, $headers);
}

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {



    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {

    }
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
