<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Team extends Model
{
    protected $fillable = [
        'name',
        'logo',
        'leader_id',
    ];

    /**
     * قائد الفريق.
     */
    public function leader(): BelongsTo
    {
        return $this->belongsTo(
            Student::class,
            'leader_id'
        );
    }

    /**
     * أعضاء الفريق بمن فيهم القائد.
     */
    public function members(): BelongsToMany
    {
        return $this->belongsToMany(
            Student::class,
            'team_members',
            'team_id',
            'student_id'
        );
    }

    /**
     * جميع الدعوات الصادرة من الفريق.
     */
    public function invitations(): HasMany
    {
        return $this->hasMany(TeamInvitation::class);
    }
    public function project(): \Illuminate\Database\Eloquent\Relations\HasOne
    {
    return $this->hasOne(Project::class);
    }
    public function supervisionRequests(): \Illuminate\Database\Eloquent\Relations\HasMany
{
    return $this->hasMany(SupervisionRequest::class);
}
}
