<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\DetailPenulisResource;
use App\Http\Resources\OpiniAuthorResource;
use App\Http\Resources\OpiniResource;
use App\Models\Opini;
use App\Models\Penulis;
use App\Models\TbOpini;
use App\Services\Query\Tulisan\Tulisan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use DateTime;
use DateTimeZone;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use PhpParser\Node\Stmt\Return_;
use Symfony\Component\HttpKernel\Profiler\Profile;

class AuthCheckController extends Controller
{
    //
    public function index(Request $request)
    {   
        $Now = new DateTime('now', new DateTimeZone('Asia/Jakarta'));

        $email = $request->email;
          $password = md5($request->password);
        
        $cek_query = Penulis::where('email_penulis', $email )->first();
        $hasil = $cek_query ? '1':'0';

        if($hasil == 1){
             $penulis= Penulis::where('email_penulis', $email )->first();  
                //  $penulis->id_penulis;
                   $password_db = $penulis->password;

            if($password ==  $password_db){
                $token = md5($penulis->id_penulis);
                $newdata = [];  
                $newdata['tgl_loginterakhir'] = $Now->format('Y-m-d H:i:s');
    
                Penulis::where('id_penulis',  $penulis->id_penulis )
                ->update($newdata);
    
                return [
                    'status'    => "success",
                    'message'   => "Anda berhasil masuk akun",
                    'token'      => $token,
                    'data'      =>  $penulis,
                ];

            }else{
                return [
                    'status'    => "error",
                    'message'   => "Password Tidak Sesuai !",
                ];
            }
           

        }else{
            return [
                'status'    => "error",
                'message'   => "User tidak ditemukan",
               
            ];
        }
    }

