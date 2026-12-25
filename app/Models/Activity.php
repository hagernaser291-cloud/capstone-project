<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Activity extends Model
{
    // حالات النشاط

    public const STATUS_NOT_STARTED = 'not_started';

    public const STATUS_IN_PROGRESS = 'in_progress';

    public const STATUS_PENDING_REVIEW = 'pending_review';

    public const STATUS_REVISION_REQUIRED = 'revision_required';

    public const STATUS_APPROVED = 'approved';


    // الحقول المسموح بتعبئتها

    protected $fillable = [
        'name',
        'description',
        'activity_date',
        'status',
        'stage_id',
        'student_id',
        'supervisor_id',
    ];


    // تحويل أنواع البيانات

    protected $casts = [
        'activity_date' => 'date',
    ];


    // العلاقة مع المرحلة

    public function stage(): BelongsTo
    {
        return $this->belongsTo(Stage::class);
    }


    // العلاقة مع الطالب

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }


    // العلاقة مع المشرف

    public function supervisor(): BelongsTo
    {
        return $this->belongsTo(Supervisor::class);
    }
    // الملفات المرتبطة بالنشاط

public function files(): \Illuminate\Database\Eloquent\Relations\HasMany
{
    return $this->hasMany(File::class);
}
}
