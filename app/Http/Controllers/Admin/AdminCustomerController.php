<?php

namespace App\Http\Controllers\Admin;

use App\Enums\CustomerType;
use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Reward;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AdminCustomerController extends Controller
{
    public function index(Request $request): View
    {
        $customers = $this->filteredQuery($request)
            ->with('reward')
            ->latest('created_at')
            ->paginate(20)
            ->withQueryString();

        $rewards = Reward::query()
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get(['id', 'name']);

        return view('admin.customers.index', [
            'customers' => $customers,
            'rewards' => $rewards,
            'customerTypes' => CustomerType::options(),
            'filters' => [
                'q' => (string) $request->input('q', ''),
                'customer_type' => (string) $request->input('customer_type', ''),
                'status' => (string) $request->input('status', ''),
                'claimed' => (string) $request->input('claimed', ''),
                'reward_id' => (string) $request->input('reward_id', ''),
            ],
        ]);
    }

    public function toggleClaim(Customer $customer): RedirectResponse
    {
        if (! $customer->hasOpenedEnvelope()) {
            return back()->with('error', 'Khách hàng này chưa mở lì xì nên chưa thể đánh dấu trao quà.');
        }

        $nextState = ! $customer->is_claimed;
        $customer->update([
            'is_claimed' => $nextState,
            'claimed_at' => $nextState ? now() : null,
        ]);

        $message = $nextState
            ? "Đã xác nhận trao quà cho {$customer->full_name} ({$customer->phone})."
            : "Đã chuyển trạng thái của {$customer->full_name} về Chưa trao quà.";

        return back()->with('success', $message);
    }

    public function export(Request $request): StreamedResponse
    {
        $filename = 'metagym-li-xi-khach-hang-'.now()->format('Ymd-His').'.csv';
        $query = $this->filteredQuery($request)->latest('created_at');

        return response()->streamDownload(function () use ($query): void {
            $handle = fopen('php://output', 'w');
            if ($handle === false) {
                return;
            }

            // UTF-8 BOM for proper Vietnamese rendering in Excel
            fwrite($handle, "\xEF\xBB\xBF");

            fputcsv($handle, [
                'Họ tên',
                'Số điện thoại',
                'Địa chỉ',
                'Loại khách hàng',
                'Trạng thái mở',
                'Phần thưởng',
                'Mã trúng thưởng',
                'Thời gian mở',
                'Trạng thái trao quà',
                'Thời gian trao quà',
                'Thời gian đăng ký',
            ]);

            $query->chunk(200, function ($customers) use ($handle): void {
                foreach ($customers as $customer) {
                    fputcsv($handle, [
                        $customer->full_name,
                        '="'.$customer->phone.'"',
                        $customer->address,
                        $customer->customer_type?->label() ?? '',
                        $customer->hasOpenedEnvelope() ? 'Đã mở' : 'Chưa mở',
                        $customer->reward_name_snapshot ?? '',
                        $customer->claim_code ?? '',
                        $customer->opened_at?->format('H:i d/m/Y') ?? '',
                        $customer->hasOpenedEnvelope() ? ($customer->is_claimed ? 'Đã trao quà' : 'Chưa trao quà') : '',
                        $customer->claimed_at?->format('H:i d/m/Y') ?? '',
                        $customer->created_at?->format('H:i d/m/Y') ?? '',
                    ]);
                }
            });

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    protected function filteredQuery(Request $request): Builder
    {
        $query = Customer::query();

        $search = trim((string) $request->input('q', ''));
        if ($search !== '') {
            $query->where(function (Builder $searchQuery) use ($search): void {
                $searchQuery->where('full_name', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('claim_code', 'like', "%{$search}%")
                    ->orWhere('reward_name_snapshot', 'like', "%{$search}%");
            });
        }

        $customerType = (string) $request->input('customer_type', '');
        if ($customerType !== '') {
            $query->where('customer_type', $customerType);
        }

        $status = (string) $request->input('status', '');
        if ($status === 'opened') {
            $query->whereNotNull('opened_at');
        } elseif ($status === 'unopened') {
            $query->whereNull('opened_at');
        }

        $claimed = (string) $request->input('claimed', '');
        if ($claimed === 'yes') {
            $query->where('is_claimed', true);
        } elseif ($claimed === 'no') {
            $query->whereNotNull('opened_at')->where('is_claimed', false);
        }

        $rewardId = (string) $request->input('reward_id', '');
        if ($rewardId !== '' && ctype_digit($rewardId)) {
            $query->where('reward_id', (int) $rewardId);
        }

        return $query;
    }
}
