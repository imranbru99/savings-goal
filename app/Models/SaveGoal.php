<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SaveGoal extends Model
{
    protected $table = 'save_goals';

    protected $fillable = ['jar', 'target', 'saved', 'full_by', 'note'];

    protected $casts = ['target' => 'decimal:2', 'saved' => 'decimal:2', 'full_by' => 'date'];
}
