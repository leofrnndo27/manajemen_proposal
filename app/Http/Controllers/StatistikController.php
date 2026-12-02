<?php

    namespace App\Http\Controllers;

    use App\Models\Lpj;
    use App\Models\Proposal;
    use Illuminate\Http\Request;
    use Illuminate\Support\Facades\DB;

    class StatistikController extends Controller
    {
        public function index()
        {
            // Hitung Statistik Nasional
            $totalProposal = Proposal::count();
            $totalLolos = Proposal::where('status_seleksi', 'Lolos')->count();
            $totalLpj = Lpj::count();

            // Hitung Statistik Per Provinsi
            $statistikProvinsi = Proposal::join('pengusuls', 'proposals.nik_pengusul', '=', 'pengusuls.nik')
                ->select(
                    'pengusuls.provinsi',
                    DB::raw('count(proposals.id) as total_proposal'),
                    DB::raw("sum(case when proposals.status_seleksi = 'Lolos' then 1 else 0 end) as total_lolos")
                )
                ->groupBy('pengusuls.provinsi')
                ->orderBy('total_proposal', 'desc')
                ->get();
            
            return view('statistik.index', compact(
                'totalProposal', 
                'totalLolos', 
                'totalLpj', 
                'statistikProvinsi'
            ));
        }
    }