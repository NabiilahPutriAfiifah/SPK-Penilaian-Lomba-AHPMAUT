@extends('layout.admin-layout')
@section('content')

<style>
.container {
    width: auto;
    margin: auto;
    background: #fff;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    margin-top: 20px;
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
    padding: 5px 10px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    font-size: 12px;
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

/* .line {
    line-height: 3rem;
} */


.status-badge {
    font-size: 10px;
    padding: 2px 8px;
    border-radius: 15px;
    display: inline-flex;
    text-align: center;
    /* line-height: 200px; */
    /* Biar teksnya rapi di tengah */
}

.status-belum {
    background-color: yellow;
    color: black;
    font-size: 10px;
    padding: 2px 8px;
    border-radius: 15px;
    display: inline-flex;
}

.status-tidak {
    background-color: red;
    color: white;
    font-size: 10px;
    padding: 2px 8px;
    border-radius: 15px;
    display: inline-flex;
}

.status-diverifikasi {
    background-color: green;
    color: white;
    font-size: 10px;
    padding: 2px 8px;
    border-radius: 15px;
    display: inline-flex;
}

.status-default {
    background-color: blue;
    color: white;
    font-size: 10px;
    padding: 2px 8px;
    border-radius: 15px;
    display: inline-flex;
}


.text-center-status {
    display: flex;
    justify-content: center;
    align-items: center;
    height: 30px;
}

.modal {
    display: none;
    position: fixed;
    z-index: 1000;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0, 0, 0, 0.6);
    justify-content: center;
    align-items: center;
}

.modal-content {
    background: white;
    border-radius: 10px;
    padding: 20px 30px;
    width: 500px;
    max-width: 95%;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.3);
    display: flex;
    flex-direction: column;
    gap: 15px;
    color: black;
}

.modal-actions {
    display: flex;
    justify-content: flex-end;
    gap: 10px;
}

.btn-close {
    background: #e5e7eb;
    padding: 8px 12px;
    border: none;
    border-radius: 5px;
}

.btn-save {
    background: #16a34a;
    color: white;
    padding: 8px 12px;
    border: none;
    border-radius: 5px;
}
</style>

<div class="event-container" style="background: linear-gradient(214.02deg, #B75CFF 6.04%, #671AE4 92.95%);">
    <div class="event-content">
        <p class="event-title">{{ $lomba->nama_lomba }}</p>
        <p class="event-description">{{ $lomba->deskripsi_lomba }}
        </p>
        <div class="event-buttons">
            <a href="{{ route('juri.index', ['id_event' => $event->id, 'id_lomba' => $lomba->id_lomba]) }}">
                <button class="btn event-button">Tambah Kriteria</button>
            </a>
            <!-- <a href="{{ route('berita-acara.show', ['id_event' => $event->id, 'id_lomba' => $lomba->id_lomba]) }}"
                target="_blank" style="margin-right:10px;">
                <button class="btn event-button">Lihat Berita Acara</button>
            </a>
            <a href="{{ route('berita-acara.pdf', ['id_event' => $event->id, 'id_lomba' => $lomba->id_lomba]) }}">
                <button class="btn event-button">Download Berita Acara</button>
            </a> -->
            <!-- Tombol trigger -->
            <button class="btn event-button" onclick="openModal()">
                Download Berita Acara
            </button>

            <!-- Modal -->
            <div id="beritaAcaraModal" class="modal">
                <div class="modal-content">
                    <h3 class="text-lg font-semibold mb-4">Form Berita Acara</h3>

                    <form action="{{ route('berita-acara.pdf') }}" method="POST" target="_blank">
                        @csrf
                        <input type="hidden" name="id_event" value="{{ $event->id }}">
                        <input type="hidden" name="id_lomba" value="{{ $lomba->id_lomba }}">

                        <div class="mb-4">
                            <h4 class="font-bold">Nama Juri</h4>
                            <ul>
                                @foreach ($juriUsers as $index => $juri)
                                <li>
                                    <input type="text" name="juriList[]" id="juriInput{{ $index }}"
                                        value="{{ $juri->nama }} ({{ $juri->username }})" readonly>
                                </li>
                                @endforeach
                            </ul>
                        </div>


                        <div class="mb-4">
                            <h4 class="font-bold">Tanggal Penilaian</h4>
                            <input type="text" name="tanggal_penilaian" id="tanggalPenilaianInput"
                                value="{{ $tanggalSekarang }}">
                        </div>

                        <div class="modal-actions">
                            <button type="button" onclick="closeModal()" class="btn-close">Kembali</button>
                            <button type="submit" class="btn-save">Save / Download</button>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>
</div>





