<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Notification extends Model
{
    // تصنيفات الإشعارات

    public const TYPE_TEAM = 'team';

    public const TYPE_SUPERVISOR = 'supervisor';

    public const TYPE_PROJECT = 'project';

    public const TYPE_STAGE = 'stage';

    public const TYPE_ACTIVITY = 'activity';

    public const TYPE_FILE = 'file';


    // الجدول المرتبط بالنموذج

    protected $table = 'notifications';


    // لا يوجد حقل updated_at في الجدول

    public const UPDATED_AT = null;


    // الحقول المسموح بتعبئتها

    protected $fillable = [

        'user_id',

        'title',

        'message',

        'type',

        'is_read',

        'created_at',

    ];


    // تحويل أنواع البيانات

    protected function casts(): array
    {
        return [

            'is_read' => 'boolean',

            'created_at' => 'datetime',

        ];
    }


    // المستخدم المستلم للإشعار

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
