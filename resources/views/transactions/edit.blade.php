@extends('layouts.app')
@section('title', 'Edit Transaction')

@section('content')
<div class="max-w-2xl mx-auto" x-data="{
    type: '{{ old('type', $transaction->type) }}',
    amount: '{{ old('amount', $transaction->amount) }}',
    isRecurring: {{ old('is_recurring', $transaction->is_recurring) ? 'true' : 'false' }},
    formatted: '{{ number_format(old('amount', $transaction->amount), 2) }}',
    formatAmount(val) {
        let raw = val.replace(/[^0-9.]/g, '');
        let parts = raw.split('.');
        parts[0] = parts[0].replace(/\B(?=(\d{3})+(?!\d))/g, ',');
        if (parts[1]) parts[1] = parts[1].slice(0, 2);
        this.formatted = parts.join('.');
        this.amount = raw;
    }
}">

    {{-- Type Toggle --}}
    <div class="flex gap-3 mb-6">
        <button type="button" @click="type = 'expense'"
                :class="type === 'expense' ? 'bg-red-500 text-white border-red-500' : 'bg-white dark:bg-gray-900 text-gray-500 border-gray-200 dark:border-gray-700 hover:border-red-300'"
                class="flex-1 py-3 rounded-2xl border-2 font-semibold text-sm transition-all">
            Expense
        </button>
        <button type="button" @click="type = 'income'"
                :class="type === 'income' ? 'bg-emerald-500 text-white border-emerald-500' : 'bg-white dark:bg-gray-900 text-gray-500 border-gray-200 dark:border-gray-700 hover:border-emerald-300'"
                class="flex-1 py-3 rounded-2xl border-2 font-semibold text-sm transition-all">
            Income
        </button>
    </div>

    <form method="POST" action="{{ route('transactions.update', ['transaction' => $transaction->id]) }}" class="space-y-5">
        @csrf
        @method('PUT')
        <input type="hidden" name="type"   id="hidden-type"   value="{{ old('type', $transaction->type) }}">
       <input type="hidden" name="amount" id="hidden-amount" value="{{ old('amount', $transaction->amount) }}">
         

       <div class="max-w-2xl mx-auto" x-data="{
    type: '{{ old('type', $transaction->type) }}',
    amount: '{{ old('amount', $transaction->amount) }}',
    isRecurring: {{ old('is_recurring', $transaction->is_recurring) ? 'true' : 'false' }},
    formatted: '{{ number_format(old('amount', $transaction->amount), 2) }}',
    setType(t) {
        this.type = t;
        document.getElementById('hidden-type').value = t;
    },
    formatAmount(val) {
        let raw = val.replace(/[^0-9.]/g, '');
        let parts = raw.split('.');
        parts[0] = parts[0].replace(/\B(?=(\d{3})+(?!\d))/g, ',');
        if (parts[1]) parts[1] = parts[1].slice(0, 2);
        this.formatted = parts.join('.');
        this.amount = raw;
        document.getElementById('hidden-amount').value = raw;
    }
}">
        {{-- Amount --}}
        <div class="bg-white dark:bg-gray-900 rounded-2xl border border-gray-100 dark:border-gray-800 p-6">
            <label class="block text-xs font-medium text-gray-400 uppercase tracking-widest mb-3">Amount</label>
            <div class="flex items-baseline gap-3">
                <span class="text-2xl font-semibold text-gray-300 dark:text-gray-600">KES</span>
                <input type="text" inputmode="decimal" placeholder="0.00"
                       x-model="formatted"
                       @input="formatAmount($event.target.value)"
                       class="amount-field flex-1 bg-transparent border-none outline-none text-gray-900 dark:text-white placeholder-gray-200 dark:placeholder-gray-700"
                       :class="type === 'income' ? 'text-emerald-600 dark:text-emerald-400' : 'text-red-500'">
            </div>
            <div class="mt-3 pt-3 border-t border-gray-50 dark:border-gray-800 flex items-center gap-2">
                <span class="text-xs text-gray-400"
                      x-text="amount ? 'KES ' + parseFloat(amount).toLocaleString('en-KE', {minimumFractionDigits:2}) + ' will be recorded as ' + type : 'Enter an amount above'">
                </span>
            </div>
            @error('amount')<p class="text-red-500 text-xs mt-2">{{ $message }}</p>@enderror
        </div>

        {{-- Category --}}
        <div class="bg-white dark:bg-gray-900 rounded-2xl border border-gray-100 dark:border-gray-800 p-6">
            <label class="block text-xs font-medium text-gray-400 uppercase tracking-widest mb-4">Category</label>
            <input type="hidden" name="category_id" id="category_id"
                   value="{{ old('category_id', $transaction->category_id) }}">
            <div class="grid grid-cols-4 gap-2" id="category-grid">
                @foreach($categories as $cat)
                <button type="button"
                        onclick="selectCategory({{ $cat->id }}, '{{ $cat->color }}')"
                        id="cat-{{ $cat->id }}"
                        class="cat-btn flex flex-col items-center gap-1.5 p-3 rounded-xl border border-gray-100 dark:border-gray-800 hover:border-gray-300 dark:hover:border-gray-600 transition-all">
                    <span class="w-4 h-4 rounded-full" style="background:{{ $cat->color }}"></span>
                    <span class="text-xs font-medium text-gray-600 dark:text-gray-400 text-center leading-tight">
                        {{ $cat->name }}
                    </span>
                </button>
                @endforeach
            </div>
            @error('category_id')<p class="text-red-500 text-xs mt-2">{{ $message }}</p>@enderror
        </div>

        {{-- Date & Description --}}
        <div class="bg-white dark:bg-gray-900 rounded-2xl border border-gray-100 dark:border-gray-800 p-6 grid grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-medium text-gray-400 uppercase tracking-widest mb-2">Date</label>
                <input type="date" name="date"
                       value="{{ old('date', $transaction->date->format('Y-m-d')) }}"
                       class="w-full bg-gray-50 dark:bg-gray-800 border border-gray-100 dark:border-gray-700 rounded-xl px-3 py-2.5 text-sm text-gray-800 dark:text-gray-200 outline-none focus:ring-2 focus:ring-indigo-300">
                @error('date')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-400 uppercase tracking-widest mb-2">Description</label>
                <input type="text" name="description"
                       value="{{ old('description', $transaction->description) }}"
                       placeholder="e.g. Lunch at Java"
                       class="w-full bg-gray-50 dark:bg-gray-800 border border-gray-100 dark:border-gray-700 rounded-xl px-3 py-2.5 text-sm text-gray-800 dark:text-gray-200 outline-none focus:ring-2 focus:ring-indigo-300 placeholder-gray-300 dark:placeholder-gray-600">
            </div>
        </div>

        {{-- Tags --}}
        @if($tags->count())
        <div class="bg-white dark:bg-gray-900 rounded-2xl border border-gray-100 dark:border-gray-800 p-6">
            <label class="block text-xs font-medium text-gray-400 uppercase tracking-widest mb-3">Tags</label>
            <div class="flex flex-wrap gap-2">
                @foreach($tags as $tag)
                <label class="cursor-pointer">
                    <input type="checkbox" name="tags[]" value="{{ $tag->id }}" class="sr-only peer"
                           {{ in_array($tag->id, old('tags', $transaction->tags->pluck('id')->toArray())) ? 'checked' : '' }}>
                    <span class="inline-block px-3 py-1.5 rounded-full text-xs font-medium border border-gray-200 dark:border-gray-700 text-gray-500 dark:text-gray-400 peer-checked:bg-indigo-50 dark:peer-checked:bg-indigo-950 peer-checked:border-indigo-300 dark:peer-checked:border-indigo-700 peer-checked:text-indigo-600 dark:peer-checked:text-indigo-400 transition-all cursor-pointer">
                        {{ $tag->name }}
                    </span>
                </label>
                @endforeach
            </div>
        </div>
        @endif

        {{-- Recurring --}}
        <div class="bg-white dark:bg-gray-900 rounded-2xl border border-gray-100 dark:border-gray-800 p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-800 dark:text-gray-200">Recurring transaction</p>
                    <p class="text-xs text-gray-400 mt-0.5">Repeat this transaction automatically</p>
                </div>
                <button type="button" @click="isRecurring = !isRecurring"
                        :class="isRecurring ? 'bg-indigo-600' : 'bg-gray-200 dark:bg-gray-700'"
                        class="relative w-11 h-6 rounded-full transition-colors duration-200">
                    <span :class="isRecurring ? 'translate-x-6' : 'translate-x-1'"
                          class="absolute top-1 w-4 h-4 bg-white rounded-full shadow transition-transform duration-200">
                    </span>
                </button>
            </div>
            <input type="hidden" name="is_recurring" :value="isRecurring ? '1' : '0'">

            <div x-show="isRecurring" x-transition
                 class="mt-4 pt-4 border-t border-gray-50 dark:border-gray-800 grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-medium text-gray-400 uppercase tracking-widest mb-2">Frequency</label>
                    <select name="recurring_frequency"
                            class="w-full bg-gray-50 dark:bg-gray-800 border border-gray-100 dark:border-gray-700 rounded-xl px-3 py-2.5 text-sm text-gray-800 dark:text-gray-200 outline-none focus:ring-2 focus:ring-indigo-300">
                        @foreach(['daily','weekly','monthly','yearly'] as $freq)
                        <option value="{{ $freq }}"
                                {{ old('recurring_frequency', $transaction->recurring_frequency) === $freq ? 'selected' : '' }}>
                            {{ ucfirst($freq) }}
                        </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-400 uppercase tracking-widest mb-2">Ends on</label>
                    <input type="date" name="recurring_ends_at"
                           value="{{ old('recurring_ends_at', $transaction->recurring_ends_at?->format('Y-m-d')) }}"
                           class="w-full bg-gray-50 dark:bg-gray-800 border border-gray-100 dark:border-gray-700 rounded-xl px-3 py-2.5 text-sm text-gray-800 dark:text-gray-200 outline-none focus:ring-2 focus:ring-indigo-300">
                </div>
            </div>
        </div>

        {{-- Submit --}}
        <button type="submit"
                class="w-full py-4 rounded-2xl font-semibold text-white transition-all text-sm tracking-wide"
                :class="type === 'income' ? 'bg-emerald-500 hover:bg-emerald-600' : 'bg-red-500 hover:bg-red-600'">
            Update transaction
        </button>

        <a href="{{ route('transactions.index') }}"
           class="block text-center text-sm text-gray-400 hover:text-gray-600 dark:hover:text-gray-300 py-2">
            Cancel
        </a>
    </form>
</div>

<script>
function selectCategory(id, color) {
    document.getElementById('category_id').value = id;
    document.querySelectorAll('.cat-btn').forEach(btn => {
        btn.style.borderColor = '';
        btn.style.background  = '';
    });
    const btn = document.getElementById('cat-' + id);
    if (btn) {
        btn.style.borderColor = color;
        btn.style.background  = color + '15';
    }
}

// Pre-select the existing category on page load
document.addEventListener('DOMContentLoaded', function () {
    const currentCatId = {{ old('category_id', $transaction->category_id) }};
    const currentColor = '{{ old('category_color', $transaction->category->color ?? '#6366f1') }}';
    if (currentCatId) selectCategory(currentCatId, currentColor);
});
</script>
@endsection