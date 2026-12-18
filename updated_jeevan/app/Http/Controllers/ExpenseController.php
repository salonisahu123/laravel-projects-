<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Expense;
use Illuminate\Support\Facades\Auth;
use App\Helpers\PermissionHelper;
use Carbon\Carbon;
use DB;

class ExpenseController extends Controller
{
    public function index(Request $request, $company)
    {
        $user = Auth::user();
        $userBank = strtolower(preg_replace('/\s+/', '', $user->blood_bank_name ?? ''));
        $companyName = strtolower(preg_replace('/\s+/', '', $company));

        // Security check
        $canViewAll = strtolower($user->is_admin) === 'admin';
        $canViewOwn = true; // All admins should at least view their own

        if (!$canViewAll && $userBank !== $companyName) {
            abort(403, 'Unauthorized action.');
        }

        // Get selected month/year for filter, default to current month
        $month = $request->input('month', date('m'));
        $year = $request->input('year', date('Y'));

        // Query Base
        $query = Expense::query();
        if (!$canViewAll) {
            $query->whereRaw("LOWER(REPLACE(blood_bank_name,' ','')) = ?", [$companyName]);
        }
        
        // 1. Full History (for sequence print and export)
        $historyQuery = clone $query;
        $expenses = $historyQuery->orderBy('expense_date', 'asc')->orderBy('id', 'asc')->get();

        // 2. Monthly Report Data
        $reportQuery = clone $query;
        $monthlyReport = $reportQuery->select('expense_date', 'expense_name', DB::raw('SUM(amount) as total_amount'))
            ->whereMonth('expense_date', $month)
            ->whereYear('expense_date', $year)
            ->groupBy('expense_date', 'expense_name')
            ->orderBy('expense_date', 'asc')
            ->get();

        // Fetch list of distinct blood banks
        $bloodBanks = \App\Models\User::select('blood_bank_name')
            ->whereNotNull('blood_bank_name')
            ->where('blood_bank_name', '!=', '')
            ->distinct()
            ->pluck('blood_bank_name');

        return view('admin-settings.expenses.index', compact('company', 'expenses', 'monthlyReport', 'month', 'year', 'canViewAll', 'bloodBanks', 'user'));
    }

    public function store(Request $request, $company)
    {
        $user = Auth::user();
        $companyName = strtolower(preg_replace('/\s+/', '', $company));
        $userBank = strtolower(preg_replace('/\s+/', '', $user->blood_bank_name ?? ''));

        $canViewAll = strtolower($user->is_admin) === 'admin';
        if (!$canViewAll && $userBank !== $companyName) {
            abort(403, 'Unauthorized action.');
        }

        $request->validate([
            'expenses.*.expense_name' => 'required|string|max:255',
            'expenses.*.amount' => 'required|numeric|min:0',
            'expenses.*.expense_date' => 'required|date',
        ]);

        $bloodBankName = $canViewAll ? $request->input('blood_bank_name', $user->blood_bank_name) : $user->blood_bank_name;
        if (empty($bloodBankName) && $canViewAll) {
             return redirect()->back()->with('error', 'Please provide a valid Blood Bank Name.');
        }

        $expenses = $request->input('expenses');
        $newExpenseIds = [];
        if (is_array($expenses)) {
            foreach ($expenses as $expense) {
                $newExpense = Expense::create([
                    'blood_bank_name' => $bloodBankName,
                    'user_name' => $user->name,
                    'expense_name' => $expense['expense_name'],
                    'amount' => $expense['amount'],
                    'expense_date' => $expense['expense_date'],
                ]);
                $newExpenseIds[] = $newExpense->id;
            }
        }

        return redirect()->back()->with('success', 'Expenses added successfully.')->with('print_vouchers', $newExpenseIds);
    }

    public function destroy(Request $request, $company, $id)
    {
        $user = Auth::user();
        $companyName = strtolower(preg_replace('/\s+/', '', $company));
        $userBank = strtolower(preg_replace('/\s+/', '', $user->blood_bank_name ?? ''));

        $canViewAll = strtolower($user->is_admin) === 'admin';
        if (!$canViewAll && $userBank !== $companyName) {
            abort(403, 'Unauthorized action.');
        }

        $expense = Expense::findOrFail($id);

        // Security check for deleting
        if (!$canViewAll && strtolower(preg_replace('/\s+/', '', $expense->blood_bank_name)) !== $userBank) {
            abort(403, 'Unauthorized to delete this record.');
        }

        $expense->delete();
        return redirect()->back()->with('success', 'Expense deleted successfully.');
    }

    public function printVoucher($company, $id)
    {
        $user = Auth::user();
        $userBank = strtolower(preg_replace('/\s+/', '', $user->blood_bank_name ?? ''));
        $companyName = strtolower(preg_replace('/\s+/', '', $company));

        $canViewAll = strtolower($user->is_admin) === 'admin';
        if (!$canViewAll && $userBank !== $companyName) {
            abort(403, 'Unauthorized action.');
        }

        $expense = Expense::findOrFail($id);

        // Security check for viewing
        if (!$canViewAll && strtolower(preg_replace('/\s+/', '', $expense->blood_bank_name)) !== $userBank) {
            abort(403, 'Unauthorized to view this record.');
        }

        $getBloodBank = \App\Models\User::whereRaw("LOWER(REPLACE(blood_bank_name, ' ', '')) = ?", [$companyName])->first();
        if (!$getBloodBank) {
            $getBloodBank = $user;
        }

        return view('admin-settings.expenses.voucher', compact('company', 'expense', 'user', 'getBloodBank'));
    }
}
