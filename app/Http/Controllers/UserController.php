<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    // Menampilkan daftar user
    public function index(Request $request)
    {
        $search = $request->search;
        $limit  = $request->limit ?? 10;

        $users = User::when($search, function ($query) use ($search) {
                $query->where('name', 'like', "%$search%")
                    ->orWhere('email', 'like', "%$search%");
            })
            ->latest()
            ->paginate($limit)
            ->appends(['search' => $search, 'limit' => $limit]);

        return view('users.index', compact('users', 'search', 'limit'));
    }

    public function show()
    {

    }

    // Menampilkan form tambah user
    public function create()
    {
        return view('users.form', ['user' => null]);
    }

    // Proses menyimpan user baru
    public function store(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|min:6|confirmed',
        ]);

        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
        ]);

        logActivity('Created a new user', $user, [
            'new_user_name' => $user->name,
            'new_user_email' => $user->email,
        ]);

        return redirect()->route('users.index')->with('success', 'User berhasil ditambahkan');
    }

    public function edit($id)
    {
        $user = User::findOrFail($id);
        return view('users.form', compact('user'));
    }


    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'password' => 'nullable|min:6|confirmed',
        ]);

        $oldData = $user->only(['name', 'email']);

        $user->name  = $request->name;
        $user->email = $request->email;

        if ($request->password) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        logActivity('User updated', $user, [
            'old' => $oldData,
            'new' => $user->only(['name', 'email']),
        ]);

        return redirect()->route('users.index')->with('success', 'User berhasil diperbarui');
    }


    public function destroy(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $userData = $user->only(['name', 'email']);

        $user->delete();

        logActivity('User deleted', $user, $userData);

        return redirect()->route('users.index')->with('success', 'User berhasil dihapus');
    }
}
