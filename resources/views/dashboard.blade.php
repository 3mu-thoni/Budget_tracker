@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')

{{-- Stat Cards --}}
<div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4 mb-6">
    @php
        $stats = [
            ['label' => 'Income',       'value' => $monthlyIncome,   'prefix' => '+', 'color' => 'text-emerald-600 dark:text-emerald-400', 'bg' => 'bg-emerald-50 dark:bg-emerald-950'],
            ['label' => 'Expenses',     'value' => $monthlyExpenses, 'prefix' => '-', 'color' => 'text-red-500 dark:text-red-400',         'bg' => 'bg-red-50 dark:bg-red-950'],
            ['label' => 'Balance',      'value' => $balance,         'prefix' => '',  'color' => $balance >= 0 ? 'text-indigo-600 dark:text-indigo-400' : 'text-red-500 dark:text-red-400', 'bg' => 'bg-indigo-50 dark:bg-indigo-950'],
            ['label' => 'Savings rate', 'value' => $savingsRate,     'prefix' => '',  'color' => 'text-violet-600 dark:text-violet-400',   'bg' => 'bg-violet-50 dark:bg-violet-950', 'suffix' => '%'],
        ]
    @endphp

    @foreach($stats as $stat)
    <div class="bg-white dark:bg-gray-900 rounded-2xl border border-gray-100 dark:border-gray-800 p-4 sm:p-5 hover-lift">
        <p class="text-xs font-medium text-gray-400 dark:text-gray-500 uppercase tracking-widest mb-2 truncate">
            {{ $stat['label'] }}
        </p>
        <p class="mono text-lg sm:text-2xl font-semibold {{ $stat['color'] }} truncate">
            @if(isset($stat['suffix']))
                {{ $stat['value'] }}{{ $stat['suffix'] }}
            @else
                {{ $stat['prefix'] }}KES {{ number_format(abs($stat['value']), 2) }}
            @endif
        </p>
        <p class="text-xs text-gray-400 dark:text-gray-600 mt-1">{{ now()->format('F Y') }}</p>
    </div>
    @endforeach
</div>

{{-- Charts Row --}}
<div class="grid grid-cols-1 lg:grid-cols-3 gap-4 mb-6">

    {{-- Bar chart --}}
    <div class="lg:col-span-2 bg-white dark:bg-gray-900 rounded-2xl border border-gray-100 dark:border-gray-800 p-5">
        <div class="flex items-center justify-between mb-4">
            <div>
                <h2 class="text-sm font-semibold text-gray-900 dark:text-white">Income vs Expenses</h2>
                <p class="text-xs text-gray-400 dark:text-gray-500">Last 6 months</p>
            </div>
        </div>
        <div class="relative">
            <canvas id="barChart" height="160"></canvas>
            @if($chartData->isEmpty())
                <div class="absolute inset-0 flex items-center justify-center">
                    <p class="text-sm text-gray-400">No data yet. Add some transactions.</p>
                </div>
            @endif
        </div>
    </div>

    {{-- Pie chart --}}
    <div class="bg-white dark:bg-gray-900 rounded-2xl border border-gray-100 dark:border-gray-800 p-5">
        <h2 class="text-sm font-semibold text-gray-900 dark:text-white mb-1">Spending breakdown</h2>
        <p class="text-xs text-gray-400 dark:text-gray-500 mb-4">{{ now()->format('F') }}</p>
        <div class="relative">
            <canvas id="pieChart" height="180"></canvas>
            @if($expensesByCategory->isEmpty())
                <div class="absolute inset-0 flex items-center justify-center">
                    <p class="text-xs text-gray-400 text-center">No expenses this month.</p>
                </div>
            @endif
        </div>
    </div>
</div>

