<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Analytics extends Model
{
    use HasFactory;

    protected $fillable = [
        'post_id', 'social_account_id', 'date',
        'likes', 'comments', 'shares',
        'reach', 'impressions', 'clicks', 'engagement_rate'
    ];

    protected $casts = ['date' => 'date'];

    public function post()          { return $this->belongsTo(Post::class); }
    public function socialAccount() { return $this->belongsTo(SocialAccount::class); }
}