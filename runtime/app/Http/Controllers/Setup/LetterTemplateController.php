<?php

namespace App\Http\Controllers\Setup;

use App\Http\Controllers\Controller;
use App\Models\LetterTemplate;
use Illuminate\Http\Request;

class LetterTemplateController extends Controller
{
    public function index()
    {
        $templates = LetterTemplate::where('business_id', auth()->user()->active_business_id)->get();
        return view('admin.setup.letter_templates.index', compact('templates'));
    }

    public function create()
    {
        return view('admin.setup.letter_templates.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'type' => 'required|string|max:50',
            'content' => 'required|string',
            'is_active' => 'boolean',
        ]);

        $validated['business_id'] = auth()->user()->active_business_id;
        $validated['user_id'] = auth()->id();

        LetterTemplate::create($validated);
        return redirect()->route('setup.letter-templates.index')->with('success', 'Letter Template created successfully.');
    }

    public function edit($id)
    {
        $letterTemplate = LetterTemplate::where('business_id', auth()->user()->active_business_id)->findOrFail($id);
        return view('admin.setup.letter_templates.edit', compact('letterTemplate'));
    }

    public function update(Request $request, $id)
    {
        $letterTemplate = LetterTemplate::where('business_id', auth()->user()->active_business_id)->findOrFail($id);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'type' => 'required|string|max:50',
            'content' => 'required|string',
            'is_active' => 'boolean',
        ]);

        $validated['is_active'] = $request->has('is_active');
        $letterTemplate->update($validated);

        return redirect()->route('setup.letter-templates.index')->with('success', 'Letter Template updated successfully.');
    }

    public function destroy($id)
    {
        try {
            $letterTemplate = LetterTemplate::where('business_id', auth()->user()->active_business_id)->findOrFail($id);

            // Check if letters have been issued using this template
            $issuedCount = \App\Models\EmployeeLetter::where('template_id', $letterTemplate->id)->count();
            if ($issuedCount > 0) {
                return redirect()->route('setup.letter-templates.index')
                    ->with('error', "Cannot delete template '{$letterTemplate->title}' because {$issuedCount} employee letter(s) were generated using it.");
            }

            $letterTemplate->delete();
            return redirect()->route('setup.letter-templates.index')->with('success', 'Letter Template deleted successfully.');
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->route('setup.letter-templates.index')->with('error', 'Cannot delete this template because related records depend on it.');
        } catch (\Exception $e) {
            return redirect()->route('setup.letter-templates.index')->with('error', 'Failed to delete template: ' . $e->getMessage());
        }
    }
}
