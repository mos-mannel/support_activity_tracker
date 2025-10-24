<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ActivityUpdate extends Model
{
    protected $fillable = ['activity_id', 'user_id', 'status', 'remarks'];

    //public $timestamps = false;

    protected $casts = [
        'updated_at' => 'datetime'
    ];

    public function activity()
    {
        return $this->belongsTo(Activity::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($model) {
            $model->updated_at = $model->freshTimestamp();
        });
    }
}