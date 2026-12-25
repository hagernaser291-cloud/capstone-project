<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class File extends Model
{
    // حالات مراجعة الملف

    public const STATUS_PENDING = 'pending';

    public const STATUS_APPROVED = 'approved';

    public const STATUS_REVISION_REQUIRED = 'revision_required';


    // الحقول المسموح بتعبئتها

    protected $fillable = [
        'name',
        'path',
        'type',
        'uploaded_at',
        'activity_id',
        'review_status',
        'supervisor_note',
    ];


    // تحويل أنواع البيانات

    protected $casts = [
        'uploaded_at' => 'datetime',
    ];


    // العلاقة مع النشاط

    public function activity(): BelongsTo
    {
        return $this->belongsTo(Activity::class);
    }
}
