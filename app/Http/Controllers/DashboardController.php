<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Pelanggan;
use App\Models\Tagihan;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {

        $totalPengguna = User::count();

        $totalPelanggan = Pelanggan::count();

        $pelangganAktif = Pelanggan::where(
            'status_pelanggan',
            'aktif'
        )->count();

        $pelangganSuspend = Pelanggan::where(
            'status_pelanggan',
            'suspend'
        )->count();

        $pelangganPutus = Pelanggan::where(
            'status_pelanggan',
            'putus'
        )->count();

        $tagihanBelumBayar = Tagihan::where(
            'status_bayar',
            'belum_bayar'
        )->count();

        $totalTagihan = Tagihan::count();


        $chartData = Tagihan::selectRaw(
            'MONTH(jatuh_tempo) as bulan,
             COUNT(*) as total'
        )
        ->groupByRaw('MONTH(jatuh_tempo)')
        ->orderByRaw('MONTH(jatuh_tempo)')
        ->get();

        $labels = [
            'Jan',
            'Feb',
            'Mar',
            'Apr',
            'Mei',
            'Jun',
            'Jul',
            'Agu',
            'Sep',
            'Okt',
            'Nov',
            'Des'
        ];

        $data = array_fill(0, 12, 0);

        foreach ($chartData as $item) {

            $data[$item->bulan - 1] = $item->total;

        }

        $tagihanTerbaru = Tagihan::with('pelanggan')
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard.index', compact(
            'totalPengguna',
            'totalPelanggan',
            'pelangganAktif',
            'pelangganSuspend',
            'pelangganPutus',
            'tagihanBelumBayar',
            'totalTagihan',
            'labels',
            'data',
            'tagihanTerbaru'
        ));
    }
}