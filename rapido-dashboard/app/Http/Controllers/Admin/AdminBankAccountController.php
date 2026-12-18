<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AppNotification;
use App\Models\BankAccount;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminBankAccountController extends Controller
{
    /**
     * Authorize that the authenticated web session user is an Admin.
     */
    protected function authorizeAdmin(): User
    {
        /** @var User|null $user */
        $user = auth()->user();

        if (! $user || ! method_exists($user, 'isAdmin') || ! $user->isAdmin()) {
            abort(403, 'Unauthorized. Admin access required.');
        }

        return $user;
    }

    /**
     * Display a listing of all driver bank accounts for KYC review.
     * GET /bank-accounts/kyc
     */
    public function index(Request $request): View|JsonResponse
    {
        $this->authorizeAdmin();

        $statusFilter = $request->input('status', 'all');
        $search = $request->input('search');

        $query = BankAccount::with(['driver', 'actionedByUser'])->latest('id');

        // Filter by verification status
        if ($statusFilter && in_array($statusFilter, ['pending', 'verified', 'rejected'])) {
            $query->where('status', $statusFilter);
        }

        // Search by driver name, phone, bank name, or account number
        if (! empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('bank_name', 'like', "%{$search}%")
                  ->orWhere('account_number', 'like', "%{$search}%")
                  ->orWhere('ifsc_code', 'like', "%{$search}%")
                  ->orWhereHas('driver', function ($driverQuery) use ($search) {
                      $driverQuery->where('name', 'like', "%{$search}%")
                                  ->orWhere('phone', 'like', "%{$search}%");
                  });
            });
        }

        $bankAccounts = $query->paginate(15)->withQueryString();

        // Summary counts for badges
        $totalCount = BankAccount::count();
        $pendingCount = BankAccount::where('status', 'pending')->count();
        $verifiedCount = BankAccount::where('status', 'verified')->count();
        $rejectedCount = BankAccount::where('status', 'rejected')->count();

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'data' => $bankAccounts,
                'counts' => compact('totalCount', 'pendingCount', 'verifiedCount', 'rejectedCount'),
            ]);
        }

        return view('bank_accounts.index', compact(
            'bankAccounts',
            'statusFilter',
            'search',
            'totalCount',
            'pendingCount',
            'verifiedCount',
            'rejectedCount'
        ));
    }

    /**
     * View detailed KYC details of a single bank account.
     * GET /bank-accounts/kyc/{bankAccount}
     */
    public function show(BankAccount $bankAccount, Request $request): View|JsonResponse
    {
        $this->authorizeAdmin();

        $bankAccount->load(['driver', 'actionedByUser']);

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'data' => [
                    'id' => $bankAccount->id,
                    'driver' => [
                        'id' => $bankAccount->driver?->id,
                        'name' => $bankAccount->driver?->name,
                        'phone' => $bankAccount->driver?->phone,
                    ],
                    'bankName' => $bankAccount->bank_name,
                    'accountNumber' => $bankAccount->masked_account_number,
                    'ifscCode' => $bankAccount->ifsc_code,
                    'isPrimary' => (bool) $bankAccount->is_primary,
                    'isVerified' => (bool) $bankAccount->is_verified,
                    'status' => $bankAccount->status,
                    'rejectionReason' => $bankAccount->rejection_reason,
                    'actionedBy' => $bankAccount->actionedByUser?->name,
                    'actionedAt' => $bankAccount->actioned_at?->toIso8601String(),
                    'createdAt' => $bankAccount->created_at->toIso8601String(),
                ],
            ]);
        }

        return view('bank_accounts.show', compact('bankAccount'));
    }

    /**
     * Approve a driver bank account.
     * PATCH /bank-accounts/kyc/{bankAccount}/approve
     */
    public function approve(BankAccount $bankAccount, Request $request): RedirectResponse|JsonResponse
    {
        $admin = $this->authorizeAdmin();

        $bankAccount->update([
            'status' => 'verified',
            'is_verified' => true,
            'rejection_reason' => null,
            'actioned_by' => $admin->id,
            'actioned_at' => now(),
        ]);

        // Audit notification
        try {
            AppNotification::notify(
                title: "Bank Account Approved",
                message: "Admin {$admin->name} approved {$bankAccount->bank_name} account ({$bankAccount->masked_account_number}) for Captain {$bankAccount->driver?->name}.",
                type: 'system',
                link: route('admin.bank-accounts.index')
            );
        } catch (\Throwable) {}

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => "Bank account approved successfully for Captain {$bankAccount->driver?->name}.",
                'data' => [
                    'id' => $bankAccount->id,
                    'status' => $bankAccount->status,
                    'isVerified' => (bool) $bankAccount->is_verified,
                    'actionedBy' => $admin->name,
                    'actionedAt' => $bankAccount->actioned_at->toIso8601String(),
                ],
            ], 200);
        }

        return back()->with('success', "Bank account for Captain {$bankAccount->driver?->name} has been verified and approved.");
    }

    /**
     * Reject a driver bank account with mandatory rejection reason.
     * PATCH /bank-accounts/kyc/{bankAccount}/reject
     */
    public function reject(BankAccount $bankAccount, Request $request): RedirectResponse|JsonResponse
    {
        $admin = $this->authorizeAdmin();

        $validated = $request->validate([
            'rejection_reason' => ['required', 'string', 'min:3', 'max:500'],
        ]);

        $bankAccount->update([
            'status' => 'rejected',
            'is_verified' => false,
            'rejection_reason' => $validated['rejection_reason'],
            'actioned_by' => $admin->id,
            'actioned_at' => now(),
        ]);

        // Audit notification
        try {
            AppNotification::notify(
                title: "Bank Account Rejected",
                message: "Admin {$admin->name} rejected {$bankAccount->bank_name} account ({$bankAccount->masked_account_number}) for Captain {$bankAccount->driver?->name}. Reason: {$validated['rejection_reason']}",
                type: 'alert',
                link: route('admin.bank-accounts.index')
            );
        } catch (\Throwable) {}

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => "Bank account rejected for Captain {$bankAccount->driver?->name}.",
                'data' => [
                    'id' => $bankAccount->id,
                    'status' => $bankAccount->status,
                    'isVerified' => (bool) $bankAccount->is_verified,
                    'rejectionReason' => $bankAccount->rejection_reason,
                    'actionedBy' => $admin->name,
                    'actionedAt' => $bankAccount->actioned_at->toIso8601String(),
                ],
            ], 200);
        }

        return back()->with('success', "Bank account rejected for Captain {$bankAccount->driver?->name}.");
    }
}