{{-- Budget Limits + Recurring --}}
<div class="grid grid-cols-1 lg:grid-cols-2 gap-4 mb-6">

    {{-- Budget limits --}}
    <div class="bg-white dark:bg-gray-900 rounded-2xl border border-gray-100 dark:border-gray-800 p-5">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-sm font-semibold text-gray-900 dark:text-white">Budget limits</h2>
            <a href="{{ route('categories.index') }}"
               class="text-xs text-indigo-500 hover:text-indigo-600 dark:hover:text-indigo-400 hover:underline">
               Manage
            </a>
        </div>

        @forelse($budgetCategories as $cat)
        @php
            $pct      = $cat->budgetPercentage();
            $spent    = $cat->currentMonthSpend();
            $barColor = $pct >= 90 ? 'bg-red-500' : ($pct >= 70 ? 'bg-amber-400' : 'bg-emerald-500');
            $textColor = $pct >= 90 ? 'text-red-500' : 'text-gray-400 dark:text-gray-500';
        @endphp
        <div class="mb-4 last:mb-0">
            <div class="flex justify-between items-center mb-1.5">
                <div class="flex items-center gap-2 min-w-0">
                    <span class="w-2.5 h-2.5 rounded-full shrink-0" style="background:{{ $cat->color }}"></span>
                    <span class="text-sm font-medium text-gray-700 dark:text-gray-300 truncate">{{ $cat->name }}</span>
                </div>
                <div class="text-right shrink-0 ml-2">
                    <span class="mono text-xs text-gray-500 dark:text-gray-400">
                        KES {{ number_format($spent, 0) }} / {{ number_format($cat->budget_limit, 0) }}
                    </span>
                    <span class="text-xs font-semibold ml-1 {{ $textColor }}">{{ $pct }}%</span>
                </div>
            </div>
            <div class="h-1.5 bg-gray-100 dark:bg-gray-800 rounded-full overflow-hidden">
                <div class="h-full rounded-full progress-bar {{ $barColor }}" style="width:{{ $pct }}%"></div>
            </div>
        </div>
        @empty
        <div class="py-6 text-center">
            <p class="text-sm text-gray-400">No budget limits set yet.</p>
            <a href="{{ route('categories.index') }}"
               class="text-xs text-indigo-500 hover:underline mt-1 inline-block">
               Add a budget limit →
            </a>
        </div>
        @endforelse
    </div>

    {{-- Recurring transactions --}}
    <div class="bg-white dark:bg-gray-900 rounded-2xl border border-gray-100 dark:border-gray-800 p-5">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-sm font-semibold text-gray-900 dark:text-white">Recurring</h2>
            <a href="{{ route('transactions.create') }}"
               class="text-xs text-indigo-500 hover:text-indigo-600 dark:hover:text-indigo-400 hover:underline">
               + Add
            </a>
        </div>

        @forelse($recurringTransactions as $t)
        <div class="flex items-center justify-between py-2.5
                    border-b border-gray-50 dark:border-gray-800 last:border-0">
            <div class="flex items-center gap-3 min-w-0">
                <span class="w-8 h-8 rounded-lg flex items-center justify-center shrink-0"
                      style="background:{{ $t->category->color }}22">
                    <span class="w-2.5 h-2.5 rounded-full"
                          style="background:{{ $t->category->color }}"></span>
                </span>
                <div class="min-w-0">
                    <p class="text-sm font-medium text-gray-700 dark:text-gray-300 truncate">
                        {{ $t->description ?? $t->category->name }}
                    </p>
                    <p class="text-xs text-gray-400 capitalize">{{ $t->recurring_frequency }}</p>
                </div>
            </div>
            <span class="mono text-sm font-semibold shrink-0 ml-2
                         {{ $t->type === 'income' ? 'text-emerald-600 dark:text-emerald-400' : 'text-red-500' }}">
                {{ $t->type === 'income' ? '+' : '-' }}KES {{ number_format($t->amount, 2) }}
            </span>
        </div>
        @empty
        <div class="py-6 text-center">
            <p class="text-sm text-gray-400">No recurring transactions yet.</p>
        </div>
        @endforelse
    </div>
</div>

