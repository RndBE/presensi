<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\JobPosition;
use Illuminate\Http\Request;

class JobPositionController extends Controller
{
    public function chartData()
    {
        $positions = JobPosition::select('id', 'name', 'code', 'parent_id')
            ->orderBy('parent_id')
            ->get();

        $data = $positions->map(function ($p) {
            return [
                "id"     => $p->id,
                "pid"    => $p->parent_id,   // ORGCHART JS uses "pid" for parent
                "name"   => $p->name,
                "title"  => $p->code,
            ];
        });

        return response()->json($data);
    }


    public function index(Request $request)
    {
        $search = $request->search;
        $limit  = $request->limit ?? 10;

        // Query job positions
        $job_positions = JobPosition::with('parent') // jika ada relasi parent
            ->when($search, function ($query) use ($search) {
                $query->where('name', 'like', "%$search%")
                    ->orWhere('code', 'like', "%$search%");
            })
            ->orderBy('id', 'desc')
            ->paginate($limit)
            ->withQueryString(); // mempertahankan query saat paginate

        return view('job_position.index', compact('job_positions', 'search', 'limit'));
    }

    public function store(Request $request)
    {
        // Validasi dasar
        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'code'        => 'nullable|string|max:100',
            'parent_id'   => 'nullable|exists:job_positions,id',
        ]);

        // =============================
        // Cek apakah NAME sudah ada
        // =============================
        if (JobPosition::where('name', $validated['name'])->exists()) {
            return back()
                ->withErrors(['name' => 'Job position name already exists.'])
                ->with('error_modal', 'add')
                ->withInput();
        }

        // =============================
        // Cek apakah CODE sudah ada
        //    Hanya cek jika code tidak null
        // =============================
        if (!empty($validated['code'])) {
            if (JobPosition::where('code', $validated['code'])->exists()) {
                return back()
                    ->withErrors(['code' => 'Job position code already exists.'])
                    ->with('error_modal', 'add')
                    ->withInput();
            }
        }

        // Simpan data
        $job = JobPosition::create($validated);

        logActivity('Created a new job position', $job, [
            'name'      => $job->name,
            'code'      => $job->code,
            'parent_id' => $job->parent_id,
        ]);

        return redirect()
            ->route('job_position.index')
            ->with('success', 'Job position created successfully.');
    }

    // =====================================================
    // UPDATE
    // =====================================================
    public function update(Request $request, $id)
    {
        $job = JobPosition::findOrFail($id);

        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'code'        => 'nullable|string|max:100',
            'parent_id'   => 'nullable|exists:job_positions,id',
        ]);

        // Cek NAME duplikat
        if (JobPosition::where('name', $validated['name'])
            ->where('id', '!=', $job->id)
            ->exists()) {

            return back()
                ->withErrors(['name' => 'Job position name already exists.'])
                ->with('error_modal', 'edit-' . $id)
                ->withInput();

        }

        // Cek CODE duplikat
        if (!empty($validated['code'])) {
            if (JobPosition::where('code', $validated['code'])
                ->where('id', '!=', $job->id)
                ->exists()) {

                return back()
                    ->withErrors(['code' => 'Job position code already exists.'])
                    ->with('error_modal', 'edit-' . $id)
                    ->withInput();
            }
        }

        $oldData = $job->only(['name', 'code', 'parent_id']);
        $job->update($validated);

        logActivity('Job position updated', $job, [
            'old' => $oldData,
            'new' => $job->only(['name', 'code', 'parent_id']),
        ]);

        return redirect()
            ->route('job_position.index')
            ->with('success', 'Job position updated successfully.');
    }



    // =====================================================
    // DELETE
    // =====================================================
    public function destroy($id)
    {
        $job = JobPosition::findOrFail($id);

        // Optional: larang hapus jika dia punya anak (child job)
        if ($job->children()->exists()) {
            return back()
                ->withErrors(['delete' => 'Cannot delete because this job position has sub-positions.']);
        }

        $jobData = $job->only(['name', 'code', 'parent_id']);
        $job->delete();

        logActivity('Job position deleted', $job, $jobData);

        return redirect()
            ->route('job_position.index')
            ->with('success', 'Job position deleted successfully.');
    }
}
