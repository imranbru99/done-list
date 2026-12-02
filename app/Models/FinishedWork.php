<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FinishedWork extends Model
{
    protected $table = 'finished_works';

    protected $fillable = ['title', 'finished_on', 'effort', 'proud', 'lesson'];

    protected $casts = ['finished_on' => 'date', 'proud' => 'boolean'];
}
