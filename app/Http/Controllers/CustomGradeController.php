<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Grade;
use App\Models\JobLevel;
use App\Models\ClassModel;
use App\Models\JobPosition;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;

class CustomGradeController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search', '');
        $tab = $request->query('tab', 'grade');
        $limit = $request->query('limit', 10);

        // --------------------------
        // GRADES (DATABASE)
        // --------------------------
        $grades = Grade::query()
            ->when($search && $tab === 'grade', fn($q) =>
                $q->where('name', 'like', "%{$search}%")
            )
            ->orderBy('name', 'asc')
            ->paginate($limit, ['*'], 'grade_page')
            ->appends([
                'search' => $search,
                'tab' => $tab,
                'limit' => $limit,
            ]);

        // --------------------------
        // CLASSES (DATABASE)
        // --------------------------
        $classes = ClassModel::query()
            ->with('grade') // untuk menghindari N+1 Issue
            ->when($search && $tab === 'class', fn($q) =>
                $q->where('name', 'like', "%{$search}%")
            )
            ->orderBy(
                Grade::select('name')
                    ->whereColumn('grades.id', 'class_models.grade_id'),
                'asc'
            )
            ->orderBy('name', 'asc')
            ->paginate($limit, ['*'], 'class_page')
            ->appends([
                'search' => $search,
                'tab' => $tab,
                'limit' => $limit,
            ]);


        return view('custom_grade.index', compact('grades', 'classes', 'search', 'tab', 'limit'));
    }

    public function storeGrade(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
        ]);

        // Cek apakah NAME sudah ada
        if (Grade::where('name', $validated['name'])->exists()) {
            return back()
                ->withErrors(['name' => 'Grade name already exists.'])
                ->with('error_modal', 'add-grade')
                ->withInput();
        }

        $grade = Grade::create([
            'name' => $validated['name'],
        ]);

        logActivity('Created a new grade', $grade, [
            'name' => $grade->name,
        ]);

        return back()->with('success', 'Grade added successfully.');
    }

    public function updateGrade(Request $request, $id)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $grade = Grade::findOrFail($id);

        // Cek apakah nama sudah dipakai oleh grade lain
        if (Grade::where('name', $validated['name'])
            ->where('id', '!=', $id)
            ->exists()
        ) {
            return back()
                ->withErrors(['name' => 'Grade name already exists.'])
                ->with('error_modal', 'edit-grade-' . $id) // buka modal edit
                ->withInput();
        }

        $oldData = $grade->only(['name']);

        $grade->update([
            'name' => $validated['name'],
        ]);

        logActivity('Updated grade', $grade, [
            'old' => $oldData,
            'new' => $grade->only(['name']),
        ]);

        return back()->with('success', 'Grade updated successfully.');
    }

    public function deleteGrade($id)
    {
        $grade = Grade::findOrFail($id);

        logActivity('Deleted grade', $grade, [
            'id' => $grade->id,
            'name' => $grade->name,
        ]);

        $grade->delete();

        return back()->with('success', 'Grade deleted successfully.');
    }

    public function storeClass(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'from' => 'nullable|numeric',
            'to' => 'nullable|numeric',
            'grade_id' => 'nullable|exists:grades,id',
        ]);

        // Cek nama duplikat
        if (ClassModel::where('name', $validated['name'])->exists()) {
            return back()
                ->withErrors(['name' => 'Class name already exists.'])
                ->with('error_modal', 'add-class')
                ->withInput();
        }

        $class = ClassModel::create($validated);

        logActivity('Created a new class', $class, [
            'data' => $class,
        ]);

        return back()->with('success', 'Class added successfully.');
    }

    public function updateClass(Request $request, $id)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'from' => 'nullable|numeric',
            'to' => 'nullable|numeric',
            'grade_id' => 'nullable|exists:grades,id',
        ]);

        $class = ClassModel::findOrFail($id);

        // Cek nama dipakai class lain
        if (ClassModel::where('name', $validated['name'])
            ->where('id', '!=', $id)
            ->exists()
        ) {
            return back()
                ->withErrors(['name' => 'Class name already exists.'])
                ->with('error_modal', 'edit-class-' . $id)
                ->withInput();
        }

        $old = $class->only(['name', 'from', 'to', 'grade_id']);

        $class->update($validated);

        logActivity('Updated class', $class, [
            'old' => $old,
            'new' => $class,
        ]);

        return back()->with('success', 'Class updated successfully.');
    }

    public function deleteClass($id)
    {
        $class = ClassModel::findOrFail($id);

        logActivity('Deleted class', $class, [
            'data' => $class
        ]);

        $class->delete();

        return back()->with('success', 'Class deleted successfully.');
    }
}
