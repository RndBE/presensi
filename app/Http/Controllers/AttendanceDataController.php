<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Presensi;
use Illuminate\Http\Request;

class AttendanceDataController extends Controller
{
    // public function index(Request $request)
    // {
    //     $search = $request->search;
    //     $limit  = $request->limit ?? 10;

    //     $presensis = Presensi::select('presensis.*', 'users.name')
    //                     ->join('users', 'presensis.user_id', '=', 'users.id')
    //         ->latest()
    //         ->paginate($limit)
    //         ->appends(['search' => $search, 'limit' => $limit]);

    //         foreach($presensis as $item) {
    //             $datetime = Carbon::parse($item->tanggal)->locale('id');

    //             $datetime->settings(['formatFunction' => 'translatedFormat']);

    //             $item->tanggal = $datetime->format('l, j F Y');
    //         }

    //     return view('time.attendance_data.index', compact('presensis', 'search', 'limit'));
    // }
    public function index(Request $request)
    {
        $search = $request->search;
        $limit  = $request->limit ?? 10;
        $date   = $request->date ?? now()->format('Y-m-d');

        // Summary logic
        $summary = [
            'on_time'       => 0,
            'late'          => 0,
            'early_out'     => 0,
            'no_clock_in'   => 0,
            'no_clock_out'  => 0,
            'invalid'       => 0,
            'absent'        => 0,
            'day_off'       => 0,
            'time_off'      => 0,
        ];

        // Query dengan search + tanggal
        $presensis = Presensi::select('presensis.*', 'users.name')
        ->join('users', 'presensis.user_id', '=', 'users.id')
        ->whereDate('tanggal', $date)
        ->when($search && trim($search) !== '', function($q) use ($search) {
            $keyword = trim($search);
            $q->where(function($r) use ($keyword) {
                $r->where('users.name', 'LIKE', "%{$keyword}%")
                ->orWhere('presensis.alamat_in', 'LIKE', "%{$keyword}%")
                ->orWhere('presensis.alamat_out', 'LIKE', "%{$keyword}%")
                ->orWhere('presensis.latitude_in', 'LIKE', "%{$keyword}%")
                ->orWhere('presensis.longitude_in', 'LIKE', "%{$keyword}%")
                ->orWhere('presensis.latitude_out', 'LIKE', "%{$keyword}%")
                ->orWhere('presensis.longitude_out', 'LIKE', "%{$keyword}%")
                ->orWhere('presensis.clock_in', 'LIKE', "%{$keyword}%")
                ->orWhere('presensis.clock_out', 'LIKE', "%{$keyword}%");
            });
        })
        ->orderBy('presensis.id', 'DESC')
        ->paginate($limit)
        ->appends([
            'search' => $search,
            'limit' => $limit,
            'date' => $date
        ]);


        // Count summary
        foreach ($presensis as $p) {

            if (!$p->clock_in)      $summary['no_clock_in']++;
            if (!$p->clock_out)     $summary['no_clock_out']++;
            if ($p->clock_in && $p->clock_in > '09:00:00') $summary['late']++;
            if ($p->clock_out && $p->clock_out < '17:00:00') $summary['early_out']++;
            if ($p->clock_in && $p->clock_in <= '09:00:00') $summary['on_time']++;

            // contoh invalid (silakan sesuaikan)
            if ($p->clock_in && $p->clock_out && $p->clock_out < $p->clock_in) {
                $summary['invalid']++;
            }
        }

        // absent/day off/time off → contoh (sesuaikan logic)
        $summary['absent'] = 0;
        $summary['day_off'] = 0;
        $summary['time_off'] = 0;

        // Format tanggal
        $formattedDate = \Carbon\Carbon::parse($date)
                            ->locale('id')
                            ->translatedFormat('l, j F Y');

        return view('time.attendance_data.index', compact(
            'presensis', 'search', 'limit', 'date', 'formattedDate', 'summary'
        ));
    }

    public function update(Request $request, $id)
    {
        $presensi = Presensi::findOrFail($id);

        // Validasi data (clock_in & clock_out tanpa detik)
        $validated = $request->validate([
            'clock_in'      => 'nullable|date_format:H:i',
            'clock_out'     => 'nullable|date_format:H:i',
            'alamat_in'     => 'nullable|string',
            'alamat_out'    => 'nullable|string',
            'latitude_in'   => 'nullable|numeric',
            'longitude_in'  => 'nullable|numeric',
            'latitude_out'  => 'nullable|numeric',
            'longitude_out' => 'nullable|numeric',
        ]);

        // Update presensi
        $presensi->update($validated);

        return back()->with('success', 'Attendance updated successfully.');
    }

}
