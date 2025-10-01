@extends('layout.admin-layout')
@section('content')

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Form Edit Data</title>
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
    <div class="header">Edit Data Event</div>
    <!-- <form>
        <label>Nama Event </label>
        <input type="text" value="Itechno Cup 2024">

        <label>Logo Event</label>
        <input type="file">

        <label>Deskripsi</label>
        <textarea rows="4">Seiring pesatnya perkembangan teknologi, generasi Z yang antusias dituntut
            meningkatkan
            kapasitas diri melalui pelatihan, kursus, sertifikasi, serta mengembangkan ide, kreasi, dan
            inovasi. Untuk mendukung hal tersebut, Himpunan Mahasiswa Teknik Informatika dan Komputer
            Politeknik Negeri Jakarta (HIMATIK PNJ) mengadakan Informatics Technologies and Computer Cup
            (ITechno Cup) 2024 bertema "One Step Forward for Technology Innovation and Collaboration" berupa
            kompetisi teknologi dan informatika serta seminar bagi mahasiswa/i dan siswa/i SMA/K
            se-Indonesia.</textarea>

        <label>Tanggal Mulai Event</label>
        <input type="date" value="2024-05-20">

        <label>Tanggal Selesai Event</label>
        <input type="date" value="2024-07-31">

        <label>Buku Panduan</label>
        <input type="file">

        <label>File Lainnya (Opsional)</label>
        <input type="file">
        <input type="file">

        <div class="button-container">
            <button type="submit" class="button submit-btn">Simpan</button>
            <button type="back" class="button back-btn"><a href="{{ route('Dashboard') }}">Kembali</a></button>
        </div>
    </form> -->
    <form action="{{ route('event-edit.update', $event->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <label>Nama Event</label>
        <input type="text" name="nama_event" value="{{ old('nama_event', $event->nama_event) }}">
        @error('nama_event')
        <p class="error-message">{{ $message }}</p>
        @enderror

        <!-- <label>Fee</label>
        <input type="number" name="fee" value="{{ old('fee', $event->fee) }}">
        @error('fee')
        <p class="error-message">{{ $message }}</p>
        @enderror -->

        <!-- <label>Status Event</label>
        <select class="form-control select2" id="status_event" name="status_event" required>
            <option value="">Pilih Status</option>
            <option value="belum mulai"
                {{ old('status_event', $event->status_event) == 'belum mulai' ? 'selected' : '' }}>Belum Mulai</option>
            <option value="sedang berlangsung"
                {{ old('status_event', $event->status_event) == 'sedang berlangsung' ? 'selected' : '' }}>Sedang
                Berlangsung</option>
            <option value="sudah selesai"
                {{ old('status_event', $event->status_event) == 'sudah selesai' ? 'selected' : '' }}>Sudah Selesai
            </option>
        </select>
        @error('status_event')
        <p class="error-message">{{ $message }}</p>
        @enderror -->

        <input type="hidden" name="status_event" value="belum mulai">

        <label>Logo Event</label>
        <input type="file" name="gambar_logo">
        @error('gambar_logo')
        <p class="error-message">{{ $message }}</p>
        @enderror

        <label>Deskripsi</label>
        <textarea name="deskripsi_event" rows="4">{{ old('deskripsi_event', $event->deskripsi_event) }}</textarea>
        @error('deskripsi_event')
        <p class="error-message">{{ $message }}</p>
        @enderror

        <label>Tanggal Mulai Event</label>
        <input type="date" name="tanggal_mulai_event"
            value="{{ old('tanggal_mulai_event', $event->tanggal_mulai_event) }}">
        @error('tanggal_mulai_event')
        <p class="error-message">{{ $message }}</p>
        @enderror

        <label>Tanggal Selesai Event</label>
        <input type="date" name="tanggal_selesai_event"
            value="{{ old('tanggal_selesai_event', $event->tanggal_selesai_event) }}">
        @error('tanggal_selesai_event')
        <p class="error-message">{{ $message }}</p>
        @enderror

        <label>Buku Panduan (.pdf)</label>
        <a href="{{ asset('storage/'.$event->buku_panduan) }}" target="_blank">{{ $event->buku_panduan }}</a>
        <input type="file" name="buku_panduan">
        @error('buku_panduan')
        <p class="error-message">{{ $message }}</p>
        @enderror

        <label>File Lainnya (Opsional)</label>
        <input type="file" name="file_opsional_1">
        @error('file_opsional_1')
        <p class="error-message">{{ $message }}</p>
        @enderror


        <div class="button-container">
            <button type="submit" class="button submit-btn">Simpan</button>
            <button type="button" class="button back-btn" onclick="history.back()">Kembali</button>
        </div>
    </form>

</div>

@endsection