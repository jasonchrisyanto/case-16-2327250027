<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Loan;
use Illuminate\Http\Request;

/** Use case admin: "Memverifikasi pengajuan pinjaman (menerima/menolak)". */
class LoanController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status', 'pending');

        $loans = Loan::with('user')
            ->when($status !== 'all', fn ($q) => $q->where('status', $status))
            ->when($request->filled('q'), fn ($q) => $q->where('loan_code', 'like', '%'.$request->q.'%'))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $counts = Loan::selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status');

        return view('admin.loans.index', compact('loans', 'status', 'counts'));
    }

    public function show(Loan $loan)
    {
        $loan->load(['user', 'payments' => fn ($q) => $q->latest()]);

        return view('admin.loans.show', compact('loan'));
    }

    public function verify(Request $request, Loan $loan)
    {
        if ($loan->status !== 'pending') {
            return back()->with('error', 'Pengajuan ini sudah diverifikasi sebelumnya.');
        }

        $data = $request->validate([
            'decision' => ['required', 'in:approved,rejected'],
            'note'     => ['required_if:decision,rejected', 'nullable', 'string', 'max:500'],
        ], [
            'note.required_if' => 'Alasan penolakan wajib diisi.',
        ]);

        $loan->update([
            'status'      => $data['decision'],
            'admin_note'  => $data['note'] ?? null,
            'verified_at' => now(),
        ]);

        $label = $data['decision'] === 'approved' ? 'disetujui' : 'ditolak';

        return redirect()->route('admin.loans.index')
            ->with('success', "Pinjaman {$loan->loan_code} berhasil {$label}.");
    }
}
