@extends('layouts.app')

@section('contents')

<main id="main" class="main">

  <div class="pagetitle">
    <h1>Material</h1>
    <nav>
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="">Home</a></li>
        <li class="breadcrumb-item active">Aktivitas</li>
        <li class="breadcrumb-item active">Tambah Aktivitas</li>
      </ol>
    </nav>
  </div><!-- End Page Title -->

  <section class="section dashboard">
    <div class="row">
      <div class="container-fluid">
        <div class="col-lg-12">
          <div class="card card-primary card-outline">
            <div class="card-header">
              <h4 class="card-title">Tambah Data Aktivitas</h4>
            </div>
            <div class="card-body">
            @if ($errors->any())
                  <div class="alert alert-danger">
                      <ul>
                          @foreach ($errors->all() as $error)
                              <li>{{ $error }}</li>
                          @endforeach
                      </ul>
                  </div>
            @endif

              <form id="materialForm" method="POST" action="{{ route('aktivitas.store') }}" enctype="multipart/form-data">
                @csrf

                <div class="form-group mb-3">
                    <label for="nama_aktivitas">Nama Aktivitas <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="nama_aktivitas" name="nama_aktivitas" value="{{ old('nama_aktivitas') }}" placeholder="Masukan nama aktivitas">
                </div>

                <div class="form-group">
                    <button type="button" class="btn btn-primary btn-sm" style="gap: 10px; margin-bottom: 10px;" onclick="tambahComboBox()">Atur Jadwal</button>
                    <div id="container" style="display: flex; flex-direction: column;">
                        <div class="combo-box" style="display: flex; align-items: center; gap: 10px; margin-bottom: 10px;" data-produk-id="1">
                            <select class="form-control produk-select" name="produk_ids[]" onchange="getMaterials(this.value, 1)" required>
                                <option selected value="" disabled>-- Pilih Produk --</option>
                                @foreach ($produk as $produkId => $produkName)
                                    <option value="{{ $produkId }}" @selected(old('produk_ids[]') == $produkId)>
                                        {{ $produkName }}
                                    </option>
                                @endforeach
                            </select>

                            <select class="form-control material-select" name="material_ids[]" required>
                                <option selected value="" disabled>-- Pilih Material --</option>
                            </select>

                            <select class="form-control" name="tanggal[]">
                                <option selected value="" disabled>-- Pilih Hari --</option>
                                @for ($i = 1; $i <= 30; $i++)
                                    <option value="{{ $i }}">{{ $i }}</option>
                                @endfor
                            </select>

                            <select class="form-control" name="process_type[]">
                                <option selected value="" disabled>-- Pilih Proses --</option>
                                <option value="joining">Joining</option>
                                <option value="coating">Coating</option>
                                <option value="machining">Machining</option>
                                <option value="casting">Casting</option>
                            </select>

                            <input type="number" name="jumlah_produk[]" class="jumlah_produk-input" placeholder="Jumlah produk">
                            <button type="button" class="btn btn-danger btn-sm" onclick="hapusComboBox(this)">Hapus</button>
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary me-2" data-dismiss="modal" onclick="resetForm()">Batal</button>
                    <button type="submit" class="btn btn-primary">Tambah</button>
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
    newComboBox.style.gap = '10px';
    newComboBox.style.marginBottom = '10px';
    newComboBox.setAttribute('data-produk-id', counter); // Tambahkan data attribute

    newComboBox.innerHTML = `
        <select class="form-control produk-select" name="produk_ids[]" onchange="getMaterials(this.value, ${counter})" required>
            <option selected value="" disabled>-- Pilih Produk --</option>
            @foreach ($produk as $produkId => $produkName)
                <option value="{{ $produkId }}" @selected(old('produk_ids[]') == $produkId)>
                    {{ $produkName }}
                </option>
            @endforeach
        </select>
        <select class="form-control material-select" name="material_ids[]" required>
            <option selected value="" disabled>-- Pilih Material --</option>
        </select>
        <select class="form-control" name="tanggal[]">
            <option selected value="" disabled>-- Pilih Hari --</option>
            @for ($i = 1; $i <= 30; $i++)
                <option value="{{ $i }}">{{ $i }}</option>
            @endfor
        </select>
        <select class="form-control" name="process_type[]">
            <option selected value="" disabled>-- Pilih Proses --</option>
            <option value="joining">Joining</option>
            <option value="coating">Coating</option>
            <option value="machining">Machining</option>
            <option value="casting">Casting</option>
        </select>
        <input type="number" name="jumlah_produk[]" class="jumlah_produk-input" placeholder="Jumlah produk">
        <button class="btn btn-danger btn-sm" onclick="hapusComboBox(this)">Hapus</button>
    `;

    container.appendChild(newComboBox);
}

function getMaterials(produkId, counter) {
    if (produkId) {
        fetch(`/get-materials/${produkId}`)
            .then(response => response.json())
            .then(data => {
                const comboBox = document.querySelector(`[data-produk-id="${counter}"]`);
                const materialSelect = comboBox.querySelector('.material-select');
                materialSelect.innerHTML = '<option selected value="" disabled>-- Pilih Material --</option>';
                data.forEach(material => {
                    const option = document.createElement('option');
                    option.value = material.material_id;
                    option.textContent = `${material.nama_material} `;
                    materialSelect.appendChild(option);
                });
            })
            .catch(error => console.error('Error fetching materials:', error));
    }
}

function hapusComboBox(button) {
    const comboBox = button.parentNode;
    comboBox.remove();
}

function resetForm() {
    document.getElementById('materialForm').reset();
}

</script>
@endsection