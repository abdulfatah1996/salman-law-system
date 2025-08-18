<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * الحقول القابلة للتعبئة.
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'address',
        'role',
        'status',
        'last_login_at',
        'profile_picture',
        'notes',
    ];

    /**
     * الحقول المخفية عند تحويل الموديل إلى Array أو JSON.
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * الحقول التي يتم تحويلها تلقائيًا إلى كائنات تواريخ.
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'last_login_at' => 'datetime',
        'status' => 'boolean',
    ];


    /**
     * تابع مساعد لمعرفة ما إذا كان المستخدم مديرًا.
     */
    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    public function isActive()
    {
        return $this->status === true;
    }

    public function getInitials()
    {
        return mb_substr($this->name, 0, 2);
    }

    public function lastLoginHuman()
    {
        return $this->last_login_at ? $this->last_login_at->diffForHumans() : 'لم يسجل دخول بعد';
    }

    public function hasProfilePicture()
    {
        return !empty($this->profile_picture);
    }

    public function profilePictureUrl()
    {
        if ($this->hasProfilePicture()) {
            return asset('upload/users/' . urlencode($this->name) . '/' . $this->profile_picture);
        }

        return asset('upload/users/default-profile.jpg');
    }


    // Query Scopes
    public function scopeAdmins($query)
    {
        return $query->where('role', 'admin');
    }

    public function scopeActive($query)
    {
        return $query->where('status', true);
    }
}
