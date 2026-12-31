@extends('layouts.admin')

@section('title', 'Khách Hàng & Lịch Sử Quà - META GYM Admin')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-extrabold text-gold-gradient">Quản Lý Khách Hàng &amp; Lịch Sử Mở Quà</h1>
            <p class="text-sm text-zinc-400 mt-1">Tra cứu khách đăng ký, kiểm tra mã trúng thưởng và xác nhận đã trao quà tại quầy.</p>
        </div>

        <a href="{{ route('admin.customers.export', request()->query()) }}"
           class="inline-flex items-center justify-center px-4 py-2.5 rounded-xl btn-gold-gradient text-xs sm:text-sm font-bold">
            Xuất Danh Sách CSV (Excel)
        </a>
    </div>

    {{-- Filters --}}
    <form method="GET" action="{{ route('admin.customers.index') }}" class="mb-6 rounded-2xl bg-[#16161c] border border-white/10 p-4">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-3">
            <div class="lg:col-span-2">
                <input type="text" name="q" value="{{ $filters['q'] }}"
                       placeholder="Tìm tên, SĐT, mã trúng thưởng, tên quà..."
                       class="w-full rounded-xl bg-black/50 border border-white/15 focus:border-[#e6c15a] px-3.5 py-2.5 text-sm text-white placeholder-zinc-500 focus:outline-none">
            </div>

            <select name="customer_type" class="rounded-xl bg-black/50 border border-white/15 px-3 py-2.5 text-sm text-zinc-200 focus:border-[#e6c15a] focus:outline-none">
                <option value="">Tất cả loại khách</option>
                @foreach ($customerTypes as $value => $label)
                    <option value="{{ $value }}" {{ $filters['customer_type'] === $value ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
            </select>

            <select name="status" class="rounded-xl bg-black/50 border border-white/15 px-3 py-2.5 text-sm text-zinc-200 focus:border-[#e6c15a] focus:outline-none">
                <option value="">Trạng thái mở</option>
                <option value="opened" {{ $filters['status'] === 'opened' ? 'selected' : '' }}>Đã mở lì xì</option>
                <option value="unopened" {{ $filters['status'] === 'unopened' ? 'selected' : '' }}>Chưa mở lì xì</option>
            </select>

            <select name="claimed" class="rounded-xl bg-black/50 border border-white/15 px-3 py-2.5 text-sm text-zinc-200 focus:border-[#e6c15a] focus:outline-none">
                <option value="">Trạng thái trao quà</option>
                <option value="no" {{ $filters['claimed'] === 'no' ? 'selected' : '' }}>Chưa trao quà</option>
                <option value="yes" {{ $filters['claimed'] === 'yes' ? 'selected' : '' }}>Đã trao quà</option>
            </select>

            <div class="flex gap-2">
                <button type="submit" class="flex-1 px-4 py-2.5 rounded-xl bg-[#a81c26] hover:bg-[#c82330] text-sm font-bold text-[#f9e29c] transition cursor-pointer">
                    Lọc
                </button>
                <a href="{{ route('admin.customers.index') }}" class="px-3 py-2.5 rounded-xl bg-white/5 hover:bg-white/10 text-sm text-zinc-300 transition flex items-center">
                    Reset
                </a>
            </div>
        </div>
    </form>

    {{-- Table --}}
    <div class="rounded-2xl bg-[#16161c] border border-white/10 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-black/40 border-b border-white/10 text-xs uppercase text-zinc-400">
                    <tr>
                        <th class="px-4 py-3.5">Khách hàng</th>
                        <th class="px-4 py-3.5">Loại khách</th>
                        <th class="px-4 py-3.5">Phần thưởng đã mở</th>
                        <th class="px-4 py-3.5">Mã &amp; Thời gian</th>
                        <th class="px-4 py-3.5 text-right">Trao quà</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/5">
                    @forelse ($customers as $customer)
                        <tr class="hover:bg-white/[0.02] transition">
                            <td class="px-4 py-3.5">
                                <p class="font-bold text-white">{{ $customer->full_name }}</p>
                                <p class="text-xs text-[#e6c15a] font-semibold">{{ $customer->phone }}</p>
                                <p class="text-xs text-zinc-400 mt-0.5">{{ $customer->address }}</p>
                            </td>
                            <td class="px-4 py-3.5">
                                <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-semibold {{ $customer->customer_type->value === 'new' ? 'bg-sky-500/15 text-sky-300 border border-sky-500/30' : 'bg-purple-500/15 text-purple-300 border border-purple-500/30' }}">
                                    {{ $customer->customer_type->label() }}
                                </span>
                                <p class="text-[11px] text-zinc-500 mt-1">ĐK: {{ $customer->created_at?->format('H:i d/m/Y') }}</p>
                            </td>
                            <td class="px-4 py-3.5">
                                @if ($customer->hasOpenedEnvelope())
                                    <p class="font-bold text-[#f9e29c]">{{ $customer->reward_name_snapshot }}</p>
                                    <p class="text-xs text-zinc-400">Bao số #{{ $customer->envelope_index }}</p>
                                @else
                                    <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-medium bg-white/5 text-zinc-400 border border-white/10">
                                        Chưa mở lì xì
                                    </span>
                                @endif
                            </td>
                            <td class="px-4 py-3.5">
                                @if ($customer->hasOpenedEnvelope())
                                    <p class="font-mono text-xs font-bold text-white">{{ $customer->claim_code }}</p>
                                    <p class="text-xs text-zinc-400 mt-0.5">{{ $customer->opened_at?->format('H:i d/m/Y') }}</p>
                                @else
                                    <span class="text-xs text-zinc-500">&mdash;</span>
                                @endif
                            </td>
                            <td class="px-4 py-3.5 text-right">
                                @if ($customer->hasOpenedEnvelope())
                                    <form method="POST" action="{{ route('admin.customers.toggle-claim', $customer) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit"
                                                class="px-3 py-1.5 rounded-xl text-xs font-bold transition cursor-pointer {{ $customer->is_claimed ? 'bg-emerald-500/20 text-emerald-300 border border-emerald-500/40 hover:bg-emerald-500/30' : 'bg-amber-500/15 text-amber-200 border border-amber-500/40 hover:bg-amber-500/25' }}">
                                            {{ $customer->is_claimed ? '✓ Đã trao quà' : 'Đánh dấu đã trao' }}
                                        </button>
                                    </form>
                                    @if ($customer->claimed_at)
                                        <p class="text-[11px] text-zinc-500 mt-1">{{ $customer->claimed_at->format('H:i d/m') }}</p>
                                    @endif
                                @else
                                    <span class="text-xs text-zinc-600">Chưa mở</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-10 text-center text-sm text-zinc-400">
                                Không tìm thấy khách hàng nào phù hợp.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($customers->hasPages())
            <div class="px-4 py-3 border-t border-white/10">
                {{ $customers->links() }}
            </div>
        @endif
    </div>
@endsection
