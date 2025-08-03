@extends('layouts.app')


@section('contents');

<main id="main" class="main">

  <div class="pagetitle">
    <h1>Dashboard</h1>
    <nav>
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="">Home</a></li>
        <li class="breadcrumb-item active">Material</li>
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
                        <a href="{{ route('material.create') }}" class="text-white">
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

                    <table id="dataTable" class="display nowrap table-striped table" style="width:100%">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama</th>
                                <th>Stok</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php $i = 0; ?>
                                    @foreach ($material as $data)
                                        <tr >
                                            <td>{{ ++$i }}</td>
                                            <td>{{ $data->nama_material }}</td>
                                            <td>{{ $data->stok }}</td>
                                            <td>
                                                <div class="btn-group">
                                                    <a href="{{ route('material.edit', ['id' => $data->material_id]) }}" class="btn btn-primary editbtn me-2">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    <form id="deleteForm_{{ $data->material_id }}" action="{{ route('material.destroy', ['id' => $data->material_id]) }}" method="POST">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="button" class="btn btn-danger" onclick="confirmDelete('{{ $data->material_id}}')">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                            
                                        </tr>
                                    @endforeach
                        </tbody>
                    </table>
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

    function confirmDelete(materialId) {
        Swal.fire({
            title: 'Apakah anda yakin?',
            text: 'Untuk menghapus data ini!',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Ya',
            cancelButtonText: 'Tidak'
        }).then((result) => {
            if (result.isConfirmed) {
                // Delete form submission
                document.getElementById('deleteForm_' + materialId).submit();
            }
        });
    }

</script>
@endsection