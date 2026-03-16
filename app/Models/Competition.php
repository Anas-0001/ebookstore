<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Competition extends Model
{
    protected $fillable = [
        'title',
        'type',
        'description',
        'rules',
        'prize',
        'topic',
        'start_date',
        'end_date',
        'time_limit_hours',
        'status',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date'   => 'date',
    ];

    public function entries()
    {
        return $this->hasMany(CompetitionEntry::class);
    }

    public function winners()
    {
        return $this->hasMany(CompetitionEntry::class)->where('status', 'Winner');
    }
}