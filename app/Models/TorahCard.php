<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TorahCard extends Model
{
    protected $table = 'torah_cards';

    protected $fillable = ['question_text', 'answer_line', 'parasha_source', 'age_band', 'points', 'checked', 'explanation'];

    protected $casts = ['checked' => 'boolean'];
}
