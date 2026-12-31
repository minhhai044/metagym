<?php

namespace App\Http\Controllers;

use App\Enums\CustomerType;
use App\Http\Requests\EnterLuckyDrawRequest;
use App\Models\Customer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CustomerEntryController extends Controller
{
    public function showForm(Request $request): View
    {
        $activeCustomer = null;
        if ($request->session()->has('customer_id')) {
            $activeCustomer = Customer::query()->find($request->session()->get('customer_id'));
        }

        return view('customer.entry', [
            'customerTypes' => CustomerType::options(),
            'activeCustomer' => $activeCustomer,
            'isAdmin' => (bool) $request->session()->get('is_admin', false),
        ]);
    }

    public function enter(EnterLuckyDrawRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $phone = (string) $validated['phone'];

        if ($phone === (string) config('lucky_draw.admin_phone', '')) {
            $request->session()->forget('customer_id');
            $request->session()->put('is_admin', true);
            $request->session()->put('admin_phone', $phone);

            return redirect()->route('admin.dashboard')
                ->with('success', 'Chào mừng Quản trị viên META GYM!');
        }

        $existingCustomer = Customer::query()->where('phone', $phone)->first();

        if ($existingCustomer !== null) {
            $request->session()->forget(['is_admin', 'admin_phone']);
            $request->session()->put('customer_id', $existingCustomer->getKey());

            return redirect()->route('lucky-draw.show')
                ->with('info', "Chào mừng {$existingCustomer->full_name} quay lại chương trình Mở Lì Xì META GYM!");
        }

        $customer = Customer::query()->create([
            'full_name' => (string) $validated['full_name'],
            'phone' => $phone,
            'address' => (string) $validated['address'],
            'customer_type' => (string) $validated['customer_type'],
        ]);

        $request->session()->forget(['is_admin', 'admin_phone']);
        $request->session()->put('customer_id', $customer->getKey());

        return redirect()->route('lucky-draw.show')
            ->with('success', "Đăng ký thành công! Chúc {$customer->full_name} mở lì xì thật nhiều may mắn!");
    }

    public function logout(Request $request): RedirectResponse
    {
        $request->session()->forget(['customer_id', 'is_admin', 'admin_phone']);

        return redirect()->route('home');
    }
}
