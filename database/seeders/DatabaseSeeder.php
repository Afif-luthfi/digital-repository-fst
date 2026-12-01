<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('categories')->insertOrIgnore([
            ['slug' => 'jurnal', 'name_id' => 'Jurnal', 'name_en' => 'Journal'],
            ['slug' => 'skripsi', 'name_id' => 'Skripsi', 'name_en' => 'Thesis'],
            ['slug' => 'penelitian', 'name_id' => 'Penelitian', 'name_en' => 'Research'],
            ['slug' => 'artikel', 'name_id' => 'Artikel', 'name_en' => 'Article'],
            ['slug' => 'laporan', 'name_id' => 'Laporan', 'name_en' => 'Report'],
        ]);

        $programs = [
            ['TEKIN', 'Teknik Informatika', 'Informatics'],
            ['SI', 'Sistem Informasi', 'Information Systems'],
            ['MAT', 'Matematika', 'Mathematics'],
            ['FIS', 'Fisika', 'Physics'],
            ['KIM', 'Kimia', 'Chemistry'],
            ['BIO', 'Biologi', 'Biology'],
            ['LING', 'Teknik Lingkungan', 'Environmental Engineering'],
            ['STAT', 'Statistika', 'Statistics'],
        ];

        foreach ($programs as [$code, $nameId, $nameEn]) {
            DB::table('study_programs')->updateOrInsert(['code' => $code], ['name_id' => $nameId, 'name_en' => $nameEn]);
        }

        DB::table('users')->updateOrInsert(['email' => 'admin@fst.ac.id'], [
            'name' => 'Administrator FST',
            'password' => bcrypt('password'),
            'role' => 'admin',
            'is_active' => true,
            'preferred_lang' => 'id',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
