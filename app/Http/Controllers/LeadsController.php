<?php

namespace App\Http\Controllers;
use Log;
use Illuminate\Support\Facades\Validator;
use App\Models\lead;
use App\Models\User;
use App\Models\Client;
use App\Exports\LeadsExport;
use App\Imports\LeadsImport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\URL;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Redirect;

class LeadsController extends Controller
{
    function __construct()
    {
         $this->middleware('permission:lead-list|lead-create|lead-edit|lead-delete', ['only' => ['index','show']]);
         $this->middleware('permission:lead-create', ['only' => ['create','store']]);
         $this->middleware('permission:lead-edit', ['only' => ['edit','update']]);
         $this->middleware('permission:lead-delete', ['only' => ['destroy']]);
    }

    public function assignLeads(Request $request)
    {
    if ($request->has('submit_button')) {
        $userId = $request->input('user_id');
        $leadIds = $request->input('lead_ids') ?? [];
        if (!empty($leadIds)) {
            try {
                DB::beginTransaction();
                lead::whereIn('id', $leadIds)->update(['user_id' => $userId]);
                DB::commit();
                return redirect('/leads')->with('success', 'Leads assigned successfully.');
            } catch (\Exception $e) {
                DB::rollback();
                \Log::error("Error assigning leads: " . $e->getMessage());
                return redirect()->back()->with('error' , 'Failed to assign leads.');
            }
        }
    }
    return redirect()->back();

    }

public function assignlead(){
    $pageTitle = 'Leads';
        $leads = lead::with('clients')->get();
        $clients = Client::all();
        $lead = lead::all();
        $users = User::where('status', 1)->get();
        Log::info("Users: " . json_encode($users));
        return view('leads.assignleads', compact('users', 'clients', 'leads','pageTitle','lead'));
}

    public function index()
    {

        $pageTitle = 'Leads';
        $leads = lead::with('clients')->get();
        $clients = Client::all();
        $lead = lead::all();
        $users = User::where('status', 1)->get();
        Log::info("Users: " . json_encode($users));
        return view('leads.index', compact('users', 'clients', 'leads','pageTitle','lead'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $leads = lead::with('clients')->get();
        $clients = Client::all();
        $users = User::where('status', 1)->get();
        return view('leads.create', compact('users', 'clients', 'leads'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required',
            'lead_status' => 'nullable',
            'email' => 'nullable',
            'phone_number' => 'nullable',
            'city' => 'nullable',
            'country' => 'nullable',
            'description' => 'nullable',
            'user_id' => 'nullable|exists:users,id',
        ]);
        $lead = new Lead;
        $lead->name = $validatedData['name'];
        $lead->lead_status = optional($validatedData)['lead_status'];
        $lead->email = optional($validatedData)['email'];
        $lead->phone_number = optional($validatedData)['phone_number'];
        $lead->city = optional($validatedData)['city'];
        $lead->country = optional($validatedData)['country'];
        $lead->description = optional($validatedData)['description'];
        $lead->user_id = optional($validatedData)['user_id'];
        $lead->save();

        return redirect()->route('leads.index')->with('success', 'Lead created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $lead = lead::find($id);
        $clients = Client::all();
        $users = User::where('status', 1)->get();
        $pageTitle = $lead->title;
        return view('leads.detail', compact('lead','clients','users','pageTitle'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
    $lead = lead::find($id);
    $clients = Client::all();
    $users = User::where('status', 1)->get();
    return view('leads.edit', compact('lead', 'clients', 'users'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
    $request->validate([
        'name' => 'required',
        'lead_status' => 'nullable',
        'email' => 'nullable',
        'phone_number' => 'nullable',
        'city' => 'nullable',
        'country' => 'nullable',
        'description' => 'nullable',
        'user_id' => 'nullable|exists:users,id',
    ]);
    $lead = lead::find($id);
    $lead->update($request->all());
    return redirect()->route('leads.index')->with('success', 'Lead updated successfully.');
    }

/**
 * Remove the specified resource from storage.
 */
public function destroy(string $id)
    {
        $lead = lead::find($id);
        if ($lead) {
            $lead->delete();
            return redirect()->route('leads.index')->with('success', 'Lead deleted successfully');
        } else {
            return redirect()->route('leads.index')->with('error', 'Lead not found');
        }
    }

public function fileImportExport()
{
   return view('leads.file-import');
}

/**
* @return \Illuminate\Support\Collection
*/
public function fileImport(Request $request)
{
    Excel::import(new LeadsImport, $request->file('file')->store('temp'));
    return back();
}

/**
* @return \Illuminate\Support\Collection
*/
public function fileExport()
{
    return Excel::download(new LeadsExport, 'leads.xlsx');
}


public function storeapi(Request $request)
{
    $validator = Validator::make($request->all(), [
        'name' => 'required',
        'email' => 'required|email',
        'phone_number' => 'required',
    ]);
    if ($validator->fails()) {
        return response()->json(['error' => $validator->messages()], 400);
    } else {
        try {
            DB::beginTransaction();
            $data = [
                'name' => $request->name,
                'email' => $request->email,
                'phone_number' => $request->phone_number,
            ];
            $lead = lead::create($data);
            DB::commit();
            return response()->json(['message' => 'Lead created successfully', 'lead' => $lead], 201);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}


}
