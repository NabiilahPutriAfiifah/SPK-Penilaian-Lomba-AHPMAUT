<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Berita Acara</title>
    <style>
    body {
        font-family: "Times New Roman", Times, serif;
        margin: 50px;
        line-height: 1.6;
    }

    h2,
    h3,
    h4 {
        text-align: center;
        margin: 0;
    }

    p {
        margin: 10px 0;
        text-align: justify;
    }

    ul {
        margin-left: 20px;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 20px;
        margin-bottom: 30px;
    }

    td,
    th {
        border: 1px solid black;
        padding: 6px;
        text-align: center;
    }

    .signature {
        width: 25%;
        float: left;
        text-align: center;
        margin-top: 40px;
    }

    .clear {
        clear: both;
    }

    @media print {
        .no-print {
            display: none !important;
        }
    }
    </style>
</head>

<body>
    <!-- <a href="<?php echo e(route('berita-acara.pdf', ['id_event' => $event->id, 'id_lomba' => $lomba->id_lomba])); ?>">
        <button class="btn event-button">Download PDF</button>
    </a> -->




    <h2>KOMPETISI <?php echo e(strtoupper($event->nama_event )); ?></h2>
    <h3>KATEGORI <?php echo e(strtoupper( $lomba->nama_lomba )); ?></h3>
    <h4><?php echo e(now()->year); ?></h4>


    <h3 style="margin-top: 40px;">Berita Acara</h3>
    <p style="text-align: center;">Kompetisi <?php echo e($event->nama_event); ?></p>
    <p style="text-align: center;">Kategori <?php echo e($lomba->nama_lomba); ?></p>

    <p>
        Pada <span id="tanggalPenilaian" contenteditable="true"
            class="bg-yellow-100 px-1 rounded"><?php echo e($tanggalSekarang); ?></span>,
        telah dilaksanakan proses penilaian lomba kategori <?php echo e($lomba->nama_lomba); ?> yang diselenggarakan oleh
        <?php echo e($event->nama_event); ?>. Penilaian dilakukan langsung oleh dewan juri yang telah ditunjuk oleh panitia
        penyelenggara.
    </p>

    <ul>
        <?php $__currentLoopData = $juriList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $juri): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <li><?php echo e($juri); ?></li>
        <!-- <li>
            <span id="juri" contenteditable="true" class="bg-yellow-100 px-1 rounded"><?php echo e($juri); ?></span>
        </li> -->
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </ul>


    <p>Dengan ini memutuskan:</p>


    <table class="table-auto w-full border border-gray-300 mt-6">
        <thead class="bg-gray-200">
            <tr>
                <th class="px-2 py-1 border text-sm text-center">No</th>
                <th class="px-2 py-1 border text-sm text-center">Nama Tim</th>
                <th class="px-2 py-1 border text-sm text-center">Email Ketua</th>
                <th class="px-2 py-1 border text-sm text-center">Institusi</th>
            </tr>
        </thead>
        <tbody>
            <?php $__currentLoopData = $hasil_lomba; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $id_pengumpulan => $hasil): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tr>
                <td class="px-2 py-1 border text-center text-sm"><?php echo e($loop->iteration); ?></td>
                <td class="px-2 py-1 border text-center text-sm"><?php echo e($tim[$id_pengumpulan]->nama_tim ?? '-'); ?></td>
                <td class="px-2 py-1 border text-center text-sm"><?php echo e($tim[$id_pengumpulan]->email_ketua ?? '-'); ?></td>
                <td class="px-2 py-1 border text-center text-sm"><?php echo e($tim[$id_pengumpulan]->institusi ?? '-'); ?></td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
    </table>


    <p>Keputusan juri bersifat mutlak dan tidak dapat diganggu gugat.</p>

    <p><strong>Dewan Juri Kategori <?php echo e($lomba->nama_lomba); ?></strong></p>
    <p><span id="tanggalPenilaian" contenteditable="true"
            class="bg-yellow-100 px-1 rounded"><?php echo e($tanggalSekarang); ?></span></p>

    <?php $__currentLoopData = $juriList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $juri): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <div class="signature">
        Juri <?php echo e($index + 1); ?>,<br><br><br><br>
        <strong><?php echo e($juri); ?></strong>
    </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    <div class="clear"></div>


    <hr>

    <h3>Lampiran</h3>

    <table class="table-auto w-full border border-gray-300 mt-6">
        <thead class="bg-gray-200">
            <tr>
                <th class="px-2 py-1 border text-sm text-center">No</th>
                <th class="px-2 py-1 border text-sm text-center">Nama Tim</th>
                <th class="px-2 py-1 border text-sm text-center">Institusi</th>
                <?php $__currentLoopData = $kriteria; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $nama_kriteria): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <th class="px-2 py-1 border text-sm text-center"><?php echo e($nama_kriteria); ?></th>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <th class="px-2 py-1 border text-sm text-center">Total Nilai</th>
            </tr>
        </thead>
        <tbody>
            <?php $__currentLoopData = $semua_hasil; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $id_pengumpulan => $hasil): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tr>
                <td class="px-2 py-1 border text-center text-sm"><?php echo e($loop->iteration); ?></td>
                <td class="px-2 py-1 border text-center text-sm"><?php echo e($tim[$id_pengumpulan]->nama_tim ?? '-'); ?></td>
                <td class="px-2 py-1 border text-center text-sm"><?php echo e($tim[$id_pengumpulan]->institusi ?? '-'); ?></td>
                <?php $__currentLoopData = $kriteria; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $id_kriteria => $nama_kriteria): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <td class="px-2 py-1 border text-center text-sm">
                    <?php echo e($penilaian[$id_pengumpulan]->where('id_kriteria', $id_kriteria)->first()->nilai_kriteria ?? '-'); ?>

                </td>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <td class="px-2 py-1 border text-center text-sm"><?php echo e($hasil->total_nilai ?? '-'); ?></td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
    </table>


    <p><strong>Dewan Juri Kategori <?php echo e($lomba->nama_lomba); ?></strong></p>
    <p><span id="tanggalPenilaian" contenteditable="true"
            class="bg-yellow-100 px-1 rounded"><?php echo e($tanggalSekarang); ?></span></p>

    <?php $__currentLoopData = $juriList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $juri): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <div class="signature">
        Juri <?php echo e($index + 1); ?>,<br><br><br><br>
        <strong><?php echo e($juri); ?></strong>
    </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    <div class="clear"></div>


</body>

</html>

<script>
document.querySelector('form').addEventListener('submit', function() {
    const spanList = document.querySelectorAll('span[id^="juri"]');
    spanList.forEach((span, index) => {
        const input = document.getElementById(`juriInput${index}`);
        if (input) {
            input.value = span.innerText.trim();
        }
    });

    // Ambil tanggal dari span editable dan isi ke hidden input
    const tanggalSpan = document.getElementById("tanggalPenilaian");
    const tanggalInput = document.getElementById("tanggalPenilaianInput");
    if (tanggalSpan && tanggalInput) {
        tanggalInput.value = tanggalSpan.innerText.trim();
    }
});
</script><?php /**PATH D:\Dokumen\Smest 8\Tugas Akhir\Penilaian_Lomba\resources\views/juri/berita-acara.blade.php ENDPATH**/ ?>