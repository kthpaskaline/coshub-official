<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Costume;
use App\Models\Rental;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Pengecekan admin secara langsung
        if (auth()->user()->role !== 'admin') {
            return redirect('/home')->with('error', 'Akses ditolak!');
        }

        // 1. Data Statistik Utama
        $totalCostumes = Costume::count();
        $totalRevenue = Rental::where('status', 'paid')->sum('total_price');
        $totalCostumesOut = Rental::whereIn('status', ['shipped', 'rented'])->count();

        // 2. Data Grafik (Per bulan untuk tahun berjalan)
        $chartData = Rental::select(
                DB::raw('MONTH(created_at) as month'),
                DB::raw('COUNT(*) as total')
            )
            ->whereYear('created_at', date('Y'))
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        $monthlyCounts = array_fill(1, 12, 0);
        foreach ($chartData as $data) {
            $monthlyCounts[$data->month] = $data->total;
        }

        // 3. Log Transaksi Terbaru
        $recentRentals = Rental::with(['user', 'costume'])->latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'totalCostumes', 'totalRevenue', 'totalCostumesOut', 
            'monthlyCounts', 'recentRentals'
        ));
    }
}