<?php

namespace App\Http\Controllers;

class DashboardController extends Controller
{
    public function index()
    {
        $user  = auth()->user();
        $month = now()->format('Y-m');

        $monthlyIncome = $user->transactions()
            ->income()
            ->whereRaw("DATE_FORMAT(date, '%Y-%m') = ?", [$month])
            ->sum('amount') ?? 0;

        $monthlyExpenses = $user->transactions()
            ->expense()
            ->whereRaw("DATE_FORMAT(date, '%Y-%m') = ?", [$month])
            ->sum('amount') ?? 0;

        $balance     = $monthlyIncome - $monthlyExpenses;
        $savingsRate = $monthlyIncome > 0
            ? round(($balance / $monthlyIncome) * 100, 1)
            : 0;

        // Last 6 months chart data
        $chartData = $user->transactions()
            ->selectRaw("DATE_FORMAT(date, '%Y-%m') as month, type, SUM(amount) as total")
            ->where('date', '>=', now()->subMonths(6)->startOfMonth())
            ->groupBy('month', 'type')
            ->orderBy('month')
            ->get()
            ->groupBy('month');

        // Expenses by category (pie chart)
        $expensesByCategory = $user->transactions()
            ->expense()
            ->with('category')
            ->whereRaw("DATE_FORMAT(date, '%Y-%m') = ?", [$month])
            ->selectRaw('category_id, SUM(amount) as total')
            ->groupBy('category_id')
            ->get();

        // Budget categories — only if column exists
        try {
            $budgetCategories = $user->categories()
                ->where('type', 'expense')
                ->whereNotNull('budget_limit')
                ->get();
        } catch (\Exception $e) {
            $budgetCategories = collect();
        }

        // Recurring transactions — only if column exists
        try {
            $recurringTransactions = $user->transactions()
                ->where('is_recurring', true)
                ->with('category')
                ->orderByDesc('created_at')
                ->get();
        } catch (\Exception $e) {
            $recurringTransactions = collect();
        }

        // Recent transactions
        $recentTransactions = $user->transactions()
            ->with(['category', 'tags'])
            ->orderByDesc('date')
            ->limit(8)
            ->get();

        return view('dashboard', compact(
            'monthlyIncome', 'monthlyExpenses', 'balance', 'savingsRate',
            'chartData', 'expensesByCategory', 'budgetCategories',
            'recurringTransactions', 'recentTransactions'
        ));
    }
}