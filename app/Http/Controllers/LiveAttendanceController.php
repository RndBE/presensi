<?php

namespace App\Http\Controllers;

use App\Models\Karyawan;
use Illuminate\Http\Request;
use App\Models\LocationPoint;
use App\Models\LocationSetting;
use Illuminate\Support\Facades\DB;

class LiveAttendanceController extends Controller
{
    public function index(Request $request)
    {
        return view('live-attendance.index');
    }

    public function data()
    {
        $settings = LocationSetting::with(['points', 'karyawan'])->get();

        return $settings->map(function ($loc) {
            return [
                'id' => $loc->id,
                'location_name' => $loc->location_name,
                'gps_count' => $loc->points->count(),          // berapa titik lokasi
                'employee_count' => $loc->karyawan->count(),   // berapa karyawan
                'points' => $loc->points,                      // detail lokasi
                'employees' => $loc->karyawan,                 // detail karyawan
            ];
        });
    }


    public function create(Request $request)
    {
        $karyawans = Karyawan::with('employmentInfo')->get();
        return view('live-attendance.create', compact('karyawans'));
    }


    public function store(Request $request)
    {
        // -----------------------------------------
        // VALIDATION
        // -----------------------------------------
        $validated = $request->validate([
            'location_name' => 'required|string|max:255',
            'gps_setting'   => 'required|in:Flexible,Set location',

            // arrays only required if gps_setting = Set location
            'locations'                 => 'nullable|array',
            'locations.*.name'          => 'required_with:locations|string|max:255',
            'locations.*.address'       => 'nullable|string|max:255',
            'locations.*.lat'           => 'required_with:locations|numeric',
            'locations.*.lng'           => 'required_with:locations|numeric',
            'locations.*.radius'        => 'required_with:locations|integer|min:1',

            'assigned_employees'        => 'nullable|array',
            'assigned_employees.*'      => 'exists:karyawans,id',
        ]);

        DB::beginTransaction();
        try {

            // ============================================
            // 1) SIMPAN location_settings
            // ============================================
            $locationSetting = LocationSetting::create([
                'location_name' => $validated['location_name'],
                'gps_setting'   => $validated['gps_setting'],
            ]);

            // ============================================
            // 2) JIKA "Set location", simpan location_points
            // ============================================
            if ($validated['gps_setting'] === 'Set location' && !empty($validated['locations'])) {

                foreach ($validated['locations'] as $loc) {
                    LocationPoint::create([
                        'location_setting_id' => $locationSetting->id,
                        'name'      => $loc['name'],
                        'address'   => $loc['address'] ?? null,
                        'latitude'  => $loc['lat'],
                        'longitude' => $loc['lng'],
                        'radius'    => $loc['radius'],
                    ]);
                }
            }

            // ============================================
            // 3) ASSIGN EMPLOYEES (pivot table)
            // ============================================
            if (!empty($validated['assigned_employees'])) {
                // karena pivot colom = "karyawans_id"
                $pivotData = [];
                foreach ($validated['assigned_employees'] as $empId) {
                    $pivotData[$empId] = ['created_at' => now(), 'updated_at' => now()];
                }

                // attach (manual because pivot key karyawans_id)
                DB::table('location_employee')->insert(
                    array_map(function ($karyawanId) use ($locationSetting) {
                        return [
                            'location_setting_id' => $locationSetting->id,
                            'karyawans_id'        => $karyawanId,
                            'created_at'          => now(),
                            'updated_at'          => now(),
                        ];
                    }, $validated['assigned_employees'])
                );
            }

            DB::commit();

            logActivity('Created a new location setting', $locationSetting, [
                'location_name' => $locationSetting->location_name,
                'gps_setting'   => $locationSetting->gps_setting,
                'points'        => $locationSetting->points()->get(['name','address','latitude','longitude','radius']),
                'employees'     => $validated['assigned_employees'] ?? [],
            ]);

            return redirect()
                ->route('live_attendance.index')
                ->with('success', 'Location settings saved successfully!');

        } catch (\Exception $e) {
            DB::rollBack();

            return back()
                ->with('error', 'Failed: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function edit($id)
    {
        $setting = LocationSetting::with(['points', 'karyawan.employmentInfo'])->findOrFail($id);
        $karyawans = Karyawan::with('employmentInfo')->get();

        return view('live-attendance.edit', [
            'setting'   => $setting,
            'karyawans' => $karyawans,
        ]);
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'location_name' => 'required|string|max:255',
            'gps_setting'   => 'required|in:Flexible,Set location',
            'locations'                 => 'nullable|array',
            'locations.*.name'          => 'required_with:locations|string|max:255',
            'locations.*.address'       => 'nullable|string|max:255',
            'locations.*.lat'           => 'required_with:locations|numeric',
            'locations.*.lng'           => 'required_with:locations|numeric',
            'locations.*.radius'        => 'required_with:locations|integer|min:1',
            'assigned_employees'        => 'nullable|array',
            'assigned_employees.*'      => 'exists:karyawans,id',
        ]);

        DB::beginTransaction();
        try {

            // ============================================
            // LOAD DATA LAMA
            // ============================================
            $locationSetting = LocationSetting::with('points')->findOrFail($id);

            // === OLD DATA untuk log ===
            $oldData = [
                'location_name' => $locationSetting->location_name,
                'gps_setting'   => $locationSetting->gps_setting,
                'points'        => $locationSetting->points()
                                    ->get(['name','address','latitude','longitude','radius']),
                'employees'     => DB::table('location_employee')
                                    ->where('location_setting_id', $id)
                                    ->pluck('karyawans_id'),
            ];

            // ============================================
            // UPDATE MAIN DATA
            // ============================================
            $locationSetting->update([
                'location_name' => $validated['location_name'],
                'gps_setting'   => $validated['gps_setting'],
            ]);

            // ============================================
            // UPDATE LOCATION POINTS
            // ============================================
            LocationPoint::where('location_setting_id', $id)->delete();

            if ($validated['gps_setting'] === 'Set location' && !empty($validated['locations'])) {
                foreach ($validated['locations'] as $loc) {
                    LocationPoint::create([
                        'location_setting_id' => $id,
                        'name'      => $loc['name'],
                        'address'   => $loc['address'] ?? null,
                        'latitude'  => $loc['lat'],
                        'longitude' => $loc['lng'],
                        'radius'    => $loc['radius'],
                    ]);
                }
            }

            // ============================================
            // UPDATE ASSIGNED EMPLOYEES
            // ============================================
            DB::table('location_employee')->where('location_setting_id', $id)->delete();

            if (!empty($validated['assigned_employees'])) {
                DB::table('location_employee')->insert(
                    array_map(function ($empId) use ($id) {
                        return [
                            'location_setting_id' => $id,
                            'karyawans_id'        => $empId,
                            'created_at'          => now(),
                            'updated_at'          => now(),
                        ];
                    }, $validated['assigned_employees'])
                );
            }

            // === NEW DATA untuk log ===
            $newData = [
                'location_name' => $locationSetting->location_name,
                'gps_setting'   => $locationSetting->gps_setting,
                'points'        => $locationSetting->points()
                                    ->get(['name','address','latitude','longitude','radius']),
                'employees'     => DB::table('location_employee')
                                    ->where('location_setting_id', $id)
                                    ->pluck('karyawans_id'),
            ];

            // ============================================
            // LOG ACTIVITY — UPDATE
            // ============================================
            logActivity('Location setting updated', $locationSetting, [
                'old' => $oldData,
                'new' => $newData,
            ]);

            DB::commit();

            return redirect()->route('live_attendance.index')
                ->with('success', 'Location settings updated successfully');

        } catch (\Exception $e) {

            DB::rollBack();

            return back()->with('error', 'Update failed: '.$e->getMessage())
                        ->withInput();
        }
    }

    public function destroy($id)
    {
        DB::beginTransaction();
        try {
            $setting = LocationSetting::with(['points', 'karyawan'])->findOrFail($id);

            // LOG OLD DATA
            $oldData = [
                'location_name' => $setting->location_name,
                'gps_setting'   => $setting->gps_setting,
                'points'        => $setting->points()->get(['name','address','latitude','longitude','radius']),
                'employees'     => $setting->karyawan->pluck('id'),
            ];

            // DELETE RELATIONS
            LocationPoint::where('location_setting_id', $id)->delete();
            DB::table('location_employee')->where('location_setting_id', $id)->delete();

            // DELETE MAIN
            $setting->delete();

            // LOG DELETE
            logActivity('Location setting deleted', $setting, [
                'old' => $oldData,
            ]);

            DB::commit();

            return redirect()->route('live_attendance.index')
                ->with('success', 'Location setting deleted successfully');

        } catch (\Exception $e) {
            DB::rollBack();

            return back()->with('error', 'Delete failed: '.$e->getMessage());
        }
    }
}
