@extends('layouts.app')
@section('title', 'Transactions')

@section('content')

{{-- Header --}}
<div class="flex flex-wrap justify-between items-center gap-3 mb-6">
    <h1 class="text-xl sm:text-2xl font-bold text-gray-800 dark:text-white">Transactions</h1>
    <div class="flex items-center gap-2">
        <a href="{{ route('transactions.export', request()->query()) }}"
           class="flex items-center gap-2 bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-700
                  text-gray-600 dark:text-gray-300 text-sm font-medium px-3 py-2 rounded-xl
                  hover:bg-gray-50 dark:hover:bg-gray-800 transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                      d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
            </svg>
            <span class="hidden sm:inline">Export CSV</span>
        </a>
        <a href="{{ route('transactions.create') }}"
           class="flex items-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white
                  text-sm font-medium px-4 py-2 rounded-xl transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            <span class="hidden sm:inline">Add transaction</span>
        </a>
    </div>
</div>

{{-- Filters --}}
<form method="GET"
      class="flex flex-wrap gap-2 mb-6 bg-white dark:bg-gray-900
             border border-gray-100 dark:border-gray-800 rounded-2xl p-4">
    <select name="type"
            class="bg-gray-50 dark:bg-gray-800 border border-gray-100 dark:border-gray-700
                   rounded-xl px-3 py-2 text-sm text-gray-700 dark:text-gray-300 outline-none
                   focus:ring-2 focus:ring-indigo-300">
        <option value="">All types</option>
        <option value="income"  {{ request('type') === 'income'  ? 'selected' : '' }}>Income</option>
        <option value="expense" {{ request('type') === 'expense' ? 'selected' : '' }}>Expense</option>
    </select>

    <select name="category_id"
            class="bg-gray-50 dark:bg-gray-800 border border-gray-100 dark:border-gray-700
                   rounded-xl px-3 py-2 text-sm text-gray-700 dark:text-gray-300 outline-none
                   focus:ring-2 focus:ring-indigo-300">
        <option value="">All categories</option>
        @foreach($categories as $cat)
            <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>
                {{ $cat->name }}
            </option>
        @endforeach
    </select>

    <input type="month" name="month" value="{{ request('month') }}"
           class="bg-gray-50 dark:bg-gray-800 border border-gray-100 dark:border-gray-700
                  rounded-xl px-3 py-2 text-sm text-gray-700 dark:text-gray-300 outline-none
                  focus:ring-2 focus:ring-indigo-300">

    <button type="submit"
            class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-xl text-sm font-medium transition-colors">
        Filter
    </button>

    @if(request()->hasAny(['type','category_id','month']))
    <a href="{{ route('transactions.index') }}"
       class="flex items-center gap-1 text-sm text-gray-400 hover:text-gray-600 dark:hover:text-gray-300 px-2 py-2">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
        </svg>
        Clear
    </a>
    @endif
</form>

{{-- Summary bar (shows totals for current filter) --}}
@php
    $filteredIncome   = $transactions->sum(fn($t) => $t->type === 'income'  ? $t->amount : 0);
    $filteredExpenses = $transactions->sum(fn($t) => $t->type === 'expense' ? $t->amount : 0);
@endphp
@if($transactions->total() > 0)
<div class="grid grid-cols-3 gap-3 mb-6">
    <div class="bg-emerald-50 dark:bg-emerald-950 rounded-xl px-4 py-3 border border-emerald-100 dark:border-emerald-900">
        <p class="text-xs text-emerald-600 dark:text-emerald-400 font-medium mb-0.5">Income</p>
        <p class="mono text-sm font-semibold text-emerald-700 dark:text-emerald-300">
            KES {{ number_format($filteredIncome, 2) }}
        </p>
    </div>
    <div class="bg-red-50 dark:bg-red-950 rounded-xl px-4 py-3 border border-red-100 dark:border-red-900">
        <p class="text-xs text-red-500 dark:text-red-400 font-medium mb-0.5">Expenses</p>
        <p class="mono text-sm font-semibold text-red-600 dark:text-red-300">
            KES {{ number_format($filteredExpenses, 2) }}
        </p>
    </div>
    <div class="bg-indigo-50 dark:bg-indigo-950 rounded-xl px-4 py-3 border border-indigo-100 dark:border-indigo-900">
        <p class="text-xs text-indigo-500 dark:text-indigo-400 font-medium mb-0.5">Net</p>
        <p class="mono text-sm font-semibold {{ ($filteredIncome - $filteredExpenses) >= 0 ? 'text-indigo-600 dark:text-indigo-300' : 'text-red-500' }}">
            KES {{ number_format($filteredIncome - $filteredExpenses, 2) }}
        </p>
    </div>
</div>
@endif

