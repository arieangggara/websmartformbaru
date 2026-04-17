<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use SebastianBergmann\Environment\Console;

class pageoeeController extends Controller
{
    public function index()
    {
        // ================= CACHE KEYS =================
        $cacheKeyPCS = 'oee_chart_pcs';
        $cacheKeyKAR = 'oee_chart_kar';
        $cacheKeyTON = 'oee_chart_ton';

        if (request()->has('refresh')) {
            Cache::forget($cacheKeyPCS);
            Cache::forget($cacheKeyKAR);
            Cache::forget($cacheKeyTON);
            Cache::forget('oee_summary_all');
            Cache::forget('oee_master');
        }

        // ================= BUILD CACHE (HANYA JIKA BELUM ADA) =================
        if (!Cache::has('oee_master')) {

            $query = DB::table('vdashboardoeegrp')
                ->whereBetween('GSTRP', [now()->subWeeks(3), now()]);

            // ✅ TOTAL ROW REAL (tanpa group)
            $total_row = (clone $query)->count();

            // ✅ AGGREGATE
            $data = $query
                ->selectRaw("
                week_number,

                SUM(Targetpcs) as pcs_target,
                SUM(output_pcs) as pcs_actual,
                SUM(tgpo_pcs) as pcs_tgpo,

                SUM(Targetkar) as kar_target,
                SUM(output_kar) as kar_actual,
                SUM(tgpo_kar) as kar_tgpo,

                SUM(Targetton) as ton_target,
                SUM(output_ton) as ton_actual,
                SUM(tgpo_ton) as ton_tgpo
            ")
                ->groupBy('week_number')
                ->orderBy('week_number')
                ->get();

            // ================= SIMPAN MASTER =================
            Cache::put('oee_master', $data, 600);


            // ================= SPLIT CACHE =================

            // PCS
            Cache::put($cacheKeyPCS, $data->map(fn($r) => (object)[
                'week_number' => $r->week_number,
                'target' => $r->pcs_target,
                'actual' => $r->pcs_actual,
                'tgpo'   => $r->pcs_tgpo,
            ]), 600);

            // KAR
            Cache::put($cacheKeyKAR, $data->map(fn($r) => (object)[
                'week_number' => $r->week_number,
                'target' => $r->kar_target,
                'actual' => $r->kar_actual,
                'tgpo'   => $r->kar_tgpo,
            ]), 600);

            // TON
            Cache::put($cacheKeyTON, $data->map(fn($r) => (object)[
                'week_number' => $r->week_number,
                'target' => $r->ton_target,
                'actual' => $r->ton_actual,
                'tgpo'   => $r->ton_tgpo,
            ]), 600);

            // SUMMARY
            Cache::put('oee_summary_all', (object)[
                'total_row' => $total_row,

                'pcs_target' => $data->sum('pcs_target'),
                'pcs_output' => $data->sum('pcs_actual'),
                'pcs_tgpo'   => $data->sum('pcs_tgpo'),

                'kar_target' => $data->sum('kar_target'),
                'kar_output' => $data->sum('kar_actual'),
                'kar_tgpo'   => $data->sum('kar_tgpo'),

                'ton_target' => $data->sum('ton_target'),
                'ton_output' => $data->sum('ton_actual'),
                'ton_tgpo'   => $data->sum('ton_tgpo'),
            ], 600);
        }

        // ================= AMBIL CACHE =================
        $pcs    = Cache::get($cacheKeyPCS) ?? collect();
        $kar    = Cache::get($cacheKeyKAR) ?? collect();
        $ton    = Cache::get($cacheKeyTON) ?? collect();
        $sumAll = Cache::get('oee_summary_all');

        // ================= FORMAT CHART PCS =================
        $weeks = [];
        $oeearray = [];
        $weeksachiv = [];
        $achivarray = [];

        foreach ($pcs as $row) {

            $target = (float) $row->target;
            $actual = (float) $row->actual;
            $tgpo   = (float) $row->tgpo;

            $weeks[] = $row->week_number;

            $oeearray[] = round($target > 0 ? ($actual / $target) * 100 : 0, 2);
            $achivarray[] = round($tgpo > 0 ? ($actual / $tgpo) * 100 : 0, 2);

            $weeksachiv[] = $row->week_number;
        }

        // ================= SUMMARY PCS =================
        $total_target = (float) ($sumAll->pcs_target ?? 0);
        $total_output = (float) ($sumAll->pcs_output ?? 0);
        $total_tgpo   = (float) ($sumAll->pcs_tgpo ?? 0);
        $total_row    = $sumAll->total_row ?? 0;

        $achiv = $total_tgpo > 0 ? ($total_output / $total_tgpo) * 100 : 0;
        $oee   = $total_target > 0 ? ($total_output / $total_target) * 100 : 0;

        $oee   = round($oee, 2);
        $achiv = round($achiv, 2);

        // ================= FORMAT =================
        $total_target_fmt = intval($total_target) . ' PCS';
        $total_output_fmt = intval($total_output) . ' PCS';
        $total_tgpo_fmt   = intval($total_tgpo) . ' PCS';

        $dbdatapo = (object)[
            'total_target' => $total_target_fmt,
            'total_output' => $total_output_fmt,
            'tgpo_pcs'     => $total_tgpo_fmt,
            'achiv_pcs'    => $achiv,
            'total_row'    => $total_row
        ];

        // ================= STATIC =================
        $werks = DB::table('app_werks')
            ->select('WERKS', 'WERKS_TXT')
            ->where('status', 'active')
            ->orderBy('WERKS')
            ->get();

        $shift = DB::table('apps_arbpl_shift')
            ->select('shift')
            ->groupBy('shift')
            ->orderBy('shift')
            ->get();

        $config = DB::table('config')->select('stdvaloee')->first();
        $std = (float) ($config->stdvaloee ?? 0);

        // ================= MENU =================
        $menus = DB::table('apps_web_menus')
            ->whereNull('delete')
            ->orderBy('parents')
            ->orderBy('id')
            ->get();

        $grouped = [];

        foreach ($menus as $menu) {
            if ($menu->parents == 0) {
                $grouped[$menu->id] = [
                    'header' => $menu,
                    'children' => []
                ];
            } else {
                if (isset($grouped[$menu->parents])) {
                    $grouped[$menu->parents]['children'][] = $menu;
                }
            }
        }

        $dbdatagrid = collect();

        return view('pages.pageoee', compact(
            'werks',
            'shift',
            'dbdatapo',
            'oee',
            'total_target_fmt',
            'total_output_fmt',
            'total_tgpo_fmt',
            'achiv',
            'weeks',
            'weeksachiv',
            'oeearray',
            'achivarray',
            'std',
            'dbdatagrid',
            'grouped',
            'total_row'
        ));
    }

    public function getOee(Request $request)
    {
        $type = $request->type ?? 'PCS';

        // ================= FIELD =================
        if ($type == 'CAR') {
            $unit = 'CAR';
            $chart = Cache::get('oee_chart_kar');
        } elseif ($type == 'TON') {
            $unit = 'TON';
            $chart = Cache::get('oee_chart_ton');
        } else {
            $unit = 'PCS';
            $chart = Cache::get('oee_chart_pcs');
        }

        $sum = Cache::get('oee_summary_all');



        // ================= VALIDASI CACHE =================
        if (!$chart || !$sum) {
            return response()->json([
                'error' => 'Cache not ready'
            ], 500);
        }

        // ================= FORMAT =================
        $weeks = [];
        $oeearray = [];
        $weeksachiv = [];
        $achivarray = [];

        log::info('RAW CHART data', [
            'chart' => $chart
        ]);

        foreach ($chart as $row) {

            $weeks[] = $row->week_number;

            $oeearray[] = round(
                $row->target > 0 ? ($row->actual / $row->target) * 100 : 0,
                2
            );

            $weeksachiv[] = $row->week_number;

            // ⚠️ khusus PCS ada tgpo, KAR & TON belum
            if (isset($row->tgpo)) {
                $achivarray[] = round(
                    $row->tgpo > 0 ? ($row->actual / $row->tgpo) * 100 : 0,
                    2
                );
            } else {
                $achivarray[] = 0;
            }
        }

        Log::info('CHART data', [
            'weeks' => $weeks,
            'oeearray' => $oeearray,
            'weeksachiv' => $weeksachiv,
            'achivarray' => $achivarray
        ]);

        // ================= SUMMARY =================

        if (!$sum) {
            return response()->json(['error' => 'Cache not ready'], 500);
        }



        if ($type == 'CAR') {
            $total_target = $sum->kar_target ?? 0;
            $total_output = $sum->kar_output ?? 0;
            $total_tgpo   = $sum->kar_tgpo ?? 0;
        } elseif ($type == 'TON') {
            $total_target = $sum->ton_target ?? 0;
            $total_output = $sum->ton_output ?? 0;
            $total_tgpo   = $sum->ton_tgpo ?? 0;
        } else {
            $total_target = $sum->pcs_target ?? 0;
            $total_output = $sum->pcs_output ?? 0;
            $total_tgpo   = $sum->pcs_tgpo ?? 0;
        }

        $total_row = $sum->total_row ?? 0;


        $total_row    = $sum->total_row ?? 0;

        $achiv = $total_tgpo > 0 ? ($total_output / $total_tgpo) * 100 : 0;
        $oee   = $total_target > 0 ? ($total_output / $total_target) * 100 : 0;

        $oee   = round($oee, 2);
        $achiv = round($achiv, 2);

        // ================= FORMAT UNIT =================
        $total_target_fmt = intval($total_target) . " $unit";
        $total_output_fmt = intval($total_output) . " $unit";
        $total_tgpo_fmt   = intval($total_tgpo) . " $unit";

        $dbdatapo = (object)[
            'total_target' => $total_target_fmt,
            'total_output' => $total_output_fmt,
            'total_tgpo'   => $total_tgpo_fmt,
            'total_row'    => $total_row
        ];

        // ================= CONFIG =================
        $config = DB::table('config')->select('stdvaloee')->first();
        $std = (float) ($config->stdvaloee ?? 0);

        // ================= RETURN =================
        return response()->json([
            'dbdatapo' => $dbdatapo,
            'total_row' => $total_row,
            'total_target' => $total_target_fmt,
            'total_output' => $total_output_fmt,
            'total_tgpo' => $total_tgpo_fmt,
            'oee' => $oee,
            'achiv' => $achiv,
            'weeks' => $weeks,
            'weeksachiv' => $weeksachiv,
            'oeearray' => $oeearray,
            'achivarray' => $achivarray,
            'std' => $std,
        ]);
    }
    public function searchoee(Request $request)
    {
        // ================= PARAM =================
        $factory = $request->factory ?? '';
        $start   = $request->start ?? '';
        $end     = $request->end ?? '';
        $line    = $request->line ?? '';
        $shift   = $request->shift ?? '';

        // ================= CONFIG =================
        $config = DB::table('config')->select('stdvaloee')->first();
        $std = (float) ($config->stdvaloee ?? 0);

        // ================= BASE QUERY =================
        $query = DB::table('vdashboardoeegrp');

        if ($factory) $query->where('WERKS', $factory);

        if ($line) {
            $lines = explode(',', $line);
            $query->whereIn('group_line', $lines);
        }

        if ($shift) $query->where('Shift', $shift);

        if ($start && $end) {
            $query->whereBetween('GSTRP', [
                $start . ' 00:00:00',
                $end   . ' 23:59:59'
            ]);
        } else {
            $query->whereBetween('GSTRP', [
                now()->subWeeks(3),
                now()
            ]);
        }

        // ================= COUNT =================
        $total_row = (clone $query)->count();

        $startTime = microtime(true);

        // ================= QUERY =================
        $data = $query
            ->selectRaw("
            week_number,
            SUM(Targetpcs) as pcs_target,
            SUM(output_pcs) as pcs_actual,
            SUM(tgpo_pcs) as pcs_tgpo
        ")
            ->groupBy('week_number')
            ->orderBy('week_number')
            ->get();

        // ================= FORMAT =================
        $weeks = [];
        $oeearray = [];
        $achivarray = [];

        foreach ($data as $row) {

            $target = (float) $row->pcs_target;
            $actual = (float) $row->pcs_actual;
            $tgpo   = (float) $row->pcs_tgpo;

            // 🔥 compress size
            $weeks[] = (int) filter_var($row->week_number, FILTER_SANITIZE_NUMBER_INT);

            $oeearray[] = round($target > 0 ? ($actual / $target) * 100 : 0, 2);
            $achivarray[] = round($tgpo > 0 ? ($actual / $tgpo) * 100 : 0, 2);
        }

        // ================= SUMMARY =================
        $total_target = (float) $data->sum('pcs_target');
        $total_output = (float) $data->sum('pcs_actual');
        $total_tgpo   = (float) $data->sum('pcs_tgpo');

        $achiv = $total_tgpo > 0 ? ($total_output / $total_tgpo) * 100 : 0;
        $oee   = $total_target > 0 ? ($total_output / $total_target) * 100 : 0;

        $oee   = round($oee, 2);
        $achiv = round($achiv, 2);

        $total_target_fmt = intval($total_target) . ' PCS';
        $total_output_fmt = intval($total_output) . ' PCS';
        $total_tgpo_fmt   = intval($total_tgpo) . ' PCS';

        $endTime = microtime(true);

        Log::info('QUERY TIME', [
            'duration_ms' => round(($endTime - $startTime), 2)
        ]);

        $dbdatagrid = collect();
        // ================= RESPONSE =================
        $response = response()->json([

            'dbdatagrid'   => $dbdatagrid,
            'total_target' => $total_target_fmt,
            'total_output' => $total_output_fmt,
            'total_tgpo'   => $total_tgpo_fmt,
            'total_row'    => $total_row,

            'oee'   => $oee,
            'achiv' => $achiv,

            'weeks'      => $weeks,
            'oeearray'   => $oeearray,
            'achivarray' => $achivarray,
            'std'        => $std,

        ]);

        // ================= 🔥 PHP GZIP FALLBACK =================
        if (extension_loaded('zlib') && strpos(request()->header('Accept-Encoding'), 'gzip') !== false) {
            $response->header('Content-Encoding', 'gzip');
            $response->setContent(gzencode($response->getContent(), 6));
        }

        return $response;
    }

    public function getGridData(Request $request)
    {
        ini_set('memory_limit', '1024M');

        // ================= PARAM =================
        $mode    = $request->mode ?? 1;

        $factory = $request->factory ?? '';
        $start   = $request->start ?? '';
        $end     = $request->end ?? '';
        $line    = $request->line ?? '';
        $shift   = $request->shift ?? '';

        // ================= BASE QUERY =================
        $query = DB::table('vdashboardoeegrp');

        // ================= MODE =================
        if ($mode == 2) {

            // 🔥 MODE FILTER
            if ($factory) $query->where('WERKS', $factory);

            if ($line) {
                $lines = explode(',', $line);
                $query->whereIn('group_line', $lines);
            }

            if ($shift) $query->where('Shift', $shift);

            if ($start && $end) {
                $query->whereBetween('GSTRP', [
                    $start . ' 00:00:00',
                    $end   . ' 23:59:59'
                ]);
            }
        } else {

            // 🔥 MODE INDEX (DEFAULT)
            $query->whereBetween('GSTRP', [
                now()->subWeeks(3),
                now()
            ]);
        }

        // ================= ORDER =================
        $data = $query
            ->orderByDesc('GSTRP')
            ->get();

        // ================= RETURN =================
        return response()->json([
            'success' => true,
            'mode' => $mode,
            'total' => $data->count(),
            'data' => $data
        ]);
    }
    public function getLine(Request $request)
    {
        $werks = $request->werks;

        $lines = DB::table('apps_routing_line')
            ->where('werks', $werks)
            ->whereNotNull('group_line')
            ->distinct()
            ->orderBy('group_line')
            ->pluck('group_line');

        return response()->json($lines);
    }
}
