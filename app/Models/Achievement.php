<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Achievement extends Model
{
    use HasFactory, SoftDeletes;

    public const TYPE_INDIVIDUAL = 'individual';
    public const TYPE_TEAM = 'team';

    public const LEVEL_INTERNAL = 'internal';
    public const LEVEL_KAMPUS = 'kampus';
    public const LEVEL_DAERAH = 'daerah';
    public const LEVEL_NASIONAL = 'nasional';
    public const LEVEL_INTERNASIONAL = 'internasional';

    protected $fillable = [
        'athlete_id',
        'type',
        'title',
        'level',
        'category',
        'year',
        'description',
        'image',
    ];

    protected function casts(): array
    {
        return [
            'year' => 'integer',
        ];
    }

    public function athlete(): BelongsTo
    {
        return $this->belongsTo(Athlete::class);
    }

    public function isIndividual(): bool
    {
        return $this->type === self::TYPE_INDIVIDUAL;
    }

    public function isTeam(): bool
    {
        return $this->type === self::TYPE_TEAM;
    }
}