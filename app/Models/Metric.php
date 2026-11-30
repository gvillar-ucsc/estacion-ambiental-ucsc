<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Metric extends Model
{
    public $timestamps = false;
    protected $fillable = ['name'];

    public function readings()
    {
        return $this->hasMany(Reading::class);
    }

    public function hourlyReadings()
    {
        return $this->hasMany(HourlyReading::class);
    }
}