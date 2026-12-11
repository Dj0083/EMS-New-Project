<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CompetitionJudge extends Model
{
    protected $fillable = [
        'competition_type',
        'competition_year',
        'new_event_id',
        'judge_name',
    ];
}
