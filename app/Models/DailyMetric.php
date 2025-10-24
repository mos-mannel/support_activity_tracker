<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DailyMetric extends Model
{
    protected $fillable = [
        'user_id', 'metric_name', 'current_value', 
        'log_value', 'comparison_notes', 'metric_date'
    ];

    protected $casts = [
        'metric_date' => 'date'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}