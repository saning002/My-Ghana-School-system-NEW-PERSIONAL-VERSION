@extends('layouts.app')
@section('title','Advance Feeding Fee Payments')
@section('subtitle','Record students who prepay multiple days of feeding fee in advance')

@section('content')
<div class="space-y-5">

<div class="page-hero-banner">
    <div class="hero-left">
        <h1><i class="fas fa-piggy-bank mr-2" style="color:var(--primary)"></i>Advance Payments</h1>
        <p>Record students who have prepaid multiple days of feeding fee — tick them during daily collection when in school to deduct a day</p>
    </div>
    <div class="hero-actions">
        <a href="{{ route('admin.daily-fees.index') }}" class="btn-secondary-action">
            <i class="fas fa-calendar-check"></i> Daily Collection
        </a>
    </div>
</div>

{{-- Flash --}}
@if(session('success'))
<div class="rounded-2xl bg-emerald-50 border border-emerald-200 px-5 py-3 text-sm font-semibold text-emerald-800 flex items-center gap-2">
    <i class="fas fa-check-circle text-emerald-500"></i> {{ session('success') }}
</div>
@endif
@if($errors->any())
<div class="rounded-2xl bg-red-50 border border-red-200 px-5 py-3 text-sm text-red-800">
    <ul class="list-disc list-inside">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
</div>
@endif

