<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\StudyMaterial;
use App\Models\Batch;
use Illuminate\Support\Facades\File;

class StudyMaterialController extends Controller
{
    public function index()
    {
        $materials = StudyMaterial::with('batches')->orderBy('level')->orderBy('topic')->get();
        $batches = Batch::orderBy('batch_name')->get();
        return view('admin.study-materials.index', compact('materials', 'batches'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'level' => 'required',
            'topic' => 'required|string|max:255',
            'puzzle_file' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',
            'solution_file' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',
            'batch_ids' => 'nullable|array',
            'batch_ids.*' => 'integer|exists:batches,id',
        ]);

        $puzzleFileName = null;
        $solutionFileName = null;

        $path = public_path('assets/study_materials');
        if (!File::exists($path)) {
            File::makeDirectory($path, 0777, true);
        }

        if ($request->hasFile('puzzle_file')) {
            $puzzle = $request->file('puzzle_file');
            $puzzleFileName = time() . '_puz_' . str_replace(' ', '_', $puzzle->getClientOriginalName());
            $puzzle->move($path, $puzzleFileName);
        }

        if ($request->hasFile('solution_file')) {
            $solution = $request->file('solution_file');
            $solutionFileName = time() . '_sol_' . str_replace(' ', '_', $solution->getClientOriginalName());
            $solution->move($path, $solutionFileName);
        }

        $material = StudyMaterial::create([
            'level' => $request->level,
            'topic' => $request->topic,
            'puzzle_file' => $puzzleFileName,
            'solution_file' => $solutionFileName,
        ]);

        if ($request->filled('batch_ids')) {
            $material->batches()->sync($request->batch_ids);
        }

        return back()->with('success', 'Study Material added successfully.');
    }

    public function updateBatches(Request $request, $id)
    {
        $material = StudyMaterial::findOrFail($id);
        $batchIds = $request->input('batch_ids', []);
        $material->batches()->sync($batchIds);

        return back()->with('success', 'Batch access updated successfully for ' . $material->topic . '.');
    }

    public function destroy($id)
    {
        $material = StudyMaterial::findOrFail($id);

        if ($material->puzzle_file && File::exists(public_path('assets/study_materials/' . $material->puzzle_file))) {
            File::delete(public_path('assets/study_materials/' . $material->puzzle_file));
        }

        if ($material->solution_file && File::exists(public_path('assets/study_materials/' . $material->solution_file))) {
            File::delete(public_path('assets/study_materials/' . $material->solution_file));
        }

        $material->delete();

        return back()->with('success', 'Study Material deleted successfully.');
    }
}
