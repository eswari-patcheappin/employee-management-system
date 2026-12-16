<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminPasswordController extends Controller
{
    // Display admin change password page
    public function edit()
    {
        abort_unless(auth()->user()->role === 'admin', 403);

        return view('admin.change-password');
    }

    // Update admin password
    public function update(Request $request)
    {
        abort_unless(auth()->user()->role === 'admin', 403);

        $validated = $request->validate([
            'current_password' => 'required|string',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = auth()->user();

        if (!Hash::check(
            $validated['current_password'],
            $user->getAuthPassword()
        )) {
            return back()
                ->withErrors([
                    'current_password' => 'Your current password is incorrect.',
                ]);
        }

        $user->password = Hash::make($validated['password']);
        $user->save();

        return redirect()
            ->route('dashboard')
            ->with('success', 'Admin password changed successfully.');
    }
}
