<?php

namespace App\Http\Controllers;

use App\Models\Shift;
use Illuminate\Http\Request;
use App\Models\LocationSetting;

class AttendanceController extends Controller
{
    public function schedule()
    {
        return view('attendance.index', ['activeTab' => 'schedule']);
    }

    public function shift()
    {
        $shifts = Shift::orderBy('created_at', 'desc')->get();

        return view('attendance.index', [
            'activeTab' => 'shift',
            'shifts'    => $shifts
        ]);
    }

    public function createShift()
    {
        $locationSettings = LocationSetting::all();

        return view('attendance.shift.create', [
            'locationSettings' => $locationSettings
        ]);
    }

    public function storeShift(Request $request)
    {
        // dd($request->all());
        // =======================
        // VALIDATION
        // =======================
        $validated = $request->validate([
            'name'      => 'required|string|max:255',
            'code'      => 'required|string|max:50|alpha_num|unique:shifts,code',

            'schedule_in'  => 'required',
            'schedule_out' => 'required',

            'break_start' => 'nullable',
            'break_end'   => 'nullable',

            'color' => 'nullable|string|max:20',
            'label'        => 'nullable|string|max:100',
            'description'  => 'nullable|string',

            'enable_validation' => 'nullable',
            'min_clock_in'      => 'nullable|integer',
            'max_clock_out'     => 'nullable|integer',

            'enable_grace' => 'nullable',
            'grace_in'     => 'nullable|integer',
            'grace_out'    => 'nullable|integer',

            'enable_ot' => 'nullable',
            'ot_before' => 'nullable|integer',
            'ot_after'  => 'nullable|integer',

            'location_setting_id' => 'nullable|exists:location_settings,id',

            'status' => 'nullable|in:active,inactive'
        ]);

        // Checkbox → boolean
        $validated['enable_validation'] = $request->has('enable_validation');
        $validated['enable_grace']      = $request->has('enable_grace');
        $validated['enable_ot']         = $request->has('enable_ot');

        // Default status
        $validated['status'] = $validated['status'] ?? 'active';

        // =======================
        // SAVE TO DB
        // =======================
        $shift = Shift::create([
            'name' => $validated['name'],
            'code' => $validated['code'],

            'schedule_in'  => $validated['schedule_in'],
            'schedule_out' => $validated['schedule_out'],

            'break_start' => $validated['break_start'] ?? null,
            'break_end'   => $validated['break_end'] ?? null,

            'color' => $validated['color'] ?? null,
            'label' => $validated['label'] ?? null,
            'description' => $validated['description'] ?? null,

            'enable_validation' => $validated['enable_validation'],
            'min_clock_in'      => $validated['min_clock_in'] ?? null,
            'max_clock_out'     => $validated['max_clock_out'] ?? null,

            'enable_grace' => $validated['enable_grace'],
            'grace_in'     => $validated['grace_in'] ?? null,
            'grace_out'    => $validated['grace_out'] ?? null,

            'enable_ot' => $validated['enable_ot'],
            'ot_before' => $validated['ot_before'] ?? null,
            'ot_after'  => $validated['ot_after'] ?? null,

            'location_setting_id' => $validated['location_setting_id'] ?? null,
            'status' => $validated['status']
        ]);

        // =======================
        // LOG ACTIVITY
        // =======================
        logActivity('Created new shift', $shift, [
            'name'            => $shift->name,
            'code'            => $shift->code,
            'schedule_in'     => $shift->schedule_in,
            'schedule_out'    => $shift->schedule_out,
            'break_start'     => $shift->break_start,
            'break_end'       => $shift->break_end,
            'label'           => $shift->label,
            'status'          => $shift->status,
            'location_setting_id' => $shift->location_setting_id
        ]);

        // =======================
        // REDIRECT
        // =======================
        return redirect()
            ->route('attendance.shift')
            ->with('success', 'Shift created successfully.');
    }

    public function editShift(Shift $shift)
    {
        $locationSettings = LocationSetting::all();

        return view('attendance.shift.edit', [
            'shift' => $shift,
            'locationSettings' => $locationSettings,
        ]);
    }

