<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\Alumni;
use App\Models\BatchYr;
use App\Models\Category;
use App\Models\Course;
use App\Support\Upload;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function show(Request $request): View
    {
        $alumni = $request->user()->load(['courseRef', 'batchRef']);

        return view('portal.profile.show', $this->options() + [
            'alumni' => $alumni,
            'participations' => $alumni->participations()->with('event')->latest('id')->get(),
        ]);
    }

    /**
     * The one-time questionnaire an alumni must finish before using the portal.
     */
    public function complete(Request $request): View|RedirectResponse
    {
        if ($request->user()->forms_completed) {
            return redirect()->route('portal.feed');
        }

        return view('portal.profile.complete', $this->options() + ['alumni' => $request->user()]);
    }

    public function update(Request $request): RedirectResponse
    {
        $alumni = $request->user();

        $data = $request->validate([
            'firstname' => ['required', 'string', 'max:255'],
            'lastname' => ['required', 'string', 'max:255'],
            'middlename' => ['nullable', 'string', 'max:255'],
            'auxiliaryname' => ['nullable', 'string', 'max:50'],
            'birthdate' => ['nullable', 'date'],
            'civilstatus' => ['nullable', 'string', 'max:50'],
            'gender' => ['nullable', 'string', 'max:50'],
            'addressline1' => ['nullable', 'string', 'max:255'],
            'city' => ['nullable', 'string', 'max:100'],
            'state' => ['nullable', 'string', 'max:100'],
            'zipcode' => ['nullable', 'string', 'max:20'],
            'contactnumber' => ['nullable', 'string', 'max:30'],
            'course' => ['nullable', 'exists:course,id'],
            'batch' => ['nullable', 'exists:batch_yr,id'],
            'work_status' => ['required', 'string', 'max:50'],
            'work_classification' => ['nullable', 'string', 'max:255'],
            'field_of_work' => ['nullable', 'string', 'max:255'],
            'company' => ['nullable', 'string', 'max:255'],
            'position' => ['nullable', 'string', 'max:255'],
        ]);

        $alumni->update($data + ['forms_completed' => true]);

        return redirect()->route('portal.profile.show')->with('success', 'Profile saved.');
    }

    public function updateBio(Request $request): RedirectResponse
    {
        $data = $request->validate(['bio' => ['nullable', 'string', 'max:2000']]);

        $request->user()->update($data);

        return back()->with('success', 'Bio updated.');
    }

    public function updateAvatar(Request $request): RedirectResponse
    {
        $request->validate(['avatar' => ['required', 'image', 'max:4096']]);

        $alumni = $request->user();
        $alumni->update([
            'image_url' => Upload::image($request->file('avatar'), 'alumni', $alumni->image_url),
        ]);

        return back()->with('success', 'Profile photo updated.');
    }

    public function updateCover(Request $request): RedirectResponse
    {
        $request->validate(['cover' => ['required', 'image', 'max:8192']]);

        $alumni = $request->user();
        $alumni->update([
            'cover_photo' => Upload::image($request->file('cover'), 'alumni/covers', $alumni->cover_photo),
        ]);

        return back()->with('success', 'Cover photo updated.');
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $alumni = $request->user();

        $data = $request->validate([
            'current_password' => ['required', 'string'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);

        if (! Hash::check($data['current_password'], $alumni->password)) {
            throw ValidationException::withMessages([
                'current_password' => 'That is not your current password.',
            ]);
        }

        $alumni->update(['password' => $data['password']]);

        return back()->with('success', 'Password changed.');
    }

    /** Another alumni's public profile inside the portal. */
    public function showOther(Alumni $alumni): View
    {
        abort_unless($alumni->verified, 404);

        return view('portal.profile.other', [
            'alumni' => $alumni->load(['courseRef', 'batchRef']),
        ]);
    }

    protected function options(): array
    {
        return [
            'courses' => Course::orderBy('course_name')->get(),
            'batches' => BatchYr::orderByDesc('batch_yrs')->get(),
            'categories' => Category::orderBy('category_name')->get(),
        ];
    }
}
