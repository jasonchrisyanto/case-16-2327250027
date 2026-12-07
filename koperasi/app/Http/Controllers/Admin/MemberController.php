<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

/** Use case admin: "Memverifikasi pendaftaran akun (menerima/menolak)". */
class MemberController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status', 'pending');

        $members = User::where('role', 'anggota')
            ->when($status !== 'all', fn ($q) => $q->where('status', $status))
            ->when($request->filled('q'), function ($q) use ($request) {
                $q->where(function ($q) use ($request) {
                    $q->where('name', 'like', '%'.$request->q.'%')
                      ->orWhere('email', 'like', '%'.$request->q.'%')
                      ->orWhere('nik', 'like', '%'.$request->q.'%');
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $counts = User::where('role', 'anggota')->selectRaw('status, count(*) as total')
            ->groupBy('status')->pluck('total', 'status');

        return view('admin.members.index', compact('members', 'status', 'counts'));
    }

    public function show(User $member)
    {
        abort_if($member->isAdmin(), 404);

        $member->load(['loans' => fn ($q) => $q->latest()]);

        return view('admin.members.show', compact('member'));
    }

    public function verify(Request $request, User $member)
    {
        abort_if($member->isAdmin(), 404);

        $data = $request->validate([
            'decision' => ['required', 'in:approved,rejected'],
            'note'     => ['required_if:decision,rejected', 'nullable', 'string', 'max:500'],
        ], [
            'note.required_if' => 'Alasan penolakan wajib diisi.',
        ]);

        $member->update([
            'status'         => $data['decision'],
            'rejection_note' => $data['decision'] === 'rejected' ? ($data['note'] ?? null) : null,
            'verified_at'    => now(),
        ]);

        $label = $data['decision'] === 'approved' ? 'diterima' : 'ditolak';

        return redirect()->route('admin.members.index')
            ->with('success', "Pendaftaran {$member->name} berhasil {$label}.");
    }
}
