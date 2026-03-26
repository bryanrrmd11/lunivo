<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Post extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'team_id', 'social_account_id',
        'content', 'media_paths', 'platform', 'status',
        'post_url', 'scheduled_at', 'published_at', 'hashtags'
    ];

    protected $casts = [
        'media_paths'  => 'array',
        'scheduled_at' => 'datetime',
        'published_at' => 'datetime',
    ];

    public function user()          { return $this->belongsTo(User::class); }
    public function team()          { return $this->belongsTo(Team::class); }
    public function socialAccount() { return $this->belongsTo(SocialAccount::class); }
    public function analytics()     { return $this->hasMany(Analytics::class); }

    public function isScheduled(): bool  { return $this->status === 'scheduled'; }
    public function isPublished(): bool  { return $this->status === 'published'; }
    public function isDraft(): bool      { return $this->status === 'draft'; }
}