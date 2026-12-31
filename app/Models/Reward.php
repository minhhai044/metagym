<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Reward extends Model
{
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'description',
        'probability',
        'quantity',
        'awarded_count',
        'is_active',
        'sort_order',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'probability' => 'decimal:2',
            'quantity' => 'integer',
            'awarded_count' => 'integer',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function customers(): HasMany
    {
        return $this->hasMany(Customer::class);
    }

    public function scopeEligibleForDraw(Builder $query): Builder
    {
        return $query
            ->where('is_active', true)
            ->where('probability', '>', 0)
            ->where(function (Builder $stockQuery): void {
                $stockQuery->whereNull('quantity')
                    ->orWhereColumn('awarded_count', '<', 'quantity');
            });
    }

    public function remainingQuantity(): ?int
    {
        if ($this->quantity === null) {
            return null;
        }

        return max(0, $this->quantity - $this->awarded_count);
    }

    public function isOutOfStock(): bool
    {
        if ($this->quantity === null) {
            return false;
        }

        return $this->awarded_count >= $this->quantity;
    }
}
