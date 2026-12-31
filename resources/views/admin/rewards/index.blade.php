@extends('layouts.admin')

@section('title', 'Cấu Hình Lì Xì - META GYM Admin')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-extrabold text-gold-gradient">Cấu Hình Danh Sách Lì Xì</h1>
            <p class="text-sm text-zinc-400 mt-1">Thiết lập phần thưởng, tỉ lệ trúng thưởng (0% - 100%) và số lượng tồn kho cho từng giải.</p>
        </div>
    </div>

    {{-- Probability Status Banner --}}
    <div class="mb-6 rounded-2xl p-4 sm:p-5 border {{ abs($eligibleProbabilitySum - 100) < 0.01 ? 'border-emerald-500/35 bg-emerald-500/10' : 'border-amber-500/40 bg-amber-500/10' }} flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <p class="text-sm font-bold {{ abs($eligibleProbabilitySum - 100) < 0.01 ? 'text-emerald-300' : 'text-amber-200' }}">
                Tổng tỉ lệ các giải đang bật &amp; còn hàng: {{ number_format($eligibleProbabilitySum, 2) }}%
                <span class="text-xs font-normal text-zinc-300 ml-2">(Tổng đang bật: {{ number_format($activeProbabilitySum, 2) }}%)</span>
            </p>
            <p class="text-xs text-zinc-300 mt-1">
                @if (abs($eligibleProbabilitySum - 100) < 0.01)
                    Tỉ lệ đang cân bằng chuẩn 100%. Khi một giải hết tồn kho, hệ thống sẽ tự động phân bổ lại tỉ lệ cho các giải còn lại.
                @else
                    Lưu ý: Tổng tỉ lệ hiện khác 100%. Hệ thống vẫn hoạt động bình thường bằng cách tự động chuẩn hóa theo trọng số tương đối giữa các giải còn hàng.
                @endif
            </p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        {{-- Add New Reward Form --}}
        <div class="lg:col-span-4">
            <div class="rounded-2xl bg-[#16161c] border border-[#e6c15a]/25 p-5 sticky top-24">
                <h2 class="text-base font-bold text-[#f9e29c] mb-4">+ Thêm phần thưởng mới</h2>

                <form method="POST" action="{{ route('admin.rewards.store') }}" class="space-y-4">
                    @csrf

                    <div>
                        <label class="block text-xs font-semibold text-zinc-300 mb-1">Tên phần thưởng *</label>
                        <input type="text" name="name" value="{{ old('name') }}" required
                               placeholder="VD: Voucher Giảm 200.000đ"
                               class="w-full rounded-xl bg-black/50 border border-white/15 focus:border-[#e6c15a] px-3.5 py-2.5 text-sm text-white focus:outline-none">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-zinc-300 mb-1">Mô tả / Điều kiện nhận</label>
                        <textarea name="description" rows="2"
                                  placeholder="Mô tả ngắn hiển thị khi khách mở trúng..."
                                  class="w-full rounded-xl bg-black/50 border border-white/15 focus:border-[#e6c15a] px-3.5 py-2.5 text-sm text-white focus:outline-none">{{ old('description') }}</textarea>
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-semibold text-zinc-300 mb-1">Tỉ lệ (%) *</label>
                            <input type="number" name="probability" value="{{ old('probability', '10') }}" step="0.01" min="0" max="100" required
                                   class="w-full rounded-xl bg-black/50 border border-white/15 focus:border-[#e6c15a] px-3.5 py-2.5 text-sm text-white focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-zinc-300 mb-1">Tồn kho tối đa</label>
                            <input type="number" name="quantity" value="{{ old('quantity') }}" min="0"
                                   placeholder="Trống = ∞"
                                   class="w-full rounded-xl bg-black/50 border border-white/15 focus:border-[#e6c15a] px-3.5 py-2.5 text-sm text-white focus:outline-none">
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-3 items-center">
                        <div>
                            <label class="block text-xs font-semibold text-zinc-300 mb-1">Thứ tự hiển thị</label>
                            <input type="number" name="sort_order" value="{{ old('sort_order', $rewards->count() + 1) }}" min="0"
                                   class="w-full rounded-xl bg-black/50 border border-white/15 focus:border-[#e6c15a] px-3.5 py-2.5 text-sm text-white focus:outline-none">
                        </div>
                        <label class="flex items-center gap-2 pt-5 cursor-pointer">
                            <input type="checkbox" name="is_active" value="1" checked class="w-4 h-4 rounded accent-[#e6c15a]">
                            <span class="text-xs font-semibold text-zinc-200">Kích hoạt ngay</span>
                        </label>
                    </div>

                    <button type="submit" class="w-full py-2.5 rounded-xl btn-gold-gradient font-extrabold text-sm uppercase tracking-wide cursor-pointer">
                        Lưu Phần Thưởng
                    </button>
                </form>
            </div>
        </div>

        {{-- Existing Rewards List --}}
        <div class="lg:col-span-8 space-y-4">
            @forelse ($rewards as $reward)
                <div class="rounded-2xl bg-[#16161c] border {{ $reward->is_active ? 'border-white/10' : 'border-white/5 opacity-70' }} p-5">
                    <form method="POST" action="{{ route('admin.rewards.update', $reward) }}" class="space-y-4">
                        @csrf
                        @method('PUT')

                        <div class="flex flex-wrap items-center justify-between gap-2 pb-3 border-b border-white/10">
                            <div class="flex items-center gap-2.5">
                                <span class="px-2.5 py-1 rounded-lg bg-[#a81c26]/30 border border-[#e6c15a]/35 text-xs font-extrabold text-[#f9e29c]">
                                    {{ number_format((float) $reward->probability, 2) }}%
                                </span>
                                <span class="text-xs font-semibold {{ $reward->is_active ? ($reward->isOutOfStock() ? 'text-red-400' : 'text-emerald-400') : 'text-zinc-500' }}">
                                    @if (! $reward->is_active)
                                        Đang tắt
                                    @elseif ($reward->isOutOfStock())
                                        Hết hàng ({{ $reward->awarded_count }}/{{ $reward->quantity }})
                                    @elseif ($reward->quantity === null)
                                        Đang bật &middot; Đã phát {{ $reward->awarded_count }} (Không giới hạn)
                                    @else
                                        Đang bật &middot; Đã phát {{ $reward->awarded_count }}/{{ $reward->quantity }} (Còn {{ $reward->remainingQuantity() }})
                                    @endif
                                </span>
                            </div>

                            <div class="flex items-center gap-2">
                                <label class="inline-flex items-center gap-1.5 text-xs text-zinc-300 cursor-pointer">
                                    <input type="checkbox" name="is_active" value="1" {{ $reward->is_active ? 'checked' : '' }} class="w-4 h-4 accent-[#e6c15a]">
                                    <span>Bật</span>
                                </label>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-12 gap-3">
                            <div class="sm:col-span-6">
                                <label class="block text-[11px] font-semibold text-zinc-400 mb-1">Tên phần thưởng</label>
                                <input type="text" name="name" value="{{ $reward->name }}" required
                                       class="w-full rounded-xl bg-black/45 border border-white/15 focus:border-[#e6c15a] px-3 py-2 text-sm text-white focus:outline-none">
                            </div>
                            <div class="sm:col-span-2">
                                <label class="block text-[11px] font-semibold text-zinc-400 mb-1">Tỉ lệ (%)</label>
                                <input type="number" name="probability" value="{{ $reward->probability }}" step="0.01" min="0" max="100" required
                                       class="w-full rounded-xl bg-black/45 border border-white/15 focus:border-[#e6c15a] px-3 py-2 text-sm text-[#f9e29c] font-bold focus:outline-none">
                            </div>
                            <div class="sm:col-span-2">
                                <label class="block text-[11px] font-semibold text-zinc-400 mb-1">Tồn kho</label>
                                <input type="number" name="quantity" value="{{ $reward->quantity }}" min="0" placeholder="∞"
                                       class="w-full rounded-xl bg-black/45 border border-white/15 focus:border-[#e6c15a] px-3 py-2 text-sm text-white focus:outline-none">
                            </div>
                            <div class="sm:col-span-2">
                                <label class="block text-[11px] font-semibold text-zinc-400 mb-1">Thứ tự</label>
                                <input type="number" name="sort_order" value="{{ $reward->sort_order }}" min="0"
                                       class="w-full rounded-xl bg-black/45 border border-white/15 focus:border-[#e6c15a] px-3 py-2 text-sm text-white focus:outline-none">
                            </div>
                            <div class="sm:col-span-12">
                                <label class="block text-[11px] font-semibold text-zinc-400 mb-1">Mô tả</label>
                                <input type="text" name="description" value="{{ $reward->description }}"
                                       placeholder="Mô tả chi tiết phần thưởng..."
                                       class="w-full rounded-xl bg-black/45 border border-white/15 focus:border-[#e6c15a] px-3 py-2 text-sm text-zinc-200 focus:outline-none">
                            </div>
                        </div>

                        <div class="flex items-center justify-between pt-1">
                            <button type="submit"
                                    class="px-4 py-2 rounded-xl bg-[#e6c15a]/15 hover:bg-[#e6c15a]/25 border border-[#e6c15a]/45 text-xs font-bold text-[#f9e29c] transition cursor-pointer">
                                Cập nhật giải này
                            </button>

                            <button type="button"
                                    onclick="if(confirm('Xóa phần thưởng {{ addslashes($reward->name) }}? Lịch sử khách đã trúng vẫn được giữ nguyên.')) { document.getElementById('delete-reward-{{ $reward->id }}').submit(); }"
                                    class="px-3 py-2 rounded-xl bg-red-500/10 hover:bg-red-500/20 border border-red-500/30 text-xs font-semibold text-red-300 transition cursor-pointer">
                                Xóa
                            </button>
                        </div>
                    </form>

                    <form id="delete-reward-{{ $reward->id }}" method="POST" action="{{ route('admin.rewards.destroy', $reward) }}" class="hidden">
                        @csrf
                        @method('DELETE')
                    </form>
                </div>
            @empty
                <div class="rounded-2xl bg-[#16161c] border border-white/10 p-10 text-center text-zinc-400">
                    Chưa có phần thưởng nào. Hãy thêm phần thưởng đầu tiên ở khung bên trái.
                </div>
            @endforelse
        </div>
    </div>
@endsection
