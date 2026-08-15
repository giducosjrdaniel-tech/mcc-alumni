<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactQuery;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Messages submitted through the public contact form.
 */
class InboxController extends Controller
{
    public function index(Request $request): View
    {
        return view('admin.inbox.index', [
            'queries' => ContactQuery::query()
                ->when($request->query('q'), fn ($q, $term) => $q->where('name', 'like', "%{$term}%")
                    ->orWhere('email', 'like', "%{$term}%")
                    ->orWhere('subject', 'like', "%{$term}%"))
                ->latest('id')
                ->paginate(20)
                ->withQueryString(),
            'unread' => ContactQuery::unread()->count(),
            'filters' => $request->query(),
        ]);
    }

    public function markRead(ContactQuery $query): RedirectResponse
    {
        $query->update(['is_read' => true]);

        return back();
    }

    public function destroy(ContactQuery $query): RedirectResponse
    {
        $query->delete();

        return back()->with('success', 'Message deleted.');
    }
}
