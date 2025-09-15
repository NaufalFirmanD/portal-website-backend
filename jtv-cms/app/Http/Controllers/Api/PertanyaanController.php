<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\PertanyaanResource;
use App\Models\Penulis;
use App\Models\Pertanyaan;
use App\Services\Query\Tulisan\PertanyaanServis;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;

class PertanyaanController extends Controller
{
    //
      //submit Pertanyaan
      public function submitTanya(Request $request){
        $pertanyaan = $request->input('pertanyaan');
        $user_token = $request->input('user_token');
        $tanggal = $request->input('tanggal');
        $penulis = $request->input('penulis');
     
        $new_penulis = Penulis::where('seo', $penulis)->first();
        $kepada = $new_penulis->id_penulis;

      
        $profile = Penulis::where(DB::raw('md5(id_penulis)'), $user_token)->first();
       
        if($profile){
            $param_insert = [
                'dari' => $profile->id_penulis,
                'pertanyaan' => $pertanyaan,
                'kepada' => $kepada,
                'tanggal_pertanyaan' => $tanggal,
            ];
            // return $param_insert;   
            $create = Pertanyaan::create($param_insert);
            if($create){
                $respon = [
                    'status' => 'success',
                    'message' => 'Submit berhasil"!'
                ];
            }else{
                $respon = [
                    'status' => 'error',
                    'message' => 'Submit Gagal!'
                    ];
            }
        }else{
            $respon = [
            'status' => 'error',
            'message' => 'Akun Penulis tidak ditemukan!'
            ];
        }

        return json_encode($respon);
    }

    public function listTanya(Request $request, PertanyaanServis $pertanyaan_servis){
        $limit = request('limit') ?? config('jp.api_paginate');
        $limit = $limit >  config('jp.maxlimit') ? config('jp.maxlimit') : $limit;

        $kepada = $request->input('kepada');

        $data = PertanyaanResource::collection($pertanyaan_servis->getListPertanyaan($limit, $kepada));

        $section =[
            'section' => [
                'title' => 'List Pertanyaan',
                'link' =>  config('jp.path_url_be')."api/pertanyaan/list",
            ]];
   
        $list_tanya =$data
         ->additional($section);
       
        return $list_tanya;
    }

    public function akunTanyaList($id, PertanyaanServis $pertanyaan_servis){
        $limit = request('limit') ?? config('jp.api_paginate');
        $limit = $limit >  config('jp.maxlimit') ? config('jp.maxlimit') : $limit;

        $data = PertanyaanResource::collection($pertanyaan_servis->getAkunListPertanyaan($id, $limit));

        $section =[
            'section' => [
                'title' => 'List Pertanyaan Penulis',
                'link' =>  config('jp.path_url_be')."api/akun/list-pertanyaan/$id",
            ]];
   
        $list_akuntanya =$data
         ->additional($section);
       
        return $list_akuntanya;
    }
    

}
