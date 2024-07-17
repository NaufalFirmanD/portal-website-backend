@extends('layouts.materialize')
    @push('css')
    <link rel="stylesheet" href="{{ asset('') }}assets/vendor/libs/bootstrap-datepicker/bootstrap-datepicker.css" />
    @endpush

      @section('content')
        <div class="container-xxl flex-grow-1 container-p-y">
       
          <div class="d-flex justify-content-between">
            <h5 class="card-header align-items-center mb-2">
            
                  <span class="fw-bold mb-4" style="font-size:large;">
                    <span class="text-muted fw-light">Laporan /</span> Berita</span>
             
            </h5>
            <h5 class="card-header align-items-center mb-2">
              @cekRolePermission('create berita')
              <a href="{{route('berita.create')}}" class="btn btn-md btn-primary"> Add New  </a>
            
             @endcekRolePermission
             
       </h5>
          </div>
           
            <!-- Product List Widget -->
            

            <div class="row gy-4">
              <div class="col-md-12 col-lg-12">
                <div class="card mb-6">
                  <div class="card-widget-separator-wrapper">
                    <div class="card-body card-widget-separator">
                      <div class="row gy-4 gy-sm-1">
                        <div class="col-sm-6 col-lg-6">
                          <divclass="d-flex justify-content-between align-items-start card-widget-1 border-end pb-4 pb-sm-0">
                            <label for="dateRangePicker" class="form-label">Search Report By Date Range</label>
                              <div class="input-group input-daterange" id="bs-datepicker-daterange">
                                <input type="text" id="start_at" placeholder="YYYY-MM-DD" class="form-control" />
                                <span class="input-group-text">to</span>
                                <input type="text" id="end_at" placeholder="YYYY-MM-DD" class="form-control" />
                              </div>
                          </div>
                          <hr class="d-none d-sm-block d-lg-none me-6" />
                        

                        <div class="col-sm-4 col-lg-4">
                          <div class="d-flex justify-content-between align-items-start card-widget-1 border-end pb-4 pb-sm-0">
                            <div class="form-floating form-floating-outline mb-3 mt-3">
                                <select class="select2 form-select" 
                                    id="select_biro_id" name="biro_id">                                                
                                </select>
                                <label for="select_biro_id">Pilih Biro</label>
                            </div>
                          </div>
                        </div>
                        <button type="button" class="btn btn-primary" id="filterBtn">Filter</button>
                      </div>
                      </div>
                    </div>
                  </div>
                </div>

              <div class="card mt-4">
                <div class="card-header">
                
              </div>
                <div class="card-body">
                  @cekRolePermission('read berita')
                  <table class="table table-bordered" id="daterange_table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Biro</th>
                            <th>Username</th></th>
                            <th>Total Publish Berita</th>
                        </tr>
                    </thead>
                    <tbody>
                    </tbody>
                </table>
                   @endcekRolePermission
                </div>
                </div>
              </div>
            </div>
        </div>
             
      @endsection

     
    @push('js')
    <script src="{{ asset('assets/vendor/libs/bootstrap-datepicker/bootstrap-datepicker.js') }}"></script>
    <script>

      $( document ).ready(function() {
        
        const url = document.URL;
        function load() {
          // console.log(url);
        }
        window.onload = load()

        $('.select2').select2();

        fetchmainmenu();
    
    /*       var start_date = moment().subtract(1, 'M');

          var end_date = moment();
 */
          var bsDatepickerRange = $('#bs-datepicker-daterange');
    
            // Range
            if (bsDatepickerRange.length) {
              bsDatepickerRange.datepicker({
                format: 'yyyy-mm-dd',
                autoclose: true,
                clearBtn: true,
                todayHighlight: true,
                orientation: isRtl ? 'auto right' : 'auto left'
              });

            }

            $('#filterBtn').click(function() {
                  var startDate = $('#start_at').val();
                  var endDate = $('#end_at').val();

                  // Perform filtering or AJAX request with startDate and endDate values
                  filterData(startDate, endDate);
              });
            function filterData(startDate, endDate) {
              $.ajax({
            url: "{{ route('getReportNews') }}", // Replace with your actual endpoint
            method: 'GET',
            data: {
                start_date: startDate,
                end_date: endDate
            },
            success: function(response) {
                // Clear existing table rows
                $('#dataTable tbody').empty();
                
                // Populate table with new data
                response.forEach(function(item) {
                    $('#dataTable tbody').append('<tr><td>' + item.name + '</td><td>' + item.date + '</td></tr>');
                });
            },
            error: function(xhr, status, error) {
                console.              error('Error:', status, error);
            }
        });
            }

           
      /*     $('#daterange span').html(start_date.format('MMMM D, YYYY') + ' - ' + end_date.format('MMMM D, YYYY'));

          $('#dateRangePicker').daterangepicker({
              startDate : start_date,
              endDate : end_date
          }, function(start_date, end_date){
              $('#dateRangePicker span').html(start_date.format('MMMM D, YYYY') + ' - ' + end_date.format('MMMM D, YYYY'));

              table.draw();
          }); */

          /* var table = $('#daterange_table').DataTable({
              processing : true,
              serverSide : true,
              ajax : {
                  url : "{{ route('getReportNews') }}",
                  data : function(data){
                      data.from_date = $('#daterange').data('daterangepicker').startDate.format('YYYY-MM-DD');
                      data.to_date = $('#daterange').data('daterangepicker').endDate.format('YYYY-MM-DD');
                  }
              },
              columns : [
                  {data : 'id', name : 'id'},
                  {data : 'biro', name : 'biro'},
                  {data : 'nama_pengguna', name : 'nama_pengguna'},
                  {data : 'jumlah', name : 'jumlah'}
              ]
          });
 */
    });

    function fetchmainmenu() {
        $.ajax({
                url: "{{url('getBiro')}}",
                type: "POST",
                data: {
                    _token: '{{csrf_token()}}'
                },
                dataType: 'json',
                success: function (res) {
                    $('#select_biro_id').html('<option value=""> -- Pilih Nama Biro -- </option>');
                    
                            $.each(res.list_biro, function (key, value) {
                            $("#select_biro_id").append('<option value="' + value
                                .id + '">' + value.nama_biro + '</option>');
                            });
                }
            });
    }
    
     $(document).on('click', '#terbaru_berita', function () {
              var id = $(this).data('id');
              terbaruBerita(id);
     });

     $(document).on('click', '#terbaik_berita', function () {
              var id = $(this).data('id');
              terbaikBerita(id);
     });

     
 /* 
  $(function () {
  // Bootstrap Datepicker
  // --------------------------------------------------------------------
  var bsDatepickerRange = $('#bs-datepicker-daterange');
    
      // Range
      if (bsDatepickerRange.length) {
        bsDatepickerRange.datepicker({
          format: 'yyyy-mm-dd',
          todayHighlight: true,
          orientation: isRtl ? 'auto right' : 'auto left'
        });
      }


  });
 */
  </script>
@endpush