    public function updateShift(Request $request, Shift $shift)
    {
        // =======================
        // VALIDATION
        // =======================
        $validated = $request->validate([
            'name'      => 'required|string|max:255',
            'code'      => 'required|string|max:50|alpha_num|unique:shifts,code,' . $shift->id,

            'schedule_in'  => 'required',
            'schedule_out' => 'required',

            'break_start' => 'nullable',
            'break_end'   => 'nullable',

            'color' => 'nullable|string|max:20',
            'label' => 'nullable|string|max:100',
            'description' => 'nullable|string',

            'enable_validation' => 'nullable',
            'min_clock_in'      => 'nullable|integer',
            'max_clock_out'     => 'nullable|integer',

            'enable_grace' => 'nullable',
            'grace_in'     => 'nullable|integer',
            'grace_out'    => 'nullable|integer',

            'enable_ot' => 'nullable',
            'ot_before' => 'nullable|integer',
            'ot_after'  => 'nullable|integer',

            'location_setting_id' => 'nullable|exists:location_settings,id',
            'status' => 'nullable|in:active,inactive'
        ]);

        // =======================
        // TOGGLE HANDLING (boolean)
        // =======================
        $validated['enable_validation'] = $request->has('enable_validation');
        $validated['enable_grace']      = $request->has('enable_grace');
        $validated['enable_ot']         = $request->has('enable_ot');

        // =======================
        // CLEAR CHILD FIELDS IF TOGGLE OFF
        // =======================

        // Attendance Validation OFF → clear values
        if (!$validated['enable_validation']) {
            $validated['min_clock_in']  = null;
            $validated['max_clock_out'] = null;
        }

        // Grace Period OFF → clear values
        if (!$validated['enable_grace']) {
            $validated['grace_in']  = null;
            $validated['grace_out'] = null;
        }

        // Auto OT OFF → clear values
        if (!$validated['enable_ot']) {
            $validated['ot_before'] = null;
            $validated['ot_after']  = null;
        }

        // Default status
        $validated['status'] = $validated['status'] ?? 'active';

        // =======================
        // UPDATE SHIFT
        // =======================
        $shift->update([
            'name' => $validated['name'],
            'code' => $validated['code'],

            'schedule_in'  => $validated['schedule_in'],
            'schedule_out' => $validated['schedule_out'],

            'break_start' => $validated['break_start'] ?? null,
            'break_end'   => $validated['break_end'] ?? null,

            'color' => $validated['color'] ?? null,
            'label' => $validated['label'] ?? null,
            'description' => $validated['description'] ?? null,

            'enable_validation' => $validated['enable_validation'],
            'min_clock_in'      => $validated['min_clock_in'],
            'max_clock_out'     => $validated['max_clock_out'],

            'enable_grace' => $validated['enable_grace'],
            'grace_in'     => $validated['grace_in'],
            'grace_out'    => $validated['grace_out'],

            'enable_ot' => $validated['enable_ot'],
            'ot_before' => $validated['ot_before'],
            'ot_after'  => $validated['ot_after'],

            'location_setting_id' => $validated['location_setting_id'] ?? null,
            'status' => $validated['status']
        ]);

        // =======================
        // LOG ACTIVITY
        // =======================
        logActivity('Updated shift', $shift, [
            'name' => $shift->name,
            'code' => $shift->code,
            'schedule_in' => $shift->schedule_in,
            'schedule_out' => $shift->schedule_out,
            'break_start' => $shift->break_start,
            'break_end' => $shift->break_end,
            'label' => $shift->label,
            'status' => $shift->status,
            'location_setting_id' => $shift->location_setting_id
        ]);

        return redirect()
            ->route('attendance.shift')
            ->with('success', 'Shift updated successfully.');
    }

    public function deleteShift(Shift $shift)
    {
        $shiftName = $shift->name;
        $shiftCode = $shift->code;

        // Delete record
        $shift->delete();

        // Log activity
        logActivity("Deleted shift", $shift, [
            'name' => $shiftName,
            'code' => $shiftCode,
            'id'   => $shift->id,
        ]);

        return redirect()
            ->route('attendance.shift')
            ->with('success', "Shift '{$shiftName}' has been deleted.");
    }

    public function toggleStatus(Shift $shift)
    {
        // Tentukan status baru
        $newStatus = $shift->status === 'active' ? 'inactive' : 'active';

        // Update
        $shift->update([
            'status' => $newStatus
        ]);

        // Log Activity
        logActivity('Updated shift status', $shift, [
            'shift_id'   => $shift->id,
            'old_status' => $shift->status,
            'new_status' => $newStatus
        ]);

        return redirect()
            ->back()
            ->with('success', "Shift status updated to '{$newStatus}'.");
    }



    public function break()
    {
        return view('attendance.index', ['activeTab' => 'break']);
    }
}
