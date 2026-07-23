<?php

namespace App\Http\Controllers\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Providers\RouteServiceProvider;
use App\Models\User;
use App\Models\Role;
use Illuminate\Foundation\Auth\RegistersUsers;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class RegisterController extends Controller
{
    function __construct()
    {
         $this->middleware('permission:user-list|user-create|user-edit|user-delete', ['only' => ['index','store']]);
         $this->middleware('permission:user-create', ['only' => ['create','store']]);
         $this->middleware('permission:user-edit', ['only' => ['edit','update']]);
         $this->middleware('permission:user-delete', ['only' => ['destroy']]);
    }
    public function index()
    {
        $roles = Role::all();
        $users = User::all();
        $pageTitle = 'Users';
        return view('users.index', compact('roles','users','pageTitle'));
    }

    public function create()
    {
        $roles = Role::all();
        return view('users.create', compact('roles'));
    }

    public function show(string $id)
    {
        $user = User::with('role.permissions')->find($id);

        if (!$user) {
            return abort(404);
        }

        $pageTitle = $user->title;


        return view('users.detail', compact('user', 'pageTitle'));
    }


    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required',
            'email' => 'required',
            'role' => 'required',
            'password' => 'required',
        ]);

        $user = new User();
        $user->name = $request['name'];
        $user->email = $request['email'];
        $user->password = Hash::make($request['password']);
        $user->role_id = $request['role'];
        $user->status = $request['status'];
        $user->save();

        // Assign role to user
        $role = Role::find($request['role']);
        $user->assignRole($role->name);
        return redirect()->route('users.index')->with('success', 'Register successfully');
    }


    public function edit(User $user)
    {
        $roles = Role::all();
        return view('users.edit', compact('user','roles'));
    }

        /**
         * Update the specified resource in storage.
         */
        public function update(Request $request, string $id)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required',
            'role' => 'required',
            'password' => 'required',
        ]);

        $user = User::find($id);
        $user->name = $request['name'];
        $user->email = $request['email'];
        $user->password = Hash::make($request['password']);
        $user->status = $request['status'];
        $user->role_id = $request['role'];
        $user->save();

        // Sync roles for user
        // $role = Role::where('id', $request['role'])->first(); // Find role by ID
        // if ($role) {
        //     $user->syncRoles([$role->name]);
        // }

        return redirect()->route('users.index')->with('success', 'User updated successfully.');
    }

    public function activateUser($id)
    {
    $user = User::findOrFail($id);
    $user->update(['status' => true]);

    return redirect()->route('users.index')->with('success', 'User activated successfully');
    }

public function deactivateUser($id)
    {
    $user = User::findOrFail($id);
    $user->update(['status' => false]);

    return redirect()->route('users.index')->with('success', 'User deactivated successfully');
    }



    public function destroy(string $id)
{
    try {
        // Disable foreign key checks
        DB::statement('SET FOREIGN_KEY_CHECKS=0');

        // Find the user without loading related leads
        $user = User::find($id);

        if ($user) {
            // Delete the user
            $user->delete();

            // Re-enable foreign key checks
            DB::statement('SET FOREIGN_KEY_CHECKS=1');

            return redirect()->route('users.index')->with('success', 'User deleted successfully');
        } else {
            return redirect()->route('users.index')->with('error', 'User not found');
        }
    } catch (\Exception $e) {
        // Re-enable foreign key checks in case of an exception
        DB::statement('SET FOREIGN_KEY_CHECKS=1');

        return redirect()->route('users.index')->with('error', 'Error deleting user: ' . $e->getMessage());
    }
}

public function deletePermission($userId, $permissionId)
    {
        $user = User::find($userId);

        if (!$user) {
            return abort(404);
        }

        // Remove the permission from the user's role
        $user->role->permissions()->detach($permissionId);

        return redirect()->back()->with('success', 'Permission deleted successfully.');
    }









}
