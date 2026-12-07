<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Models\Loan;
use Illuminate\Http\Request;

/** Use case anggota: "Melakukan konfirmasi pembayaran". */
class PaymentController extends Controller
{
    public function index(Request $request)
    {
        $payments = $request->user()->payments()->with('loan')->latest()->paginate(10);

        return view('member.payments.index', compact('payments'));
    }

    public function create(Request $request, Loan $loan)
    {
        if ($redirect = $this->guard($request, $loan)) {
            return $redirect;
        }

        return view('member.payments.create', [
            'loan'          => $loan,
            'installmentNo' => $loan->nextInstallmentNo(),
        ]);
    }

    public function store(Request $request, Loan $loan)
    {
        if ($redirect = $this->guard($request, $loan)) {
            return $redirect;
        }

        $data = $request->validate([
            'payment_date' => ['required', 'date', 'before_or_equal:today'],
            'proof_image'  => ['required', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ], [
            'proof_image.required' => 'Bukti transfer wajib diunggah.',
            'proof_image.max'      => 'Ukuran bukti transfer maksimal 2 MB.',
        ]);

        $loan->payments()->create([
            'user_id'        => $request->user()->id,
            'installment_no' => $loan->nextInstallmentNo(),
            'amount'         => $loan->monthly_installment,   // nominal ditentukan sistem, bukan input user
            'payment_date'   => $data['payment_date'],
            'proof_image'    => $request->file('proof_image')->store('payments', 'public'),
            'status'         => 'pending',
        ]);

        return redirect()->route('member.loans.show', $loan)
            ->with('success', 'Konfirmasi pembayaran terkirim. Menunggu verifikasi admin.');
    }

    /** Validasi aturan bisnis sebelum anggota boleh membayar. */
    private function guard(Request $request, Loan $loan)
    {
        abort_if((int) $loan->user_id !== (int) $request->user()->id, 403);

        $back = redirect()->route('member.loans.show', $loan);

        if ($loan->status !== 'approved') {
            return $back->with('error', 'Pembayaran hanya bisa dilakukan untuk pinjaman yang sudah disetujui.');
        }
        if ($loan->hasPendingPayment()) {
            return $back->with('warning', 'Masih ada pembayaran yang menunggu verifikasi admin.');
        }
        if ($loan->nextInstallmentNo() === null) {
            return $back->with('info', 'Pinjaman ini sudah lunas.');
        }

        return null;
    }
}
