<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        $users = User::latest()->paginate(2);

        return view('user.index', compact('users'));
    }

    public function create()
    {
        return view('user.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6',
            'role' => 'required'
        ]);

        User::create([
            'nama' => $request->nama,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role
        ]);

        return redirect()
            ->route('user.index')
            ->with('success','User berhasil ditambahkan');
    }

    public function edit(User $user)
    {
        return view('user.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'nama'=>'required',
            'email'=>'required|email',
            'role'=>'required'
        ]);

        $user->update([
            'nama'=>$request->nama,
            'email'=>$request->email,
            'role'=>$request->role
        ]);

        return redirect()
            ->route('user.index')
            ->with('success','User berhasil diupdate');
    }

    public function destroy(User $user)
    {
        $user->delete();

        return back()
            ->with('success','User berhasil dihapus');
    }
}