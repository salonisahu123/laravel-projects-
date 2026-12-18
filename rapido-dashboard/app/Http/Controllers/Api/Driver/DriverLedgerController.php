<?php

namespace App\Http\Controllers\Api\Driver;

use App\Http\Controllers\Controller;
use App\Models\Driver;
use App\Models\DriverExpense;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DriverLedgerController extends Controller
{
    /**
     * Fetches daily fuel, toll, and maintenance expense records.
     * GET /api/v1/driver/tools/ledger
     */
    public function index(): JsonResponse
    {
        /** @var Driver $driver */
        $driver = auth('driver-api')->user();

        // Seed demo expenses if empty for driver
        if (DriverExpense::where('driver_id', $driver->id)->count() === 0) {
            DriverExpense::create([
                'driver_id' => $driver->id,
                'category' => 'Fuel',
                'amount' => 600.00,
                'notes' => 'Total Oil Station Kazanchis',
                'expense_date' => today(),
            ]);

            DriverExpense::create([
                'driver_id' => $driver->id,
                'category' => 'Toll',
                'amount' => 50.00,
                'notes' => 'Addis-Adama Expressway Toll Gate',
                'expense_date' => today()->subDays(1),
            ]);

            DriverExpense::create([
                'driver_id' => $driver->id,
                'category' => 'Maintenance',
                'amount' => 400.00,
                'notes' => 'Engine Oil & Filter Service',
                'expense_date' => today()->subDays(3),
            ]);
        }

        $expenses = DriverExpense::where('driver_id', $driver->id)->latest('expense_date')->get();

        $fuelTotal = (float) $expenses->where('category', 'Fuel')->sum('amount');
        $tollTotal = (float) $expenses->where('category', 'Toll')->sum('amount');
        $maintenanceTotal = (float) $expenses->filter(fn ($e) => in_array($e->category, ['Maintenance', 'Service']))->sum('amount');
        $totalExpenses = (float) $expenses->sum('amount');

        return response()->json([
            'success' => true,
            'message' => 'Daily fuel, toll, and maintenance expense records retrieved successfully.',
            'summary' => [
                'totalExpensesThisMonth' => $totalExpenses,
                'fuelTotal' => $fuelTotal,
                'tollTotal' => $tollTotal,
                'maintenanceTotal' => $maintenanceTotal,
                'currency' => 'ETB',
            ],
            'entries' => $expenses->map(fn (DriverExpense $e) => [
                'id' => $e->id,
                'category' => $e->category,
                'amount' => (float) $e->amount,
                'currency' => 'ETB',
                'notes' => $e->notes,
                'date' => $e->expense_date ? $e->expense_date->toDateString() : $e->created_at->toDateString(),
                'formattedDate' => $e->expense_date ? $e->expense_date->format('M d, Y') : $e->created_at->format('M d, Y'),
            ]),
        ], 200);
    }

    /**
     * Log custom expense entry (Fuel, Toll, Service).
     * POST /api/v1/driver/tools/ledger/entry
     */
    public function store(Request $request): JsonResponse
    {
        /** @var Driver $driver */
        $driver = auth('driver-api')->user();

        $rawCategory = $request->input('category', $request->input('expenseCategory', 'Fuel'));
        $category = ucfirst(strtolower($rawCategory));

        $allowed = ['Fuel', 'Toll', 'Maintenance', 'Service', 'Other'];
        if (! in_array($category, $allowed)) {
            $category = 'Other';
        }

        $amount = (float) $request->input('amount', 0);
        if ($amount <= 0) {
            return response()->json([
                'success' => false,
                'message' => 'Please provide a valid expense amount greater than 0.',
            ], 422);
        }

        $notes = $request->input('notes', $request->input('description', 'Expense entry'));
        $expenseDate = $request->input('date', $request->input('expense_date', today()->toDateString()));

        $expense = DriverExpense::create([
            'driver_id' => $driver->id,
            'category' => $category,
            'amount' => $amount,
            'notes' => $notes,
            'expense_date' => $expenseDate,
        ]);

        return response()->json([
            'success' => true,
            'message' => "{$category} expense of " . number_format($amount, 2) . " ETB recorded successfully in ledger.",
            'data' => [
                'id' => $expense->id,
                'category' => $expense->category,
                'amount' => (float) $expense->amount,
                'currency' => 'ETB',
                'notes' => $expense->notes,
                'date' => $expense->expense_date->toDateString(),
                'formattedDate' => $expense->expense_date->format('M d, Y'),
            ],
        ], 201);
    }
}
