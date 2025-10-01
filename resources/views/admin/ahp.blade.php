@extends('layout.admin-layout')
@section('content')

<!-- <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;500;600&display=swap"
    rel="stylesheet">
<link rel=" stylesheet" href="https://use.fontawesome.com/releases/v5.14.0/css/all.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.14.0/css/all.min.css"> -->

<!-- <link rel="stylesheet" href="{{ asset('css/daftar-lomba.css') }}"> -->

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


.modal {
    display: none;
    /* Modal default tersembunyi */
    position: fixed;
    z-index: 1000;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0, 0, 0, 0.5);
    /* Background hitam transparan */
    display: flex;
    justify-content: center;
    align-items: center;
}

.modal-content {
    background-color: white;
    padding: 20px;
    border-radius: 10px;
    width: 400px;
    box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.2);
}

.hidden {
    display: none;
}

.close {
    position: absolute;
    top: 10px;
    right: 20px;
    font-size: 24px;
    cursor: pointer;
}
</style>


<div class="event-container" style="background: linear-gradient(214.02deg, #B75CFF 6.04%, #671AE4 92.95%);">
    <div class="event-content">
        <p class="event-title">{{ $lomba->nama_lomba }}</p>
        <p class="event-description">{{ $lomba->deskripsi_lomba }}
        </p>
        <button type="button" class="button back-btn" onclick="history.back()">Kembali</button>
    </div>
</div>


<div id="Kriteria" class="container">
    <div class="header">Tambah Kriteria</div>

    <form action="{{ route('admin.ahp.criteria.store') }}" method="POST">
        @csrf
        <input type="hidden" name="id_lomba" value="{{ $id_lomba }}">
        <input type="hidden" name="id_event" value="{{ $id_event }}">

        <div class="form-group">
            <label>Nama Kriteria</label>
            <input type="text" name="name" class="form-control" required>
        </div>
        <div class="form-group">
            <label>Deskripsi (Opsional)</label>
            <input type="text" name="description" class="form-control">
        </div>

        <label for="attribute" class="form-label">Atribut</label>
        <select name="attribute" required>
            <option value="">Pilih Atribut</option>
            <option value="Benefit">Benefit (Semakin tinggi nilainya semakin baik)</option>
            <option value="Cost">Cost (Semakin rendah nilainya semakin baik)</option>
        </select>

        <div class="button-container">
            <button type="submit" class="button submit-btn">Submit</button>
        </div>
    </form>
</div>



<div class="bg-white rounded-sm h-full shadow-md mb-4 mt-4">
    <h2 class="p-3 text-2xl text-slate-600 font-bold mx-2">Data Kriteria Lomba {{ $lomba->nama_lomba }}</h2>
    <div class="w-full overflow-auto p-2 sm:p-1 md:p-2">
        <div class="w-full overflow-x-auto">
            <table class="table w-full min-w-[800px]">
                <thead>
                    <tr class="bg-gray-400/20">
                        <th class="p-2 text-center md:text-sm">Kode</th>
                        <th class="p-2 text-center md:text-sm">Nama Kriteria</th>
                        <th class="p-2 text-center md:text-sm">Deskripsi</th>
                        <th class="p-2 text-center md:text-sm">Atribut</th>
                        <th class="p-2 text-center md:text-sm">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($criteria as $criterion)
                    <tr>
                        <td class="text-xs lg:text-sm text-center">{{ $criterion->code ?? 'C'.$loop->iteration }}</td>
                        <td class="text-xs lg:text-sm text-center">{{ $criterion->name }}</td>
                        <td class="text-xs lg:text-sm text-center">{{ $criterion->description }}</td>
                        <td class="text-xs lg:text-sm text-center">{{ $criterion->attribute }}</td>
                        <td class="text-xs lg:text-sm text-white">
                            <div class="flex gap-2 justify-center">
                                <button onclick="openModal('{{ $criterion->id }}')"
                                    class="button bg-purple size2 white">Edit</button>
                                <form
                                    action="{{ route('lomba.destroy-kriteria', ['id_event' => $event->id, 'id_lomba' => $lomba->id_lomba, 'id_kriteria' => $criterion->id]) }}"
                                    method="POST"
                                    onsubmit="return confirm('Apakah Anda yakin ingin menghapus kriteria ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="button bg-darkblue size2 white">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    <!-- modal -->
                    <div id="editKriteriaModal-{{ $criterion->id }}" class="modal hidden">
                        <div class="modal-content">
                            <span class="close" onclick="closeModal('{{ $criterion->id }}')">&times;</span>
                            <div class="header">Edit Kriteria</div>
                            <form
                                action="{{ route('admin.update-criteria', ['id_event' => $event->id, 'id_lomba' => $lomba->id_lomba, 'id_kriteria' => $criterion->id]) }}"
                                method="POST">
                                @csrf
                                @method('PUT')
                                <label for="name" class="form-label">Nama Kriteria</label>
                                <input type="text" name="name" class="form-control" value="{{ $criterion->name }}"
                                    required>

                                <label for="description" class="form-label">Deskripsi</label>
                                <textarea name="description"
                                    class="form-control">{{ $criterion->description }}</textarea>

                                <label for="attribute" class="form-label">Atribut</label>
                                <select name="attribute" class="form-control" required>
                                    <option value="">Pilih Atribut</option>
                                    <option value="Benefit" {{ $criterion->attribute == 'Benefit' ? 'selected' : '' }}>
                                        Benefit (Semakin tinggi nilainya semakin baik)</option>
                                    <option value="Cost" {{ $criterion->attribute == 'Cost' ? 'selected' : '' }}>Cost
                                        (Semakin rendah nilainya semakin baik)
                                    </option>
                                </select>

                                <div class="modal-footer">
                                    <button type="submit" class="button back-btn"
                                        onclick="closeModal('{{ $criterion->id }}')">Close</button>
                                    <button type="submit" class="button submit-btn">Save changes</button>
                                </div>
                            </form>
                        </div>
                    </div>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>