<div class="bg-white rounded-sm h-full shadow-md mb-4 mt-4">
    <h2 class="p-3 text-2xl text-slate-600 font-bold mx-2">Data Lomba</h2>
    <div class="w-full h-full min-h-screen overflow-auto p-2 sm:p-1 md:p-2">
        <div class="w-full overflow-x-auto">
            <table class="table w-full min-w-[800px]">
                <thead>
                    <tr class="bg-gray-400/20">
                        <th class="p-2 text-center md:text-sm">No</th>
                        <th class="p-2 text-center md:text-sm">Nama Tim</th>
                        <th class="p-2 text-center md:text-sm">Status</th>
                        <th class="p-2 text-center md:text-sm">Berkas Lomba</th>
                        @if(Auth::user()->role === 'Juri')
                        <th class="p-2 text-center md:text-sm">Nilai</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @foreach ($pengumpulan as $index => $upload)
                    <tr class="line">
                        <td class="text-xs lg:text-sm text-center">{{ $index + 1 }}</td>
                        <td class="text-xs lg:text-sm text-center">{{ $upload->nama_tim }}</td>

                        <!-- @if(Auth::user()->role === 'Admin' || Auth::user()->role === 'Super Admin')
                        <td class="text-xs lg:text-sm text-center text-center-status">
                            @php
                            $statusClass = match($upload->status_penilaian) {
                            'Belum Dinilai' => 'status-belum',
                            'Sudah Dinilai' => 'status-diverifikasi',
                            default => 'status-default',
                            };
                            @endphp
                            <span class="status-badge {{ $statusClass }}">
                                {{ $upload->status_penilaian }}
                            </span>
                        </td>
                        @endif
                        @if(Auth::user()->role === 'Juri')
                        <td class="text-xs lg:text-sm text-center">{{ $upload->status_penilaian }}</td>
                        @endif -->


                        <td class="text-xs lg:text-sm text-center text-center-status">
                            @php
                            $statusClass = match($upload->status_penilaian) {
                            'Belum Dinilai' => 'status-belum',
                            'On Progress' => 'status-default',
                            'Sudah Dinilai' => 'status-diverifikasi',
                            default => 'status-default',
                            };
                            @endphp
                            <span class="status-badge {{ $statusClass }}">
                                {{ $upload->status_penilaian }}
                            </span>
                        </td>

                        <td class="text-xs lg:text-sm text-center">
                            @if (!empty($upload->file_berkas_lomba) && is_array($upload->file_berkas_lomba))
                            @foreach ($upload->file_berkas_lomba as $index => $berkas)
                            <a href="{{ asset('storage/' . $berkas) }}" target="_blank" class="btn btn-primary btn-sm">
                                Berkas {{ $index + 1 }}
                            </a>
                            @endforeach
                            @else
                            Tidak ada
                            @endif
                        </td>

                        @if(Auth::user()->role === 'Juri')
                        <td class="text-xs lg:text-sm text-center text-white">
                            @if($upload->show_nilai_button)
                            <a href="{{ route('nilai.create', ['id_event' => $event->id, 'id_lomba' => $lomba->id_lomba, 'id_pengumpulan' => $upload->id_pengumpulan]) }}"
                                class="button bg-purple size2 white">Nilai</a>

                            @else
                            <span class="badge bg-success"> </span>
                            @endif
                            @if(!$upload->show_nilai_button)
                            <a href="{{ route('nilai.edit', ['id_event' => $event->id, 'id_lomba' => $lomba->id_lomba, 'id_pengumpulan' => $upload->id_pengumpulan]) }}"
                                class="button bg-darkblue size2 white">Edit Nilai</a>
                            @endif
                        </td>
                        @endif


                    </tr>
                    @endforeach

                </tbody>
            </table>
        </div>
    </div>

</div>
<!-- featured section starts -->

<!-- featured section ends -->

@endsection
<script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>

<script src="./app.js"></script>
<script src="https://unpkg.com/swiper@7/swiper-bundle.min.js"></script>
<script src="{{ asset('./js/landing.js') }}"></script>
<script src="{{ asset('js/login.js') }}"></script>
<script src="{{ asset('js/daftar-lomba.js') }}"></script>
<script>
document.addEventListener("DOMContentLoaded", function() {
    const texts = document.querySelectorAll('#text-truncate');
    texts.forEach(function(text) {
        let content = text.innerText || text.textContent;
        let words = content.split(/\s+/);
        if (words.length > 10) {
            let truncated = words.slice(0, 10).join(' ') +
                "...";
            text.innerText = truncated;
        }
    });
});
</script>

<script>
function openModal() {
    document.getElementById("beritaAcaraModal").style.display = "flex";
}

function closeModal() {
    document.getElementById("beritaAcaraModal").style.display = "none";
}
</script>