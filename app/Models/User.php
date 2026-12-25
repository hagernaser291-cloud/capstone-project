<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;
class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * الحقول المسموح بتعبئتها
     */
    protected $fillable = [
        'name',
        'email',
        'phone',
        'password',
    ];

    /**
     * الحقول المخفية
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * تحويل أنواع البيانات
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }
    public function coordinator()
{
    return $this->hasOne(Coordinator::class);
}
public function supervisor()
{
    return $this->hasOne(Supervisor::class);
}
public function student()
{
    return $this->hasOne(Student::class);
}

// الإشعارات الخاصة بالمستخدم

public function capstoneNotifications(): HasMany
{
    return $this->hasMany(Notification::class);
}

}
