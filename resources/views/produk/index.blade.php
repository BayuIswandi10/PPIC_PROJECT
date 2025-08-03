@extends('layouts.app')


@section('contents');

<main id="main" class="main">

  <div class="pagetitle">
    <h1>Dashboard</h1>
    <nav>
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="">Home</a></li>
        <li class="breadcrumb-item active">Produk</li>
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
                        <a href="{{ route('produk.create') }}" class="text-white">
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
                                <th>Quantity</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php $i = 0; ?>
                                    @foreach ($produk as $data)
                                        <tr >
                                            <td>{{ ++$i }}</td>
                                            <td>{{ $data->nama_produk }}</td>
                                            <td>{{ $data->quantity }}</td>
                                            <td>
                                                <div class="btn-group">
                                                    <a  class="btn btn-primary editbtn me-2 info-btn" data-id="{{ $data->produk_id }}">
                                                        <i class="fas fa-info"></i>
                                                    </a>

                                                    <a href="{{ route('produk.edit', ['id' => $data->produk_id]) }}" class="btn btn-primary editbtn me-2">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    
                                                    <form id="deleteForm_{{ $data->produk_id }}" action="{{ route('produk.destroy', ['id' => $data->produk_id]) }}" method="POST" >
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="button" class="btn btn-danger" onclick="confirmDelete('{{ $data->produk_id}}')">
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

<button type="button" class="btn btn-primary" data-toggle="modal" data-target="#detailModal">
        Open Modal
    </button>

<!-- Modal -->
<div class="modal fade" id="detailModal" tabindex="-1" role="dialog" aria-labelledby="detailModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="detailModalLabel">Product Details</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Nama Material</th>
                            <th>Jumlah Satuan</th>
                            <th>Jumlah</th>
                        </tr>
                    </thead>
                    <tbody id="detailTableBody">
                        <!-- Details will be appended here by JavaScript -->
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.5.1.js"></script>
<script src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@10"></script>
<script src="https://code.jquery.com/jquery-3.3.1.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.bundle.min.js"></script>


<script type="text/javascript">
    $(document).ready(function() {
        $('#dataTable').DataTable();

        // Handle info button click
        $('.info-btn').on('click', function() {
            var produkId = $(this).data('id');
            $.ajax({
            url: '/produk/' + produkId + '/details',
            type: 'GET',
            success: function(data) {
                var tbody = $('#detailTableBody');
                tbody.empty();
                data.material.forEach(function(material) {
                    var row = '<tr>' +
                        // '<td>' + material.material_id + '</td>' +
                        '<td>' + material.nama_material + '</td>' +
                        '<td>' + material.pivot.jumlah_satuan + '</td>' +
                        '<td>' + material.pivot.jumlah + '</td>' +
                        '</tr>';
                    tbody.append(row);
                });
                $('#detailModal').modal('show');
            },
            error: function(xhr, status, error) {
                console.error('Ajax error:', error);
            }
            });
        });

        $('.close').click(function() {
                $('#detailModal').modal('hide');
        });
    });

    function confirmDelete(produkId) {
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
                document.getElementById('deleteForm_' + produkId).submit();
            }
        });
    }

</script>
@endsection