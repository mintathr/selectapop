<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use ilhamrisky\PddiktiApi\Api;

class PddiktiController extends Controller
{
    public function index()
    {
        // source
        return view('pddikti.index'); // Memanggil file cari-dosen.blade.php
    }

    public function cariDosen(Request $request)
    {
        try {
            // Jika nanti ingin dinamis, Anda bisa mengambil keyword dari request:
            // $keyword = $request->input('keyword', '1344748649130153');
            $keyword = $request->input('keyword', 'elidjen');
            $pddiktiapi = new Api(); // Pastikan class Api sudah di-include/import di atas
            $dosenList = $pddiktiapi->searchDosen($keyword);
            
            // Mengambil ID dosen dengan aman
            $dosen_id = $dosenList[0]['id'] ?? null;
            
            // JIKA DOSEN TIDAK DITEMUKAN
            if (!$dosen_id) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Dosen dengan ID tersebut tidak ditemukan di PDDikti.'
                ], 404);
            }
            
            // JIKA DOSEN DITEMUKAN, AMBIL KARYA ILMIAH
            $karya = $pddiktiapi->getDosenKarya($dosen_id);
            $mengajar = $pddiktiapi->getDosenTeachingHistory($dosen_id);
            $profile = $pddiktiapi->getDosenProfile($dosen_id);
           
            #dd($profile);
            // Kembalikan response JSON sukses
            return response()->json([
                'status' => 'success',
                'dosen' => $dosenList[0],
                'karya_ilmiah'  => $karya,
                'pengalaman_mengajar' => $mengajar,
                'profile' => $profile
            ], 200);

        } catch (\Exception $e) {
            // Antisipasi jika library API PDDikti error/RTO
            return response()->json([
                'status' => 'error',
                'message' => 'Terjadi kesalahan pada sistem: ' . $e->getMessage()
            ], 500);
        }
    }

    public function cariDosen2(Request $request)
    {
        #$keyword = $request->input('keyword', 'elidjen');
        $pddiktiapi = new Api();
        $dosenList = $pddiktiapi->searchDosen('1344748649130153');
        $dosen_id = $dosenList[0]['id'] ?? null;

        if(!$dosen_id) {
            return response()->json(['message' => 'dosentdk ditemukan'], 404);
        }

        $karya = $pddiktiapi->getDosenKarya($dosen_id);
        #$response = $pddiktiapi->searchAll('elidjen');

        // mengembalikan json
        #return response()->json($response);

        #$response = $pddiktiapi->getDosenPenelitian('lecturer-id');
        #$response = $pddiktiapi->searchDosen('1344748649130153');
        #$response = $pddiktiapi->getDosenKarya('K1ctEEuRMjlOTmC2dqMjLblAYG7CpNsuzbM3T55sGds65mVqXUL5BdbTsB5K3wh7BwDtbw==');
        #$response = $pddiktiapi->getDosenPengabdian('1344748649130153');
        #$response = $pddiktiapi->getDosenTeachingHistory('1344748649130153');
        #dd($response);
        return response()->json([
            'dosen' => $dosenList[0],
            'karya_ilmiah'  => $karya
        ]);


    }
}
