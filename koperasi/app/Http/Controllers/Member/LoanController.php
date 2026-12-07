<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Models\Loan;
use Illuminate\Http\Request;

/**
 * Use case anggota:
 * - Mengajukan permohonan pinjaman
 * - Melihat status pengajuan pinjaman
 */
class LoanController extends Controller
{
    public const MIN_AMOUNT = 500_000;
    public const MAX_AMOUNT = 50_000_000;
    public const TENORS     = [3, 6, 12, 18, 24];

    public function index(Request $request)
    {
        $loans = $request->user()->loans()->latest()->paginate(10);

        return view('member.loans.index', compact('loans'));
    }

    public function create(Request $request)
    {
        if ($active = $request->user()->activeLoan()) {
            return redirect()->route('member.loans.show', $active)
                ->with('warning', 'Anda masih memiliki pinjaman yang menunggu verifikasi atau belum lunas.');
        }

        return view('member.loans.create', [
            'tenors' => self::TENORS,
            'rate'   => Loan::INTEREST_RATE,
            'min'    => self::MIN_AMOUNT,
            'max'    => self::MAX_AMOUNT,
        ]);
    }

    public function store(Request $request)
    {
        // Aturan bisnis: satu anggota hanya boleh punya satu pinjaman aktif
        if ($request->user()->activeLoan()) {
            return redirect()->route('member.loans.index')
                ->with('error', 'Pengajuan ditolak: Anda masih memiliki pinjaman aktif.');
        }

        $data = $request->validate([
            'amount'  => ['required', 'integer', 'min:'.self::MIN_AMOUNT, 'max:'.self::MAX_AMOUNT],
            'tenor'   => ['required', 'integer', 'in:'.implode(',', self::TENORS)],
            'purpose' => ['required', 'string', 'max:255'],
            'jaminan' => ['nullable', 'string', 'max:255'],
        ], [
            'amount.min' => 'Minimal pinjaman Rp '.number_format(self::MIN_AMOUNT, 0, ',', '.'),
            'amount.max' => 'Maksimal pinjaman Rp '.number_format(self::MAX_AMOUNT, 0, ',', '.'),
        ]);

        $loan = $request->user()->loans()->create(array_merge(
            $data,
            Loan::calculate((int) $data['amount'], (int) $data['tenor']),
            ['loan_code' => Loan::generateCode(), 'status' => 'pending']
        ));

        return redirect()->route('member.loans.show', $loan)
            ->with('success', 'Pengajuan pinjaman '.$loan->loan_code.' berhasil dikirim dan menunggu verifikasi admin.');
    }

    public function show(Request $request, Loan $loan)
    {
        // Otorisasi: anggota hanya boleh melihat pinjamannya sendiri
        abort_if((int) $loan->user_id !== (int) $request->user()->id, 403);

        $loan->load(['payments' => fn ($q) => $q->latest()]);

        return view('member.loans.show', compact('loan'));
    }
}
