
<?php $__env->startSection('content'); ?>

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
            <button type="back" class="button back-btn"><a href="<?php echo e(route('Dashboard')); ?>">Kembali</a></button>
        </div>
    </form> -->
    <form action="<?php echo e(route('event-edit.update', $event->id)); ?>" method="POST" enctype="multipart/form-data">
        <?php echo csrf_field(); ?>
        <?php echo method_field('PUT'); ?>

        <label>Nama Event</label>
        <input type="text" name="nama_event" value="<?php echo e(old('nama_event', $event->nama_event)); ?>">
        <?php $__errorArgs = ['nama_event'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
        <p class="error-message"><?php echo e($message); ?></p>
        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

        <label>Fee</label>
        <input type="number" name="fee" value="<?php echo e(old('fee', $event->fee)); ?>">
        <?php $__errorArgs = ['fee'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
        <p class="error-message"><?php echo e($message); ?></p>
        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

        <label>Status Event</label>
        <select class="form-control select2" id="status_event" name="status_event" required>
            <option value="">Pilih Status</option>
            <option value="belum mulai"
                <?php echo e(old('status_event', $event->status_event) == 'belum mulai' ? 'selected' : ''); ?>>Belum Mulai</option>
            <option value="sedang berlangsung"
                <?php echo e(old('status_event', $event->status_event) == 'sedang berlangsung' ? 'selected' : ''); ?>>Sedang
                Berlangsung</option>
            <option value="sudah selesai"
                <?php echo e(old('status_event', $event->status_event) == 'sudah selesai' ? 'selected' : ''); ?>>Sudah Selesai
            </option>
        </select>
        <?php $__errorArgs = ['status_event'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
        <p class="error-message"><?php echo e($message); ?></p>
        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

        <label>Logo Event</label>
        <input type="file" name="gambar_logo">
        <?php $__errorArgs = ['gambar_logo'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
        <p class="error-message"><?php echo e($message); ?></p>
        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

        <label>Deskripsi</label>
        <textarea name="deskripsi_event" rows="4"><?php echo e(old('deskripsi_event', $event->deskripsi_event)); ?></textarea>
        <?php $__errorArgs = ['deskripsi_event'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
        <p class="error-message"><?php echo e($message); ?></p>
        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

        <label>Tanggal Mulai Event</label>
        <input type="date" name="tanggal_mulai_event"
            value="<?php echo e(old('tanggal_mulai_event', $event->tanggal_mulai_event)); ?>">
        <?php $__errorArgs = ['tanggal_mulai_event'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
        <p class="error-message"><?php echo e($message); ?></p>
        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

        <label>Tanggal Selesai Event</label>
        <input type="date" name="tanggal_selesai_event"
            value="<?php echo e(old('tanggal_selesai_event', $event->tanggal_selesai_event)); ?>">
        <?php $__errorArgs = ['tanggal_selesai_event'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
        <p class="error-message"><?php echo e($message); ?></p>
        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

        <label>Buku Panduan (.pdf)</label>
        <a href="<?php echo e(asset('storage/'.$event->buku_panduan)); ?>" target="_blank"><?php echo e($event->buku_panduan); ?></a>
        <input type="file" name="buku_panduan">
        <?php $__errorArgs = ['buku_panduan'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
        <p class="error-message"><?php echo e($message); ?></p>
        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

        <label>File Lainnya (Opsional)</label>
        <input type="file" name="file_opsional_1">
        <?php $__errorArgs = ['file_opsional_1'];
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
            <button type="submit" class="button submit-btn">Simpan</button>
            <button type="button" class="button back-btn" onclick="history.back()">Kembali</button>
        </div>
    </form>

</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layout.admin-layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Dokumen\Smest 8\Tugas Akhir\Penilaian_Lomba\resources\views/admin/event-edit.blade.php ENDPATH**/ ?>