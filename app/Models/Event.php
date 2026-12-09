<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Event extends Model
{
    use HasFactory, SoftDeletes;

    public const STATUS_CANCELLED = 'cancelled';
    public const STATUS_UPCOMING = 'upcoming';
    public const STATUS_ONGOING = 'ongoing';
    public const STATUS_COMPLETED = 'completed';

    protected $fillable = [
        'title',
        'slug',
        'description',
        'banner_image',
        'location',
        'date_start',
        'date_end',
        'cancelled_at',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'date_start' => 'datetime',
            'date_end' => 'datetime',
            'cancelled_at' => 'datetime',
        ];
    }

    protected function status(): Attribute
    {
        return Attribute::make(
            get: function (): string {
                if ($this->cancelled_at !== null) {
                    return self::STATUS_CANCELLED;
                }

                $now = now();

                if ($now->lt($this->date_start)) {
                    return self::STATUS_UPCOMING;
                }

                if ($now->lte($this->date_end)) {
                    return self::STATUS_ONGOING;
                }

                return self::STATUS_COMPLETED;
            }
        );
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function galleryAlbums(): HasMany
    {
        return $this->hasMany(GalleryAlbum::class);
    }
}