<?php

namespace App\Services;

use App\Models\Customer;
use App\Models\Reward;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use RuntimeException;

class LuckyDrawService
{
    /**
     * @return array{already_opened: bool, customer: Customer}
     */
    public function openEnvelope(Customer $customer, int $envelopeIndex): array
    {
        return DB::transaction(function () use ($customer, $envelopeIndex): array {
            /** @var Customer $lockedCustomer */
            $lockedCustomer = Customer::query()
                ->whereKey($customer->getKey())
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedCustomer->hasOpenedEnvelope()) {
                return [
                    'already_opened' => true,
                    'customer' => $lockedCustomer,
                ];
            }

            /** @var Collection<int, Reward> $eligibleRewards */
            $eligibleRewards = Reward::query()
                ->eligibleForDraw()
                ->orderBy('sort_order')
                ->orderBy('id')
                ->lockForUpdate()
                ->get();

            if ($eligibleRewards->isEmpty()) {
                throw new RuntimeException('Hiện tại các phần thưởng đã được phát hết. Vui lòng liên hệ quầy lễ tân META GYM!');
            }

            $selectedReward = $this->pickWeightedReward($eligibleRewards);
            $selectedReward->increment('awarded_count');

            $lockedCustomer->forceFill([
                'reward_id' => $selectedReward->getKey(),
                'reward_name_snapshot' => $selectedReward->name,
                'reward_description_snapshot' => $selectedReward->description,
                'envelope_index' => $envelopeIndex,
                'claim_code' => $this->generateUniqueClaimCode(),
                'opened_at' => now(),
            ])->save();

            return [
                'already_opened' => false,
                'customer' => $lockedCustomer->fresh('reward') ?? $lockedCustomer,
            ];
        });
    }

    /**
     * @param  Collection<int, Reward>  $rewards
     */
    protected function pickWeightedReward(Collection $rewards): Reward
    {
        $weights = [];
        $totalWeight = 0;

        foreach ($rewards as $reward) {
            $weight = max(1, (int) round(((float) $reward->probability) * 100));
            $weights[] = [$reward, $weight];
            $totalWeight += $weight;
        }

        $roll = random_int(1, $totalWeight);
        $cursor = 0;

        foreach ($weights as [$reward, $weight]) {
            $cursor += $weight;
            if ($roll <= $cursor) {
                return $reward;
            }
        }

        return $rewards->last();
    }

    protected function generateUniqueClaimCode(): string
    {
        do {
            $code = 'MG-'.Str::upper(Str::random(6));
        } while (Customer::query()->where('claim_code', $code)->exists());

        return $code;
    }
}
