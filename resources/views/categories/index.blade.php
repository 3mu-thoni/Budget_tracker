@extends('layouts.app')
@section('title', 'Categories')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

    {{-- Create form --}}
    <div class="bg-white dark:bg-gray-900 rounded-2xl border border-gray-100 dark:border-gray-800 p-6">
        <h2 class="text-sm font-semibold text-gray-900 dark:text-white mb-5">New category</h2>

        @if($errors->any())
        <div class="mb-4 bg-red-50 dark:bg-red-950 border border-red-200 dark:border-red-800 rounded-xl p-3">
            <ul class="text-xs text-red-600 dark:text-red-400 space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <form method="POST" action="{{ route('categories.store') }}" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-medium text-gray-400 uppercase tracking-widest mb-2">Name</label>
                <input type="text" name="name" value="{{ old('name') }}"
                       placeholder="e.g. Food & Groceries"
                       class="w-full bg-gray-50 dark:bg-gray-800 border border-gray-100 dark:border-gray-700 rounded-xl px-4 py-2.5 text-sm outline-none focus:ring-2 focus:ring-indigo-300 text-gray-800 dark:text-gray-200 placeholder-gray-300 dark:placeholder-gray-600">
            </div>

            <div class="grid grid-cols-3 gap-3">
                <div>
                    <label class="block text-xs font-medium text-gray-400 uppercase tracking-widest mb-2">Type</label>
                    <select name="type"
                            class="w-full bg-gray-50 dark:bg-gray-800 border border-gray-100 dark:border-gray-700 rounded-xl px-3 py-2.5 text-sm outline-none text-gray-800 dark:text-gray-200">
                        <option value="expense" {{ old('type') === 'expense' ? 'selected' : '' }}>Expense</option>
                        <option value="income"  {{ old('type') === 'income'  ? 'selected' : '' }}>Income</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-400 uppercase tracking-widest mb-2">Color</label>
                    <input type="color" name="color" value="{{ old('color', '#6366f1') }}"
                           class="w-full h-10 rounded-xl border border-gray-100 dark:border-gray-700 cursor-pointer bg-gray-50 dark:bg-gray-800">
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-400 uppercase tracking-widest mb-2">Budget (KES)</label>
                    <input type="number" name="budget_limit" step="100" min="0"
                           value="{{ old('budget_limit') }}"
                           placeholder="Optional"
                           class="w-full bg-gray-50 dark:bg-gray-800 border border-gray-100 dark:border-gray-700 rounded-xl px-3 py-2.5 text-sm outline-none focus:ring-2 focus:ring-indigo-300 text-gray-800 dark:text-gray-200 placeholder-gray-300 dark:placeholder-gray-600">
                </div>
            </div>

            <button type="submit"
                    class="w-full bg-indigo-600 hover:bg-indigo-700 text-white py-2.5 rounded-xl text-sm font-medium transition-colors">
                Create category
            </button>
        </form>
    </div>

    {{-- Category list --}}
    <div class="bg-white dark:bg-gray-900 rounded-2xl border border-gray-100 dark:border-gray-800 p-6">
        <h2 class="text-sm font-semibold text-gray-900 dark:text-white mb-5">
            Your categories
            <span class="ml-2 text-xs font-normal text-gray-400">({{ $categories->count() }})</span>
        </h2>

        @if($categories->isEmpty())
            <div class="text-center py-10">
                <p class="text-sm text-gray-400">No categories yet.</p>
                <p class="text-xs text-gray-300 dark:text-gray-600 mt-1">Create your first one on the left.</p>
            </div>
        @else
            <div class="space-y-2">
                @foreach($categories as $cat)
                @php
                    $hasLimit = !empty($cat->budget_limit) && $cat->budget_limit > 0;
                    $pct      = $hasLimit ? $cat->budgetPercentage() : null;
                    $spent    = $hasLimit ? $cat->currentMonthSpend() : null;
                    $barColor = $pct >= 90 ? 'bg-red-400' : ($pct >= 70 ? 'bg-amber-400' : 'bg-emerald-400');
                @endphp
                <div class="flex items-center gap-3 p-3 rounded-xl hover:bg-gray-50 dark:hover:bg-gray-800 transition-colors group">
                    <span class="w-4 h-4 rounded-full shrink-0" style="background:{{ $cat->color }}"></span>

                    <div class="flex-1 min-w-0">
                        <div class="flex items-center justify-between">
                            <span class="text-sm font-medium text-gray-700 dark:text-gray-300">
                                {{ $cat->name }}
                            </span>
                            <div class="flex items-center gap-3 opacity-0 group-hover:opacity-100 transition-opacity">
                                <span class="text-xs text-gray-400">{{ $cat->transactions_count }} txns</span>
                                <form method="POST" action="{{ route('categories.destroy', $cat) }}"
                                      onsubmit="return confirm('Delete {{ $cat->name }}? This cannot be undone.')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-xs text-red-400 hover:text-red-600 transition-colors">
                                        Delete
                                    </button>
                                </form>
                            </div>
                        </div>

                        <div class="flex items-center gap-2 mt-0.5">
                            <span class="text-xs px-1.5 py-0.5 rounded-md
                                {{ $cat->type === 'income'
                                   ? 'bg-emerald-50 dark:bg-emerald-950 text-emerald-600 dark:text-emerald-400'
                                   : 'bg-red-50 dark:bg-red-950 text-red-500 dark:text-red-400' }}">
                                {{ ucfirst($cat->type) }}
                            </span>
                            @if($hasLimit)
                                <span class="text-xs text-gray-400">
                                    KES {{ number_format($spent, 0) }} / {{ number_format($cat->budget_limit, 0) }}
                                </span>
                                <span class="text-xs font-medium {{ $pct >= 90 ? 'text-red-500' : 'text-gray-400' }}">
                                    {{ $pct }}%
                                </span>
                            @endif
                        </div>

                        @if($hasLimit)
                        <div class="mt-1.5 h-1 bg-gray-100 dark:bg-gray-800 rounded-full overflow-hidden">
                            <div class="h-full rounded-full progress-bar {{ $barColor }}"
                                 style="width: {{ $pct }}%"></div>
                        </div>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>
        @endif
    </div>

</div>
@endsection