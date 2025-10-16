<?php

namespace App\Http\Livewire;

use App\Models\Pengguna;
use App\Models\TbBerita; // Menggunakan model TbBerita yang menunjuk ke tabel asli
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Rappasoft\LaravelLivewireTables\Views\Filters\SelectFilter;
use Rappasoft\LaravelLivewireTables\DataTableComponent;
use Rappasoft\LaravelLivewireTables\Views\Column;
use Rappasoft\LaravelLivewireTables\Views\Filters\TextFilter;
use Illuminate\Support\Str;

class BeritaTable extends DataTableComponent
{
    // Properti dan metode lain tidak perlu diubah
    public $judul, $idberita, $konten, $seo;

    private function resetInputFields(){
        $this->judul = '';
        $this->idberita = '';
        $this->konten = '';
        $this->seo = '';
    }

    public function generateSlug()
    {
        $this->seo = Str::slug($this->judul);
    }

    public function edit($idberita)
    {
        $post = TbBerita::where('id_berita',$idberita)->firstOrFail();
        $this->idberita = $idberita;
        $this->judul = $post->judul_berita;
        $this->konten = $post->artikel_berita;
        $this->seo = $post->seo_berita;
        $this->emit('updateModal');
    }

    public function cancel()
    {
        $this->resetInputFields();
    }

    public bool $columnSelect = true;
    public string $tableName = 'tb_berita';

    public function configure(): void
    {
        $this->setPrimaryKey('id_berita')->setPerPage(50);
    }

    // app/Http/Livewire/BeritaTable.php

// app/Http/Livewire/BeritaTable.php

// app/Http/Livewire/BeritaTable.php

public function columns(): array
{
    return [
        Column::make('ID', 'id_berita')->sortable(),
        Column::make('Judul Berita', 'judul_berita')->searchable(),

        // TAMBAHKAN BLOK INI
        Column::make("Status", "status_berita")
            ->searchable()
            ->sortable()
            ->label(function ($row) {
                $nama_pengguna = $row->pengguna?->nama_pengguna ?? 'N/A';
                $penggunaBadge = '<span class="badge bg-secondary">'.$nama_pengguna.'</span>';
                $statusBadge = match ($row->status_berita) {
                    'Publish' => '<span class="badge bg-success">Publish</span>',
                    'Schedule' => '<span class="badge bg-info">Schedule</span>',
                    'Draft' => '<span class="badge bg-secondary">Draft</span>',
                    'trash' => '<span class="badge bg-danger">Trash</span>',
                    default => '<span class="badge bg-dark">Unknown</span>', // Dibuat lebih aman
                };
                return $statusBadge . '<br>' . $penggunaBadge;
            })->html(),

            Column::make("Publish", "date_publish_berita")
            ->sortable()
            ->label(fn ($row) => ($row->date_publish_berita && $row->date_publish_berita != "0000-00-00 00:00:00") ? \Carbon\Carbon::parse($row->date_publish_berita)->format('j F y H:i:s') : '---')
            ->html(),

            // LANGKAH 4: TAMBAHKAN 3 BLOK TERAKHIR INI
        Column::make("Terbaru")
            ->label(fn($row) => $row->is_berita_terbaru == '1' ? '<span class="badge bg-success"><i class="mdi mdi-check"></i></span>' : '<span class="badge bg-secondary"><i class="mdi mdi-minus"></i></span>')
            ->html(),

        Column::make("Terbaik")
            ->label(fn($row) => $row->is_berita_terbaik == '1' ? '<span class="badge bg-warning"><i class="mdi mdi-star"></i></span>' : '<span class="badge bg-secondary"><i class="mdi mdi-star"></i></span>')
            ->html()
            ->hideIf(!auth()->check() || auth()->user()->getRoleNames()->first() != 'admin'),

        Column::make("Action")
            ->label(function ($row) {
                $edit = '';
                $delete = '';
                if (auth()->check() && auth()->user()->can('update berita')) {
                    $edit = '<a href="'.route('berita.update', ['id' => $row->id_berita]).'" target="_blank" class="btn btn-xs btn-secondary mb-1"><i class="mdi mdi-pencil mdi-12px"></i></a>';
                }
                if (auth()->check() && auth()->user()->can('delete berita')) {
                    $delete = '<button data-id="'.$row->id_berita.'" class="btn btn-xs btn-danger" id="trash_berita"><i class="mdi mdi-trash-can mdi-12px"></i></button>';
                }
                return $row->status_berita != 'trash' ? $edit.' '.$delete : $edit;
            })->html(),
    ];
}

public function filters(): array
    {
        return [
            TextFilter::make('Judul Berita')
                ->config(['placeholder' => 'Cari Judul'])
                ->filter(fn(Builder $builder, string $value) => $builder->where('judul_berita', 'like', '%'.$value.'%')),

            SelectFilter::make('Status')
                ->options([
                    '' => 'All',
                    'Publish' => 'Publish',
                    'Schedule' => 'Schedule',
                    'Draft' => 'Draft',
                    'Trash' => 'Trash',
                    'Terbaru' => 'Terbaru',
                    // DATA BARU: Opsi filter "Terbaik" diaktifkan kembali
                    'Terbaik' => 'Terbaik',
                ])
                ->filter(function (Builder $builder, string $value) {
                    if ($value === 'Terbaru') {
                        $builder->where('is_berita_terbaru', '1')->where('status_berita', 'Publish');
                    } elseif ($value === 'Terbaik') {
                        // DATA BARU: Logika filter "Terbaik" diaktifkan kembali
                        $builder->where('is_berita_terbaik', '1')->where('status_berita', 'Publish');
                    } elseif ($value) {
                        $builder->where('status_berita', $value);
                    }
                }),
        ];
    }

    // app/Http/Livewire/BeritaTable.php

public function builder(): Builder
{
    return TbBerita::query()
        ->with('pengguna') // Eager loading relasi pengguna
        ->select(
            'tb_berita.id_berita',
            'tb_berita.judul_berita',
            'tb_berita.status_berita',
            'tb_berita.date_publish_berita',
            'tb_berita.is_berita_terbaru',
            'tb_berita.is_berita_terbaik',
            'tb_berita.id_pengguna' // PENTING: Sertakan foreign key untuk relasi 'pengguna'
        );
}
}
