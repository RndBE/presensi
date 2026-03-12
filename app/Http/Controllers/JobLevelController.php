<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\JobLevel;
use App\Models\JobPosition;
use Illuminate\Http\Request;

class JobLevelController extends Controller
{
    public function toggleStatus($id)
    {
        $level = JobLevel::findOrFail($id);

        $level->status = $level->status === 'active'
            ? 'inactive'
            : 'active';

        $level->save();

        $oldData = $level->only(['status']);
        $level->save();

        logActivity('Job level status updated', $level, [
            'old' => $oldData,
            'new' => $level->only(['status']),
        ]);

        return back()->with('success', 'Job level status updated.');
    }

    public function index(Request $request)
    {
        $search = $request->search;
        $limit  = $request->limit ?? 10;

        // Query job levels
        $job_levels = JobLevel::when($search, function ($query) use ($search) {
                $query->where('name', 'like', "%$search%")
                    ->orWhere('code', 'like', "%$search%");
            })
            ->orderBy('id', 'desc')
            ->paginate($limit)
            ->withQueryString(); // mempertahankan query saat paginate

        return view('job_level.index', compact('job_levels', 'search', 'limit'));
    }

    public function store(Request $request)
    {
        // Validasi dasar
        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'code'        => 'nullable|string|max:100',
        ]);

        // =============================
        // Cek apakah NAME sudah ada
        // =============================
        if (JobLevel::where('name', $validated['name'])->exists()) {
            return back()
                ->withErrors(['name' => 'Job level name already exists.'])
                ->with('error_modal', 'add')
                ->withInput();
        }

        // =============================
        // Cek apakah CODE sudah ada
        //    Hanya cek jika code tidak null
        // =============================
        if (!empty($validated['code'])) {
            if (JobLevel::where('code', $validated['code'])->exists()) {
                return back()
                    ->withErrors(['code' => 'Job level code already exists.'])
                    ->with('error_modal', 'add')
                    ->withInput();
            }
        }

        // Simpan data
        $job = JobLevel::create($validated);

        logActivity('Created a new job level', $job, [
            'name'      => $job->name,
            'code'      => $job->code,
        ]);

        return redirect()
            ->route('job_level.index')
            ->with('success', 'Job level created successfully.');
    }

    // =====================================================
    // UPDATE
    // =====================================================
    public function update(Request $request, $id)
    {
        $job = JobLevel::findOrFail($id);

        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'code'        => 'nullable|string|max:100',
        ]);

        // Cek NAME duplikat
        if (JobLevel::where('name', $validated['name'])
            ->where('id', '!=', $job->id)
            ->exists()) {

            return back()
                ->withErrors(['name' => 'Job level name already exists.'])
                ->with('error_modal', 'edit-' . $id)
                ->withInput();

        }

        // Cek CODE duplikat
        if (!empty($validated['code'])) {
            if (JobLevel::where('code', $validated['code'])
                ->where('id', '!=', $job->id)
                ->exists()) {

                return back()
                    ->withErrors(['code' => 'Job level code already exists.'])
                    ->with('error_modal', 'edit-' . $id)
                    ->withInput();
            }
        }

        $oldData = $job->only(['name', 'code']);
        $job->update($validated);

        logActivity('Job level updated', $job, [
            'old' => $oldData,
            'new' => $job->only(['name', 'code']),
        ]);

        return redirect()
            ->route('job_level.index')
            ->with('success', 'Job level updated successfully.');
    }



    // =====================================================
    // DELETE
    // =====================================================
    public function destroy($id)
    {
        $job = JobLevel::findOrFail($id);

        $jobData = $job->only(['name', 'code']);
        $job->delete();

        logActivity('Job level deleted', $job, $jobData);

        return redirect()
            ->route('job_level.index')
            ->with('success', 'Job level deleted successfully.');
    }
}
