<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\JobPosition;
use App\Models\Organization;
use Illuminate\Http\Request;

class OrganizationController extends Controller
{
    public function toggleStatus($id)
    {
        $org = Organization::findOrFail($id);

        $org->status = $org->status === 'active'
            ? 'inactive'
            : 'active';

        $org->save();

        $oldData = $org->only(['status']);
        $org->save();

        logActivity('Oganization status updated', $org, [
            'old' => $oldData,
            'new' => $org->only(['status']),
        ]);

        return back()->with('success', 'Organization status updated.');
    }

    public function chartData()
    {
        $positions = Organization::select('id', 'name', 'code', 'parent_id')
            ->where('status', 'active')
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
        $organizations = Organization::with('parent') // jika ada relasi parent
            ->when($search, function ($query) use ($search) {
                $query->where('name', 'like', "%$search%")
                    ->orWhere('code', 'like', "%$search%");
            })
            ->orderBy('id', 'desc')
            ->paginate($limit)
            ->withQueryString(); // mempertahankan query saat paginate

        return view('organization.index', compact('organizations', 'search', 'limit'));
    }

    public function store(Request $request)
    {
        // Validasi dasar
        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'code'        => 'nullable|string|max:100',
            'parent_id'   => 'nullable|exists:organizations,id',
        ]);

        // =============================
        // Cek apakah NAME sudah ada
        // =============================
        if (Organization::where('name', $validated['name'])->exists()) {
            return back()
                ->withErrors(['name' => 'Organization name already exists.'])
                ->with('error_modal', 'add')
                ->withInput();
        }

        // =============================
        // Cek apakah CODE sudah ada
        //    Hanya cek jika code tidak null
        // =============================
        if (!empty($validated['code'])) {
            if (Organization::where('code', $validated['code'])->exists()) {
                return back()
                    ->withErrors(['code' => 'Organization code already exists.'])
                    ->with('error_modal', 'add')
                    ->withInput();
            }
        }

        // Simpan data
        $org = Organization::create($validated);

        logActivity('Created a new organization', $org, [
            'name'      => $org->name,
            'code'      => $org->code,
            'parent_id' => $org->parent_id,
        ]);

        return redirect()
            ->route('organization.index')
            ->with('success', 'Organization created successfully.');
    }

    // =====================================================
    // UPDATE
    // =====================================================
    public function update(Request $request, $id)
    {
        $org = Organization::findOrFail($id);

        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'code'        => 'nullable|string|max:100',
            'parent_id'   => 'nullable|exists:organizations,id',
        ]);

        // Cek NAME duplikat
        if (Organization::where('name', $validated['name'])
            ->where('id', '!=', $org->id)
            ->exists()) {

            return back()
                ->withErrors(['name' => 'Organization name already exists.'])
                ->with('error_modal', 'edit-' . $id)
                ->withInput();

        }

        // Cek CODE duplikat
        if (!empty($validated['code'])) {
            if (Organization::where('code', $validated['code'])
                ->where('id', '!=', $org->id)
                ->exists()) {

                return back()
                    ->withErrors(['code' => 'Organization code already exists.'])
                    ->with('error_modal', 'edit-' . $id)
                    ->withInput();
            }
        }

        $oldData = $org->only(['name', 'code', 'parent_id']);
        $org->update($validated);

        logActivity('Organization updated', $org, [
            'old' => $oldData,
            'new' => $org->only(['name', 'code', 'parent_id']),
        ]);

        return redirect()
            ->route('organization.index')
            ->with('success', 'Organization updated successfully.');
    }



    // =====================================================
    // DELETE
    // =====================================================
    public function destroy($id)
    {
        $org = Organization::findOrFail($id);

        // Optional: larang hapus jika dia punya anak (child job)
        if ($org->children()->exists()) {
            return back()
                ->withErrors(['delete' => 'Cannot delete because this organization has sub-positions.']);
        }

        $orgData = $org->only(['name', 'code', 'parent_id']);
        $org->delete();

        logActivity('Organization deleted', $org, $orgData);

        return redirect()
            ->route('organization.index')
            ->with('success', 'Organization deleted successfully.');
    }
}
