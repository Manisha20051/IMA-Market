<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Dispute;
use Illuminate\Http\Request;

class DisputeController extends Controller
{
    public function index(Request $request)
    {
        $disputes = Dispute::with(['user', 'order', 'stall'])
            ->when($request->status, fn ($q, $s) => $q->where('status', $s))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('admin.disputes.index', compact('disputes'));
    }

    public function update(Request $request, Dispute $dispute)
    {
        $data = $request->validate([
            'status'     => 'required|in:open,in_review,resolved,closed',
            'admin_note' => 'nullable|string|max:1000',
        ]);

        $dispute->update($data);

        return back()->with('success', 'Dispute updated.');
    }
}
