<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HourlyReading extends Model
{
    public $timestamps = false;
    protected $fillable = [
        'metric_id',
        'hour_start',
        'avg_value',
        'min_value',
        'max_value',
        'std_dev',
        'samples',
    ];

    protected $casts = [
        'hour_start' => 'datetime',
        'avg_value' => 'float',
        'min_value' => 'float',
        'max_value' => 'float',
        'std_dev' => 'float',
        'samples' => 'integer',
    ];

    public function metric()
    {
        return $this->belongsTo(Metric::class);
    }
}