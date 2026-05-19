<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\product;

class products extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        product::create(['alat' => 'komputer', 'spesifikasi' => 'Prosesor : Dual Core 2,4 GHz (2,93GHz untuk yang memilih platform mobile) RAM : 2 GB (4GB untuk yang memilih platform mobile)Keyboard Mouse Monitor']);
    }
}