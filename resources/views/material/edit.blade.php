@extends('layouts.app')

@section('contents')

<main id="main" class="main">

  <div class="pagetitle">
    <h1>Material</h1>
    <nav>
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="">Home</a></li>
        <li class="breadcrumb-item active">Material</li>
        <li class="breadcrumb-item active">Edit Material</li>
      </ol>
    </nav>
  </div><!-- End Page Title -->

  <section class="section dashboard">
    <div class="row">
      <div class="container-fluid">
        <div class="col-lg-12">
          <div class="card card-primary card-outline">
            <div class="card-header">
              <h4 class="card-title">Edit Data Material</h4>
            </div>
            <div class="card-body">
              <form method="POST" action="{{ route('material.update', $material->material_id) }}" enctype="multipart/form-data">
                @method('PUT')
                @csrf
                <div class="form-group mb-3" >
                  <label for="nama_material">Nama Material <span class="text-danger">*</span></label>
                  <input type="text" class="form-control" id="nama_material" name="nama_material" value="{{ $material->nama_material }}" placeholder="Masukan nama material">
                </div>

                <div class="form-group mb-3" >
                  <label for="stok">Stok <span class="text-danger">*</span></label>
                  <input type="number" class="form-control" id="stok" name="stok" value="{{ $material->stok }}" placeholder="Masukan stock">
                </div>

                 

                <div class="modal-footer">
                  <button type="button" class="btn btn-secondary me-2" data-dismiss="modal">Batal</button>
                  <button type="submit" Text="Edit" class="btn btn-primary">Ubah</button>
                </div>
                
              </form>
            </div>
          </div>
        </div>    
      </div>
    </div>
  </section>

</main><!-- End #main -->

<script>
    // Display validation errors in Swal
    @if ($errors->any())
    Swal.fire({
        icon: 'error',
        title: 'Whoops!',
        html: '<ul>' +
            @foreach ($errors->all() as $error)
                '<li>{{ $error }}</li>' +
            @endforeach
            '</ul>'
    });
@endif

// Display success message in Swal
@if (session('success'))
    Swal.fire({
        icon: 'success',
        title: 'Success!',
        text: '{{ session('success') }}'
    });
@endif

// Display error message in Swal
@if (session('error'))
    Swal.fire({
        icon: 'error',
        title: 'Error!',
        text: '{{ session('error') }}'
    });
@endif
</script>

@endsection