
<?php $__env->startSection('content'); ?>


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

        <p class="event-title">Nama Tim: <?php echo e($pengumpulan->nama_tim ?? 'Tidak Diketahui'); ?></p>
        <!-- <p class="event-description">Email: <?php echo e($pengumpulan->email_ketua ?? '-'); ?></p>
        <p class="event-description">Asal Instansi: <?php echo e($pengumpulan->institusi ?? '-'); ?></p> -->
        <div class="event-buttons">
            <?php if(!empty($upload->file_berkas_lomba) && is_array($upload->file_berkas_lomba)): ?>
            <?php $__currentLoopData = $upload->file_berkas_lomba; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $berkas): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <a href="<?php echo e(asset('storage/' . $berkas)); ?>" target="_blank" class="btn event-button">
                Berkas <?php echo e($index + 1); ?>

            </a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <?php else: ?>
            Tidak ada
            <?php endif; ?>
        </div>
    </div>
</div>

<br>

<div class="container">
    <div class="header">Input Nilai Lomba</div>
    <form
        action="<?php echo e(route('nilai.update', ['id_event' => $event->id, 'id_lomba' => $lomba->id_lomba, 'id_pengumpulan' => $pengumpulan->id_pengumpulan])); ?>"
        method="POST">
        <?php echo csrf_field(); ?>
        <?php echo method_field('PUT'); ?>

        <input type="hidden" name="id_event" value="<?php echo e($event->id); ?>">
        <input type="hidden" name="id_lomba" value="<?php echo e($lomba->id_lomba); ?>">
        <input type="hidden" name="id_pengumpulan" value="<?php echo e($pengumpulan->id_pengumpulan); ?>">
        <input type="hidden" name="id_juri" value="<?php echo e($juri->id); ?>"> <!-- Menyimpan id juri pertama -->

        <input type="hidden" name="status_penilaian" value="Sudah Dinilai">
        <div class="mb-3">
            <label for="nama_juri" class="form-label">Nama Juri</label>
            <!-- <?php
            $firstNilai = $nilai->first();
            ?>
            <input type="text" class="form-control" name="nama_juri" value="<?php echo e($firstNilai->nama_juri ?? $juri->name); ?>"
                readonly> -->

            <input type="text" name="nama_juri" value="<?php echo e($nilai->first()->nama_juri ?? ''); ?>" readonly>

        </div>


        <?php $__currentLoopData = $criteria; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <label class="form-label"><?php echo e($c->name); ?></label>
        <input type="hidden" name="criteria_id[]" value="<?php echo e($c->id); ?>">
        <input type="number" name="nilai[]" value="<?php echo e($nilai[$c->id]->nilai_kriteria ?? ''); ?>">
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>



        <label>Saran/Komentar</label>
        <!-- <textarea name="deskripsi" rows="4"><?php echo e(old('deskripsi', $nilai[0]->deskripsi ?? '')); ?></textarea> -->
        <textarea name="deskripsi"><?php echo e($nilai->first()->deskripsi ?? ''); ?></textarea>
        <?php $__errorArgs = ['deskripsi'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
        <p class="error-message"><?php echo e($message); ?></p>
        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>



        <div class="button-container">
            <button type="submit" class="button submit-btn">Update</button>
            <button type="button" class="button back-btn" onclick="history.back()">Kembali</button>
        </div>
    </form>
</div>


<?php $__env->stopSection(); ?>
<?php echo $__env->make('layout.admin-layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Dokumen\Smest 8\Tugas Akhir\Penilaian_Lomba\resources\views/juri/nilai-edit.blade.php ENDPATH**/ ?>