    private function slugify($string){
        return $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $string)));
     }
 
    public function signup(Request $request)
    {   
        $Now = new DateTime('now', new DateTimeZone('Asia/Jakarta'));

        //check data register
      
        // $request_email = 'sosmed1+ahmad@gmail.com';
        // $request_password = '12345';
        // $request_phone = '0';
        // $request_nama = 'Ahmad Zainul Hamdi 1';
        
        // $email = $request_email;
        // $password = md5($request_password); 
        // $phone = $request_phone;
        // $nama = $request_nama;
       
        $nama = $request->nama;
        $email = $request->email;
        $phone = $request->phone;
        $password = md5($request->password);
        
        $cek_query = Penulis::where('email_penulis', $email )->first();
        $hasil = $cek_query ? '1':'0';

        if($hasil == 1){
            $penulis= DetailPenulisResource::make(Penulis::where('email_penulis', $email )
            ->first());      
            return [
                'status'    => "error",
                'message'   => "Akun Penulis Sudah Ada!",
            ];
        }else{
            $newdata = [];  
            $newdata['nama_penulis'] = $nama;
            $newdata['email_penulis'] = $email;
            $newdata['telp_penulis'] = $phone;
            $newdata['password'] = $password;
            $newdata['usernames'] = '';
            $newdata['tentang_penulis'] = '';
            $newdata['profesi_penulis'] = '';
            $newdata['image_penulis'] = '';
            $newdata['tipe_penulis'] = '1';
            $newdata['tgl_berubah'] = $Now->format('Y-m-d H:i:s');
            $newdata['tgl_loginterakhir'] = $Now->format('Y-m-d H:i:s');
            $newdata['seo'] = $this->slugify($nama.'-'.now());

                $create = Penulis::create($newdata);
                $lastId = $create->id;
                $datapenulis = DetailPenulisResource::make(Penulis::where('id_penulis', $lastId)
                ->first());
                $token = Crypt::encryptString($lastId);
                if($create){
                    return [
                    "status" => "success",
                    "message" =>  "Pendaftaran akun berhasil, silahkan cek email untuk konfirmasi",
                    "token" => $token,
                    "data" => $datapenulis,
                    ];
                  
                }
        }

    }

    //akun profile get
    public function akunProfil(Request $request)
    {   
        // $token =  '66f041e16a60928b05a7e228a89c37992';
        $token = $request->input('token');
       
        $profile = Penulis::where( DB::raw('md5(id_penulis)'), $token)
        ->first();
   
        if($profile){
            return [
                'name'  =>  $profile->nama_penulis,
                'photo' =>   config('jp.path_url_be'). config('jp.path_img_profile').$profile->image_penulis,
                'email' =>  $profile->email_penulis,
                'phone' =>  $profile->telp_penulis,
                'token' =>  $token,
                'seo'   =>   $profile->seo,
            ];
        }else{
            return [
                'status'    => "error",
                'message'   => "User tidak ditemukan",
            ];
        }
    }

    function send($recipient, $subjectMessage, $bodyMessage)
    {
        $apiURL = 'https://api.brevo.com/v3/smtp/email';
        $sender = [
            'name' => 'Portal JTV',
            'email' => 'no-reply@portaljtv.com'
        ];

        $headers = [
            'X-header' => 'value',
            'accept' => 'application/json',
            'content-type' => 'application/json',
            'api-key' => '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',
        ];
  
        $postInput = [
            'sender' => $sender,
            'to' => $recipient,
            'subject' => $subjectMessage,
            'htmlContent' => $bodyMessage
        ];
        $response = Http::withHeaders($headers)->post($apiURL, $postInput);
  
        $statusCode = $response->status();
        $responseBody = json_decode($response->getBody(), true);
        return $responseBody;
    }

    // Kirim Link Lupa Password
    public function resetPassword(Request $request)
    {
        $emailTo = $request->input('email');
        // $linkRedirected = $request->input('link');

        // $emailTo = 'iweku1978@gmail.com';
         $linkRedirect = config('jp.path_url_fe');

        $namaTo = "Pelanggan JTV";

        $datapenulis = Penulis::where('email_penulis',$emailTo )->first();
        if($datapenulis){
            $tokenencrypt = md5($datapenulis->id_penulis);
            $namapenulis = $datapenulis->nama_penulis;

             // TARUH FUNGSI GET USER DATA
            // $userData = ...
            $namaTo =  $namapenulis;
            $token = $tokenencrypt;
            $linkRedirected = $linkRedirect ."/reset-password/".$token;

            $recipient[] = [
                'name' => $namaTo,
                'email' => $emailTo
            ];
            $subject = "Konfirmasi Reset Kata Sandi";
            $body = "<html><head></head><body><p>Halo $namaTo,<br></p>Klik link dibawah ini untuk reset password.<br> <a href='$linkRedirected' title='Verify Now'>Reset Password</a></p><br><p>Informasi selengkapnya hubungi PortalJTV.com</p></body></html>";
            
            // return  $token.$body;exit;
            $kirimEmail = $this->send($recipient, $subject, $body);
            if($kirimEmail){
                $respon = [
                    'status' => 'success',
                    'message' => 'Link reset password telah dikirim ke '.$emailTo
                ];
            }else{
                $respon = [
                    'status' => 'error',
                    'message' => 'Akun email '.$emailTo.' tidak ditemukan!'
                ];
            }
        }else{
            $respon = [
                'status' => 'error',
                'message' => 'Akun email '.$emailTo.' tidak ditemukan!'
            ];
        }

      
       
        return json_encode($respon);
    }

    //submit tulisan
    public function tulisanSubmit(Request $request){
        $user_token = $request->input('user_token');
        $judul = $request->input('judul');
        $tipe_tulisan = $request->input('tipe');
        $tanggal = $request->input('tanggal');
        $konten = $request->input('isi');
        $keyword = $request->input('keywords');
        $foto = $request->input('foto');

        if($keyword){
            $isi_tag = implode('# ', $keyword);
        }else{
            $isi_tag = null;
        }
      
  
        $data_penulis = Penulis::where(DB::raw('md5(id_penulis)'),  $user_token )->first();
        $param_insert = [
            'id_penulis_opini' => $data_penulis->id_penulis,
            'judul_opini' => $judul,
            'seo_opini' => $this->slugify($judul),
            'artikel_opini' => $konten,
            'tipe_opini' => $tipe_tulisan,
            'date_input_opini' => $tanggal,
            'tag_opini' => $isi_tag,
            'status_opini' => 'Draft',
            'updated_at' => now(),
        ];

         /* upload foto */
         if($foto!=''){
            try {
                $contents = file_get_contents($foto);
            } catch(\Exception $e) {
             
                $contents = null;
                $param_insert['gambar_opini'] = '';
            }

            if($contents != null){
                $foto = substr($foto, strrpos($foto, '/') + 1);
              
                Storage::disk('jtv')->put("upload-gambar/$foto", $contents);
                $param_insert['gambar_opini'] = $foto;
            }

        }else{
            $param_insert['gambar_opini'] = '';
        }

        // return    $param_insert;
        if($data_penulis){
            $create = TbOpini::create($param_insert);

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

    //Update tulisan
    public function tulisanUpdate(Request $request, TbOpini $opini){
        $user_token = $request->input('user_token');
        $judul = $request->input('judul');
        $tipe_tulisan = $request->input('tipe');
        $tanggal = $request->input('tanggal');
        $konten = $request->input('isi');
        $keyword = $request->input('keywords');
        $foto = $request->input('foto');

        if($keyword){
            $isi_tag = implode('# ', $keyword);
        }else{
            $isi_tag = null;
        }
   
       $profile = Penulis::where(DB::raw('md5(id_penulis)'), $user_token)->first();

           $param_update = [
            'judul_opini' => $judul,
            'seo_opini' => $this->slugify($judul),
            'artikel_opini' => $konten,
            'tipe_opini' => $tipe_tulisan,
            'date_input_opini' => $tanggal,
            'tag_opini' => $isi_tag,
            'status_opini' => 'Draft',
            'updated_at' => now(),
        ];

         /* upload foto */

         if($foto!=''){
            try {
                $contents = file_get_contents($foto);
            } catch(\Exception $e) {
             
                $contents = null;
            }

            if($contents != null){
                $foto = substr($foto, strrpos($foto, '/') + 1);
                Storage::disk('jtv')->put("upload-gambar/$foto", $contents);
                $param_update['gambar_opini'] = $foto;
            }

        }


    //  $param_update;
        if($profile && $opini){
            $updated = $opini->update($param_update);

            if($updated){
                $respon = [
                    'updated' => $updated,
                    'status' => 'success',
                    'message' => 'Update berhasil"!'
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
            'message' => 'Opini tidak ditemukan!'
            ];
        }

        return json_encode($respon);
    }

    //delete tulisan
    public function tulisanDestroy(Request $request, TbOpini $opini)
    {
        // return $opini;
        $user_token = $request->input('user_token');
        $profile = Penulis::where(DB::raw('md5(id_penulis)'), $user_token)->first();
    
        if($profile){
            $deleted_opini = $opini->delete();
       
            if($deleted_opini){
                $respon = [
                    'status' => 'success',
                    'message' => 'Delete Successfully!'
                    ];
            }else{
                $respon = [
                'status' => 'error',
                'message' => 'Opini tidak ditemukan!'
                ];
            }
        }else{
            $respon = [
            'status' => 'error',
            'message' => 'User Tidak ada!'
            ];
        }

        return json_encode($respon);
    }  

    // List Tulisan

    
    public function tulisanList(Request $request, Tulisan $tulisan){
        $user_token = $request->input('user_token');
        $profile = Penulis::where(DB::raw('md5(id_penulis)'), $user_token)->firstOrFail();

        $limit = request('limit') ?? config('jp.api_paginate');
        $limit = $limit >  config('jp.maxlimit') ? config('jp.maxlimit') : $limit;
        $section =[
            'section' => [
                'title' => ($profile) ? $profile->nama_penulis :'',
                'link' =>  config('jp.path_url_be')."api/tulisan/list",
            ]];

        $daftarTulisan = OpiniResource::collection($tulisan->getOpiniAuthor($user_token, $limit))
        ->additional($section);

        return $daftarTulisan;
    }

    // sign up / register
    public function penulisRegister(Request $request)
    {
        $nama = $request->nama;
        $email = $request->email;
        $phone = $request->phone;
        $password = md5($request->password);

        $param_insert = [
            'nama' => $nama,
            'email' => $email,
            'phone' => $phone,
            'password' => $password,
        ];

        $penulis=Penulis::where('email_penulis', $email )
        ->where('password', $password)
        ->first();   
        
        if(!$penulis){
            $create = Penulis::create($param_insert);

            if($create){
                $respon = [
                    'status' => 'success',
                    'message' => 'Pendaftaran akun berhasil, silahkan cek email untuk konfirmasi"!'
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
            'message' => 'Akun Penulis Sudah Ada!'
            ];
        }

        return json_encode($respon);

    }

    //update akun penulis
    public function penulisUpdateProfile(Request $request)
    {
        $token = $request->user_token;
        $nama = $request->nama;
        $email = $request->email;
        $phone = $request->phone;
         $password = $request->password;
        //  $foto = $request->foto;
      
     
        $penulis = Penulis::where(DB::raw('md5(id_penulis)'), $token)
                  ->first();
        
        if($penulis){
            $param_update = [
                'nama_penulis' => $nama,
                'email_penulis' => $email,
                'telp_penulis' => $phone,
                'tgl_berubah' => now(),
            ];
            
            if($password !='' || null){
                $newpassword = md5($request->password);
                $param_update['password'] = $newpassword;
            }
           
           $update = Penulis::where('id_penulis',  $penulis->id_penulis )
            ->update($param_update);

            if($update){
                $respon = [
                    'status' => 'success',
                    'message' => 'update profile berhasil"!'
                ];
            }else{
                $respon = [
                    'status' => 'error',
                    'message' => 'update profile Gagal!'
                    ];
            }
        }else{
            $respon = [
            'status' => 'error',
            'message' => 'Akun Penulis Tidak Ada!'
            ];
        }
        return json_encode($respon);

    }



    public function firebase(Request $request)
    {   
        $Now = new DateTime('now', new DateTimeZone('Asia/Jakarta'));

        $nama = $request->nama;
        $email = $request->email;
        $phone = $request->nohp;
        $photo = $request->photo;
        $uid = $request->uid;

        $password = md5($request->password);
        
        $cek_query = Penulis::where('email_penulis', $email )->first();
        $hasil = $cek_query ? '1':'0';

        if($hasil == 1){     
            Penulis::where('email_penulis', $email) 
            ->update(['uid' => $uid ]);      
            return [
                'status'    => "error",
                'message'   => "Akun Penulis Sudah Ada!",
            ];
        }else{
            $newdata = [];  
            $newdata['uid'] = $uid;
            $newdata['nama_penulis'] = $nama;
            $newdata['email_penulis'] = $email;
            $newdata['telp_penulis'] = $phone;
            $newdata['password'] = '';
            $newdata['usernames'] = '';
            $newdata['tentang_penulis'] = '';
            $newdata['profesi_penulis'] = '';
            $newdata['tipe_penulis'] = '1';
            $newdata['tgl_berubah'] = $Now->format('Y-m-d H:i:s');
            $newdata['tgl_loginterakhir'] = $Now->format('Y-m-d H:i:s');
            $newdata['seo'] = $this->slugify($nama.'-'.now());

             /* get foto */
            if($photo!=''){
                try {
                    $contents =  file_get_contents($photo);
                } catch(\Exception $e) {
                
                    $contents = null;
                    $param_insert['gambar_opini'] = '';
                }

                if($contents != null){
                    $urlName = pathinfo($photo, PATHINFO_FILENAME);
                    $type_img = getimagesize($photo)['mime'];
                    $ektensi = substr($type_img, strrpos($type_img, '/') + 1);
                    $fullname = "$urlName.$ektensi";

                    Storage::disk('jtv')->put("foto-profil/$fullname", $contents);
                    $newdata['image_penulis'] = $fullname;
                }

            }else{
                    $newdata['image_penulis'] = '';
            }


            // return $newdata;

                $create = Penulis::create($newdata);
                $lastId = $create->id_penulis;
                $datapenulis = DetailPenulisResource::make(Penulis::where('id_penulis', $lastId)
                ->first());
                $token = md5($lastId);
                if($create){
                    return [
                    "status" => "success",
                    "message" =>  "Pendaftaran akun berhasil, silahkan cek email untuk konfirmasi",
                    "token" => $token,
                    "data" => $datapenulis,
                    ];
                  
                }else{
                    return [
                        "status" => "error",
                        "message" =>  "Pendaftaran akun Gagal disimpan",
                        ];
                }
        }

    }



}
