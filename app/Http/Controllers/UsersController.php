<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\User;
class UsersController extends Controller
{
    public function index()
    {
        $users = User::all();
        return view('users.index', compact('users'));
    }

    public function store(Request $request)
    {
        $this->validate(request(), [
            'name'  => 'required',
            'username'  => 'required',
            'email'  => 'required',
        ]);
        User::create([
            'name'  => request('name'),
            'username'  => request('username'),
            'email'  => request('email'),
            'password'  => bcrypt(request('password')),
        ]);

        return back()->with('success', 'User has been added!');
    }

    public function edit(User $user)
    {
        return view('users.edit', compact('user'));
    }

    public function update(User $user)
    {
        
        $user->update([
            'name'  => request('name'),
            'username'  => request('username'),
            'email'  => request('email'),
            'password'  => bcrypt(request('password')),
        ]);

        return redirect('/users')->with('info', 'User has been updated!');
    }
}