{{-- Transactions Table --}}
<div class="bg-white dark:bg-gray-900 rounded-2xl border border-gray-100 dark:border-gray-800 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full min-w-[640px] text-sm">
            <thead class="bg-gray-50 dark:bg-gray-800/50">
                <tr>
                    <th class="px-5 py-3 text-left text-xs font-medium text-gray-400 dark:text-gray-500 uppercase tracking-widest">
                        Transaction
                    </th>
                    <th class="px-5 py-3 text-left text-xs font-medium text-gray-400 dark:text-gray-500 uppercase tracking-widest hidden md:table-cell">
                        Date
                    </th>
                    <th class="px-5 py-3 text-left text-xs font-medium text-gray-400 dark:text-gray-500 uppercase tracking-widest hidden lg:table-cell">
                        Tags
                    </th>
                    <th class="px-5 py-3 text-right text-xs font-medium text-gray-400 dark:text-gray-500 uppercase tracking-widest">
                        Amount
                    </th>
                    <th class="px-5 py-3 text-right text-xs font-medium text-gray-400 dark:text-gray-500 uppercase tracking-widest">
                        Actions
                    </th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50 dark:divide-gray-800">
            @forelse($transactions as $t)
            <tr class="hover:bg-gray-50 dark:hover:bg-gray-800/50 transition-colors group">

                {{-- Transaction info --}}
                <td class="px-5 py-3.5">
                    <div class="flex items-center gap-3">
                        <span class="w-9 h-9 rounded-xl flex items-center justify-center shrink-0"
                              style="background:{{ $t->category->color }}22">
                            <span class="w-3 h-3 rounded-full"
                                  style="background:{{ $t->category->color }}"></span>
                        </span>
                        <div class="min-w-0">
                            <p class="font-medium text-gray-800 dark:text-gray-200 truncate">
                                {{ $t->description ?? $t->category->name }}
                            </p>
                            <div class="flex items-center gap-1.5 mt-0.5">
                                <span class="text-xs px-1.5 py-0.5 rounded-md font-medium
                                             {{ $t->type === 'income'
                                                ? 'bg-emerald-50 dark:bg-emerald-950 text-emerald-600 dark:text-emerald-400'
                                                : 'bg-red-50 dark:bg-red-950 text-red-500 dark:text-red-400' }}">
                                    {{ ucfirst($t->type) }}
                                </span>
                                <span class="text-xs text-gray-400 truncate">{{ $t->category->name }}</span>
                                @if($t->is_recurring)
                                <span class="text-xs px-1.5 py-0.5 rounded-md bg-indigo-50 dark:bg-indigo-950 text-indigo-500 dark:text-indigo-400 font-medium">
                                    ↻ {{ ucfirst($t->recurring_frequency) }}
                                </span>
                                @endif
                            </div>
                        </div>
                    </div>
                </td>

                {{-- Date --}}
                <td class="px-5 py-3.5 text-xs text-gray-400 dark:text-gray-500 whitespace-nowrap hidden md:table-cell">
                    {{ $t->date->format('d M Y') }}
                </td>

                {{-- Tags --}}
                <td class="px-5 py-3.5 hidden lg:table-cell">
                    <div class="flex flex-wrap gap-1">
                        @foreach($t->tags as $tag)
                        <span class="text-xs bg-gray-100 dark:bg-gray-800 text-gray-500 dark:text-gray-400
                                     px-2 py-0.5 rounded-full">
                            {{ $tag->name }}
                        </span>
                        @endforeach
                    </div>
                </td>

                {{-- Amount --}}
                <td class="px-5 py-3.5 text-right whitespace-nowrap">
                    <span class="mono font-semibold
                                 {{ $t->type === 'income'
                                    ? 'text-emerald-600 dark:text-emerald-400'
                                    : 'text-red-500 dark:text-red-400' }}">
                        {{ $t->type === 'income' ? '+' : '-' }}KES {{ number_format($t->amount, 2) }}
                    </span>
                </td>

                {{-- Actions --}}
                <td class="px-5 py-3.5 text-right whitespace-nowrap">
                    <div class="flex items-center justify-end gap-2 opacity-60 group-hover:opacity-100 transition-opacity">
                        <a href="{{ route('transactions.edit', $t) }}"
                           class="text-xs text-indigo-500 hover:text-indigo-700 dark:hover:text-indigo-300
                                  font-medium hover:underline">
                            Edit
                        </a>
                        <span class="text-gray-200 dark:text-gray-700">|</span>
                        <form method="POST" action="{{ route('transactions.destroy', $t) }}"
                              onsubmit="return confirm('Delete this transaction?')">
                            @csrf @method('DELETE')
                            <button type="submit"
                                    class="text-xs text-red-400 hover:text-red-600 dark:hover:text-red-300
                                           font-medium hover:underline">
                                Delete
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="px-5 py-14 text-center">
                    <p class="text-sm text-gray-400 mb-2">No transactions found.</p>
                    @if(request()->hasAny(['type','category_id','month']))
                        <a href="{{ route('transactions.index') }}"
                           class="text-xs text-indigo-500 hover:underline">Clear filters</a>
                    @else
                        <a href="{{ route('transactions.create') }}"
                           class="text-xs text-indigo-500 hover:underline">Add your first transaction →</a>
                    @endif
                </td>
            </tr>
            @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    @if($transactions->hasPages())
    <div class="px-5 py-4 border-t border-gray-50 dark:border-gray-800">
        {{ $transactions->withQueryString()->links() }}
    </div>
    @endif
</div>

@endsection