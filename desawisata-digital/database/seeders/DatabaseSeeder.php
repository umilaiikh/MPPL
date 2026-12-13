<?php

namespace Database\Seeders;

use App\Models\Homestay;
use App\Models\Payment;
use App\Models\QualityInspection;
use App\Models\Reservation;
use App\Models\Tariff;
use App\Models\TariffHistory;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /** Data simulasi ringkas untuk demo: 3 lokasi, 9 homestay, 12 reservasi. */
    public function run(): void
    {
        $password = Hash::make('DesaWisata123!');
        $account = function (string $username, string $name, string $role, ?string $district = null) use ($password) {
            return User::updateOrCreate(
                ['username' => $username],
                ['name' => $name, 'email' => $username.'@desawisata.test', 'password' => $password,
                 'role' => $role, 'district' => $district, 'is_active' => true]
            );
        };

        $admin = $account('admin', 'Administrator DesaWisata', 'admin');
        $finance = $account('finance', 'Staf Keuangan', 'finance');

        $locations = [
            'Pakem' => ['Omah Lereng Merapi', 'Griya Kaliurang', 'Pondok Turi Asri'],
            'Ubud' => ['Umah Padi Ubud', 'Bale Seni Campuhan', 'Pondok Tegallalang'],
            'Sembalun' => ['Rinjani View Homestay', 'Bale Lumbung Sembalun', 'Lembah Rinjani Stay'],
        ];

        $assistants = $agents = $inspectors = $owners = [];
        foreach ($locations as $district => $names) {
            $slug = strtolower($district);
            $assistants[$district] = $account('asisten.'.$slug, 'Pendamping '.$district, 'assistant', $district);
            $agents[$district] = $account('agen.'.$slug, 'Agen Wisata '.$district, 'agent', $district);
            $inspectors[$district] = $account('mutu.'.$slug, 'Petugas Mutu '.$district, 'quality', $district);
            foreach ($names as $i => $name) {
                $owners[$district][$i] = $account('owner.'.$slug.'.'.($i + 1), 'Pengelola '.$name, 'owner', $district);
            }
        }

        $tariff = Tariff::updateOrCreate(['name' => 'Tarif Kamar Standard'], [
            'amount' => 350000, 'min_amount' => 250000, 'max_amount' => 450000,
            'basis' => 'per kamar per malam', 'is_active' => true,
        ]);
        TariffHistory::firstOrCreate(
            ['tariff_id' => $tariff->id, 'change_note' => 'Tarif awal data demo'],
            ['name' => $tariff->name, 'amount' => $tariff->amount, 'min_amount' => $tariff->min_amount,
             'max_amount' => $tariff->max_amount, 'basis' => $tariff->basis, 'changed_by' => $admin->id]
        );

        $homestays = [];
        foreach ($locations as $district => $names) {
            foreach ($names as $i => $name) {
                $homestays[$district][$i] = Homestay::updateOrCreate(['name' => $name], [
                    'owner_id' => $owners[$district][$i]->id, 'district' => $district,
                    'address' => match ($district) {
                        'Pakem' => 'Kawasan wisata Pakem, Sleman, DI Yogyakarta',
                        'Ubud' => 'Kawasan wisata Ubud, Gianyar, Bali',
                        default => 'Desa Sembalun, Lombok Timur, Nusa Tenggara Barat',
                    },
                    'type' => $i === 1 ? 'Deluxe' : 'Standard', 'rooms' => 3 + $i,
                    'max_guests' => 8 + ($i * 2),
                    'description' => 'Homestay masyarakat untuk simulasi pendataan, reservasi, dan pemantauan kapasitas.',
                    'status' => 'active', 'qr_token' => 'DEMO-'.strtoupper($district).'-'.($i + 1),
                ]);
            }
        }

        $guests = ['Andi Pratama', 'Siti Rahmawati', 'Budi Santoso', 'Dewi Anggraini', 'Rizky Maulana', 'Maya Lestari', 'Fajar Nugroho', 'Nadia Putri', 'Dimas Saputra', 'Ayu Maharani', 'Rina Puspita', 'Yoga Firmansyah'];
        $sequence = 0;
        foreach ($locations as $district => $names) {
            foreach ($names as $i => $name) {
                $sequence++;
                $status = match ($sequence % 4) { 0 => 'completed', 3 => 'cancelled', default => 'active' };
                $checkIn = $status === 'completed' ? now()->subDays(10 + $sequence) : ($status === 'cancelled' ? now()->subDays(2) : now()->addDays($sequence));
                $reservation = Reservation::updateOrCreate(['code' => 'DEMO-'.str_pad((string) $sequence, 3, '0', STR_PAD_LEFT)], [
                    'homestay_id' => $homestays[$district][$i]->id, 'tariff_id' => $tariff->id,
                    'created_by' => $admin->id, 'agent_id' => $agents[$district]->id,
                    'guest_name' => $guests[$sequence - 1], 'guest_phone' => '0812345678'.str_pad((string) $sequence, 2, '0', STR_PAD_LEFT),
                    'check_in' => $checkIn->toDateString(), 'check_out' => (clone $checkIn)->addDays(2)->toDateString(),
                    'guests' => 2 + ($sequence % 3), 'estimated_visitors' => 2 + ($sequence % 3),
                    'actual_visitors' => $status === 'completed' ? 2 + ($sequence % 3) : null,
                    'qr_token' => 'QR-DEMO-'.str_pad((string) $sequence, 3, '0', STR_PAD_LEFT),
                    'room_no' => 1, 'rate' => 350000, 'status' => $status,
                    'notes' => 'Data simulasi untuk demonstrasi aplikasi.',
                ]);

                Payment::updateOrCreate(['reservation_id' => $reservation->id], [
                    'amount' => 700000, 'method' => $sequence % 2 ? 'transfer' : 'cash',
                    'status' => $status === 'completed' ? 'paid' : ($status === 'cancelled' ? 'cancelled' : ($sequence % 2 ? 'pending' : 'overdue')),
                    'paid_at' => $status === 'completed' ? $checkIn->copy()->subDays(1) : null,
                    'reference' => 'PAY-DEMO-'.str_pad((string) $sequence, 3, '0', STR_PAD_LEFT),
                    'due_date' => $checkIn->copy()->subDays(1)->toDateString(),
                ]);
            }
        }

        foreach ($locations as $district => $names) {
            foreach (array_slice($homestays[$district], 0, 2) as $i => $homestay) {
                QualityInspection::updateOrCreate(
                    ['homestay_id' => $homestay->id, 'inspection_date' => now()->subDays(7 + $i)->toDateString()],
                    ['inspector_id' => $inspectors[$district]->id, 'score' => $i ? 78 : 92,
                     'status' => $i ? 'needs_improvement' : 'passed', 'notes' => 'Pemeriksaan mutu simulasi untuk demo.']
                );
            }
        }
    }
}
