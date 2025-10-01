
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
        <p class="event-title">Detail Penilaian MAUT: <?php echo e($lomba->nama_lomba); ?> - <?php echo e($event->nama_event); ?></p>
    </div>
</div>


<div class="bg-white rounded-sm shadow-md mb-4 mt-4">
    <h2 class="p-3 text-2xl text-slate-600 font-bold mx-2">1. Nilai Awal</h2>
    <div class="overflow-auto p-2 sm:p-1 md:p-2">
        <div class="w-full overflow-x-auto">
            <table class="table w-full min-w-[800px]">
                <thead>
                    <tr class="bg-gray-400/20">
                        <th class="p-2 text-center md:text-sm">Nama Tim</th>
                        <?php $__currentLoopData = $data_kriteria; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $kriteria): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <th class="p-2 text-center md:text-sm"><?php echo e($kriteria->name); ?></th>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tr>
                </thead>
                <tbody>
                    <?php $__currentLoopData = $data_nilai_awal; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $id => $nilai): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr class="line">
                        <td class="text-xs lg:text-sm text-center">
                            <?php echo e($semua_peserta->firstWhere('id_pengumpulan', $id)?->nama_tim ?? $id); ?></td>
                        <?php $__currentLoopData = $data_kriteria; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $kriteria): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <td class="text-xs lg:text-sm text-center"><?php echo e($nilai[$kriteria->id] ?? '-'); ?></td>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="bg-white rounded-sm shadow-md mb-4 mt-4">
    <h2 class="p-3 text-2xl text-slate-600 font-bold mx-2">2. Nilai Maks dan Min</h2>
    <div class="overflow-auto p-2 sm:p-1 md:p-2">
        <div class="w-full overflow-x-auto">
            <table class="table w-full min-w-[800px]">
                <thead>
                    <tr class="bg-gray-400/20">
                        <th class="p-2 text-center md:text-sm">Kriteria</th>
                        <th class="p-2 text-center md:text-sm">Max</th>
                        <th class="p-2 text-center md:text-sm">Min</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__currentLoopData = $data_kriteria; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $id => $kriteria): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr class="line">
                        <td class="text-xs lg:text-sm text-center"><?php echo e($kriteria->name); ?></td>
                        <td class="text-xs lg:text-sm text-center"><?php echo e($nilai_terbesar[$id]); ?></td>
                        <td class="text-xs lg:text-sm text-center"><?php echo e($nilai_terkecil[$id]); ?></td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="bg-white rounded-sm shadow-md mb-4 mt-4">
    <h2 class="p-3 text-2xl text-slate-600 font-bold mx-2">3. Matriks Normalisasi</h2>
    <div class="overflow-auto p-2 sm:p-1 md:p-2">
        <div class="w-full overflow-x-auto">
            <table class="table w-full min-w-[800px]">
                <thead>
                    <tr class="bg-gray-400/20">
                        <th class="p-2 text-center md:text-sm">Nama Tim</th>
                        <?php $__currentLoopData = $data_kriteria; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $kriteria): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <th class="p-2 text-center md:text-sm"><?php echo e($kriteria->name); ?></th>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tr>
                </thead>
                <tbody>
                    <?php $__currentLoopData = $matrix_normalisasi; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $id => $nilai): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr class="line">
                        <td class="text-xs lg:text-sm text-center">
                            <?php echo e($semua_peserta->firstWhere('id_pengumpulan', $id)?->nama_tim ?? $id); ?></td>
                        <?php $__currentLoopData = $data_kriteria; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $kriteria): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <td class="text-xs lg:text-sm text-center"><?php echo e($nilai[$kriteria->id] ?? '-'); ?></td>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>
    </div>
</div>


<div class="bg-white rounded-sm shadow-md mb-4 mt-4">
    <h2 class="p-3 text-2xl text-slate-600 font-bold mx-2">4. Bobot * Normalisasi</h2>
    <div class="overflow-auto p-2 sm:p-1 md:p-2">
        <div class="w-full overflow-x-auto">
            <table class="table w-full min-w-[800px]">
                <thead>
                    <tr class="bg-gray-400/20">
                        <th class="p-2 text-center md:text-sm">Nama Tim</th>
                        <?php $__currentLoopData = $data_kriteria; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $kriteria): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <th class="p-2 text-center md:text-sm"><?php echo e($kriteria->name); ?></th>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tr>
                </thead>
                <tbody>
                    <?php $__currentLoopData = $matrix_bobot_normalisasi; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $id => $nilai): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr class="line">
                        <td class="text-xs lg:text-sm text-center">
                            <?php echo e($semua_peserta->firstWhere('id_pengumpulan', $id)?->nama_tim ?? $id); ?></td>
                        <?php $__currentLoopData = $data_kriteria; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $kriteria): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <td class="text-xs lg:text-sm text-center"><?php echo e($nilai[$kriteria->id] ?? '-'); ?></td>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="bg-white rounded-sm shadow-md mb-4 mt-4">
    <h2 class="p-3 text-2xl text-slate-600 font-bold mx-2">5. Nilai Utilitas (0 - 1)</h2>
    <div class="overflow-auto p-2 sm:p-1 md:p-2">
        <div class="w-full overflow-x-auto">
            <table class="table w-full min-w-[800px]">
                <thead>
                    <tr class="bg-gray-400/20">
                        <th class="p-2 text-center md:text-sm">Nama Tim</th>
                        <th class="p-2 text-center md:text-sm">Utilitas</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__currentLoopData = $nilai_utilitas_01; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $id => $nilai): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr class="line">
                        <td class="text-xs lg:text-sm text-center">
                            <?php echo e($semua_peserta->firstWhere('id_pengumpulan', $id)?->nama_tim ?? $id); ?></td>
                        <td class="text-xs lg:text-sm text-center"><?php echo e($nilai); ?></td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="bg-white rounded-sm shadow-md mb-4 mt-4">
    <h2 class="p-3 text-2xl text-slate-600 font-bold mx-2">6. Nilai Utilitas (0 - 100) - Ranking</h2>
    <div class="overflow-auto p-2 sm:p-1 md:p-2">
        <div class="w-full overflow-x-auto">
            <table class="table w-full min-w-[800px]">
                <thead>
                    <tr class="bg-gray-400/20">
                        <th class="p-2 text-center md:text-sm">Ranking</th>
                        <th class="p-2 text-center md:text-sm">Nama Tim</th>
                        <th class="p-2 text-center md:text-sm">Nilai</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $rank = 1; ?>
                    <?php $__currentLoopData = $nilai_utilitas_100; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $id => $nilai): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr class="line">
                        <td class="text-xs lg:text-sm text-center"><?php echo e($rank++); ?></td>
                        <td class="text-xs lg:text-sm text-center">
                            <?php echo e($semua_peserta->firstWhere('id_pengumpulan', $id)?->nama_tim ?? $id); ?></td>
                        <td class="text-xs lg:text-sm text-center"><?php echo e($nilai); ?></td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layout.admin-layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Dokumen\Smest 8\Tugas Akhir\Penilaian_Lomba\resources\views/juri/detail.blade.php ENDPATH**/ ?>