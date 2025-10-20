<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\User;

class UsersController extends Controller
{
    public function show(string $id)
    {
        $user = User::findOrFail($id);

        // ユーザー詳細ビューでそれを表示
        return view('users.show', [
            'user' => $user,
        ]);
    }

    public function edit()
    {
        $user = Auth::user();

        // ユーザー詳細ビューでそれを表示
        return view('users.edit', [
            'user' => $user,
        ]);
    }

    public function update(Request $request)
    {
        $loginUser = Auth::user();
        $user = User::findOrFail($loginUser->id);
        $request->validate([
        'name' => 'required|max:255',
        'job' => 'required|max:255',
        ]);

        $user->name = $request->name;
        $user->job = $request->job;
        $user->save();
        return redirect('/');
    }

}
