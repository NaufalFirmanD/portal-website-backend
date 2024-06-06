<?php

namespace App\Http\Livewire;


use App\Models\Berita;
use App\Models\TbBerita;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Cache;
use Rappasoft\LaravelLivewireTables\DataTableComponent;
use Rappasoft\LaravelLivewireTables\Views\Columns\BooleanColumn;
use Rappasoft\LaravelLivewireTables\Views\Column;

use Rappasoft\LaravelLivewireTables\Views\Columns\ImageColumn;
use Rappasoft\LaravelLivewireTables\Views\Columns\LinkColumn;
use Rappasoft\LaravelLivewireTables\Views\Columns\ButtonGroupColumn;
use Rappasoft\LaravelLivewireTables\Views\Filters\SelectFilter;
use Rappasoft\LaravelLivewireTables\Views\Filters\MultiSelectDropdownFilter;
use Rappasoft\LaravelLivewireTables\Views\Filters\MultiSelectFilter;
use Rappasoft\LaravelLivewireTables\Views\Filters\NumberFilter;
use Rappasoft\LaravelLivewireTables\Views\Filters\DateFilter;
use Rappasoft\LaravelLivewireTables\Views\Filters\DateTimeFilter;
use Rappasoft\LaravelLivewireTables\Views\Filters\TextFilter;
use Illuminate\Support\Str;


class BeritaTable extends DataTableComponent
{
    // protected $model = Berita::class;

    // public bool $dumpFilters = true;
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
        $post = Berita::where('id_berita',$idberita)->firstOrFail();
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
    public array $beritas = [];
    
    public $columnSearch = [
        'judul_berita' => null,
        'date_perubahan_berita' => null,
    ];



    public function configure(): void
    {
        $this->setPrimaryKey('id_berita')
        ->setSecondaryHeaderEnabled()
        ->setSecondaryHeaderStatus(true)
        ->setRememberColumnSelectionDisabled()
        // ->setRefreshVisible()
        // ->setRefreshTime(2000)
        ->setHideReorderColumnUnlessReorderingEnabled()
        ->setFilterLayoutSlideDown()
        ->setRememberColumnSelectionDisabled()
        ->setBulkActionsEnabled()
        ->setSelectAllDisabled()
        ->setPerPageAccepted([10, 25, 50, 100])
        ->setPerPage(50)
        ->setSecondaryHeaderTrAttributes(function($rows) {
            return ['class' => 'bg-gray-100'];
        })
        ->setSecondaryHeaderTdAttributes(function(Column $column, $rows) {
            if ($column->isField('id_berita')) {
                return ['class' => 'text-red-500'];
            }

            return ['default' => true];
        })

        ->setFooterTrAttributes(function($rows) {
            return ['class' => 'bg-gray-100'];
        })
        ->setFooterTdAttributes(function(Column $column, $rows) {
            if ($column->isField('judul_berita')) {
                return ['class' => 'text-green-500'];
            }

            return ['default' => true];
        })
        ->setFooterTdAttributes(function(Column $column, $rows) {
            if ($column->isField('is_berita_terbaru')) {
                return [
                    'width' => '10%',
                  ];
            }

            return ['default' => true];
        })
        ->setThAttributes(function(Column $column) {
            if ($column->isField('status_berita')) {
                return [
                  'width' => '10%',
                ];
              }

            if ($column->isField('date_publish_berita')) {
              return [
                'width' => '15%',
              ];
            }

            if ($column->isField('date_perubahan_berita')) {
                return [
                  'width' => '15%',
                ];
              }
            
        
            return [];
          })

        ->setUseHeaderAsFooterEnabled()
        ->setHideBulkActionsWhenEmptyEnabled()
        ->setSingleSortingEnabled()
         /*
        
        ->setSearchDebounce(1000)
        ->setReorderDisabled() 
        ->setSelectAllStatus(true)
        */
        ;
    }

