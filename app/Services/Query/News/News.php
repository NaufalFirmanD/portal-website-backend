<?php

namespace App\Services\Query\News;

use App\Models\Berita;
use App\Models\Biro;
use App\Models\TaxonomyTagging;
use Illuminate\Contracts\Database\Eloquent\Builder;

class News
{
            public function getHeadline($id, $limit)
        {
            // Menggunakan kunci cache yang sedikit lebih baik untuk menghindari collision
            $cacheKey = 'BeritaHeadline_' . $id;

            return cache()->lock('lock_' . $cacheKey, 10)->get(
                fn () => cache()->remember($cacheKey, now()->addMinutes(5), function () use ($id, $limit) {

                    // 1. Mulai dengan query builder dasar
                    $query = Berita::query();

                    // 2. Terapkan logika kondisional
                    if ($id == 'portal-jtv') {
                        // Jika ID adalah 'portal-jtv', kita tidak memfilter berdasarkan biro.
                        // Query akan mengambil headline dari semua biro.
                    } else {
                        // Jika ID adalah biro spesifik (contoh: 'jtv-jember')...
                        $getbiro = Biro::where('seo', $id)->first();

                        // 3. Tambahkan penjaga untuk biro yang tidak ditemukan
                        if (!$getbiro) {
                            // Kembalikan koleksi kosong karena fungsi ini menggunakan ->get()
                            return collect([]);
                        }

                        // Ambil ID pengguna dari biro tersebut dan filter query-nya
                        $penggunas = $getbiro->penggunaz->pluck('id_pengguna');
                        $query->whereIn('id_pengguna', $penggunas);
                    }

                    // 4. Lanjutkan dengan sisa query dan eksekusi
                    return $query->latest('date_publish_berita')
                        ->with(['pengguna.biro'])
                        ->where('status_berita', 'Publish')
                        ->where('tipe_berita_utama', '1')
                        ->limit($limit)
                        ->get();
                })
            );
        }

            public function getTerbaru($id, $limit)
        {
            // Mendefinisikan kunci cache yang lebih bersih
            $cacheKey = 'BeritaTerbaru_' . $id;

            return cache()->lock('lock_' . $cacheKey, 10)->get(
                fn () => cache()->remember($cacheKey, now()->addMinutes(1), function () use ($id, $limit) {

                    // 1. Mulai dengan query builder dasar
                    $query = Berita::query();

                    // 2. Terapkan logika kondisional berdasarkan ID
                    if ($id == 'portal-jtv') {
                        // Jika 'portal-jtv', maka kita akan mengambil berita terbaru dari semua biro
                        // Tidak ada filter tambahan yang diperlukan di sini.
                    } else {
                        // Jika ID adalah untuk biro spesifik...
                        $getbiro = Biro::where('seo', $id)->first();

                        // 3. Tambahkan penjaga untuk kasus biro tidak ditemukan
                        if (!$getbiro) {
                            // Kembalikan paginator kosong karena fungsi ini menggunakan ->paginate()
                            return new \Illuminate\Pagination\LengthAwarePaginator([], 0, $limit);
                        }

                        // Ambil ID pengguna dari biro tersebut dan filter query-nya
                        $penggunas = $getbiro->penggunaz->pluck('id_pengguna');
                        $query->whereIn('id_pengguna', $penggunas);
                    }

                    // 4. Lanjutkan sisa query dan eksekusi dengan paginasi
                    // Catatan: ->with('pengguna') yang kedua dihapus karena sudah tercakup oleh ->with(['pengguna.biro'])
                    return $query->latest('is_berita_terbaru')
                        ->with(['pengguna.biro'])
                        ->latest('date_publish_berita')
                        ->where('status_berita', 'Publish')
                        ->paginate($limit);
                })
            );
        }

            public function getTerbaik($limit)
        {
            // 1. Definisikan kunci cache yang statis dan unik berdasarkan parameter
            $cacheKey = 'BeritaTerbaik_limit_' . $limit;

            // 2. Hapus `cache()->flush()` yang akan merusak performa seluruh aplikasi Anda
            return cache()->lock('lock_' . $cacheKey, 10)->get(
                fn () => cache()->remember($cacheKey, now()->addMinutes(1), function () use ($limit) {

                    // 3. Hapus ->with('pengguna') yang berlebihan karena sudah dicakup oleh ->with(['pengguna.biro'])
                    return Berita::latest('is_berita_terbaik')
                        ->with(['pengguna.biro'])
                        ->latest('date_publish_berita')
                        ->where('status_berita', 'Publish')
                        ->where('is_berita_terbaik', 1)
                        ->paginate($limit);
                })
            );
        }

