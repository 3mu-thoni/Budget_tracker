<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Http\Requests\StoreTransactionRequest;
use App\Http\Requests\UpdateTransactionRequest;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    public function index(Request $request)
    {
        $query = auth()->user()->transactions()
            ->with(['category', 'tags'])
            ->orderByDesc('date');

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->filled('month')) {
            $query->whereMonth('date', now()->parse($request->month)->month)
                  ->whereYear('date',  now()->parse($request->month)->year);
        }

        $transactions = $query->paginate(15);
        $categories   = auth()->user()->categories()->orderBy('name')->get();

        return view('transactions.index', compact('transactions', 'categories'));
    }

    public function create()
    {
        $categories = auth()->user()->categories()->orderBy('name')->get();
        $tags       = auth()->user()->tags()->orderBy('name')->get();
        return view('transactions.create', compact('categories', 'tags'));
    }

    public function store(StoreTransactionRequest $request)
    {
        $transaction = auth()->user()->transactions()->create(
            $request->validated()
        );

        if ($request->filled('tags')) {
            $transaction->tags()->sync($request->tags);
        }

        return redirect()->route('transactions.index')
            ->with('success', 'Transaction added successfully.');
    }

    public function edit(Transaction $transaction)
    {
        abort_if($transaction->user_id !== auth()->id(), 403);

        $categories = auth()->user()->categories()->orderBy('name')->get();
        $tags       = auth()->user()->tags()->orderBy('name')->get();

        return view('transactions.edit', compact('transaction', 'categories', 'tags'));
    }

    public function update(UpdateTransactionRequest $request, Transaction $transaction)
    {
        abort_if($transaction->user_id !== auth()->id(), 403);

        $transaction->update($request->validated());
        $transaction->tags()->sync($request->tags ?? []);

        return redirect()->route('transactions.index')
            ->with('success', 'Transaction updated successfully.');
    }

    public function destroy(Transaction $transaction)
    {
        abort_if($transaction->user_id !== auth()->id(), 403);

        $transaction->delete();

        return redirect()->route('transactions.index')
            ->with('success', 'Transaction deleted.');
    }

    public function export(Request $request)
{
    $query = auth()->user()->transactions()
        ->with(['category', 'tags'])
        ->orderByDesc('date');

    if ($request->filled('type')) {
        $query->where('type', $request->type);
    }

    if ($request->filled('category_id')) {
        $query->where('category_id', $request->category_id);
    }

    if ($request->filled('month')) {
        $query->whereMonth('date', now()->parse($request->month)->month)
              ->whereYear('date',  now()->parse($request->month)->year);
    }

    $transactions = $query->get();

    $filename = 'transactions-' . now()->format('Y-m-d') . '.csv';

    $headers = [
        'Content-Type'        => 'text/csv',
        'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        'Pragma'              => 'no-cache',
        'Cache-Control'       => 'must-revalidate, post-check=0, pre-check=0',
        'Expires'             => '0',
    ];

    $callback = function () use ($transactions) {
        $handle = fopen('php://output', 'w');

        // CSV Header row
        fputcsv($handle, [
            'Date',
            'Type',
            'Category',
            'Description',
            'Tags',
            'Amount (KES)',
            'Recurring',
            'Frequency',
        ]);

        // Data rows
        foreach ($transactions as $t) {
            fputcsv($handle, [
                $t->date->format('d/m/Y'),
                ucfirst($t->type),
                $t->category->name ?? '',
                $t->description ?? '',
                $t->tags->pluck('name')->join(', '),
                number_format($t->amount, 2),
                $t->is_recurring ? 'Yes' : 'No',
                $t->recurring_frequency ?? '',
            ]);
        }

        fclose($handle);
    };

    return response()->stream($callback, 200, $headers);
}
}