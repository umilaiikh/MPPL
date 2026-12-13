<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class Payment extends Model
{
    protected $fillable = [
        'reservation_id',
        'amount',
        'method',
        'status',
        'paid_at',
        'reference',
        'due_date',
    ];

    protected function casts(): array
    {
        return [
            'paid_at' => 'datetime',
            'due_date' => 'date',
        ];
    }

    public function reservation()
    {
        return $this->belongsTo(Reservation::class);
    }

    public function reminders()
    {
        return $this->hasMany(PaymentReminder::class);
    }

    /**
     * Label umur tagihan berdasarkan tanggal kalender, bukan jam saat ini.
     */
    public function getAgingLabelAttribute(): string
    {
        if ($this->status === 'paid') {
            return 'Lunas';
        }

        if ($this->status === 'rejected') {
            return 'Ditolak';
        }

        if (!$this->due_date) {
            return 'Belum ditentukan';
        }

        $today = Carbon::today();
        $dueDate = $this->due_date->copy()->startOfDay();

        if ($dueDate->lt($today)) {
            $daysLate = (int) $dueDate->diffInDays($today);

            return $daysLate . ' hari terlambat';
        }

        if ($dueDate->equalTo($today)) {
            return 'Jatuh tempo hari ini';
        }

        $daysRemaining = (int) $today->diffInDays($dueDate);

        return 'Jatuh tempo dalam ' . $daysRemaining . ' hari';
    }
}
