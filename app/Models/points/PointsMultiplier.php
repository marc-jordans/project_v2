<?php

namespace App\Models\points;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PointsMultiplier extends Model
{
    use HasFactory;

    protected $table = 'points_multiplier';

    protected $primaryKey = 'id';
}
