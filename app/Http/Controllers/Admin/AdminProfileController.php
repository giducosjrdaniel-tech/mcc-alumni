<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\Upload;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AdminProfileController extends Controller
{
    public function edit(Request $request): View
    {
        return view('admin.profile.edit', ['admin' => $request->user('admin')]);
    }

    public function update(Request $request): RedirectResponse
    {
        $admin = $request->user('admin');

        $data = $request->validate([
            'firstname' => ['required', 'string', 'max:255'],
            'lastname' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'user' => ['required', 'string', 'max:100', 'unique:admin,user,'.$admin->id],
            'mfa' => ['nullable', 'boolean'],
            'image' => ['nullable', 'image', 'max:4096'],
        ]);

        $admin->update([
            'firstname' => $data['firstname'],
            'lastname' => $data['lastname'],
            'phone' => $data['phone'] ?? null,
            'user' => $data['user'],
            'mfa' => $request->boolean('mfa'),
            'image_url' => Upload::image($request->file('image'), 'admin', $admin->image_url),
        ]);

        return back()->with('success', 'Profile updated.');
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $admin = $request->user('admin');

        $data = $request->validate([
            'current_password' => ['required', 'string'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);

        if (! Hash::check($data['current_password'], $admin->password)) {
            throw ValidationException::withMessages([
                'current_password' => 'That is not your current password.',
            ]);
        }

        $admin->update(['password' => $data['password']]);

        return back()->with('success', 'Password changed.');
    }

    /** Persists the collapsed/expanded state of the AdminLTE sidebar. */
    public function toggleSidebar(Request $request): JsonResponse
    {
        $admin = $request->user('admin');
        $admin->update(['toggle_sidebar' => $request->boolean('collapsed')]);

        return response()->json(['collapsed' => $admin->toggle_sidebar]);
    }
}
