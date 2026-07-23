<?php

namespace App\Http\Controllers;

use App\Models\Client;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ClientController extends Controller
{
    function __construct()
    {
         $this->middleware('permission:client-list|client-create|client-edit|client-delete', ['only' => ['index','store']]);
         $this->middleware('permission:client-create', ['only' => ['create','store']]);
         $this->middleware('permission:client-edit', ['only' => ['edit','update']]);
         $this->middleware('permission:client-delete', ['only' => ['destroy']]);
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $clients = Client::all();
        $pageTitle = 'Client';
        return view('clients.index', compact('clients','pageTitle'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('clients.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required',
            'web_url' => 'required',
            ]);
            $pro = new Client;
            $pro->client_name = $data['name'];
            $pro->website_url = $data['web_url'];
            $pro->save();
            return redirect()->route('clients.index')->with('success', 'Client added successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {

        $client = Client::find($id);
        $pageTitle = $client->title;
        return view('clients.detail', compact('client','pageTitle'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $client = Client::find($id);
        return view('clients.edit', compact('client'));
    }
    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'name' => 'required',
            'web_url' => 'required',

        ]);

        $client = Client::find($id);
        $client->client_name = $request['name'];
        $client->website_url = $request['web_url'];
        $client->save();
        return redirect()->route('clients.index')->with('success', 'Client updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
{
    try {
        // Disable foreign key checks
        DB::statement('SET FOREIGN_KEY_CHECKS=0');

        // Find the client
        $client = Client::find($id);

        if ($client) {
            // Delete the client
            $client->delete();

            // Re-enable foreign key checks
            DB::statement('SET FOREIGN_KEY_CHECKS=1');

            return redirect()->route('clients.index')->with('success', 'Client deleted successfully');
        } else {
            return redirect()->route('clients.index')->with('error', 'Client not found');
        }
    } catch (\Exception $e) {
        // Re-enable foreign key checks in case of an exception
        DB::statement('SET FOREIGN_KEY_CHECKS=1');

        return redirect()->route('clients.index')->with('error', 'Error deleting client: ' . $e->getMessage());
    }
}
}