<div class="container">
    <h2>AHP Criteria Management</h2>

    @php
    function displayFraction($value) {
    $fractionMap = [
    '0.1111' => '1/9',
    '0.1429' => '1/7',
    '0.2' => '1/5',
    '0.3333' => '1/3',
    '3.0003' =>'3',
    '6.9979' =>'7',
    '9.0009' =>'9',
    1 => '1',
    3 => '3',
    5 => '5',
    7 => '7',
    9 => '9',
    ];
    foreach ($fractionMap as $num => $label) {
    if (abs($value - $num) < 0.0001) { return $label; } } return round($value, 4); } @endphp <table
        class="table table-bordered text-center  w-full min-w-[800px]">
        <thead>
            <tr class="bg-gray-400/20">
                <th class="p-2 text-center md:text-sm"></th>
                @foreach ($criteria as $c)
                <th class="p-2 text-center md:text-sm">{{ $c->name }}</th>
                @endforeach

            </tr>
        </thead>
        <tbody>
            @foreach ($criteria as $i => $c1)
            <tr>
                <th class="p-2 text-center md:text-sm">{{ $c1->name }}</th>
                @foreach ($criteria as $j => $c2)
                @if ($i == $j)
                <td>1</td>
                @elseif ($j > $i)
                <td>
                    <select class="comparison-select" data-a="{{ $c1->id }}" data-b="{{ $c2->id }}">
                        @php
                        $currentValue = isset($matrix[$i][$j]) ? $matrix[$i][$j] : 1;
                        $scaleOptions = [
                        '0.1111' => '1/9',
                        '0.1429' => '1/7',
                        '0.2' => '1/5',
                        '0.3333' => '1/3',
                        '1' => '1',
                        '3' => '3',
                        '5' => '5',
                        '7' => '7',
                        '9' => '9',
                        ];
                        @endphp

                        @foreach ($scaleOptions as $value => $label)
                        <option value="{{ $value }}"
                            {{ abs($currentValue - (float)$value) < 0.0001 ? 'selected' : '' }}>
                            {{ $label }}
                        </option>
                        @endforeach

                    </select>
                </td>
                @else
                <td>{{ displayFraction($matrix[$i][$j]) }}</td>
                @endif
                @endforeach
            </tr>
            @endforeach
        </tbody>
        </table>


        {{-- Matriks Perbandingan --}}
        <!-- <div class="mb-4">
            <h4>Matriks Perbandingan Kriteria</h4>
            <table class="table table-bordered text-center">
                <thead>
                    <tr>
                        <th class="p-2 text-center md:text-sm"></th>
                        @foreach ($criteria as $c)
                        <th class="p-2 text-center md:text-sm">{{ $c->name }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @foreach ($criteria as $i => $c1)
                    <tr>
                        <th class="p-2 text-center md:text-sm">{{ $c1->name }}</th>
                        @foreach ($criteria as $j => $c2)
                        @if ($i == $j)
                        <td>1</td>
                        @elseif ($j > $i)
                        <td contenteditable class="comparison-cell" data-a="{{ $c1->id }}" data-b="{{ $c2->id }}">
                            {{ isset($matrix[$i][$j]) ? $matrix[$i][$j] : 1 }}
                        </td>
                        @else
                        <td>{{ round($matrix[$i][$j], 4) }}</td>
                        @endif
                        @endforeach
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div> -->
</div>



<div class="container">
    {{-- Hasil Bobot --}}
    <div class="mb-4">
        <h2 class="p-3 text-2xl text-slate-600 font-bold mx-2">Hasil Bobot Kriteria Lomba {{ $lomba->nama_lomba }}</h2>
        <table class="table table-bordered  w-full min-w-[800px]">
            <thead>
                <tr class="bg-gray-400/20">
                    <th class="p-2 text-center md:text-sm">Nama Kriteria</th>
                    <th class="p-2 text-center md:text-sm">Bobot (%)</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($criteria as $i => $c)
                <tr>
                    <td class="text-xs lg:text-sm text-center">{{ $c->name }}</td>
                    <td class="text-xs lg:text-sm text-center">{{ number_format($weights[$i] * 100, 2) }}%</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>



<script>
function openModal(id) {
    document.getElementById(`editKriteriaModal-${id}`).classList.remove('hidden');
}

function closeModal(id) {
    document.getElementById(`editKriteriaModal-${id}`).classList.add('hidden');
}
</script>

<script>
const id_lomba = "{{ $id_lomba }}";
const id_event = "{{ $id_event }}";

// Tambah kriteria baru via AJAX
document.getElementById('addCriterionBtn').addEventListener('click', function() {
    const name = document.getElementById('new-name').innerText.trim();
    const description = document.getElementById('new-description').innerText.trim();
    const attribute = document.getElementById('new-attribute').innerText.trim();

    if (!name) {
        alert('Nama kriteria wajib diisi');
        return;
    }

    fetch('{{ route("admin.ahp.criteria.store") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
            },
            body: JSON.stringify({
                id_lomba,
                id_event,
                name,
                description,
                attribute
            })
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                alert('Kriteria berhasil ditambah, halaman akan dimuat ulang.');
                location.reload();
            } else {
                alert('Gagal menambah kriteria');
            }
        });
});

