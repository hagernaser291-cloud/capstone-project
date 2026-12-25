<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Department extends Model
{
    protected $fillable = [
        'name',
        'description',
    ];
    public function batches()
{
    return $this->hasMany(Batch::class);
}
public function coordinator()
{
    return $this->hasOne(Coordinator::class);
}
public function supervisors()
{
    return $this->hasMany(Supervisor::class);
}
}