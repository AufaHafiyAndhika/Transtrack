<?php

namespace Database\Seeders;

use App\Models\Project;
use App\Models\User;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class ProjectSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $teknisiIds = User::role('teknisi')->pluck('id')->toArray();
        $adminIds = User::role('admin')->pluck('id')->toArray();

        $projects = [
            [
                'customer_name' => 'PT Maju Jaya',
                'customer_phone' => '021-5551234',
                'wilayah' => 'Jakarta Selatan',
                'jenis_pekerjaan' => 'Instalasi GPS Tracker',
                'teknisi_id' => $teknisiIds[0] ?? 3,
                'admin_id' => $adminIds[0] ?? 1,
                'status' => 'Pending',
                'prioritas' => 'High',
                'tanggal_pengerjaan' => Carbon::now()->addDays(2),
                'deskripsi' => 'Instalasi GPS Tracker untuk 5 unit mobil operasional',
            ],
            [
                'customer_name' => 'CV Berkah Abadi',
                'customer_phone' => '021-5555678',
                'wilayah' => 'Jakarta Barat',
                'jenis_pekerjaan' => 'Maintenance GPS',
                'teknisi_id' => $teknisiIds[1] ?? 4,
                'admin_id' => $adminIds[0] ?? 1,
                'status' => 'On Progress',
                'prioritas' => 'Medium',
                'tanggal_pengerjaan' => Carbon::now(),
                'deskripsi' => 'Pemeliharaan dan pengecekan GPS tracker bulanan',
            ],
            [
                'customer_name' => 'Toko Sinar Mas',
                'customer_phone' => '021-5559012',
                'wilayah' => 'Tangerang',
                'jenis_pekerjaan' => 'Instalasi GPS Tracker',
                'teknisi_id' => $teknisiIds[0] ?? 3,
                'admin_id' => $adminIds[1] ?? 2,
                'status' => 'Selesai',
                'prioritas' => 'Low',
                'tanggal_pengerjaan' => Carbon::now()->subDays(5),
                'deskripsi' => 'Instalasi GPS Tracker untuk mobil box pengiriman',
            ],
            [
                'customer_name' => 'PT Logistik Indonesia',
                'customer_phone' => '021-5553456',
                'wilayah' => 'Bekasi',
                'jenis_pekerjaan' => 'Instalasi GPS Tracker',
                'teknisi_id' => $teknisiIds[2] ?? 5,
                'admin_id' => $adminIds[1] ?? 2,
                'status' => 'Pending',
                'prioritas' => 'High',
                'tanggal_pengerjaan' => Carbon::now()->addDays(1),
                'deskripsi' => 'Instalasi GPS untuk 10 unit truk pengiriman',
            ],
            [
                'customer_name' => 'Rental Mobil Sejahtera',
                'customer_phone' => '021-5557890',
                'wilayah' => 'Depok',
                'jenis_pekerjaan' => 'Repair GPS Tracker',
                'teknisi_id' => $teknisiIds[1] ?? 4,
                'admin_id' => $adminIds[0] ?? 1,
                'status' => 'On Progress',
                'prioritas' => 'Medium',
                'tanggal_pengerjaan' => Carbon::now(),
                'deskripsi' => 'Perbaikan GPS yang rusak pada 3 unit mobil rental',
            ],
            [
                'customer_name' => 'PT Express Delivery',
                'customer_phone' => '021-5551122',
                'wilayah' => 'Jakarta Utara',
                'jenis_pekerjaan' => 'Instalasi GPS Tracker',
                'teknisi_id' => $teknisiIds[0] ?? 3,
                'admin_id' => $adminIds[1] ?? 2,
                'status' => 'Selesai',
                'prioritas' => 'High',
                'tanggal_pengerjaan' => Carbon::now()->subDays(10),
                'deskripsi' => 'Instalasi GPS untuk armada delivery',
            ],
        ];

        foreach ($projects as $project) {
            Project::create($project);
        }
    }
}

