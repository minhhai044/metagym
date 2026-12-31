<?php

namespace App\Models;

use App\Enums\CustomerType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Customer extends Model
{
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'full_name',
        'phone',
        'address',
        'customer_type',
        'reward_id',
        'reward_name_snapshot',
        'reward_description_snapshot',
        'envelope_index',
        'claim_code',
        'opened_at',
        'is_claimed',
        'claimed_at',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'customer_type' => CustomerType::class,
            'envelope_index' => 'integer',
            'opened_at' => 'datetime',
            'is_claimed' => 'boolean',
            'claimed_at' => 'datetime',
        ];
    }

    public function reward(): BelongsTo
    {
        return $this->belongsTo(Reward::class);
    }

    public function hasOpenedEnvelope(): bool
    {
        return $this->opened_at !== null;
    }
}
