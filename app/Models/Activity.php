<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Activity extends Model
{
    protected $fillable = ['title', 'description', 'status', 'activity_date'];

    protected $casts = [
        'activity_date' => 'date'
    ];

    public function updates()
    {
        return $this->hasMany(ActivityUpdate::class);
    }

    public function latestUpdate()
{
    return $this->hasOne(ActivityUpdate::class)->latest('updated_at');
}
}