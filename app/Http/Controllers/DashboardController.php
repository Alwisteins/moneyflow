<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaction;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $recentTransactions = $user->transactions()
            ->orderByDesc('created_at')
            ->limit(6)
            ->get();

        // total balance: income - expense
        $income = (float) $user->transactions()->where('type', 'income')->sum('amount');
        $expense = (float) $user->transactions()->where('type', 'expense')->sum('amount');
        $balance = $income - $expense;

        // total income for "Total Income" card
        $totalIncome = $income;

        // percentage change from last month (simple example)
        $lastMonthIncome = (float) $user->transactions()
            ->where('type', 'income')
            ->whereBetween('created_at', [
                now()->subMonth()->startOfMonth(),
                now()->subMonth()->endOfMonth()
            ])->sum('amount');

        $incomeChange = 0;
        if ($lastMonthIncome > 0) {
            $incomeChange = round((($totalIncome - $lastMonthIncome) / $lastMonthIncome) * 100);
        } elseif ($totalIncome > 0) {
            $incomeChange = 100;
        }

        return view('dashboard.index', compact(
            'recentTransactions',
            'balance',
            'totalIncome',
            'incomeChange'
        ));
    }

    public function storeTransaction(Request $request)
    {
        $data = $request->validate([
            'type' => 'required|in:income,expense',
            'amount' => 'required|numeric|min:0.01',
            'description' => 'nullable|string|max:255'
        ]);

        $data['user_id'] = Auth::id();

        \App\Models\Transaction::create($data);

        return redirect()->route('dashboard')->with('success', 'Transaction added successfully.');
    }
}
