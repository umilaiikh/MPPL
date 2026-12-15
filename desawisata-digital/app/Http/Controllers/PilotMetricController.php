<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Homestay;
use App\Models\Payment;
use App\Models\PilotMetric;
use App\Models\QualityInspection;
use App\Models\Reservation;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PilotMetricController extends Controller
{
    public function index()
    {
        abort_unless(auth()->user()->role === 'admin', 403);

        return view('metrics.index', [
            'items' => PilotMetric::with('recorder')
                ->latest('period_end')
                ->paginate(12),
        ]);
    }

    public function store(Request $request)
    {
        $user = $request->user();
        abort_unless($user && $user->role === 'admin', 403);

        $data = $request->validate([
            'period_start' => ['required', 'date'],
            'period_end' => ['required', 'date', 'after_or_equal:period_start'],
            'm1_sample_count' => ['nullable', 'integer', 'min:0', 'required_with:m1_mismatch_count'],
            'm1_mismatch_count' => ['nullable', 'integer', 'min:0', 'required_with:m1_sample_count'],
            'actual_operational_cost' => ['nullable', 'numeric', 'min:0', 'required_with:baseline_cost_per_transaction'],
            'baseline_cost_per_transaction' => ['nullable', 'numeric', 'gt:0', 'required_with:actual_operational_cost'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $sampleCount = array_key_exists('m1_sample_count', $data) && $data['m1_sample_count'] !== null
            ? (int) $data['m1_sample_count']
            : null;
        $mismatchCount = array_key_exists('m1_mismatch_count', $data) && $data['m1_mismatch_count'] !== null
            ? (int) $data['m1_mismatch_count']
            : null;

        if ($sampleCount !== null && $mismatchCount !== null && $mismatchCount > $sampleCount) {
            throw ValidationException::withMessages([
                'm1_mismatch_count' => 'Jumlah catatan yang memiliki selisih tidak boleh melebihi jumlah sampel yang diperiksa.',
            ]);
        }

        $periodStart = Carbon::parse($data['period_start'])->startOfDay();
        $periodEnd = Carbon::parse($data['period_end'])->endOfDay();
        $m1Percent = ($sampleCount !== null && $sampleCount > 0 && $mismatchCount !== null)
            ? round(($mismatchCount / $sampleCount) * 100, 2)
            : null;

        // M2: median hari dari check-out sampai pelunasan diverifikasi.
        // Reservasi dihitung jika total pembayaran berstatus paid sudah mencapai nilai tarif.
        $m2 = $this->calculateMedianPaymentDays($periodStart, $periodEnd);

        // M3: inspeksi berstatus needs_improvement dibanding seluruh inspeksi periode.
        $inspectionQuery = QualityInspection::query()
            ->whereBetween('inspection_date', [
                $periodStart->toDateString(),
                $periodEnd->toDateString(),
            ]);

        $inspectionCount = (clone $inspectionQuery)->count();
        $nonCompliantCount = (clone $inspectionQuery)
            ->where('status', 'needs_improvement')
            ->count();

        $m3Percent = $inspectionCount > 0
            ? round(($nonCompliantCount / $inspectionCount) * 100, 2)
            : null;

        // M4: proxy penggunaan mandiri, yaitu owner aktif dengan homestay aktif
        // yang memiliki minimal satu aktivitas atas namanya di audit log periode ini.
        $eligibleOwnerIds = User::query()
            ->where('role', 'owner')
            ->where('is_active', true)
            ->whereIn('id', Homestay::query()
                ->where('status', 'active')
                ->select('owner_id'))
            ->pluck('id');

        $totalOwners = $eligibleOwnerIds->count();
        $activeOwners = $totalOwners > 0
            ? AuditLog::query()
                ->whereBetween('created_at', [$periodStart, $periodEnd])
                ->whereIn('user_id', $eligibleOwnerIds)
                ->whereNotNull('user_id')
                ->distinct()
                ->count('user_id')
            : 0;

        $m4Percent = $totalOwners > 0
            ? round(($activeOwners / $totalOwners) * 100, 2)
            : null;

        // M5: biaya operasional aktual / jumlah reservasi / baseline biaya per transaksi.
        // Reservasi yang dibatalkan tidak dihitung sebagai transaksi.
        $transactionCount = Reservation::query()
            ->whereBetween('created_at', [$periodStart, $periodEnd])
            ->whereIn('status', ['active', 'completed'])
            ->count();

        $actualCost = isset($data['actual_operational_cost'])
            ? (float) $data['actual_operational_cost']
            : null;
        $baselineCost = isset($data['baseline_cost_per_transaction'])
            ? (float) $data['baseline_cost_per_transaction']
            : null;

        $m5Percent = ($actualCost !== null && $baselineCost !== null && $transactionCount > 0)
            ? round((($actualCost / $transactionCount) / $baselineCost) * 100, 2)
            : null;

        $metricData = [
            'period_start' => $periodStart->toDateString(),
            'period_end' => $periodEnd->toDateString(),

            'm1_sample_count' => $sampleCount,
            'm1_mismatch_count' => $mismatchCount,
            'record_discrepancy_percent' => $m1Percent,

            'median_payment_days' => $m2['median'],
            'm2_payment_count' => $m2['count'],

            'non_compliance_percent' => $m3Percent,
            'm3_inspection_count' => $inspectionCount,

            'independent_usage_percent' => $m4Percent,
            'm4_active_owner_count' => $activeOwners,
            'm4_total_owner_count' => $totalOwners,

            'actual_operational_cost' => $actualCost,
            'baseline_cost_per_transaction' => $baselineCost,
            'm5_transaction_count' => $transactionCount,
            'cost_per_transaction_percent' => $m5Percent,

            'notes' => $data['notes'] ?? null,
            'recorded_by' => $user->id,
        ];

        DB::transaction(function () use ($metricData, $user) {
            $metric = PilotMetric::create($metricData);

            AuditLog::create([
                'user_id' => $user->id,
                'actor_name' => $user->name,
                'action' => 'create',
                'entity' => 'pilot_metric',
                'entity_id' => (string) $metric->id,
                'description' => 'Menghitung dan menyimpan MOV pilot periode '
                    . $metric->period_start->format('d-m-Y') . ' sampai '
                    . $metric->period_end->format('d-m-Y'),
                'created_at' => now(),
            ]);
        });

        return redirect()
            ->route('metrics.index')
            ->with('success', 'Hasil MOV berhasil dihitung dan disimpan. Indikator tanpa data sumber ditampilkan sebagai belum tersedia.');
    }

    /**
     * Menghasilkan satu observasi per reservasi yang sudah lunas.
     * Tanggal pelunasan menggunakan paid_at, yaitu waktu verifikasi pembayaran
     * yang dicatat oleh PaymentController pada aplikasi ini.
     */
    private function calculateMedianPaymentDays(Carbon $periodStart, Carbon $periodEnd): array
    {
        $payments = Payment::query()
            ->where('status', 'paid')
            ->whereNotNull('paid_at')
            ->with(['reservation:id,check_out,rate'])
            ->get(['id', 'reservation_id', 'amount', 'paid_at']);

        $dayValues = [];

        foreach ($payments->groupBy('reservation_id') as $reservationPayments) {
            $reservation = $reservationPayments->first()->reservation;

            if (!$reservation || !$reservation->check_out || $reservation->rate === null) {
                continue;
            }

            $totalPaid = (float) $reservationPayments->sum('amount');
            if ($totalPaid + 0.01 < (float) $reservation->rate) {
                continue;
            }

            $lastPayment = $reservationPayments->sortBy('paid_at')->last();
            if (!$lastPayment || !$lastPayment->paid_at) {
                continue;
            }

            $completedAt = $lastPayment->paid_at->copy()->startOfDay();
            if ($completedAt->lt($periodStart) || $completedAt->gt($periodEnd)) {
                continue;
            }

            $checkOut = $reservation->check_out->copy()->startOfDay();
            $elapsedDays = $checkOut->diffInDays($completedAt, false);

            // Pembayaran sebelum check-out dianggap 0 hari keterlambatan.
            $dayValues[] = max(0, (float) $elapsedDays);
        }

        return [
            'median' => $this->median($dayValues),
            'count' => count($dayValues),
        ];
    }

    private function median(array $values): ?float
    {
        if (count($values) === 0) {
            return null;
        }

        sort($values, SORT_NUMERIC);
        $count = count($values);
        $middle = intdiv($count, 2);

        if ($count % 2 === 1) {
            return round((float) $values[$middle], 2);
        }

        return round(((float) $values[$middle - 1] + (float) $values[$middle]) / 2, 2);
    }
}
