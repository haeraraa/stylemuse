<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserProfile extends Model
{
    protected $table = 'user_profiles';

    protected $fillable = [
        'body_shape',
        'skin_tone',
        'undertone',
        'torso',
        'height',
        'weight',
        'preferred_styles',
        'favorite_colors',
    ];

    protected function casts(): array
    {
        return [
            'preferred_styles' => 'array',
            'favorite_colors' => 'array',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}