            public function getPilihan($id, $limit)
        {
            // 1. Definisikan kunci cache yang statis dan unik berdasarkan parameter
            $cacheKey = 'BeritaPilihan_' . $id . '_limit_' . $limit;

            return cache()->lock('lock_' . $cacheKey, 10)->get(
                fn () => cache()->remember($cacheKey, now()->addMinutes(5), function () use ($id, $limit) {

                    // 2. Mulai dengan query builder dasar
                    $query = Berita::query();

                    // 3. Terapkan logika kondisional berdasarkan ID
                    if ($id == 'portal-jtv') {
                        // Jika 'portal-jtv', ambil berita pilihan dari semua biro
                    } else {
                        // Jika ID adalah untuk biro spesifik...
                        $getbiro = Biro::where('seo', $id)->first();

                        // 4. Tambahkan penjaga untuk kasus biro tidak ditemukan
                        if (!$getbiro) {
                            // Kembalikan paginator kosong
                            return new \Illuminate\Pagination\LengthAwarePaginator([], 0, $limit);
                        }

                        // Ambil ID pengguna dari biro tersebut dan filter query-nya
                        $penggunas = $getbiro->penggunaz->pluck('id_pengguna');
                        $query->whereIn('id_pengguna', $penggunas);
                    }

                    // 5. Lanjutkan sisa query dan eksekusi dengan paginasi
                    return $query->latest('date_publish_berita')
                        ->with(['pengguna.biro'])
                        ->where('tipe_berita_pilihan', 1)
                        ->where('status_berita', 'Publish')
                        ->paginate($limit);
                })
            );
        }

            public function getPopuler($id, $limit)
        {
            // 1. Definisikan kunci cache yang statis dan unik berdasarkan parameter
            $cacheKey = 'BeritaPopuler_' . $id . '_limit_' . $limit;

            return cache()->lock('lock_' . $cacheKey, 10)->get(
                fn () => cache()->remember($cacheKey, now()->addMinutes(5), function () use ($id, $limit) {

                    // 2. Mulai dengan query builder dasar
                    $query = Berita::query();

                    // 3. Terapkan logika kondisional berdasarkan ID
                    if ($id == 'portal-jtv') {
                        // Jika 'portal-jtv', ambil berita populer dari semua biro
                    } else {
                        // Jika ID adalah untuk biro spesifik...
                        $getbiro = Biro::where('seo', $id)->first();

                        // 4. Tambahkan penjaga untuk kasus biro tidak ditemukan
                        if (!$getbiro) {
                            // Kembalikan paginator kosong
                            return new \Illuminate\Pagination\LengthAwarePaginator([], 0, $limit);
                        }

                        // Ambil ID pengguna dari biro tersebut dan filter query-nya
                        $penggunas = $getbiro->penggunaz->pluck('id_pengguna');
                        $query->whereIn('id_pengguna', $penggunas);
                    }

                    // 5. Lanjutkan sisa query dan eksekusi dengan paginasi
                    return $query->latest('hit')
                        ->with(['pengguna.biro'])
                        ->where('status_berita', 'Publish')
                        ->where('expired_berita2', '<=', '0')
                        ->where('hit', '>=', '0')
                        ->paginate($limit);
                })
            );
        }

            public function getBreaking($id, $limit)
        {
            // 1. Definisikan kunci cache yang statis dan unik berdasarkan parameter
            $cacheKey = 'BeritaBreaking_' . $id . '_limit_' . $limit;

            return cache()->lock('lock_' . $cacheKey, 10)->get(
                fn () => cache()->remember($cacheKey, now()->addMinutes(5), function () use ($id, $limit) {

                    // 2. Mulai dengan query builder dasar
                    $query = Berita::query();

                    // 3. Terapkan logika kondisional berdasarkan ID
                    if ($id == 'portal-jtv') {
                        // Jika 'portal-jtv', ambil breaking news dari semua biro
                    } else {
                        // Jika ID adalah untuk biro spesifik...
                        $getbiro = Biro::where('seo', $id)->first();

                        // 4. Tambahkan penjaga untuk kasus biro tidak ditemukan
                        if (!$getbiro) {
                            // Kembalikan paginator kosong
                            return new \Illuminate\Pagination\LengthAwarePaginator([], 0, $limit);
                        }

                        // Ambil ID pengguna dari biro tersebut dan filter query-nya
                        $penggunas = $getbiro->penggunaz->pluck('id_pengguna');
                        $query->whereIn('id_pengguna', $penggunas);
                    }

            // 5. Lanjutkan sisa query dan eksekusi dengan paginasi
            // Catatan: ->limit() dihapus karena ->paginate() sudah melakukannya.
            return $query->latest('date_publish_berita')
                ->with(['pengguna.biro'])
                ->where('status_berita', 'Publish')
                ->paginate($limit);
        })
    );
}

