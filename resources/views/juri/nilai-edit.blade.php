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


.event-container {
    border-radius: 1rem;
    padding: 2rem;
    display: flex;
    align-items: center;
    justify-content: center;
    width: 100%;
}

.event-content {
    max-width: 100%;
    color: white;
}

.event-title {
    font-weight: bold;
    font-size: 1.5rem;
}

.event-description {
    font-weight: 300;
    font-size: 1rem;
    margin-bottom: 20px;
}

.event-buttons {
    display: flex;
    gap: 15px;
}

.event-button {
    background: #df4adf;
    padding: 0.75rem 1.5rem;
    border-radius: 0.75rem;
    font-weight: bold;
}

.event-button i {
    margin-right: 0.5rem;
}

.event-image {
    max-width: 300px;
    max-height: 300px;
}

.bg-purple {
    background: linear-gradient(214.02deg, #B75CFF 6.04%, #671AE4 92.95%);
}

.bg-darkblue {
    background: linear-gradient(113.49deg, #984D38 -30.3%, #181E41 58.12%);
}
</style>


<div class="event-container" style="background: linear-gradient(214.02deg, #B75CFF 6.04%, #671AE4 92.95%);">
    <div class="event-content flex flex-col items-center text-center">

        <p class="event-title">Nama Tim: {{ $pengumpulan->nama_tim ?? 'Tidak Diketahui' }}</p>
        <!-- <p class="event-description">Email: {{ $pengumpulan->email_ketua ?? '-' }}</p>
        <p class="event-description">Asal Instansi: {{ $pengumpulan->institusi ?? '-' }}</p> -->
        <div class="event-buttons">
            @if (!empty($upload->file_berkas_lomba) && is_array($upload->file_berkas_lomba))
            @foreach ($upload->file_berkas_lomba as $index => $berkas)
            <a href="{{ asset('storage/' . $berkas) }}" target="_blank" class="btn event-button">
                Berkas {{ $index + 1 }}
            </a>
            @endforeach
            @else
            Tidak ada
            @endif
        </div>
    </div>
</div>

<br>

<div class="container">
    <div class="header">Input Nilai Lomba</div>
    <form
        action="{{ route('nilai.update', ['id_event' => $event->id, 'id_lomba' => $lomba->id_lomba, 'id_pengumpulan' => $pengumpulan->id_pengumpulan]) }}"
        method="POST">
        @csrf
        @method('PUT')

        <input type="hidden" name="id_event" value="{{ $event->id }}">
        <input type="hidden" name="id_lomba" value="{{ $lomba->id_lomba }}">
        <input type="hidden" name="id_pengumpulan" value="{{ $pengumpulan->id_pengumpulan }}">
        <input type="hidden" name="id_juri" value="{{ $juri->id }}"> <!-- Menyimpan id juri pertama -->

        <input type="hidden" name="status_penilaian" value="Sudah Dinilai">
        <div class="mb-3">
            <label for="nama_juri" class="form-label">Nama Juri</label>
            <!-- @php
            $firstNilai = $nilai->first();
            @endphp
            <input type="text" class="form-control" name="nama_juri" value="{{ $firstNilai->nama_juri ?? $juri->name }}"
                readonly> -->

            <input type="text" name="nama_juri" value="{{ $nilai->first()->nama_juri ?? '' }}" readonly>

        </div>


        @foreach ($criteria as $c)
        <label class="form-label">{{ $c->name }}</label>
        <input type="hidden" name="criteria_id[]" value="{{ $c->id }}">
        <input type="number" name="nilai[]" value="{{ $nilai[$c->id]->nilai_kriteria ?? '' }}">
        @endforeach



        <label>Saran/Komentar</label>
        <!-- <textarea name="deskripsi" rows="4">{{ old('deskripsi', $nilai[0]->deskripsi ?? '') }}</textarea> -->
        <textarea name="deskripsi">{{ $nilai->first()->deskripsi ?? '' }}</textarea>
        @error('deskripsi')
        <p class="error-message">{{ $message }}</p>
        @enderror



        <div class="button-container">
            <button type="submit" class="button submit-btn">Update</button>
            <button type="button" class="button back-btn" onclick="history.back()">Kembali</button>
        </div>
    </form>
</div>


@endsection