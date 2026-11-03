<?php

namespace Database\Seeders;

use App\Models\Building;
use App\Models\FacilityType;
use App\Models\Room;
use Illuminate\Database\Seeder;

class MasterDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Gedung
        $buildings = [
            ['code' => 'GD-A', 'name' => 'Gedung A', 'description' => 'Gedung Perkuliahan Utama'],
            ['code' => 'GD-B', 'name' => 'Gedung B', 'description' => 'Gedung Laboratorium dan Praktikum'],
            ['code' => 'GD-C', 'name' => 'Gedung C', 'description' => 'Gedung Administrasi dan Rektorat'],
        ];

        $buildingModels = [];
        foreach ($buildings as $b) {
            $buildingModels[$b['code']] = Building::updateOrCreate(
                ['code' => $b['code']],
                ['name' => $b['name'], 'description' => $b['description']]
            );
        }

        // 2. Ruangan
        $rooms = [
            ['building_code' => 'GD-A', 'code' => 'A101', 'name' => 'Ruang A101', 'floor' => 'Lantai 1', 'description' => 'Ruang Kelas Teori'],
            ['building_code' => 'GD-A', 'code' => 'A102', 'name' => 'Ruang A102', 'floor' => 'Lantai 1', 'description' => 'Ruang Kelas Teori'],
            ['building_code' => 'GD-B', 'code' => 'B101', 'name' => 'Ruang B101', 'floor' => 'Lantai 1', 'description' => 'Laboratorium Komputer Dasar'],
            ['building_code' => 'GD-B', 'code' => 'B102', 'name' => 'Ruang B102', 'floor' => 'Lantai 1', 'description' => 'Laboratorium Jaringan'],
            ['building_code' => 'GD-C', 'code' => 'C201', 'name' => 'Ruang C201', 'floor' => 'Lantai 2', 'description' => 'Ruang Rapat Utama'],
        ];

        foreach ($rooms as $r) {
            $building = $buildingModels[$r['building_code']] ?? null;
            if ($building) {
                Room::updateOrCreate(
                    [
                        'building_id' => $building->id,
                        'code'        => $r['code'],
                    ],
                    [
                        'name'        => $r['name'],
                        'floor'       => $r['floor'],
                        'description' => $r['description'],
                    ]
                );
            }
        }

        // 3. Jenis Fasilitas
        $facilities = [
            ['code' => 'FAC-PRJ', 'name' => 'Proyektor', 'description' => 'Proyektor LCD / Screen projector'],
            ['code' => 'FAC-AC',  'name' => 'AC', 'description' => 'Air Conditioner / Pendingin ruangan'],
            ['code' => 'FAC-KRS', 'name' => 'Kursi', 'description' => 'Kursi kuliah, kursi dosen, atau kursi tunggu'],
            ['code' => 'FAC-MJA', 'name' => 'Meja', 'description' => 'Meja kuliah, meja dosen, meja lab'],
            ['code' => 'FAC-TLT', 'name' => 'Toilet', 'description' => 'Fasilitas sanitasi dan toilet'],
            ['code' => 'FAC-LMP', 'name' => 'Lampu', 'description' => 'Penerangan ruangan dan koridor'],
            ['code' => 'FAC-PNT', 'name' => 'Pintu', 'description' => 'Pintu, kunci, handle, dan jendela'],
            ['code' => 'FAC-KMP', 'name' => 'Komputer', 'description' => 'PC Lab, monitor, periferal komputer'],
        ];

        foreach ($facilities as $f) {
            FacilityType::updateOrCreate(
                ['code' => $f['code']],
                ['name' => $f['name'], 'description' => $f['description']]
            );
        }
    }
}

