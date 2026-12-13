<?php

namespace App\Console\Commands;

use App\Models\Payment;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

class SendPaymentReminders extends Command
{
    protected $signature = 'payments:send-reminders';

    protected $description = 'Kirim pengingat pembayaran yang mendekati jatuh tempo atau terlambat.';

    public function handle(): int
    {
        $payments = Payment::with('reservation.homestay.owner')
            ->where('status', 'pending')
            ->whereNotNull('due_date')
            ->whereDate('due_date', '<=', now()->addDays(3)->toDateString())
            ->get();

        foreach ($payments as $payment) {
            $today = now()->toDateString();

            $reminderExists = DB::table('payment_reminders')
                ->where('payment_id', $payment->id)
                ->whereDate('reminder_date', $today)
                ->exists();

            if ($reminderExists) {
                continue;
            }

            $owner = $payment->reservation?->homestay?->owner;
            $dueDate = $payment->due_date->copy()->startOfDay();
            $todayDate = now()->startOfDay();

            $lateDays = $dueDate->lt($todayDate)
                ? (int) $dueDate->diffInDays($todayDate)
                : 0;

            $reservationCode = $payment->reservation?->code ?? 'tanpa kode';

            $message = $lateDays > 0
                ? "Tagihan reservasi {$reservationCode} terlambat {$lateDays} hari. Mohon lakukan tindak lanjut."
                : "Tagihan reservasi {$reservationCode} jatuh tempo pada {$payment->due_date->format('d-m-Y')}.";

            $status = 'queued';

            if ($owner?->email) {
                try {
                    Mail::raw($message, function ($mail) use ($owner) {
                        $mail->to($owner->email)
                            ->subject('Pengingat Pembayaran DesaWisata');
                    });

                    $status = 'sent';
                } catch (\Throwable $exception) {
                    $status = 'failed';
                    $this->error(
                        'Gagal mengirim ke ' . $owner->email . ': ' . $exception->getMessage()
                    );
                }
            }

            DB::table('payment_reminders')->insert([
                'payment_id' => $payment->id,
                'reminder_date' => $today,
                'channel' => $owner?->email ? 'email' : 'in_app',
                'status' => $status,
                'message' => $message,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            $this->line($message . ' [' . $status . ']');
        }

        return self::SUCCESS;
    }
}
