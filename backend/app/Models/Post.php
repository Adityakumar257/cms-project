<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Post extends Model {
    use HasFactory;

    protected $fillable = ['title', 'slug', 'content', 'featured_image', 'published', 'user_id'];

    protected $casts = ['published' => 'boolean'];

    public function user(): BelongsTo {
        return $this->belongsTo(User::class);
    }

    // Slug generation (in boot method or observer, but for simplicity, handle in FormRequest)
}
