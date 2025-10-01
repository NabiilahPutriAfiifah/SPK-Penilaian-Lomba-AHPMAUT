@extends('layout.admin-layout')
@section('content')


<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Form Input Data</title>
<!-- Tambahkan jQuery jika belum ada -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<!-- Select2 CSS -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/css/select2.min.css" rel="stylesheet" />

<!-- Select2 JS -->
<script src="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/js/select2.min.js"></script>

<style>
.container {
    width: auto;
    margin: auto;
    background: #fff;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
}

.header {
    background: linear-gradient(214.02deg, #B75CFF 6.04%, #671AE4 92.95%);
    color: #fff;
    padding: 15px;
    text-align: center;
    border-radius: 10px 10px 0 0;
    font-size: 20px;
}

label {
    display: block;
    margin: 10px 0 5px;
    font-weight: bold;
}

input,
select,
textarea {
    width: 100%;
    padding: 10px;
    margin-bottom: 10px;
    border: 1px solid #ccc;
    border-radius: 5px;
    font-size: 14px;
}

input[type="file"] {
    padding: 3px;
}

.button-container {
    display: flex;
    justify-content: space-between;
}

.button {
    padding: 10px 20px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    font-size: 16px;
}

.submit-btn {
    background: #28a745;
    color: white;
}

.back-btn {
    background: #6c757d;
    color: white;
}

.error-message {
    background-color: #f44336;
    /* merah soft */
    color: #fff;
    font-size: 0.8rem;
    padding: 4px 8px;
    border-radius: 5px;
    margin-top: 5px;
}
</style>

<div class="container">
    <div class="header">Input Jenis Lomba</div>
    <form action="{{ route('lomba.store', ['id_event' => $event->id]) }}" method="POST" enctype="multipart/form-data">
        @csrf

        <label>Nama Lomba</label>
        <input type="text" name="nama_lomba">
        @error('nama_lomba')
        <p class="error-message">{{ $message }}</p>
        @enderror

        <label>Deskripsi Lomba</label>
        <textarea name="deskripsi_lomba" rows="4"></textarea>
        @error('deskripsi_lomba')
        <p class="error-message">{{ $message }}</p>
        @enderror

        <label>Babak</label>
        <select name="babak" id="babak" class="form-control" onchange="toggleTurunanLomba()">
            <option value="">Pilih Babak</option>
            <option value="Penyisihan ">Penyisihan</option>
            <option value="Penyisihan1">Penyisihan 1</option>
            <option value="Penyisihan2">Penyisihan 2</option>
            <option value="Semi Final">Semi Final</option>
            <option value="Final">Final</option>
        </select>
        @error('babak')
        <p class="error-message">{{ $message }}</p>
        @enderror

        <div id="turunan_lomba_container" style="display: none;">
            <label>Turunan Lomba</label>
            <select name="turunan_lomba" id="turunan_lomba" class="form-control" disabled>
                <option value="">(Pilih Lomba Induk)</option>
                @foreach ($lombaList as $id_lomba => $nama_lomba)
                <option value="{{ $id_lomba }}">{{ $nama_lomba }}</option>
                @endforeach
            </select>
            @error('turunan_lomba')
            <p class="error-message">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-3">
            <label>Tanggal Mulai Lomba</label>
            <input type="date" class="form-control" id="tanggal_mulai_lomba" name="tanggal_mulai_lomba">
            @error('tanggal_mulai_lomba')
            <p class="error-message">{{ $message }}</p>
            @enderror
        </div>

        <label>Tanggal Akhir Lomba</label>
        <input type="date" name="tanggal_akhir_lomba">
        @error('tanggal_akhir_lomba')
        <p class="error-message">{{ $message }}</p>
        @enderror

        <label>Tanggal Mulai Pengumpulan</label>
        <input type="date" name="tanggal_mulai_pengumpulan">
        @error('tanggal_mulai_pengumpulan')
        <p class="error-message">{{ $message }}</p>
        @enderror

        <label>Tanggal Akhir Pengumpulan</label>
        <input type="date" name="tanggal_akhir_pengumpulan">
        @error('tanggal_akhir_pengumpulan')
        <p class="error-message">{{ $message }}</p>
        @enderror

        <label>Tanggal Pengumuman</label>
        <input type="date" name="tanggal_pengumuman">
        @error('tanggal_pengumuman')
        <p class="error-message">{{ $message }}</p>
        @enderror

        <label>Jumlah Pemenang Lomba</label>
        <input type="number" name="jumlah_pemenang">
        @error('jumlah_pemenang')
        <p class="error-message">{{ $message }}</p>
        @enderror

        <label>Fee (Jika tidak berbayar ketik '0')</label>
        <input type="number" name="fee">
        @error('fee')
        <p class="error-message">{{ $message }}</p>
        @enderror

        <label>Pilih Juri</label>
        <select name="pilih_juri" class="form-control">
            <option value="">(Pilih Juri)</option>
            @foreach ($juriList as $id => $username)
            <option value="{{ $username }}">{{ $username }}</option>
            @endforeach
        </select>
        @error('pilih_juri')
        <p class="error-message">{{ $message }}</p>
        @enderror

        <label>Pilih Juri Opsional 1</label>
        <select name="pilih_juri_opsional_1" class="form-control">
            <option value="">(Opsional)</option>
            @foreach ($juriList as $id => $username)
            <option value="{{ $username }}">{{ $username }}</option>
            @endforeach
        </select>
        @error('pilih_juri_opsional_1')
        <p class="error-message">{{ $message }}</p>
        @enderror

        <label>Pilih Juri Opsional 2</label>
        <select name="pilih_juri_opsional_2" class="form-control">
            <option value="">(Opsional)</option>
            @foreach ($juriList as $id => $username)
            <option value="{{ $username }}">{{ $username }}</option>
            @endforeach
        </select>
        @error('pilih_juri_opsional_2')
        <p class="error-message">{{ $message }}</p>
        @enderror

        <label>Buku Panduan</label>
        <input type="file" name="buku_panduan">
        @error('buku_panduan')
        <p class="error-message">{{ $message }}</p>
        @enderror

        <div class="button-container mt-3">
            <button type="submit" class="button submit-btn btn btn-success">Submit</button>
            <button type="button" class="button back-btn btn btn-secondary"
                onclick="window.history.back();">Kembali</button>
        </div>
    </form>

</div>



<script>
function toggleTurunanLomba() {
    let babak = document.getElementById("babak").value;
    let turunanLombaContainer = document.getElementById("turunan_lomba_container");
    let turunanLombaSelect = document.getElementById("turunan_lomba");

    if (babak.includes("Penyisihan ")) {
        turunanLombaContainer.style.display = "none";
        turunanLombaSelect.disabled = true;
        turunanLombaSelect.value = ""; // Reset value jika sebelumnya sudah terisi
    } else {
        turunanLombaContainer.style.display = "block";
        turunanLombaSelect.disabled = false;
    }
}
</script>

@endsection