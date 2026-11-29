<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Nama kelas lama yang dinormalisasi ke nama kanonik Student::CLASSES.
     *
     * @var array<string, string>
     */
    private array $up = [
        'Kelas Dasar Tingkat I (A)' => 'Karawitan Dasar Tingkat I (A)',
        'Kelas Dasar Tingkat I (B)' => 'Karawitan Dasar Tingkat I (B)',
        'Kelas Dasar Tingkat II (A)' => 'Karawitan Dasar Tingkat II (A)',
        'Kelas Dasar Tingkat II (B)' => 'Karawitan Dasar Tingkat II (B)',
        'Kelas Dasar Tingkat II (C)' => 'Karawitan Dasar Tingkat II (C)',
        'Karawitan Madya Tingkat 1 (Madya 1)' => 'Karawitan Madya I',
        'Karawitan Madya Tingkat 2 (Madya 2)' => 'Karawitan Madya II',
        'Karawitan Madya Tingkat 1 (Madya I)' => 'Karawitan Madya I',
        'Karawitan Madya Tingkat 2 (Madya II)' => 'Karawitan Madya II',
        'Karawitan Madya Tingkat I (Madya 1)' => 'Karawitan Madya I',
        'Karawitan Madya Tingkat II (Madya 2)' => 'Karawitan Madya II',
        'Karawitan Madya Tingkat I (Madya I)' => 'Karawitan Madya I',
        'Karawitan Madya Tingkat II (Madya II)' => 'Karawitan Madya II',
    ];

    /**
     * Hanya penggantian nama kelas Dasar yang dibalik; normalisasi Madya
     * bersifat satu arah karena banyak varian lama bertabrakan ke satu nama.
     *
     * @var array<string, string>
     */
    private array $down = [
        'Karawitan Dasar Tingkat I (A)' => 'Kelas Dasar Tingkat I (A)',
        'Karawitan Dasar Tingkat I (B)' => 'Kelas Dasar Tingkat I (B)',
        'Karawitan Dasar Tingkat II (A)' => 'Kelas Dasar Tingkat II (A)',
        'Karawitan Dasar Tingkat II (B)' => 'Kelas Dasar Tingkat II (B)',
        'Karawitan Dasar Tingkat II (C)' => 'Kelas Dasar Tingkat II (C)',
    ];

    public function up(): void
    {
        $this->renameClasses($this->up);
    }

    public function down(): void
    {
        $this->renameClasses($this->down);
    }

    /**
     * @param  array<string, string>  $mapping
     */
    private function renameClasses(array $mapping): void
    {
        if (! Schema::hasTable('students') || ! Schema::hasColumn('students', 'class')) {
            return;
        }

        foreach ($mapping as $oldClass => $newClass) {
            DB::table('students')
                ->where('class', $oldClass)
                ->update(['class' => $newClass]);
        }
    }
};
