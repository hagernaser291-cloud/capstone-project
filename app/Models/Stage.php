<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Stage extends Model
{
    // حالات المرحلة

    public const STATUS_NOT_STARTED = 'not_started';

    public const STATUS_IN_PROGRESS = 'in_progress';

    public const STATUS_COMPLETED = 'completed';


    // أسماء المراحل بالترتيب المعتمد

    public const STAGE_NAMES = [
        'المقترح',
        'التحليل',
        'التصميم',
        'البرمجة',
        'الاختبار',
        'التسليم النهائي',
    ];


    // الحقول المسموح بتعبئتها

    protected $fillable = [
        'name',
        'description',
        'start_date',
        'status',
        'project_id',
    ];


    // تحويل أنواع البيانات

    protected $casts = [
        'start_date' => 'date',
    ];


    // العلاقة مع المشروع

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }
    // أنشطة المرحلة

public function activities(): \Illuminate\Database\Eloquent\Relations\HasMany
{
    return $this->hasMany(Activity::class);
}
}
