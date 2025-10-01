@extends('layout.admin-layout')
@section('content')


<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Form Input Data</title>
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

.event-buttons {
    display: flex;
    gap: 15px;
}

.event-button {
    background: #df4adf;
    padding: 0.25rem 1rem;
    border-radius: 0.5rem;
    font-weight: bold;
    font-size: 14px;
}

.event-button i {
    margin-right: 0.5rem;
}

.bg-purple {
    background: linear-gradient(214.02deg, #B75CFF 6.04%, #671AE4 92.95%);
}

.bg-darkblue {
    background: linear-gradient(113.49deg, #984D38 -30.3%, #181E41 58.12%);
}
</style>


<div class="container">
    <div class="header">Pilih Peserta yang Lolos ke Babak Selanjutnya</div>

    <div class="card p-4">
        @if(isset($lombaSebelumnya))
        <h5>Lomba Sebelumnya: {{ $lombaSebelumnya->nama_lomba }}</h5>
        @else
        <h5 class="text-danger">Tidak ada lomba sebelumnya</h5>
        @endif
        <h5>Lomba Babak Selanjutnya: {{ $lombaBaru->nama_lomba }}</h5>
        <br>
        <form action="{{ route('babak-selanjutnya.store', $lombaBaru->id_lomba) }}" method="POST">
            @csrf
            <div id="peserta-container">
                <div class="peserta-group mb-1">
                    <select name="peserta_lolos[]" class="form-control">
                        <option value="">-- Pilih Peserta --</option>
                        @if(isset($pesertaSebelumnya) && count($pesertaSebelumnya) > 0)
                        @foreach ($pesertaSebelumnya as $peserta)
                        <option value="{{ $peserta->id_pendaftaran }}">
                            {{ $peserta->nama_tim }} - {{ $peserta->email_ketua }}
                        </option>
                        @endforeach
                        @else
                        <option disabled>Tidak ada peserta dari babak sebelumnya</option>
                        @endif
                    </select>
                </div>
            </div>

            <div class="event-buttons text-white">
                <button type="button" class="btn event-button mb-2" id="tambahPeserta">+ Tambah Peserta</button>
            </div>
            <br>
            <br>

            <div class="button-container">
                <button type="submit" class="button submit-btn">Simpan</button>
                <button type="button" class="button back-btn" onclick="window.history.back();">Kembali</button>
            </div>
            <!-- <button type="submit" class="btn btn-primary mt-2">Simpan</button> -->
        </form>
    </div>
</div>

<script>
document.getElementById('tambahPeserta').addEventListener('click', function() {
    let container = document.getElementById('peserta-container');
    let newGroup = document.createElement('div');
    newGroup.classList.add('peserta-group', 'mb-2');

    // Buat select baru dengan opsi peserta
    let selectHTML = `<select name="peserta_lolos[]" class="form-control">
        <option value="">-- Pilih Peserta --</option>
        @if(isset($pesertaSebelumnya) && count($pesertaSebelumnya) > 0)
            @foreach ($pesertaSebelumnya as $peserta)
            <option value="{{ $peserta->id_pendaftaran }}">
                {{ $peserta->nama_tim }} - {{ $peserta->email_ketua }}
            </option>
            @endforeach
        @else
            <option disabled>Tidak ada peserta dari babak sebelumnya</option>
        @endif
    </select>`;

    newGroup.innerHTML = selectHTML;
    container.appendChild(newGroup);
});
</script>


<!-- <script>
function tambahAnggota() {
    let container = document.getElementById('anggota-container');
    let index = container.children.length; // Hitung jumlah anggota yang sudah ditambahkan

    let anggotaDiv = document.createElement('div');
    anggotaDiv.innerHTML = `
        <label>Nama Anggota:</label>
        <input type="text" name="anggota_tim[${index}][nama]" required>

        <label>NIM Anggota:</label>
        <input type="text" name="anggota_tim[${index}][nim]" required>

        <label>Email Anggota:</label>
        <input type="email" name="email_anggota[${index}]" required>

        <label>Foto Anggota:</label>
        <input type="file" name="foto_anggota[${index}]" accept="image/*" required>
    `;
    container.appendChild(anggotaDiv);
}

$(document).ready(function() {
    $('.select2').select2({
        placeholder: "Pilih Lomba",
        allowClear: true
    });
});
</script> -->

@endsection