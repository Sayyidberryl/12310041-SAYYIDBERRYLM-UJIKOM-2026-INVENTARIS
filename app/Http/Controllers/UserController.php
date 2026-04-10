<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Exports\AdminsExport;
use App\Exports\OperatorsExport;
use Maatwebsite\Excel\Facades\Excel;

class UserController extends Controller
{
    public function showAdmin()
    {
        $admins = User::where('role', 'admin')->latest()->get();
        return view('user.admin-list', compact('admins'));
    }

    public function showOperator()
    {
        $operators = User::where('role', 'operator')->latest()->get();
        return view('user.operator-list', compact('operators'));
    }

    public function addUserForm()
    {
        return view('user.add-user');
    }

    public function editUserForm($id)
    {
        $user = User::findOrFail($id);
        return view('user.edit-user', compact('user'));
    }

    public function getAdmin()
    {
        $users = User::where('role', 'admin')->latest()->get();
        return response()->json($users);
    }

    public function getOperator()
    {
        $users = User::where('role', 'operator')->latest()->get();
        return response()->json($users);
    }

    public function addUser(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'role' => 'required|in:admin,operator',
        ]);

        $count = User::count() + 1;
        $prefix = substr($request->email, 0, 4);
        $plainPassword = $prefix . $count;

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'role' => $request->role,
            'password' => Hash::make($plainPassword),
        ]);

        $route = $request->role == 'admin' ? 'show.admin' : 'show.operator';
        return redirect()->route($route)->with('success', 'User berhasil ditambahkan. Password: ' . $plainPassword);
    }

    public function editUser(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'password' => 'nullable|min:4'
        ]);

        $data = [
            'name' => $request->name,
            'email' => $request->email
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        $route = $user->role == 'admin' ? 'show.admin' : 'show.operator';
        return redirect()->route($route)->with('success', 'User berhasil diupdate');
    }

    public function deleteUser($id)
    {
        $user = User::findOrFail($id);
        $user->delete();
        $route = $user->role == 'admin' ? 'show.admin' : 'show.operator';
        return redirect()->route($route)->with('success', 'User berhasil dihapus');
    }

    public function exportAdmins()
    {
        return Excel::download(new AdminsExport, 'admins.xlsx');
    }

    public function exportOperators()
    {
        return Excel::download(new OperatorsExport, 'operators.xlsx');
    }

    public function editProfileForm()
    {
        $user = Auth::user();
        return view('user.edit-profile', compact('user'));
    }

    public function editProfile(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'password' => 'nullable|min:4'
        ]);

        $data = [
            'name' => $request->name,
            'email' => $request->email
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        return redirect()->route('edit.profile.form')->with('success', 'Profile berhasil diupdate');
    }
}