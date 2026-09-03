<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TeamMember extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'role',
        'avatar',
        'bio',
        'specializations',
        'certificates',
        'projects_handled',
        'cv_url',
        'linkedin_url',
        'github_url',
        'whatsapp_number',
        'order',
        'is_active',
    ];

    protected $casts = [
        'certificates' => 'array',
        'projects_handled' => 'array',
        'is_active' => 'boolean',
        'order' => 'integer',
    ];

    public function getAvatarUrlAttribute(): string
    {
        if (str_starts_with($this->avatar, 'http://') || str_starts_with($this->avatar, 'https://')) {
            return $this->avatar;
        }

        return asset($this->avatar);
    }
}
