@extends('layouts.admin')

@section('title', 'Khách Hàng & Lịch Sử Quà - META GYM Admin')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-extrabold text-stone-900">Quản Lý Khách Hàng &amp; Lịch Sử Mở Quà</h1>
            <p class="text-sm text-stone-500 mt-1">Tra cứu khách đăng ký, kiểm tra mã trúng thưởng và xác nhận đã trao quà tại quầy.</p>
        </div>

        <a href="{{ route('admin.customers.export', request()->query()) }}"
           class="inline-flex items-center justify-center px-4 py-2.5 rounded-xl btn-gold-gradient text-xs sm:text-sm font-bold">
            Xuất Danh Sách CSV (Excel)
        </a>
    </div>

    {{-- Filters --}}
    <form method="GET" action="{{ route('admin.customers.index') }}" class="mb-6 rounded-2xl bg-white border border-stone-200/90 p-4 shadow-2xs">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-3">
            <div class="lg:col-span-2">
                <input type="text" name="q" value="{{ $filters['q'] }}"
                       placeholder="Tìm tên, SĐT, mã trúng thưởng, tên quà..."
                       class="w-full rounded-xl bg-stone-50 border border-stone-200 focus:bg-white focus:border-[#d4a537] px-3.5 py-2.5 text-sm text-stone-900 placeholder-stone-400 focus:outline-none">
            </div>

            <select name="customer_type" class="rounded-xl bg-stone-50 border border-stone-200 px-3 py-2.5 text-sm text-stone-800 focus:bg-white focus:border-[#d4a537] focus:outline-none">
                <option value="">Tất cả loại khách</option>
                @foreach ($customerTypes as $value => $label)
                    <option value="{{ $value }}" {{ $filters['customer_type'] === $value ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
            </select>

            <select name="status" class="rounded-xl bg-stone-50 border border-stone-200 px-3 py-2.5 text-sm text-stone-800 focus:bg-white focus:border-[#d4a537] focus:outline-none">
                <option value="">Trạng thái mở</option>
                <option value="opened" {{ $filters['status'] === 'opened' ? 'selected' : '' }}>Đã mở lì xì</option>
                <option value="unopened" {{ $filters['status'] === 'unopened' ? 'selected' : '' }}>Chưa mở lì xì</option>
            </select>

            <select name="claimed" class="rounded-xl bg-stone-50 border border-stone-200 px-3 py-2.5 text-sm text-stone-800 focus:bg-white focus:border-[#d4a537] focus:outline-none">
                <option value="">Trạng thái trao quà</option>
                <option value="no" {{ $filters['claimed'] === 'no' ? 'selected' : '' }}>Chưa trao quà</option>
                <option value="yes" {{ $filters['claimed'] === 'yes' ? 'selected' : '' }}>Đã trao quà</option>
            </select>

            <div class="flex gap-2">
                <button type="submit" class="flex-1 px-4 py-2.5 rounded-xl bg-[#b91c28] hover:bg-[#991b24] text-sm font-bold text-white transition cursor-pointer">
                    Lọc
                </button>
                <a href="{{ route('admin.customers.index') }}" class="px-3 py-2.5 rounded-xl bg-stone-100 hover:bg-stone-200 text-sm font-medium text-stone-700 transition flex items-center">
                    Reset
                </a>
            </div>
        </div>
    </form>

    {{-- Table --}}
    <div class="rounded-2xl bg-white border border-stone-200/90 overflow-hidden shadow-2xs">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-stone-50 border-b border-stone-200 text-xs uppercase text-stone-500">
                    <tr>
                        <th class="px-4 py-3.5">Khách hàng</th>
                        <th class="px-4 py-3.5">Loại khách</th>
                        <th class="px-4 py-3.5">Phần thưởng đã mở</th>
                        <th class="px-4 py-3.5">Mã &amp; Thời gian</th>
                        <th class="px-4 py-3.5 text-right">Trao quà</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100">
                    @forelse ($customers as $customer)
                        <tr class="hover:bg-stone-50/70 transition">
                            <td class="px-4 py-3.5">
                                <p class="font-bold text-stone-900">{{ $customer->full_name }}</p>
                                <p class="text-xs text-[#9a6b13] font-semibold">{{ $customer->phone }}</p>
                                <p class="text-xs text-stone-500 mt-0.5">{{ $customer->address }}</p>
                            </td>
                            <td class="px-4 py-3.5">
                                <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-semibold {{ $customer->customer_type->value === 'new' ? 'bg-sky-50 text-sky-700 border border-sky-200' : 'bg-purple-50 text-purple-700 border border-purple-200' }}">
                                    {{ $customer->customer_type->label() }}
                                </span>
                                <p class="text-[11px] text-stone-400 mt-1">ĐK: {{ $customer->created_at?->format('H:i d/m/Y') }}</p>
                            </td>
                            <td class="px-4 py-3.5">
                                @if ($customer->hasOpenedEnvelope())
                                    <p class="font-bold text-[#b91c28]">{{ $customer->reward_name_snapshot }}</p>
                                    <p class="text-xs text-stone-500">Bao số #{{ $customer->envelope_index }}</p>
                                @else
                                    <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-medium bg-stone-100 text-stone-500 border border-stone-200">
                                        Chưa mở lì xì
                                    </span>
                                @endif
                            </td>
                            <td class="px-4 py-3.5">
                                @if ($customer->hasOpenedEnvelope())
                                    <p class="font-mono text-xs font-bold text-stone-900">{{ $customer->claim_code }}</p>
                                    <p class="text-xs text-stone-500 mt-0.5">{{ $customer->opened_at?->format('H:i d/m/Y') }}</p>
                                @else
                                    <span class="text-xs text-stone-400">&mdash;</span>
                                @endif
                            </td>
                            <td class="px-4 py-3.5 text-right">
                                @if ($customer->hasOpenedEnvelope())
                                    <form method="POST" action="{{ route('admin.customers.toggle-claim', $customer) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit"
                                                class="px-3 py-1.5 rounded-xl text-xs font-bold transition cursor-pointer {{ $customer->is_claimed ? 'bg-emerald-50 text-emerald-700 border border-emerald-200 hover:bg-emerald-100' : 'bg-amber-50 text-amber-800 border border-amber-200 hover:bg-amber-100' }}">
                                            {{ $customer->is_claimed ? '✓ Đã trao quà' : 'Đánh dấu đã trao' }}
                                        </button>
                                    </form>
                                    @if ($customer->claimed_at)
                                        <p class="text-[11px] text-stone-400 mt-1">{{ $customer->claimed_at->format('H:i d/m') }}</p>
                                    @endif
                                @else
                                    <span class="text-xs text-stone-400">Chưa mở</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-10 text-center text-sm text-stone-500">
                                Không tìm thấy khách hàng nào phù hợp.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($customers->hasPages())
            <div class="px-4 py-3 border-t border-stone-200">
                {{ $customers->links() }}
            </div>
        @endif
    </div>
@endsection
