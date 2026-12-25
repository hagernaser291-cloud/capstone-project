<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Supervisor extends Model
{
    protected $fillable = [
        'user_id',
        'department_id',
        'specialization',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function department()
    {
        return $this->belongsTo(Department::class);
    }
    public function projects(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
    return $this->hasMany(Project::class);
    }
    public function supervisionRequests(): \Illuminate\Database\Eloquent\Relations\HasMany
{
    return $this->hasMany(SupervisionRequest::class);
}
// الأنشطة التي يشرف عليها المشرف

public function activities(): \Illuminate\Database\Eloquent\Relations\HasMany
{
    return $this->hasMany(Activity::class);
}
}