    public function columns(): array
    {
        return [
            Column::make("seo", "seo_berita")
                ->searchable()
                ->sortable()
                ->hideIf(true),
            Column::make("judul_berita", "judul_berita")
                ->searchable()
                ->sortable()
                ->hideIf(true),
            Column::make("Id", "id_berita")
                ->searchable()
                ->sortable()
                ->hideIf(true),
            Column::make("berita baru", "is_berita_terbaru")
                ->searchable()
                ->sortable()
                ->hideIf(true),
           
            Column::make('Judul Berita')
                ->searchable()
                ->label(
                    function ($row)  { 
                        if($row->status_berita=='Publish') {
                        return  '<a href="https://www.portaljtv.com/news/'.$row->seo_berita.'" target="_blank">'.$row->judul_berita.'</a>' ;
                      }else{
                        return $row->judul_berita; 
                      }
                    })
                 ->html(),

            Column::make("Status", "status_berita")                
                ->searchable()
                ->sortable()
                ->format(function( $status_berita ) {
                    if($status_berita=='Publish'){
                        return '<span class="badge bg-success">Publish</span>';
                    }elseif($status_berita=='Schedule'){
                        return '<span class="badge bg-info">Schedule</span>';
                    }elseif($status_berita=='Draft'){
                        return '<span class="badge bg-secondary">Draft</span>';
                    }elseif($status_berita=='trash'){
                        return '<span class="badge bg-danger">Trash</span>';
                    }
                  
                })
                ->html(),

                
            Column::make("Terbaru")                
            ->label(function($row) {
                if($row->is_berita_terbaru=='1'){
                    $terbaru = '<span class="badge bg-success" id="terbaru_berita" data-val="1" data-id="'.$row->id_berita.'"><span class="mdi mdi-check"></span></span>';
                }elseif($row->is_berita_terbaru=='0'){
                    $terbaru = '<span class="badge bg-secondary"  id="terbaru_berita" data-val="0" data-id="'.$row->id_berita.'"><span class="mdi mdi-minus"></span></span>';
                }
                return $terbaru;
              
            })
            ->html(),
            Column::make("Hit", "hit")                
                ->searchable()
                ->sortable(),
            Column::make("Publish at", "date_publish_berita")
                ->sortable()
                ->format(function( $date_publish_berita ) {
                 
                 echo  Carbon::parse($date_publish_berita)->format('j F y H:i:s');
                })
                ->html(),
            Column::make("Updated at", "date_perubahan_berita")
                ->sortable()
                ->format(function( $date_perubahan_berita ) {
                 
                    echo  Carbon::parse($date_perubahan_berita)->format('j F y H:i:s');
                   })
                   ->html(),
            Column::make("Action")
                   ->label(function($row) {
                           
                    $edit = '';
                    $delete = '';
                      
                    if(filled(auth()->user()->getPermissionsViaRoles()->where('name', 'update berita')))
                            {
                                $edit = '<a href="'.route('berita.update','id='.$row->id_berita.'').'" target="_blank" class="btn btn-xs btn-secondary mb-1"><i class="mdi mdi-pencil mdi-12px"></i></a>';
                            }; 
                    
                    if(filled(auth()->user()->getPermissionsViaRoles()->where('name', 'delete berita')))
                            {
                                $delete = '<button data-id="'.$row->id_berita.'" class="btn btn-xs btn-danger" id="trash_berita"><i class="mdi mdi-trash-can mdi-12px"></i></button>';  
                            }; 
                    
                    if($row->status_berita!='trash') {
                        return $edit.'  '.$delete;
                    }else{
                     return $edit;
                    }   
                               
                   })
                   ->html(),
           
        ];
    }


    public function filters(): array
    {
        return [
            TextFilter::make('Judul Berita')
                ->config([
                    'maxlength' => 10,
                    'placeholder' => 'Judul Berita',
                ])
                ->filter(function(Builder $builder, string $value) {
                    $builder->where('judul_berita', 'like', '%'.$value.'%');
                }),
            
        
            SelectFilter::make('Active')
                ->setFilterPillTitle('User Status')
                ->setFilterPillValues([
                    'Publish' => 'Publish',
                    'Terbaru' => 'Terbaru',
                    'Schedule' => 'Schedule',
                    'Draft' => 'Draft',
                    'Trash' => 'Trash',
                ])
                ->options([
                    '' => 'All',
                    'Publish' => 'Publish',
                    'Terbaru' => 'Terbaru',
                    'Schedule' => 'Schedule',
                    'Draft' => 'Draft',
                    'Trash' => 'Trash',
                ])
                ->filter(function(Builder $builder, string $value) {
                    if ($value === 'Publish') {
                        $builder->where('status_berita', 'Publish');
                    } elseif ($value === 'Schedule') {
                        $builder->where('status_berita', 'Schedule');
                    } elseif ($value === 'Draft') {
                        $builder->where('status_berita', 'Draft');
                    }elseif ($value === 'Trash') {
                        $builder->where('status_berita', 'Trash');
                    }
                    elseif ($value === 'Terbaru') {
                        $builder->where('is_berita_terbaru', '1')->where('status_berita', 'Publish');
                    }
                }),
           
        ];
    }


    public function builder(): Builder
    {
      /*  return Cache::remember('get_berita', now()->addMinutes(10), function(){
          
            
        });
        */

        return Berita::query()
        // ->where('status_berita', '!=', 'trash')
        ->latest('is_berita_terbaru')
        ->latest('date_publish_berita')
        ->when($this->columnSearch['judul_berita'] ?? null, fn ($query, $judul_berita) => $query->where('judul_berita', 'like', '%' . $judul_berita . '%'));
    }

    public function bulkActions(): array
    {
        return [
            'activate' => 'Publish',
            'deactivate' => 'Draft',
            'trashed' => 'Trash',
        ];
    }


    public function activate()
    {
        TbBerita::whereIn('id_berita', $this->getSelected())->update(['status_berita' => 'Publish']);

        $this->clearSelected();
        // $this->clearSelected();
        // $this->emit('refreshDatatable');
        $this->setRefreshTime(1000); 
        $this->setRefreshMethod('refresh');
        
    }

    /* public function cekRolePermission($value)
    {
        filled(auth()->user()->getPermissionsViaRoles()->where('name', $value));
    } */

    public function deactivate()
    {
        TbBerita::whereIn('id_berita', $this->getSelected())->update(['status_berita' => 'Draft']);

        $this->clearSelected();
    }

    public function trashed()
    {
        TbBerita::whereIn('id_berita', $this->getSelected())->update(['status_berita' => 'trash']);

        $this->clearSelected();
    }

}
