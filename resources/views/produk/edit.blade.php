@extends('layouts.app')

@section('contents')

<main id="main" class="main">

  <div class="pagetitle">
    <h1>Material</h1>
    <nav>
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="">Home</a></li>
        <li class="breadcrumb-item active">Produk</li>
        <li class="breadcrumb-item active">Edit Produk</li>
      </ol>
    </nav>
  </div><!-- End Page Title -->

  <section class="section dashboard">
    <div class="row">
      <div class="container-fluid">
        <div class="col-lg-12">
          <div class="card card-primary card-outline">
            <div class="card-header">
              <h4 class="card-title">Edit Data Produk</h4>
            </div>
            <div class="card-body">
              <form id="materialForm" method="POST" action="{{ route('produk.update', $produk->produk_id) }}" enctype="multipart/form-data">
                @method('PUT')
                @csrf
                <div class="form-group mb-3" >
                  <label for="nama_produk">Nama Produk <span class="text-danger">*</span></label>
                  <input type="text" class="form-control" id="nama_produk" name="nama_produk" value="{{ $produk->nama_produk }}" placeholder="Masukan nama material">
                </div>

                <div class="form-group mb-3" >
                  <label for="quantity">Stok <span class="text-danger">*</span></label>
                  <input type="number" class="form-control" id="quantity" name="quantity" value="{{ $produk->quantity }}" placeholder="Masukan stock">
                </div>


                <div class="form-group">
                  <button class="btn btn-primary btn-sm" onclick="tambahComboBox()">Tambah Material</button>
                  <div id="container" style="display: flex; flex-direction: column;">
                    @foreach($materialproduk as $materialId => $materialData)
                      <div class="combo-box" style="display: flex; align-items: center;">
                        <select class="form-control" name="material_ids[]" required>
                          <option selected value="{{ $materialId }}">{{ $materialData['nama_material'] }}</option>
                            @foreach ($material as $id => $nama)
                              @if($id != $materialId)
                                <option value="{{ $id }}">{{ $nama }}</option>
                              @endif
                            @endforeach
                        </select>
                          <input type="number" name="jumlah_satuan[]" class="jumlah_satuan-input" value="{{ $materialData['jumlah_satuan'] }}" placeholder="Jumlah satuan" oninput="updateJumlah(this)">
                          <input type="number" name="jumlah[]" class="jumlah-input" value="{{ $materialData['jumlah'] }}" readonly placeholder="jumlah">
                          <button class="btn btn-danger btn-sm" onclick="hapusComboBox(this)">Hapus</button>
                        </div>
                    @endforeach
                  </div>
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

let counter = 1;

function tambahComboBox() {
    counter++;

    const container = document.getElementById('container');

    const newComboBox = document.createElement('div');
    newComboBox.classList.add('combo-box');
    newComboBox.style.display = 'flex';
    newComboBox.style.alignItems = 'center';
    newComboBox.innerHTML = `
        <select class="form-control" name="material_ids[]" onchange="validateComboBox(this)" required>
            <option selected value="" disabled>-- Pilih Material --</option>
            @foreach ($material as $materialId => $materialName)
                <option value="{{ $materialId }}" @selected(old('material_ids[]') == $materialId)>
                    {{ $materialName }}
                </option>
            @endforeach
        </select>
        <input type="number" name="jumlah_satuan[]" class="jumlah_satuan-input" value="{{ $materialData['jumlah_satuan'] }}" placeholder="Jumlah satuan" oninput="updateJumlah(this)">
        <input type="text" name="jumlah[]" class="jumlah-input" value="{{ $materialData['jumlah'] }}" readonly placeholder="jumlah">
        <button onclick="hapusComboBox(this)">Hapus</button>
    `;

    container.appendChild(newComboBox);
}

function hapusComboBox(button) {
    const comboBox = button.parentNode;
    comboBox.remove();
}

function validateComboBox(selectElement) {
    const allSelects = document.querySelectorAll('select[name^="material_ids"]');
    const selectedValues = Array.from(allSelects).map(select => select.value);

    const currentValue = selectElement.value;
    const currentIndex = Array.from(allSelects).indexOf(selectElement);

    if (selectedValues.filter(value => value === currentValue).length > 1) {
        alert('material ini sudah anda pilih');
        selectElement.value = '';
    }
}

function updateJumlah(inputElement) {
    const comboBox = inputElement.parentElement;
    const quantity = document.getElementById('quantity').value;
    const jumlahSatuan = inputElement.value;
    const jumlahInput = comboBox.querySelector('.jumlah-input');

    if (quantity && jumlahSatuan) {
        jumlahInput.value = quantity * jumlahSatuan;
    } else {
        jumlahInput.value = '';
    }
}

  function resetForm() {
    document.getElementById('materialForm').reset();
  }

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