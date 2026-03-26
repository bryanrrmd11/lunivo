<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class SocialAccount extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'team_id', 'platform', 'account_name',
        'account_id', 'avatar', 'access_token', 'refresh_token',
        'token_expires_at', 'followers_count', 'is_active'
    ];

    protected $hidden  = ['access_token', 'refresh_token'];
    protected $casts   = [
        'token_expires_at' => 'datetime',
        'is_active'        => 'boolean',
    ];

    public function user()    { return $this->belongsTo(User::class); }
    public function team()    { return $this->belongsTo(Team::class); }
    public function posts()   { return $this->hasMany(Post::class); }
    public function analytics(){ return $this->hasMany(Analytics::class); }

    public function getPlatformIconAttribute(): string
    {
        return match($this->platform) {
            'instagram' => '📸',
            'twitter'   => '🐦',
            'facebook'  => '📘',
            'linkedin'  => '💼',
            'tiktok'    => '🎵',
            'youtube'   => '▶️',
            default     => '🌐',
        };
    }
}