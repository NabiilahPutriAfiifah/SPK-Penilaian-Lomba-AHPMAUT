@extends('layout.admin-layout')
@section('content')
{{-- data sentimen pada chart (hidden) --}}
{{-- {{ dump($sentimenData['positive']) }}
{{ dump($sentimenData['negative']) }}
{{ dd($sentimenData['neutral']) }} --}}

<style>
.event-container {
    border-radius: 1rem;
    padding: 2rem;
    display: flex;
    align-items: center;
    justify-content: center;
    width: 100%;
}

.event-content {
    max-width: 60%;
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
</style>

<div class="event-container" style="background: linear-gradient(214.02deg, #B75CFF 6.04%, #671AE4 92.95%);">
    @csrf
    <div class="event-content">
        <p class="event-title">{{ $event->nama_event }}</p>
        <p class="event-description">{{ $event->deskripsi_event }}
        </p>
        <div class="event-buttons">
            <a href="{{ route('lomba.create', ['id_event' => $event->id]) }}">
                <button class="btn event-button">
                    <i class="fa-solid fa-file-circle-plus"></i>
                    Tambah Lomba
                </button>
            </a>
            <a href="{{ route('event-edit.update', $event->id) }}">
                <button class="btn event-button">Edit Event</button>
            </a>
            @if ($event->buku_panduan)
            <a href="{{ asset('storage/app/public/'.$event->buku_panduan) }}">
                <button class="btn event-button">Buku Panduan</button>
            </a>
            @endif
            @if ($event->file_opsional_1)
            <a href="{{ asset('storage/' . $event->file_opsional_1) }}" target="_blank">
                <button class="btn event-button">File Lainnya</button>
            </a>
            @endif
        </div>
    </div>
    <div class="event-container" style="display: flex; justify-content: center; align-items: center;">
        @if ($event->gambar_logo)
        <img class="event-image" src="{{ asset('storage/'.$event->gambar_logo) }}" alt="Competition Image"
            style="display: flex; justify-content: center; align-items: center;">
        @else
        <img class="event-image" src="{{ asset('images/Lomba2.png') }}" alt="Default Image"
            style="display: flex; justify-content: center; align-items: center;">
        @endif
    </div>

</div>

<span class=" hidden" id="positiveData">1</span>
<span class="hidden" id="negativeData">2</span>
<span class="hidden" id="neutralData">3</span>
<span class="hidden" id="emptyData">4</span>
{{-- card card --}}
@include('partials.admin-card')
<div class="grid grid-cols-12 gap-3 min-h-[430px]">
    {{-- table --}}
    <div class="grid-cols-12 col-span-12 lg:col-span-12">
        @include('partials.admin-table')
    </div>
    {{-- sentimen analysis --}}
    <!-- <div class="grid-cols-12 col-span-12 lg:col-span-4">
        @include('partials.admin-chart')
    </div> -->
</div>
@endsection