<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Concerns\TenantAwareConnection;

class DailyFeeAdvancePayment extends Model
{
    use HasFactory, TenantAwareConnection;

    protected $table    = 'daily_fee_advance_payments';
    protected $fillable = [
        'student_id',
        'payment_date',
        'days_paid',
        'amount_per_day',
        'total_amount',
        'payment_method',
        'receipt_number',
        'notes',
        'recorded_by',
    ];

    protected $casts = [
        'payment_date'  => 'date',
        'days_paid'     => 'integer',
        'amount_per_day'=> 'decimal:2',
        'total_amount'  => 'decimal:2',
    ];

    public static array $methods = [
        'cash'          => 'Cash',
        'momo'          => 'Mobile Money',
        'bank_transfer' => 'Bank Transfer',
        'cheque'        => 'Cheque',
    ];

    public function student()  { return $this->belongsTo(Student::class); }
    public function recorder() { return $this->belongsTo(User::class, 'recorded_by'); }

    // ── How many days of advance credit remain unused ───────────────────────
    // "Used" = a DailyFeeRecord exists for this student on dates AFTER payment_date,
    // up to days_paid count. We track this at a student level, not per-record.
    // The controller uses a simpler aggregate: total advance days - days with records since first advance.

    /**
     * Total advance days still available (unused) for a given student.
     * Used by the controller and index view.
     */
    public static function remainingDays(int $studentId): int
    {
        $totalBought = self::where('student_id', $studentId)->sum('days_paid');
        if ($totalBought <= 0) return 0;

        // Count distinct dates covered by daily_fee_records that were created
        // on or after the first advance payment for this student.
        $firstAdvance = self::where('student_id', $studentId)
            ->orderBy('payment_date')
            ->value('payment_date');

        if (!$firstAdvance) return 0;

        $usedDays = \App\Models\DailyFeeRecord::where('student_id', $studentId)
            ->where('date', '>=', $firstAdvance)
            ->count();

        return max(0, (int)$totalBought - $usedDays);
    }

    /**
     * Total advance amount still available (remaining days × current rate).
     */
    public static function remainingAmount(int $studentId, float $dailyRate): float
    {
        return self::remainingDays($studentId) * $dailyRate;
    }
}
