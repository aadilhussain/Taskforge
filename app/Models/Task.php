<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    //
    protected $fillable = [
        'title',
        'description',
        'status',
        'user_id'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function Tasks()
    {
        return $this->belongsTo(User::class);
    }
    public function getStatusLabelAttribute()
    {
        return match ($this->status) {

            'pending' => '🟡  Pending',

            'in_progress' => '🔵  In Progress',

            'completed' => '🟢  Completed',

            default => 'Unknown',

        };
    }
    public function setTitleAttribute($value)
    {
        $this->attributes['title'] = ucfirst($value);
    }
}
