<?php

namespace App\Http\Controllers\Setup\Master;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\VisitType;

class VisitTypeController extends Controller
{
    public function index()
    {
        $visitTypes = VisitType::where(
            'business_id',
            Auth::user()->active_business_id
        )->latest()->get();

        $visitPunchOption = \App\Models\VisitPunchOption::firstOrCreate(
            ['business_id' => Auth::user()->active_business_id],
            ['is_mandatory' => false, 'mandatory_fields' => []]
        );

        return view(
            'admin.setup.visit_types.index',
            compact('visitTypes', 'visitPunchOption')
        );
    }

    public function updateOptions(Request $request)
    {
        $visitPunchOption = \App\Models\VisitPunchOption::firstOrCreate(
            ['business_id' => Auth::user()->active_business_id]
        );

        $visitPunchOption->update([
            'is_mandatory' => $request->has('is_mandatory') ? true : false,
            'mandatory_fields' => $request->has('mandatory_fields') ? $request->mandatory_fields : [],
        ]);

        return response()->json(['success' => true, 'message' => 'Visit options updated successfully']);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|max:255',
        ]);

        VisitType::create([

            'user_id' =>
                Auth::id(),

            'business_id' =>
                Auth::user()->active_business_id,

            'name' =>
                $request->name,
        ]);

        return redirect()
            ->route('visit-types.index')
            ->with(
                'success',
                'Visit Type Created Successfully.'
            );
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|max:255',
        ]);

        $visitType = VisitType::where(
            'business_id',
            Auth::user()->active_business_id
        )->findOrFail($id);

        $visitType->update([
            'name' => $request->name,
        ]);

        return redirect()
            ->route('visit-types.index')
            ->with(
                'success',
                'Visit Type Updated Successfully.'
            );
    }

    public function destroy($id)
    {
        try {
            $visitType = VisitType::where(
                'business_id',
                Auth::user()->active_business_id
            )->findOrFail($id);

            $visitType->delete();

            return redirect()
                ->route('visit-types.index')
                ->with(
                    'success',
                    'Visit Type Deleted Successfully.'
                );
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()
                ->route('visit-types.index')
                ->with('error', 'Cannot delete this Visit Type because it is referenced in visit punch records.');
        } catch (\Exception $e) {
            return redirect()
                ->route('visit-types.index')
                ->with('error', 'Failed to delete Visit Type: ' . $e->getMessage());
        }
    }
}