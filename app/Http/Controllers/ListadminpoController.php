<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use SebastianBergmann\Environment\Console;


use App\Models\Produk;

class ListadminpoController extends Controller
{


    public function index()
    {

        $start = Carbon::now()->subWeeks(3)->startOfDay();
        $end   = Carbon::now()->subWeeks(3)->endOfDay();

        $werks = DB::table('app_werks')
            ->select('WERKS', 'WERKS_TXT')
            ->where('status', 'active')
            ->orderBy('WERKS')
            ->get();


        $dbpo = DB::table('v_adminpo_qty')

            ->whereBetween('GSTRP', [
                Carbon::now()->subWeeks(5),
                Carbon::now()
            ])
            ->orderBy('GSTRP', 'desc')
            ->get();

        return view('pages.listadminpo', compact('werks', 'dbpo'));
    }


    public function applyFilter(Request $request)
    {
        $query = DB::table('v_adminpo_qty');

        $start = $request->start;
        $end   = $request->end;
        $plant = $request->plant;
        $po    = $request->po;

        // 🔥 RULE: plant ada, periode kosong → 5 minggu terakhir
        if ($plant && !$start && !$end) {
            $query->whereBetween('GSTRP', [
                now()->subWeeks(5),
                now()
            ]);
        } else {
            if ($start) {
                $query->whereDate('GSTRP', '>=', $start);
            }

            if ($end) {
                $query->whereDate('GSTRP', '<=', $end);
            }
        }

        // 🔥 filter plant
        if ($plant) {
            $query->where('WERKS', $plant);
        }

        // 🔥 filter PO
        if ($po) {
            $query->where('AUFNR', 'like', '%' . $po . '%');
        }

        Log::info($query->toSql());
        Log::info($query->getBindings());

        $data = $query
            ->orderBy('GSTRP', 'desc')
            ->get();

        return response()->json($data);
    }
}