<div class="grid grid-cols-1 xl:grid-cols-5 gap-5">

    {{-- ══ LEFT: Record new advance payment ══ --}}
    <div class="xl:col-span-2">
        <div class="card overflow-hidden">
            <div class="px-5 py-4 border-b" style="background:var(--primary-pale)">
                <h3 class="text-sm font-extrabold" style="color:var(--primary-dark)">
                    <i class="fas fa-plus-circle mr-1.5" style="color:var(--brand)"></i>Record Advance Payment
                </h3>
                <p class="text-xs mt-0.5 text-slate-500">
                    Student pays for multiple days at once — tick them during daily collection when present to deduct from their credit.
                </p>
            </div>
            <form method="POST" action="{{ route('admin.daily-fees.advance.store') }}" class="px-5 py-5 space-y-4">
                @csrf

                {{-- Student --}}
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wide text-slate-600 mb-1">Student *</label>
                    <select name="student_id" id="advStudentId" required
                        class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[color:var(--brand)]"
                        onchange="advAutoRate()">
                        <option value="">— Select student —</option>
                        @foreach($students as $s)
                        @php
                            $pfee = $programFees->get($s->program_id);
                            $rate = ($pfee && (float)$pfee->feeding_fee > 0) ? (float)$pfee->feeding_fee : $globalRate;
                            $rem  = $advanceRemaining[$s->id] ?? 0;
                        @endphp
                        <option value="{{ $s->id }}" data-rate="{{ $rate }}">
                            {{ $s->student_id }} – {{ $s->user->full_name }}
                            @if($rem > 0) ({{ $rem }} day{{ $rem > 1 ? 's' : '' }} credit)@endif
                        </option>
                        @endforeach
                    </select>
                </div>

                {{-- Payment date --}}
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wide text-slate-600 mb-1">Payment Date *</label>
                    <input type="date" name="payment_date" value="{{ today()->toDateString() }}" required
                        class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[color:var(--brand)]">
                </div>

                {{-- Days + rate --}}
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wide text-slate-600 mb-1">Number of Days *</label>
                        <input type="number" name="days_paid" id="advDays" min="1" max="365" value="1" required
                            class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm font-bold focus:outline-none focus:ring-2 focus:ring-[color:var(--brand)]"
                            oninput="advCalcTotal()">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wide text-slate-600 mb-1">Amount / Day (GH₵) *</label>
                        <input type="number" name="amount_per_day" id="advRate" min="0" step="0.01"
                            value="{{ $globalRate }}" required
                            class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm font-bold focus:outline-none focus:ring-2 focus:ring-[color:var(--brand)]"
                            oninput="advCalcTotal()">
                    </div>
                </div>

                {{-- Auto total --}}
                <div class="rounded-xl px-4 py-3 flex items-center justify-between" style="background:var(--primary-pale)">
                    <span class="text-xs font-bold uppercase tracking-wide text-slate-600">Total Amount</span>
                    <span class="text-xl font-extrabold" style="color:var(--brand)" id="advTotal">GH₵ {{ number_format($globalRate, 2) }}</span>
                </div>

                {{-- Payment method --}}
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wide text-slate-600 mb-1">Payment Method *</label>
                    <select name="payment_method" required
                        class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[color:var(--brand)]">
                        <option value="cash" selected>Cash</option>
                        <option value="momo">Mobile Money</option>
                        <option value="bank_transfer">Bank Transfer</option>
                        <option value="cheque">Cheque</option>
                    </select>
                </div>

                {{-- Receipt --}}
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wide text-slate-600 mb-1">
                        Receipt / Reference No. <span class="font-normal text-slate-400">(optional)</span>
                    </label>
                    <input type="text" name="receipt_number" maxlength="80"
                        placeholder="e.g. RCP-00123 or MoMo reference"
                        class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[color:var(--brand)]">
                </div>

                {{-- Notes --}}
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wide text-slate-600 mb-1">
                        Notes <span class="font-normal text-slate-400">(optional)</span>
                    </label>
                    <textarea name="notes" rows="2" maxlength="500"
                        placeholder="e.g. Paid via school account, parent name, term period…"
                        class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[color:var(--brand)]"></textarea>
                </div>

                <button type="submit"
                    class="w-full rounded-xl text-white text-sm font-bold py-3 shadow transition-all active:scale-95"
                    style="background:var(--brand)">
                    <i class="fas fa-piggy-bank mr-1.5"></i> Record Advance Payment
                </button>
            </form>
        </div>
    </div>

    {{-- ══ RIGHT: Credit balances + history ══ --}}
    <div class="xl:col-span-3 space-y-5">

        {{-- Students with remaining credit --}}
        @php $withCredit = $students->filter(fn($s) => ($advanceRemaining[$s->id] ?? 0) > 0); @endphp
        @if($withCredit->count())
        <div class="card overflow-hidden">
            <div class="px-5 py-4 border-b bg-emerald-50">
                <h3 class="text-sm font-extrabold text-emerald-800 flex items-center gap-2">
                    <i class="fas fa-circle-check text-emerald-500"></i>
                    Students with Active Advance Credit
                    <span class="rounded-full bg-emerald-200 text-emerald-900 text-[10px] font-black px-2 py-0.5">{{ $withCredit->count() }}</span>
                </h3>
                <p class="text-xs text-emerald-600 mt-0.5">These students will be auto-ticked during daily collection for the remaining days.</p>
            </div>
            <div class="divide-y divide-slate-50">
                @foreach($withCredit as $s)
                @php $rem = $advanceRemaining[$s->id]; @endphp
                <div class="flex items-center gap-3 px-5 py-3">
                    <div class="h-9 w-9 rounded-full flex items-center justify-center text-white text-xs font-bold shrink-0"
                         style="background:var(--brand)">
                        {{ strtoupper(substr($s->user->full_name ?? '?', 0, 1)) }}
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-bold text-slate-800 truncate">{{ $s->user->full_name }}</p>
                        <p class="text-[11px] text-slate-400 font-mono">{{ $s->student_id }} · {{ $s->program?->name }}</p>
                    </div>
                    <span class="shrink-0 rounded-full bg-emerald-100 text-emerald-800 text-xs font-extrabold px-3 py-1">
                        {{ $rem }} day{{ $rem !== 1 ? 's' : '' }} left
                    </span>
                </div>
                @endforeach
            </div>
        </div>
        @endif

        {{-- All records --}}
        <div class="card overflow-hidden">
            <div class="px-5 py-4 border-b bg-slate-50 flex items-center justify-between">
                <div>
                    <h3 class="text-sm font-extrabold text-slate-800">
                        <i class="fas fa-clock-rotate-left text-slate-400 mr-1.5"></i>All Advance Payment Records
                    </h3>
                    <p class="text-xs text-slate-400 mt-0.5">{{ $advances->count() }} record(s)</p>
                </div>
            </div>

            @if($advances->isEmpty())
            <div class="py-14 text-center">
                <i class="fas fa-piggy-bank text-4xl text-slate-200 block mb-3"></i>
                <p class="text-sm text-slate-400 font-semibold">No advance payments recorded yet.</p>
                <p class="text-xs text-slate-300 mt-1">Use the form to record the first advance payment.</p>
            </div>
            @else
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="text-[10px] font-bold uppercase tracking-wider text-slate-500 border-b border-slate-100 bg-slate-50">
                            <th class="px-4 py-3 text-left">Student</th>
                            <th class="px-4 py-3 text-left">Date Paid</th>
                            <th class="px-4 py-3 text-center">Days</th>
                            <th class="px-4 py-3 text-right">Rate/Day</th>
                            <th class="px-4 py-3 text-right">Total</th>
                            <th class="px-4 py-3 text-left">Method</th>
                            <th class="px-4 py-3 text-left">Receipt</th>
                            <th class="px-4 py-3 text-left">Notes / Recorded By</th>
                            <th class="px-4 py-3"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        @foreach($advances as $adv)
                        <tr class="hover:bg-slate-50 transition-colors">
                            <td class="px-4 py-3">
                                <p class="font-semibold text-slate-800 max-w-[160px] truncate">
                                    {{ $adv->student?->user?->full_name ?? '—' }}
                                </p>
                                <p class="text-[10px] text-slate-400 font-mono">{{ $adv->student?->student_id }}</p>
                            </td>
                            <td class="px-4 py-3 text-slate-600 whitespace-nowrap text-xs">
                                {{ $adv->payment_date->format('d M Y') }}
                            </td>
                            <td class="px-4 py-3 text-center">
                                <span class="inline-flex items-center justify-center w-8 h-8 rounded-full font-extrabold text-sm text-white"
                                      style="background:var(--brand)">
                                    {{ $adv->days_paid }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-right text-slate-600 font-mono text-xs">
                                GH₵{{ number_format($adv->amount_per_day, 2) }}
                            </td>
                            <td class="px-4 py-3 text-right font-extrabold" style="color:var(--brand)">
                                GH₵{{ number_format($adv->total_amount, 2) }}
                            </td>
                            <td class="px-4 py-3">
                                <span class="rounded-full px-2 py-0.5 text-[10px] font-bold bg-slate-100 text-slate-600 capitalize">
                                    {{ str_replace('_', ' ', $adv->payment_method) }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-xs text-slate-500 font-mono">
                                {{ $adv->receipt_number ?? '—' }}
                            </td>
                            <td class="px-4 py-3 text-xs text-slate-400">
                                @if($adv->notes)
                                <p class="max-w-[160px] truncate">{{ $adv->notes }}</p>
                                @endif
                                @if($adv->recorder)
                                <p class="text-[10px] text-slate-300 mt-0.5">by {{ $adv->recorder->full_name }}</p>
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                <form method="POST"
                                      action="{{ route('admin.daily-fees.advance.delete', $adv) }}">
                                    @csrf @method('DELETE')
                                    <button type="button"
                                        onclick="if(confirm('Delete this advance payment record for {{ addslashes($adv->student?->user?->full_name ?? '') }}?')) this.closest('form').submit()"
                                        class="text-red-300 hover:text-red-600 transition-colors" title="Delete">
                                        <i class="fas fa-trash text-xs"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @endif
        </div>
    </div>
</div>
</div>
@endsection

@push('scripts')
<script>
function advCalcTotal() {
    var days = parseFloat(document.getElementById('advDays').value)  || 0;
    var rate = parseFloat(document.getElementById('advRate').value)  || 0;
    document.getElementById('advTotal').textContent = 'GH₵ ' + (days * rate).toFixed(2);
}
function advAutoRate() {
    var sel = document.getElementById('advStudentId');
    if (!sel || sel.selectedIndex <= 0) return;
    var dr = parseFloat(sel.options[sel.selectedIndex].dataset.rate) || 0;
    if (dr > 0) {
        document.getElementById('advRate').value = dr.toFixed(2);
        advCalcTotal();
    }
}
</script>
@endpush