    public function getDetail($id)
    {
        // cache()->flush();
        return  cache()->lock("get_BeritaDetail".$id, 10)->get(
            fn () => cache()->remember('detail'.$id, now()->addMinutes(2), function () use ($id) {
                return $data_berita = Berita::where('seo_berita', $id)
                    ->where('status_berita', '!=', 'trash')
                    ->firstOrFail();
            })
        );
    }

    public function getKategori($id, $limit)
    {
        return  cache()->lock("get_Kategori", 10)->get(
            fn () => cache()->remember('kat'.$id, now()->addMinutes(5), function () use ($id , $limit) {
                   return Berita::latest('date_publish_berita')
                   ->latest('date_perubahan_berita')
                //    ->where('rubrik', 1)
                   ->where('status_berita', 'Publish')
                   ->where('seo_kategori_berita', $id)
                   ->paginate($limit);
            })
        );
    }

    public function getKanal($id, $limit)
    {
        return  cache()->lock("get_Kanal", 10)->get(
            fn () => cache()->remember('kanal'.$id, now()->addMinutes(5), function () use ($id , $limit) {
                   return Berita::latest('date_publish_berita')
                    ->latest('date_perubahan_berita')
                    ->where('status_berita', 'Publish')
                    ->where(function($q)use ($id) {
                            $q->where('tag_judul', $id);
                    })
                   ->paginate($limit);
            })
        );
    }

    public function getSearch($id, $limit)
    {
        return  cache()->lock("get_Search$id".now(), 10)->get(
            fn () => cache()->remember('Search'.$id.now(), now()->addMinutes(5), function () use ($id , $limit) {
                   return Berita::latest('date_perubahan_berita')
                   ->where('status_berita', 'Publish')
                   ->where('judul_berita','LIKE','%'.$id.'%')
                   ->paginate($limit);
            })
        );
    }

    public function getIndexBerita($search, $penulis, $kategori, $mulai, $sampai, $limit)
    {

        return  cache()->lock("get_SearchIndex".now(), 10)->get(
        fn () => cache()->remember('SearchIndex'.now(), now()->addMinutes(5), function () use ($search, $penulis, $kategori, $mulai, $sampai, $limit) {
                return Berita::latest('date_perubahan_berita')
                ->where('status_berita', 'Publish')
                ->where(function ($query)  use ($search, $penulis, $kategori, $mulai, $sampai) {
                    if($search!=''){
                        $query->where('judul_berita', 'like','%'.$search.'%');
                    }

                    if($penulis!=''){
                        $query->where('seo_pengguna',$penulis);
                    }

                    if($kategori!=''){
                       $query->where('id_menu_berita',$kategori);
                    }
                    if($mulai!=''){
                        $query->where('date_publish_berita', '>=',$mulai);
                    }

                    if($sampai!=''){
                        $query->where('date_publish_berita', '<=',$sampai);
                    }


                        })
                ->paginate($limit);
            })
        );
    }

    public function getTag($id, $limit)
    {
        return  cache()->lock("get_Tag", 10)->get(
            fn () => cache()->remember('Tags'.$id, now()->addMinutes(2), function () use ($id , $limit) {
                        return Berita::latest('v_berita.date_perubahan_berita')
                        ->join('tagging', 'v_berita.id_berita','=','tagging.id_berita')
                        ->join('tb_tag', 'tagging.id_tag','=','tb_tag.id_tag')
                        ->where('v_berita.status_berita', 'Publish')
                        ->where('tb_tag.seo_tag',$id)
                        ->paginate($limit);
            })
        );
    }




}
