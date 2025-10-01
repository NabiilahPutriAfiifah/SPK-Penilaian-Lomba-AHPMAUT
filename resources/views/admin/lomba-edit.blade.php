@extends('layout.admin-layout')

@section('content')
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Lomba</title>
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
    <div class="header">Edit Lomba</div>
    <form action="{{ route('lomba.update', ['id_event' => $event->id, 'id_lomba' => $lomba->id_lomba]) }}" method="POST"
        enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <label>Nama Lomba</label>
        <input type="text" name="nama_lomba" value="{{ old('nama_lomba', $lomba->nama_lomba) }}" required>
        @error('nama_lomba')
        <div class="error-message">{{ $message }}</div>
        @enderror

        <label>Deskripsi Lomba</label>
        <textarea name="deskripsi_lomba" rows="4">{{ old('deskripsi_lomba', $lomba->deskripsi_lomba) }}</textarea>
        @error('deskripsi_lomba')
        <div class="error-message">{{ $message }}</div>
        @enderror

        <label>Babak</label>
        <select name="babak">
            @foreach (['Penyisihan', 'Penyisihan 1', 'Penyisihan 2', 'Semi Final', 'Final'] as $babak)
            <option value="{{ $babak }}" {{ old('babak', $lomba->babak) == $babak ? 'selected' : '' }}>{{ $babak }}
            </option>
            @endforeach
        </select>
        @error('babak')
        <div class="error-message">{{ $message }}</div>
        @enderror

        <label>Tanggal Mulai Lomba</label>
        <input type="date" name="tanggal_mulai_lomba"
            value="{{ old('tanggal_mulai_lomba', \Carbon\Carbon::parse($lomba->tanggal_mulai_lomba)->format('Y-m-d'))}}">
        @error('tanggal_mulai_lomba')
        <div class="error-message">{{ $message }}</div>
        @enderror

        <label>Tanggal Akhir Lomba</label>
        <input type="date" name="tanggal_akhir_lomba"
            value="{{ old('tanggal_akhir_lomba', \Carbon\Carbon::parse($lomba->tanggal_akhir_lomba)->format('Y-m-d'))}}">
        @error('tanggal_akhir_lomba')
        <div class="error-message">{{ $message }}</div>
        @enderror

        <label>Tanggal Mulai Pengumpulan</label>
        <input type="date" name="tanggal_mulai_pengumpulan"
            value="{{ old('tanggal_mulai_pengumpulan', \Carbon\Carbon::parse($lomba->tanggal_mulai_pengumpulan)->format('Y-m-d'))}}">
        @error('tanggal_mulai_pengumpulan')
        <div class="error-message">{{ $message }}</div>
        @enderror

        <label>Tanggal Akhir Pengumpulan</label>
        <input type="date" name="tanggal_akhir_pengumpulan"
            value="{{ old('tanggal_akhir_pengumpulan', \Carbon\Carbon::parse($lomba->tanggal_akhir_pengumpulan)->format('Y-m-d')) }}">
        @error('tanggal_akhir_pengumpulan')
        <div class="error-message">{{ $message }}</div>
        @enderror

        <label>Tanggal Pengumuman</label>
        <input type="date" name="tanggal_pengumuman"
            value="{{ old('tanggal_pengumuman', \Carbon\Carbon::parse($lomba->tanggal_pengumuman)->format('Y-m-d')) }}">
        @error('tanggal_pengumuman')
        <p class="error-message">{{ $message }}</p>
        @enderror

        <label>Jumlah Pemenang Lomba</label>
        <input type="number" name="jumlah_pemenang" value="{{ old('jumlah_pemenang', $lomba->jumlah_pemenang) }}">
        @error('jumlah_pemenang')
        <p class="error-message">{{ $message }}</p>
        @enderror

        <label>Fee (Jika tidak berbayar ketik '0')</label>
        <input type="number" name="fee" value="{{ old('fee', $lomba->fee) }}">
        @error('fee')
        <p class="error-message">{{ $message }}</p>
        @enderror

        <label>Pilih Juri</label>
        <select name="pilih_juri" class="form-control">
            <option value="">(Pilih Juri)</option>
            @foreach ($juriList as $username)
            <option value="{{ $username }}" {{ old('pilih_juri', $lomba->pilih_juri) == $username ? 'selected' : '' }}>
                {{ $username }}
            </option>
            @endforeach
        </select>
        @error('pilih_juri')
        <div class="error-message">{{ $message }}</div>
        @enderror

        <label>Pilih Juri Opsional 1</label>
        <select name="pilih_juri_opsional_1" class="form-control">
            <option value="">(Opsional)</option>
            @foreach ($juriList as $username)
            <option value="{{ $username }}"
                {{ old('pilih_juri_opsional_1', $lomba->pilih_juri_opsional_1) == $username ? 'selected' : '' }}>
                {{ $username }}
            </option>
            @endforeach
        </select>

        <label>Pilih Juri Opsional 2</label>
        <select name="pilih_juri_opsional_2" class="form-control">
            <option value="">(Opsional)</option>
            @foreach ($juriList as $username)
            <option value="{{ $username }}"
                {{ old('pilih_juri_opsional_2', $lomba->pilih_juri_opsional_2) == $username ? 'selected' : '' }}>
                {{ $username }}
            </option>
            @endforeach
        </select>

        <label>Buku Panduan</label>
        <input type="file" name="buku_panduan">
        @error('buku_panduan')
        <div class="error-message">{{ $message }}</div>
        @enderror

        <div class="button-container">
            <button type="submit" class="button submit-btn">Update</button>
            <button type="button" class="button back-btn" onclick="history.back()">Kembali</button>

        </div>
    </form>

</div>

@endsection