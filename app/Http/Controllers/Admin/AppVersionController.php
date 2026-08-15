<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AppVersion;
use App\Support\Upload;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Publishes builds of the companion Android app for alumni to download.
 */
class AppVersionController extends Controller
{
    public function index(): View
    {
        return view('admin.app-versions.index', [
            'versions' => AppVersion::latest('id')->paginate(20),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'version' => ['required', 'string', 'max:50'],
            'apk' => ['required', 'file', 'mimes:apk,zip', 'max:204800'],
        ]);

        AppVersion::create([
            'version' => $data['version'],
            'apk_file_path' => Upload::file($request->file('apk'), 'apk'),
            'timestamp' => now()->format('F j, Y H:i:s'),
        ]);

        return back()->with('success', 'Build published.');
    }

    public function update(Request $request, AppVersion $appVersion): RedirectResponse
    {
        $data = $request->validate([
            'version' => ['required', 'string', 'max:50'],
            'apk' => ['nullable', 'file', 'mimes:apk,zip', 'max:204800'],
        ]);

        $appVersion->update([
            'version' => $data['version'],
            'apk_file_path' => Upload::file($request->file('apk'), 'apk', $appVersion->apk_file_path),
        ]);

        return back()->with('success', 'Build updated.');
    }

    public function destroy(AppVersion $appVersion): RedirectResponse
    {
        Upload::remove($appVersion->apk_file_path);
        $appVersion->delete();

        return back()->with('success', 'Build removed.');
    }
}
