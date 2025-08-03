@extends('layouts.app')

@section('contents')

<main id="main" class="main">

  <div class="pagetitle">
    <h1>Material</h1>
    <nav>
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="">Home</a></li>
        <li class="breadcrumb-item active">Material</li>
        <li class="breadcrumb-item active">Tambah Material</li>
      </ol>
    </nav>
  </div><!-- End Page Title -->

  <section class="section dashboard">
    <div class="row">
      <div class="container-fluid">
        <div class="col-lg-12">
          <div class="card card-primary card-outline">
            <div class="card-header">
              <h4 class="card-title">Tambah Data Mateial</h4>
            </div>
            <div class="card-body">
              <form id="materialForm" method="POST" action="{{ route('material.store') }}" enctype="multipart/form-data">
                @csrf
                
                <div class="form-group mb-3" hidden>
                  <label for="material_id">ID <span class="text-danger">*</span></label>
                  <input type="text" class="form-control" id="material_id" name="material_id" value="{{ old('material_id') }}" placeholder="Masukan ID ">
                </div>
                
                <div class="form-group mb-3" >
                  <label for="nama_material">Nama Material <span class="text-danger">*</span></label>
                  <input type="text" class="form-control" id="nama_material" name="nama_material" value="{{ old('nama_material') }}" placeholder="Masukan nama material">
                  
                </div>

                <div class="form-group mb-3" >
                  <label for="stok">Stok <span class="text-danger">*</span></label>
                  <input type="number" class="form-control" id="stok" name="stok" value="{{ old('stok') }}" placeholder="Masukan stock">
                
                </div>

                <div class="form-group mb-3" hidden>
                  <label for="status">Status <span class="text-danger">*</span></label>
                  <input type="text" class="form-control" id="status" name="status" value="Aktif">
                </div>

                <div class="modal-footer">
                  <button type="button" class="btn btn-secondary me-2" data-dismiss="modal" onclick="resetForm()">Batal</button>
                  <button type="submit" Text="Create" class="btn btn-primary">Tambah</button>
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
  function resetForm() {
    document.getElementById('materialForm').reset();
  }
</script>

@endsection

