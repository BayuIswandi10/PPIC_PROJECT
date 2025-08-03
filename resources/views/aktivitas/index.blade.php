@extends('layouts.app')

@section('contents')

<main id="main" class="main">

  <div class="pagetitle">
    <h1>Dashboard</h1>
    <nav>
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="">Home</a></li>
        <li class="breadcrumb-item active">Aktivitas</li>
      </ol>
    </nav>
  </div><!-- End Page Title -->

  <section class="section dashboard">
    <div class="row">
      <div class="container-fluid">
        <div class="col-lg-12">
          <div class="card card-primary card-outline">
            <div class="card-header">
              <button class="btn btn-primary btn-md float-right">
                <a href="{{ route('aktivitas.create') }}" class="text-white">
                  <i class="fa fa-plus mr-1"></i> Tambah Data
                </a>
              </button>
            </div>
            <div class="card-body">
              @if (session('success'))
              <script>
                Swal.fire({
                  icon: 'success',
                  title: 'Success!',
                  text: '{{ session('success') }}',
                  showConfirmButton: false,
                  timer: 2000
                });
              </script>
              @endif

              @if (session('error'))
              <script>
                Swal.fire({
                  icon: 'error',
                  title: 'Error!',
                  text: '{{ session('error') }}',
                  showConfirmButton: false,
                  timer: 2000
                });
              </script>
              @endif

              <div class="table-responsive">
                <table id="dataTable" class="display nowrap table-striped table" style="width:100%">
                  <thead>
                    <tr>
                      <th>Nama Aktivitas</th>
                      <th>Nama Produk</th>
                      <th>Nama Material</th>
                      <th>Process Type</th>
                      @for ($i = 1; $i <= 30; $i++)
                      <th>{{ $i }}</th>
                      @endfor
                    </tr>
                  </thead>
                  <tbody>
                    @foreach ($aktivitas as $item)
                      @foreach ($item->produk->groupBy(['id', 'pivot.process_type']) as $produkGroup)
                        @foreach ($produkGroup as $produk)
                          <tr>
                            <td>{{ $item->nama_aktivitas }}</td>
                            <td>{{ $produk->first()->nama_produk }}</td>
                            <td>{{ $produk->first()->material_name }}</td>
                            <td>{{ $produk->first()->pivot->process_type }}</td>
                            @for ($i = 1; $i <= 30; $i++)
                              <td>
                                @php
                                  $jumlah_produk = $produk->where('pivot.tanggal', $i)->sum('pivot.jumlah_produk');
                                @endphp
                                @if ($jumlah_produk > 0)
                                  {{ $jumlah_produk }}
                                @endif
                              </td>
                            @endfor
                          </tr>
                        @endforeach
                      @endforeach
                    @endforeach
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

</main><!-- End #main -->

<script src="https://code.jquery.com/jquery-3.5.1.js"></script>
<script src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>

<script type="text/javascript">
  $(document).ready(function() {
    $('#dataTable').DataTable();
  });
</script>
<style>
  .table-responsive {
    overflow-x: auto;
  }

  .card {
    width: auto;
  }
</style>
@endsection