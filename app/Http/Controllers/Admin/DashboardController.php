<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Expense;
use App\Models\Order;
use App\Models\Product;
use App\Models\Transaction;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $completedOrders = Order::where('status', 'completed');
        $income = (float) Transaction::sum('total_price') + (float) $completedOrders->sum('total');
        $expenses = (float) Expense::sum('amount');
        $monthlyIncome = array_fill(1, 12, 0);
        $monthlyExpenses = array_fill(1, 12, 0);

        foreach (Transaction::whereYear('transaction_date', now()->year)->get() as $transaction) {
            $month = Carbon::parse($transaction->transaction_date)->month;
            $monthlyIncome[$month] += (float) $transaction->total_price;
        }

        foreach (Order::where('status', 'completed')->whereYear('created_at', now()->year)->get() as $order) {
            $month = Carbon::parse($order->created_at)->month;
            $monthlyIncome[$month] += (float) $order->total;
        }

        foreach (Expense::whereYear('expense_date', now()->year)->get() as $expense) {
            $month = Carbon::parse($expense->expense_date)->month;
            $monthlyExpenses[$month] += (float) $expense->amount;
        }

        return view('admin.dashboard', [
            'income' => $income,
            'expenses' => $expenses,
            'balance' => $income - $expenses,
            'transactionCount' => Transaction::count() + Order::count(),
            'productCount' => Product::count(),
            'chartLabels' => ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'],
            'incomeByMonth' => array_values($monthlyIncome),
            'expensesByMonth' => array_values($monthlyExpenses),
            'recentTransactions' => Transaction::with('product')->latest('transaction_date')->take(5)->get(),
            'recentOrders' => Order::latest()->take(5)->get(),
        ]);
    }
}
