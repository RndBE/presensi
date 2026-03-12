<?php

namespace App\Http\Controllers\API;

use DB;
use Carbon\Carbon;
use App\Models\Presensi;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

date_default_timezone_set("Asia/Jakarta");

class PresensiController extends Controller
{
    // ============================================================
    // ✅ GET ALL PRESENSI USER
    // ============================================================
    function getPresensis()
    {
        $presensis = Presensi::where('user_id', Auth::user()->id)->get();

        foreach ($presensis as $item) {
            $item->is_hari_ini = ($item->tanggal == date('Y-m-d'));

            // Format tanggal & jam
            $tanggal = Carbon::parse($item->tanggal)->locale('id');
            $clockIn = $item->clock_in ? Carbon::parse($item->clock_in)->locale('id') : null;
            $clockOut = $item->clock_out ? Carbon::parse($item->clock_out)->locale('id') : null;

            $tanggal->settings(['formatFunction' => 'translatedFormat']);

            $item->tanggal_format = $tanggal->format('l, j F Y');
            $item->clock_in_format = $clockIn ? $clockIn->format('H:i') : null;
            $item->clock_out_format = $clockOut ? $clockOut->format('H:i') : null;
        }

        return response()->json([
            'success' => true,
            'message' => 'Sukses menampilkan data',
            'data' => $presensis
        ]);
    }

    // ============================================================
    // ✅ SAVE PRESENSI (CLOCK-IN / CLOCK-OUT)
    // ============================================================
    function savePresensi(Request $request)
    {
        $today = date('Y-m-d');
        $userId = Auth::user()->id;

        // Cek apakah sudah ada presensi hari ini
        $presensi = Presensi::where('user_id', $userId)
            ->whereDate('tanggal', $today)
            ->first();

        // =====================================
        // 🧩 Simpan foto (jika dikirim)
        // =====================================
        $photoPath = null;
        if ($request->photo_in) {
            $photoData = $request->photo_in;
            $photoData = str_replace('data:image/png;base64,', '', $photoData);
            $photoData = str_replace('data:image/jpeg;base64,', '', $photoData);
            $photoData = str_replace(' ', '+', $photoData);

            $fileName = 'in_' . $userId . '_' . time() . '.jpg';
            Storage::disk('public')->put('presensi/' . $fileName, base64_decode($photoData));

            $photoPath = 'presensi/' . $fileName;
        }

        // ============================================================
        // ✅ CLOCK IN
        // ============================================================
        if ($presensi == null) {
            $presensi = Presensi::create([
                'user_id'       => $userId,
                'tanggal'       => $today,
                'clock_in'      => date('H:i:s'),
                'latitude_in'   => $request->latitude,
                'longitude_in'  => $request->longitude,
                'catatan_in'    => $request->catatan,
                'alamat_in'     => $request->alamat,
                'photo_in'      => $photoPath,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Sukses Clock-In',
                'data'    => $presensi
            ]);
        }

        // ============================================================
        // ✅ CLOCK OUT
        // ============================================================
        if ($presensi->clock_out !== null) {
            return response()->json([
                'success' => false,
                'message' => 'Anda sudah melakukan presensi pulang.',
                'data'    => null
            ]);
        }

        // Proses foto out (jika ada)
        $photoPathOut = null;
        if ($request->photo_out) {
            $photoData = $request->photo_out;
            $photoData = str_replace(['data:image/png;base64,', 'data:image/jpeg;base64,'], '', $photoData);
            $photoData = str_replace(' ', '+', $photoData);

            $fileName = 'out_' . $userId . '_' . time() . '.jpg';
            Storage::disk('public')->put('presensi/' . $fileName, base64_decode($photoData));

            $photoPathOut = 'presensi/' . $fileName;
        }

        $presensi->update([
            'clock_out'     => date('H:i:s'),
            'latitude_out'  => $request->latitude,
            'longitude_out' => $request->longitude,
            'catatan_out'   => $request->catatan,
            'alamat_out'    => $request->alamat,
            'photo_out'     => $photoPathOut,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Sukses Clock-Out',
            'data'    => $presensi
        ]);
    }

}
