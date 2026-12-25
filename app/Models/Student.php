<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Student extends Model
{
    protected $fillable = [
        'user_id',
        'student_number',
        'batch_id',
    ];

    /**
     * حساب المستخدم المرتبط بالطالب.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * الدفعة التي ينتمي إليها الطالب.
     */
    public function batch(): BelongsTo
    {
        return $this->belongsTo(Batch::class);
    }

    /**
     * رمز تفعيل حساب الطالب.
     */
    public function activationCode(): HasOne
    {
        return $this->hasOne(StudentActivationCode::class);
    }

    /**
     * الفريق الذي ينتمي إليه الطالب.
     */
    public function teams(): BelongsToMany
    {
        return $this->belongsToMany(
            Team::class,
            'team_members',
            'student_id',
            'team_id'
        );
    }

    /**
     * الفريق الذي يقوده الطالب.
     */
    public function ledTeam(): HasOne
    {
        return $this->hasOne(
            Team::class,
            'leader_id'
        );
    }

    /**
     * دعوات الانضمام المستلمة.
     */
    public function teamInvitations(): HasMany
    {
        return $this->hasMany(TeamInvitation::class);
    }
    // الأنشطة المسندة إلى الطالب

public function activities(): \Illuminate\Database\Eloquent\Relations\HasMany
{
    return $this->hasMany(Activity::class);
}
}
