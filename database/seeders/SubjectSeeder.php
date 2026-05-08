<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Subject;

class SubjectSeeder extends Seeder
{
    public function run(): void
    {
        Subject::create([
            'subject_code'  => 'RPL',
            'subject_name'  => 'Rekayasa Perangkat Lunak',
    ]);
    }
}
