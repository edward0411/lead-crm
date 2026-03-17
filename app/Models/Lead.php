<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lead extends Model
{
    protected $fillable = [
        'name',
        'assigned_user_id'
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'assigned_user_id');
    }

    public function notes()
    {
        return $this->hasMany(LeadNote::class);
    }
}
