<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Member extends Model
{
    use SoftDeletes;

    public const STATUS_ACTIVE = 'active';
    public const STATUS_INACTIVE = 'inactive';
    public const STATUS_ALUMNI = 'alumni';

    protected $fillable = [
        'membership_registration_id',
        'full_name',
        'nim',
        'email',
        'phone',
        'faculty_program',
        'join_date',
        'status',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'join_date' => 'date',
        ];
    }

    public function registration(): BelongsTo
    {
        return $this->belongsTo(
            MembershipRegistration::class,
            'membership_registration_id'
        );
    }

    public function scopeActive(
        Builder $query
    ): Builder {
        return $query->where(
            'status',
            self::STATUS_ACTIVE
        );
    }
}