// Update nilai perbandingan via AJAX
document.querySelectorAll('.comparison-cell').forEach(cell => {
    cell.addEventListener('blur', function() {
        let val = parseFloat(this.innerText.trim());
        if (isNaN(val) || val < 1 || val > 9) {
            alert('Nilai harus angka antara 1 sampai 9');
            this.innerText = '1';
            return;
        }

        const criteria_a_id = this.getAttribute('data-a');
        const criteria_b_id = this.getAttribute('data-b');

        fetch('{{ route("admin.ahp.comparison.store") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                },
                body: JSON.stringify({
                    id_lomba,
                    id_event,
                    criteria_a_id,
                    criteria_b_id,
                    value: val
                })
            })
            .then(res => res.json())
            .then(data => {
                if (!data.success) {
                    alert('Gagal menyimpan nilai perbandingan');
                } else {
                    location.reload();
                }
            });
    });
});
</script>

<script>
document.querySelectorAll('.comparison-select').forEach(select => {
    select.addEventListener('change', function() {
        const val = parseFloat(this.value); // Ganti parseInt jadi parseFloat
        const criteria_a_id = this.getAttribute('data-a');
        const criteria_b_id = this.getAttribute('data-b');

        fetch('{{ route("admin.ahp.comparison.store") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                },
                body: JSON.stringify({
                    id_lomba,
                    id_event,
                    criteria_a_id,
                    criteria_b_id,
                    value: val
                })
            })
            .then(res => res.json())
            .then(data => {
                if (!data.success) {
                    alert('Gagal menyimpan nilai perbandingan');
                } else {
                    location.reload();
                }
            });
    });
});
</script>



@endsection