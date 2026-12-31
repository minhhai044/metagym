<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Rules\VietnamesePhoneRule;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminAuthController extends Controller
{
    public function showAccessForm(Request $request): View|RedirectResponse
    {
        $configuredAdminPhone = (string) config('lucky_draw.admin_phone', '');
        if (
            $request->session()->get('is_admin') === true
            && $configuredAdminPhone !== ''
            && $request->session()->get('admin_phone') === $configuredAdminPhone
        ) {
            return redirect()->route('admin.dashboard');
        }

        return view('admin.access');
    }

    public function verify(Request $request): RedirectResponse
    {
        $normalizedPhone = VietnamesePhoneRule::normalize(
            is_string($request->input('phone')) ? $request->input('phone') : null
        );

        $request->merge(['phone' => $normalizedPhone]);

        $request->validate([
            'phone' => ['required', 'string', new VietnamesePhoneRule()],
        ], [
            'phone.required' => 'Vui lòng nhập số điện thoại Quản trị viên.',
        ]);

        $configuredAdminPhone = (string) config('lucky_draw.admin_phone', '');

        if ($configuredAdminPhone === '' || $normalizedPhone !== $configuredAdminPhone) {
            return back()
                ->withInput()
                ->withErrors(['phone' => 'Số điện thoại này không có quyền truy cập trang Quản trị.']);
        }

        $request->session()->forget('customer_id');
        $request->session()->put('is_admin', true);
        $request->session()->put('admin_phone', $normalizedPhone);

        return redirect()->route('admin.dashboard')
            ->with('success', 'Đăng nhập Quản trị viên thành công!');
    }

    public function logout(Request $request): RedirectResponse
    {
        $request->session()->forget(['is_admin', 'admin_phone']);

        return redirect()->route('home')
            ->with('info', 'Đã thoát khỏi trang Quản trị.');
    }
}
