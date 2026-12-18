<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ComponentTestingMaster;
use App\Helpers\PermissionHelper;
use Illuminate\Support\Facades\Auth;

class ComponentTestingMasterController extends Controller
{
    public function index($company)
    {
        $user = Auth::user();

        // Check if user has permission
        if (!PermissionHelper::check('component_view_all') && !PermissionHelper::check('component_view_bank') && !PermissionHelper::check('component_view_own') && strtolower($user->is_admin) !== 'admin' && strtolower($user->role_id) !== 'admin') {
            abort(403, 'You do not have permission to view this page.');
        }

        $items = ComponentTestingMaster::orderBy('type')->orderBy('name')->get();
        return view('admin-settings.component-testing-master.index', compact('items', 'company'));
    }

    public function store(Request $request, $company)
    {
        $request->validate([
            'type' => 'required|in:component,testing',
            'name' => 'required|string|max:255'
        ]);

        $item = ComponentTestingMaster::create([
            'type' => $request->type,
            'name' => $request->name
        ]);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json(['success' => true, 'id' => $item->id]);
        }

        return redirect()->back()->with('success', 'Item added successfully!');
    }

    public function update(Request $request, $company, $id)
    {
        $request->validate([
            'type' => 'required|in:component,testing',
            'name' => 'required|string|max:255'
        ]);

        $item = ComponentTestingMaster::findOrFail($id);
        $item->update([
            'type' => $request->type,
            'name' => $request->name
        ]);

        return redirect()->back()->with('success', 'Item updated successfully!');
    }

    public function destroy($company, $id)
    {
        $item = ComponentTestingMaster::findOrFail($id);
        $item->delete();

        return redirect()->back()->with('success', 'Item deleted successfully!');
    }
}
