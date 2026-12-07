<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Loan extends Model
{
    /** Bunga flat per bulan (persen). */
    public const INTEREST_RATE = 1.0;

    protected $fillable = [
        'user_id', 'loan_code', 'amount', 'tenor', 'interest_rate',
        'total_payable', 'monthly_installment', 'purpose', 'jaminan',
        'status', 'admin_note', 'verified_at',
    ];

    protected function casts(): array
    {
        return ['verified_at' => 'datetime'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    /**
     * Algoritma perhitungan angsuran (bunga flat):
     *   total bunga = pokok x bunga% x tenor
     *   total bayar = pokok + total bunga
     *   angsuran    = total bayar / tenor (dibulatkan ke atas)
     */
    public static function calculate(int $amount, int $tenor, float $rate = self::INTEREST_RATE): array
    {
        $interest = (int) round($amount * ($rate / 100) * $tenor);
        $total    = $amount + $interest;

        return [
            'interest_rate'       => $rate,
            'total_payable'       => $total,
            'monthly_installment' => (int) ceil($total / $tenor),
        ];
    }

    /** Kode unik: PJM-YYYYMMDD-XXXX */
    public static function generateCode(): string
    {
        $prefix = 'PJM-' . now()->format('Ymd') . '-';
        $count  = static::where('loan_code', 'like', $prefix . '%')->count() + 1;

        return $prefix . str_pad((string) $count, 4, '0', STR_PAD_LEFT);
    }

    /** Jumlah angsuran yang sudah diterima admin. */
    public function paidInstallments(): int
    {
        return $this->payments()->where('status', 'approved')->count();
    }

    /** Nomor angsuran berikutnya, atau null bila sudah lunas. */
    public function nextInstallmentNo(): ?int
    {
        $next = $this->paidInstallments() + 1;

        return $next <= $this->tenor ? $next : null;
    }

    public function hasPendingPayment(): bool
    {
        return $this->payments()->where('status', 'pending')->exists();
    }

    public function remainingAmount(): int
    {
        $paid = (int) $this->payments()->where('status', 'approved')->sum('amount');

        return max(0, $this->total_payable - $paid);
    }
}
