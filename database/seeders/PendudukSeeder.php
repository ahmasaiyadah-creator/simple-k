<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Penduduk; 

class PendudukSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Penduduk::create([
            'nik'    => '1234567891234567', 
            'nama'   => 'ABCD KUR KUR',     
            'jk'     => 'L',                
            'alamat' => 'JL.mpruy 123'      
        ]);
        
        Penduduk::create([
            'nik'    => '1234567891234566',
            'nama'   => 'ABCD KUR ',
            'jk'     => 'L',
            'alamat' => 'JL.mpruy 12'
        ]);
        
        Penduduk::create([
            'nik'    => '1234567891234568',
            'nama'   => 'ABCD KUR KIR',
            'jk'     => 'L',
            'alamat' => 'JL.mpruy 1'
        ]);
    }
}