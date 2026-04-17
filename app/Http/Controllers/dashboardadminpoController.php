<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use SebastianBergmann\Environment\Console;


use App\Models\Produk;

class dashboardadminpoController extends Controller
{


    public function index(Request $request)
    {
        $stats = [
            'users' => 115,
            'issues' => 125,
        ];

        $achievements = [
            [
                'judul' => 'Penggunaan Platforms',
                'sub' => 'Konfirmasi PO',
                'nilai' => 80.25
            ],
            [
                'judul' => 'Akurasi Data',
                'sub' => 'Konfirmasi PO',
                'nilai' => 80.25
            ],
            [
                'judul' => 'One Time Posting',
                'sub' => 'Konfirmasi PO',
                'nilai' => 80.25
            ],
        ];

        $activities = [
            ['time' => '08:42', 'text' => 'User Test Login Website'],
            ['time' => '10:00', 'text' => 'Download APK'],
            ['time' => '14:37', 'text' => 'Login Website'],
            ['time' => '16:50', 'text' => 'Export Achievement'],
        ];


        $aufnr = $request->aufnr;
        $shift = 'Shift 1';

        $query = DB::table('v_info_po')
            ->where('AUFNR', $aufnr);


        Log::info($query->toSql());
        Log::info($query->getBindings());

        $info = $query->first();
        Log::info('INFO DATA:', (array) $info);

        return view('pages.dashboardadminpo', compact('stats', 'achievements', 'activities', 'info'));
    }

    public function konfirmasi(Request $request)
    {
        $aufnr = $request->aufnr;
        $shift = $request->shift;

        $info = DB::table('v_adminpo_informasi')
            ->where('AUFNR', $aufnr)
            ->when($shift, fn($q) => $q->where('shift', $shift))
            ->first();

        $infoadd = DB::table('v_adminpo_additional')
            ->where('AUFNR', $aufnr)
            ->where('shift', $shift)
            ->first();

        // 🔥 FIX AMAN
        $targetpo = round((float) data_get($info, 'targetpo', 0), 0);
        $achiv    = round((float) (data_get($info, 'achiv', 0) * 100), 0);
        $gmein    = data_get($info, 'GMEIN', '');

        Log::info('nilai achiv', ['achiv' => $achiv]);

        $mpp   = data_get($infoadd, 'mpp', 0);
        $ftime = data_get($infoadd, 'FINISHTIME', '');

        $infogrid = DB::table('v_adminpo_konfirmasi')
            ->where('AUFNR', $aufnr)
            ->where('shift', $shift)
            ->get();

        return response()->json([
            'html' => view('pages.dashboardadminpo_konfirmasi', compact('info', 'infogrid'))->render(),
            'infogrid' => $infogrid,
            'info' => [
                'targetpo' => $targetpo,
                'achiv'    => $achiv,
                'gmein'    => $gmein,
                'mpp'      => $mpp,
                'ftime'    => $ftime
            ]
        ]);
    }
    public function changepo(Request $request)
    {
        $aufnr = $request->aufnr;

        $info = DB::table('v_info_po')
            ->where('AUFNR', $aufnr)
            ->first();

        return response()->json([
            'info' => $info
        ]);
    }
}
