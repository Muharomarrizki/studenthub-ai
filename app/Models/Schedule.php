<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Schedule extends Model
{
    protected $fillable = [
        'user_id',
        'course_name',
        'lecturer',
        'day',
        'start_time',
        'end_time',
        'room'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}