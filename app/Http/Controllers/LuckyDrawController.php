<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Reward;
use App\Services\LuckyDrawService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use RuntimeException;

class LuckyDrawController extends Controller
{
    public function __construct(
        private readonly LuckyDrawService $luckyDrawService,
    ) {}

    public function show(Request $request): View|RedirectResponse
    {
        $customerId = $request->session()->get('customer_id');
        if (! $customerId) {
            return redirect()->route('home')
                ->with('info', 'Vui lòng điền thông tin để tham gia mở lì xì META GYM.');
        }

        $customer = Customer::query()->with('reward')->find($customerId);
        if ($customer === null) {
            $request->session()->forget('customer_id');

            return redirect()->route('home');
        }

        $hasAvailableRewards = Reward::query()->eligibleForDraw()->exists();

        return view('customer.lucky-draw', [
            'customer' => $customer,
            'envelopeCount' => (int) config('lucky_draw.envelope_count', 9),
            'hasAvailableRewards' => $hasAvailableRewards,
        ]);
    }

    public function open(Request $request): JsonResponse
    {
        $customerId = $request->session()->get('customer_id');
        if (! $customerId) {
            return response()->json([
                'message' => 'Phiên làm việc đã hết hạn. Vui lòng nhập lại thông tin.',
                'redirect' => route('home'),
            ], 401);
        }

        $maxEnvelopes = (int) config('lucky_draw.envelope_count', 9);
        $validated = $request->validate([
            'envelope_index' => ['required', 'integer', 'min:1', "max:{$maxEnvelopes}"],
        ]);

        $customer = Customer::query()->find($customerId);
        if ($customer === null) {
            $request->session()->forget('customer_id');

            return response()->json([
                'message' => 'Không tìm thấy tài khoản khách hàng.',
                'redirect' => route('home'),
            ], 404);
        }

        try {
            $result = $this->luckyDrawService->openEnvelope(
                $customer,
                (int) $validated['envelope_index'],
            );
        } catch (RuntimeException $exception) {
            return response()->json([
                'message' => $exception->getMessage(),
            ], 422);
        }

        $updatedCustomer = $result['customer'];

        return response()->json([
            'already_opened' => $result['already_opened'],
            'message' => $result['already_opened']
                ? 'Bạn đã mở lì xì trước đó rồi. Mỗi số điện thoại chỉ được mở 1 lần duy nhất.'
                : 'Chúc mừng bạn đã mở được phần thưởng may mắn từ META GYM!',
            'reward' => [
                'name' => $updatedCustomer->reward_name_snapshot,
                'description' => $updatedCustomer->reward_description_snapshot,
                'claim_code' => $updatedCustomer->claim_code,
                'envelope_index' => $updatedCustomer->envelope_index,
                'opened_at' => $updatedCustomer->opened_at?->format('H:i d/m/Y'),
                'is_claimed' => $updatedCustomer->is_claimed,
            ],
        ], $result['already_opened'] ? 409 : 200);
    }
}
