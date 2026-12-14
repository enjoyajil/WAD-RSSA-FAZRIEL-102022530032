<?php

namespace Database\Seeders;

use App\Models\Partner;
use Illuminate\Database\Seeder;

class PartnerSeeder extends Seeder
{
    public function run()
    {
        Partner::create([
            'nama_lembaga' => 'Yayasan Peduli Anak',
            'alamat'       => 'Jl. Merdeka No. 10, Bandung',
            'deskripsi'    => 'Yayasan yang fokus pada pendidikan dan kesehatan anak.',
            'nama_pic'     => 'Budi Santoso',
            'telepon_pic'  => '081234567890',
        ]);

        Partner::create([
            'nama_lembaga' => 'Komunitas Hijau Nusantara',
            'alamat'       => 'Jl. Pahlawan No. 5, Jakarta',
            'deskripsi'    => 'Komunitas peduli lingkungan dan penghijauan.',
            'nama_pic'     => 'Siti Aminah',
            'telepon_pic'  => '082345678901',
        ]);
    }
}
