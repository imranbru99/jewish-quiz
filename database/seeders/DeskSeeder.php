<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DeskSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\TorahCard::query()->updateOrCreate(
            ['question_text' => 'Question 1'],
            [
                'question_text' => 'Question 1',
                'answer_line' => 'Answer 1',
                'parasha_source' => 'Parasha source 1',
                'age_band' => 'child',
                'points' => 3,
                'checked' => true,
                'explanation' => 'Notes for explanation on record 1.'
            ]
        );
        \App\Models\TorahCard::query()->updateOrCreate(
            ['question_text' => 'Question 2'],
            [
                'question_text' => 'Question 2',
                'answer_line' => 'Answer 2',
                'parasha_source' => 'Parasha source 2',
                'age_band' => 'youth',
                'points' => 7,
                'checked' => false,
                'explanation' => 'Notes for explanation on record 2.'
            ]
        );
        \App\Models\TorahCard::query()->updateOrCreate(
            ['question_text' => 'Question 3'],
            [
                'question_text' => 'Question 3',
                'answer_line' => 'Answer 3',
                'parasha_source' => 'Parasha source 3',
                'age_band' => 'adult',
                'points' => 11,
                'checked' => true,
                'explanation' => 'Notes for explanation on record 3.'
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Amira Cole'],
            [
                'full_name' => 'Amira Cole',
                'role' => 'member',
                'place_name' => 'Torahquiz Shul',
                'reach' => 'desk1@jewish-quiz.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Judaism desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Jonas Abebe'],
            [
                'full_name' => 'Jonas Abebe',
                'role' => 'rabbi',
                'place_name' => 'Torahquiz Shul',
                'reach' => 'desk2@jewish-quiz.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Judaism desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Leah Rahman'],
            [
                'full_name' => 'Leah Rahman',
                'role' => 'gabbai',
                'place_name' => 'Torahquiz Shul',
                'reach' => 'desk3@jewish-quiz.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Judaism desk.',
            ]
        );
    }
}
