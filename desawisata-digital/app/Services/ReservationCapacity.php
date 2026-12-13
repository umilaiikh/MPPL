<?php
namespace App\Services;

use App\Models\Homestay;
use App\Models\Reservation;
use Carbon\CarbonImmutable;
use Illuminate\Validation\ValidationException;

class ReservationCapacity
{
    public static function assertAvailable(Homestay $homestay, array $data): void
    {
        if ((int) $data['room_no'] > (int) $homestay->rooms) {
            throw ValidationException::withMessages(['room_no' => 'Nomor kamar melebihi jumlah kamar homestay.']);
        }
        if ((int) $data['guests'] > (int) $homestay->max_guests) {
            throw ValidationException::withMessages(['guests' => 'Jumlah tamu melebihi kapasitas maksimal homestay.']);
        }

        $overlap = Reservation::where('homestay_id', $homestay->id)
            ->where('status', 'active')
            ->where('check_in', '<', $data['check_out'])
            ->where('check_out', '>', $data['check_in']);

        if ((clone $overlap)->where('room_no', $data['room_no'])->exists()) {
            throw ValidationException::withMessages(['room_no' => 'Kamar sudah dipesan pada tanggal tersebut.']);
        }

        $day = CarbonImmutable::parse($data['check_in'])->startOfDay();
        $lastDay = CarbonImmutable::parse($data['check_out'])->startOfDay();
        while ($day->lt($lastDay)) {
            $occupiedGuests = Reservation::where('homestay_id', $homestay->id)
                ->where('status', 'active')
                ->whereDate('check_in', '<=', $day->toDateString())
                ->whereDate('check_out', '>', $day->toDateString())
                ->sum('guests');
            if ($occupiedGuests + (int) $data['guests'] > (int) $homestay->max_guests) {
                throw ValidationException::withMessages([
                    'guests' => 'Kapasitas homestay terlampaui pada tanggal ' . $day->format('d-m-Y') . '.',
                ]);
            }
            $day = $day->addDay();
        }
    }
}