{{-- Recent Transactions --}}
<div class="bg-white dark:bg-gray-900 rounded-2xl border border-gray-100 dark:border-gray-800 overflow-hidden">
    <div class="flex items-center justify-between px-5 py-4 border-b border-gray-50 dark:border-gray-800">
        <h2 class="text-sm font-semibold text-gray-900 dark:text-white">Recent transactions</h2>
        <a href="{{ route('transactions.index') }}"
           class="text-xs text-indigo-500 hover:underline">View all</a>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full min-w-[480px]">
            <tbody class="divide-y divide-gray-50 dark:divide-gray-800">
            @forelse($recentTransactions as $t)
            <tr class="hover:bg-gray-50 dark:hover:bg-gray-800/50 transition-colors">
                <td class="px-5 py-3.5">
                    <div class="flex items-center gap-3">
                        <span class="w-8 h-8 rounded-lg flex items-center justify-center shrink-0"
                              style="background:{{ $t->category->color }}22">
                            <span class="w-2.5 h-2.5 rounded-full"
                                  style="background:{{ $t->category->color }}"></span>
                        </span>
                        <div class="min-w-0">
                            <p class="text-sm font-medium text-gray-800 dark:text-gray-200 truncate">
                                {{ $t->description ?? $t->category->name }}
                            </p>
                            <p class="text-xs text-gray-400 truncate">{{ $t->category->name }}</p>
                        </div>
                    </div>
                </td>
                <td class="px-5 py-3.5 text-xs text-gray-400 whitespace-nowrap hidden sm:table-cell">
                    {{ $t->date->format('d M Y') }}
                </td>
                <td class="px-5 py-3.5 text-right whitespace-nowrap">
                    <span class="mono text-sm font-semibold
                                 {{ $t->type === 'income'
                                    ? 'text-emerald-600 dark:text-emerald-400'
                                    : 'text-red-500' }}">
                        {{ $t->type === 'income' ? '+' : '-' }}KES {{ number_format($t->amount, 2) }}
                    </span>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="3" class="px-5 py-10 text-center text-sm text-gray-400">
                    No transactions yet.
                    <a href="{{ route('transactions.create') }}" class="text-indigo-500 hover:underline ml-1">
                        Add your first one →
                    </a>
                </td>
            </tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>

@push('scripts')
<script>
const isDark    = document.documentElement.classList.contains('dark');
const gridColor = isDark ? 'rgba(255,255,255,0.05)' : 'rgba(0,0,0,0.04)';
const textColor = isDark ? '#9ca3af' : '#6b7280';

Chart.defaults.font.family = "'DM Sans', sans-serif";
Chart.defaults.font.size   = 12;

const chartData = @json($chartData);
const months    = Object.keys(chartData);
const income    = months.map(m => chartData[m].find(r => r.type === 'income')?.total  ?? 0);
const expenses  = months.map(m => chartData[m].find(r => r.type === 'expense')?.total ?? 0);

new Chart(document.getElementById('barChart'), {
    type: 'bar',
    data: {
        labels: months,
        datasets: [
            {
                label: 'Income',
                data: income,
                backgroundColor: '#10b981',
                borderRadius: 6,
                borderSkipped: false,
            },
            {
                label: 'Expenses',
                data: expenses,
                backgroundColor: '#f43f5e',
                borderRadius: 6,
                borderSkipped: false,
            },
        ]
    },
    options: {
        responsive: true,
        plugins: {
            legend: {
                position: 'bottom',
                labels: { color: textColor, usePointStyle: true, pointStyleWidth: 8 }
            },
            tooltip: {
                callbacks: {
                    label: ctx => ' KES ' + Number(ctx.raw).toLocaleString('en-KE', { minimumFractionDigits: 2 })
                }
            }
        },
        scales: {
            x: {
                grid:  { color: gridColor },
                ticks: { color: textColor }
            },
            y: {
                grid:  { color: gridColor },
                ticks: {
                    color: textColor,
                    callback: v => 'KES ' + Number(v).toLocaleString()
                }
            }
        }
    }
});

const catData = @json($expensesByCategory);
if (catData.length > 0) {
    new Chart(document.getElementById('pieChart'), {
        type: 'doughnut',
        data: {
            labels: catData.map(c => c.category?.name ?? 'Other'),
            datasets: [{
                data:            catData.map(c => c.total),
                backgroundColor: catData.map(c => c.category?.color ?? '#ccc'),
                borderWidth:     0,
                hoverOffset:     6,
            }]
        },
        options: {
            responsive: true,
            cutout: '72%',
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: { color: textColor, usePointStyle: true, pointStyleWidth: 8 }
                },
                tooltip: {
                    callbacks: {
                        label: ctx => ' KES ' + Number(ctx.raw).toLocaleString('en-KE', { minimumFractionDigits: 2 })
                    }
                }
            }
        }
    });
}
</script>
@endpush

@endsection
