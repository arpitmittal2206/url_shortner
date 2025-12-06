<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ShortUrl extends Model
{
    use HasFactory;

    // Table name (optional, but good to keep)
    protected $table = 'short_urls';

    // Fields that can be mass-assigned
    protected $fillable = [
        'user_id',
        'original_url',
        'short_code',
    ];

    /**
     * Relationship: Each short URL belongs to a user.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
