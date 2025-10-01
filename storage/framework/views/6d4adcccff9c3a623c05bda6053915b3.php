
<?php $__env->startSection('content'); ?>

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

.text-center-status {
    display: flex;
    justify-content: center;
    align-items: center;
    height: 30px;
}
</style>

<div class="event-container" style="background: linear-gradient(214.02deg, #B75CFF 6.04%, #671AE4 92.95%);">
    <div class="event-content">
        <p class="event-title"><?php echo e($lomba->nama_lomba); ?></p>
        <p class="event-description"><?php echo e($lomba->deskripsi_lomba); ?>

        </p>

        <a href="<?php echo e(route('admin.kriteria-crud', ['id_event' => $event->id, 'id_lomba' => $lomba->id_lomba])); ?>">
            <button class="btn event-button">Lihat Kriteria</button>
        </a>

        <a href="<?php echo e(route('hasil-lomba.pdf', ['id_event' => $event->id, 'id_lomba' => $lomba->id_lomba])); ?>">
            <button class="btn event-button">Download Hasil Lomba</button>
        </a>
    </div>
</div>





<div class="bg-white rounded-sm h-full shadow-md mb-4 mt-4">
    <h2 class="p-3 text-2xl text-slate-600 font-bold mx-2">Data Hasil Lomba</h2>
    <div class="w-full h-full min-h-screen overflow-auto p-2 sm:p-1 md:p-2">
        <div class="w-full overflow-x-auto">
            <?php if($lomba->status_pengumuman === 'open'): ?>
            <table class="table w-full min-w-[800px]">
                <thead>
                    <tr class="bg-gray-400/20">
                        <th class="p-2 text-center md:text-sm">No</th>
                        <th class="p-2 text-center md:text-sm">Nama Tim</th>
                        <?php $__currentLoopData = $kriteria; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $nama_kriteria): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <th class="p-2 text-center md:text-sm"><?php echo e($nama_kriteria); ?></th>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        <th class="p-2 text-center md:text-sm">Total Nilai</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__currentLoopData = $hasil_lomba; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $id_pengumpulan => $hasil): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr class="line">
                        <td class="text-xs lg:text-sm text-center"><?php echo e($loop->iteration); ?></td>
                        <td class="text-xs lg:text-sm text-center"><?php echo e($tim[$id_pengumpulan] ?? 'Tidak Diketahui'); ?></td>

                        
                        <?php $__currentLoopData = $kriteria; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $id_kriteria => $nama_kriteria): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php
                        $nilai_kriteria_items = $penilaian[$id_pengumpulan]
                        ->where('id_kriteria', $id_kriteria);

                        $avg_nilai = $nilai_kriteria_items->count() > 0
                        ? $nilai_kriteria_items->sum('nilai_kriteria') / $nilai_kriteria_items->count()
                        : '-';
                        ?>
                        <td class="text-xs lg:text-sm text-center">
                            <?php echo e(is_numeric($avg_nilai) ? number_format($avg_nilai, 2) : '-'); ?>

                        </td>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                        <td class="text-xs lg:text-sm text-center">
                            <?php echo e($hasil->total_nilai ?? '-'); ?>

                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
            <?php else: ?>
            <div class="text-center text-gray-500 mt-4 font-semibold">
                Hasil lomba masih dalam proses.
            </div>
            <?php endif; ?>


        </div>
    </div>

</div>
<!-- featured section starts -->

<!-- featured section ends -->

<?php $__env->stopSection(); ?>

<script src="./app.js"></script>
<script src="https://unpkg.com/swiper@7/swiper-bundle.min.js"></script>
<script src="<?php echo e(asset('./js/landing.js')); ?>"></script>
<script src="<?php echo e(asset('js/login.js')); ?>"></script>
<script src="<?php echo e(asset('js/daftar-lomba.js')); ?>"></script>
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
<?php echo $__env->make('layout.admin-layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Dokumen\Smest 8\Tugas Akhir\Penilaian_Lomba\resources\views/peserta/hasil-lomba.blade.php ENDPATH**/ ?>