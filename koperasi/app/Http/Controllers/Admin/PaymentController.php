<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/** Use case admin: "Memverifikasi pembayaran (menerima/menolak)". */
class PaymentController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status', 'pending');

        $payments = Payment::with(['loan', 'user'])
            ->when($status !== 'all', fn ($q) => $q->where('status', $status))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $counts = Payment::selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status');

        return view('admin.payments.index', compact('payments', 'status', 'counts'));
    }

    public function verify(Request $request, Payment $payment)
    {
        if ($payment->status !== 'pending') {
            return back()->with('error', 'Pembayaran ini sudah diverifikasi sebelumnya.');
        }

        $data = $request->validate([
            'decision' => ['required', 'in:approved,rejected'],
            'note'     => ['required_if:decision,rejected', 'nullable', 'string', 'max:500'],
        ], [
            'note.required_if' => 'Alasan penolakan wajib diisi.',
        ]);

        // Transaksi: update pembayaran + status pinjaman harus berhasil bersamaan
        DB::transaction(function () use ($payment, $data) {
            $payment->update([
                'status'      => $data['decision'],
                'admin_note'  => $data['note'] ?? null,
                'verified_at' => now(),
            ]);

            $loan = $payment->loan;

            if ($data['decision'] === 'approved' && $loan->paidInstallments() >= $loan->tenor) {
                $loan->update(['status' => 'paid_off']);
            }
        });

        $message = $data['decision'] === 'approved'
            ? "Pembayaran angsuran ke-{$payment->installment_no} ({$payment->loan->loan_code}) diterima."
            : "Pembayaran angsuran ke-{$payment->installment_no} ({$payment->loan->loan_code}) ditolak.";

        if ($payment->loan->fresh()->status === 'paid_off') {
            $message .= ' Pinjaman telah LUNAS.';
        }

        return back()->with('success', $message);
    }
}
