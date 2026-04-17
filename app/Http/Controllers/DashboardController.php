<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use SebastianBergmann\Environment\Console;


use App\Models\Produk;

class DashboardController extends Controller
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

        $menus = DB::table('apps_web_menus') // sesuaikan nama tabel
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



        Log::info('Grouped Menus:', $grouped);

      

       
        return view('pages.dashboard', compact('stats', 'achievements', 'activities', 'grouped'));
    }
}
