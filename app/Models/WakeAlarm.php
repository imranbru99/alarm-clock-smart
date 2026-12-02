<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WakeAlarm extends Model
{
    protected $table = 'wake_alarms';

    protected $fillable = ['label', 'time_hm', 'days', 'armed'];

    protected $casts = ['armed' => 'boolean'];
}
