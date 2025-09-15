<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Berita;
use App\Models\Opini;
use App\Models\Penulis;
use App\Models\User;
use Carbon\Carbon; // Use Carbon for consistency
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Display the admin dashboard.
     */
    public function index(): View
    {
        // Use Laravel's built-in Carbon for date/time handling
        $now = Carbon::now('Asia/Jakarta');
        $currentYear = $now->year;
        $currentMonth = $now->month; // Dynamically get the current month

        // Use the nullsafe operator (?->) to prevent errors if relationships don't exist.
        // Also, use the null coalescing operator (??) to default to an empty array.
        $penggunas = auth()->user()?->pengguna?->biro?->penggunaz?->pluck('id_pengguna') ?? [];

        // Initialize variables with default "zero" values
        $this_month = 0;
        $berita = 0;
        $publish_news = 0;
        $draft_news = 0;
        $opini = 0;
        $publish_opini = 0;
        $draft_opini = 0;
        $DataBerita = [];

        // **FIX: Only run queries if we have users to filter by.**
        // This prevents the SQL error if the underlying view is broken but the query
        // is triggered by an empty `whereIn` clause.
        if (!empty($penggunas)) {
            // --- Data aggregation based on the user's scope ---

            // Base queries to avoid repetition
            $beritaQuery = Berita::whereIn('id_pengguna', $penggunas);
            $opiniQuery = Opini::where('tipe_opini', '=', 'opini')->whereIn('id_penulis_opini', $penggunas);

            // Counts for Berita (News)
            $this_month = (clone $beritaQuery)->whereYear('date_publish_berita', $currentYear)
                                              ->whereMonth('date_publish_berita', $currentMonth)
                                              ->count();
            $berita = $beritaQuery->count();
            $publish_news = (clone $beritaQuery)->where('status_berita', 'Publish')->count();
            $draft_news = (clone $beritaQuery)->where('status_berita', 'Draft')->count();

            // Counts for Opini (Opinions)
            $opini = $opiniQuery->count();
            $publish_opini = (clone $opiniQuery)->where('status_opini', 'Publish')->count();
            $draft_opini = (clone $opiniQuery)->where('status_opini', 'Draft')->count();

            // --- Chart Data Query ---
            $DataBerita = Berita::select(
                DB::raw("COUNT(*) as count"),
                DB::raw("YEAR(date_publish_berita) as year"),
                DB::raw("MONTH(date_publish_berita) as month"),
                DB::raw("(CASE
                    WHEN MONTH(date_publish_berita)=1  THEN 'JAN'
                    WHEN MONTH(date_publish_berita)=2  THEN 'FEB'
                    WHEN MONTH(date_publish_berita)=3  THEN 'MAR'
                    WHEN MONTH(date_publish_berita)=4  THEN 'APR'
                    WHEN MONTH(date_publish_berita)=5  THEN 'MEI'
                    WHEN MONTH(date_publish_berita)=6  THEN 'JUN'
                    WHEN MONTH(date_publish_berita)=7  THEN 'JUL'
                    WHEN MONTH(date_publish_berita)=8  THEN 'AGT'
                    WHEN MONTH(date_publish_berita)=9  THEN 'SEPT'
                    WHEN MONTH(date_publish_berita)=10 THEN 'OKT'
                    WHEN MONTH(date_publish_berita)=11 THEN 'NOV'
                    WHEN MONTH(date_publish_berita)=12 THEN 'DES'
                END) as BULAN"),
                DB::raw("(CASE
                    WHEN MONTH(date_publish_berita)=1  THEN '#D81B60'
                    WHEN MONTH(date_publish_berita)=2  THEN '#00a65a'
                    WHEN MONTH(date_publish_berita)=3  THEN '#D81C10'
                    WHEN MONTH(date_publish_berita)=4  THEN '#d2d6de'
                    WHEN MONTH(date_publish_berita)=5  THEN '#1d9141'
                    WHEN MONTH(date_publish_berita)=6  THEN '#d1962b'
                    WHEN MONTH(date_publish_berita)=7  THEN '#a049bd'
                    WHEN MONTH(date_publish_berita)=8  THEN '#3e7033'
                    WHEN MONTH(date_publish_berita)=9  THEN '#1d9142'
                    WHEN MONTH(date_publish_berita)=10 THEN '#e34a4a'
                    WHEN MONTH(date_publish_berita)=11 THEN '#d1962b'
                    WHEN MONTH(date_publish_berita)=12 THEN '#b1962b'
                END) as COLOR")
            )
            ->where('status_berita', 'Publish')
            ->whereIn('id_pengguna', $penggunas)
            ->groupBy('year', 'month', 'BULAN', 'COLOR')
            ->orderBy('year', 'asc')
            ->orderBy('month', 'asc')
            ->get();
        }

        // General counts (not scoped to user)
        $penulis = Penulis::count();
        $pengguna = User::count();

        // Pass data to the view
        $data = [
            'DataBerita' => json_encode($DataBerita), // Encode for JavaScript chart libraries
            'this_month' => $this_month,
            'news_count' => $berita,
            'count_publish_news' => $publish_news,
            'count_draft_news' => $draft_news,
            'opini_count' => $opini,
            'count_publish_opini' => $publish_opini,
            'count_draft_opini' => $draft_opini,
            'penulis' => $penulis,
            'pengguna' => $pengguna
        ];

        return view('dashboardadmin', $data);
    }
}

