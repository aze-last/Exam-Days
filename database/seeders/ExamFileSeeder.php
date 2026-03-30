<?php

namespace Database\Seeders;

use App\Models\ExamFile;
use Illuminate\Database\Seeder;

class ExamFileSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $files = [
            [
                'file_name' => 'Midterm Coverage',
                'subject' => 'Mathematics',
                'exam_date' => '2026-04-10',
                'description' => 'Compiled topics and reviewer for the midterm mathematics exam.',
            ],
            [
                'file_name' => 'Laboratory Checklist',
                'subject' => 'Chemistry',
                'exam_date' => '2026-04-12',
                'description' => 'Required items and safety reminders before the practical exam.',
            ],
            [
                'file_name' => 'Essay Guide',
                'subject' => 'English',
                'exam_date' => '2026-04-15',
                'description' => 'Formatting rules and scoring rubric for the essay assessment.',
            ],
        ];

        foreach ($files as $file) {
            ExamFile::updateOrCreate(
                ['file_name' => $file['file_name']],
                $file
            );
        }
    }
}
