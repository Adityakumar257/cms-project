<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Page extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'content',
        'featured_image',
        'user_id',
        'published',
        'show_in_menu',
        'menu_order',
        'meta_title',
        'meta_description',
        'meta_keywords'
    ];

    protected $casts = [
        'published' => 'boolean',
        'show_in_menu' => 'boolean'
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Boot function for automatic slug generation
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($page) {
            if (empty($page->slug)) {
                $page->slug = Str::slug($page->title);
            }
            // Set default values
            if (is_null($page->published)) {
                $page->published = true;
            }
            if (is_null($page->show_in_menu)) {
                $page->show_in_menu = false;
            }
            if (is_null($page->menu_order)) {
                $page->menu_order = 0;
            }
        });
    }

    /**
     * Accessor for featured image URL
     */
    public function getFeaturedImageUrlAttribute()
    {
        if (!$this->featured_image) {
            return null;
        }

        // If already full URL
        if (Str::startsWith($this->featured_image, ['http://', 'https://'])) {
            return $this->featured_image;
        }

        // Generate storage URL
        return asset('storage/' . $this->featured_image);
    }

    /**
     * Accessor for page URL
     */
    public function getUrlAttribute()
    {
        return route('page.show', $this->slug);
    }

    /**
     * Scope for published pages
     */
    public function scopePublished($query)
    {
        return $query->where('published', true);
    }

    /**
     * Scope for menu pages
     */
    public function scopeMenuPages($query)
    {
        return $query->where('published', true)
                    ->where('show_in_menu', true)
                    ->orderBy('menu_order', 'asc');
    }

    /**
     * Get excerpt of content
     */
    public function getExcerptAttribute($length = 150)
    {
        return Str::limit(strip_tags($this->content), $length);
    }

    /**
     * Get meta title with fallback
     */
    public function getMetaTitleAttribute($value)
    {
        return $value ?: $this->title;
    }

    /**
     * Get meta description with fallback
     */
    public function getMetaDescriptionAttribute($value)
    {
        return $value ?: $this->excerpt;
    }
}
