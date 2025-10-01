

<?php $__env->startSection('content'); ?>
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
    <form action="<?php echo e(route('lomba.update', ['id_event' => $event->id, 'id_lomba' => $lomba->id_lomba])); ?>" method="POST"
        enctype="multipart/form-data">
        <?php echo csrf_field(); ?>
        <?php echo method_field('PUT'); ?>

        <label>Nama Lomba</label>
        <input type="text" name="nama_lomba" value="<?php echo e(old('nama_lomba', $lomba->nama_lomba)); ?>" required>
        <?php $__errorArgs = ['nama_lomba'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
        <div class="error-message"><?php echo e($message); ?></div>
        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

        <label>Deskripsi Lomba</label>
        <textarea name="deskripsi_lomba" rows="4"><?php echo e(old('deskripsi_lomba', $lomba->deskripsi_lomba)); ?></textarea>
        <?php $__errorArgs = ['deskripsi_lomba'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
        <div class="error-message"><?php echo e($message); ?></div>
        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

        <label>Babak</label>
        <select name="babak">
            <?php $__currentLoopData = ['Penyisihan', 'Penyisihan 1', 'Penyisihan 2', 'Semi Final', 'Final']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $babak): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option value="<?php echo e($babak); ?>" <?php echo e(old('babak', $lomba->babak) == $babak ? 'selected' : ''); ?>><?php echo e($babak); ?>

            </option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
        <?php $__errorArgs = ['babak'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
        <div class="error-message"><?php echo e($message); ?></div>
        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

        <label>Tanggal Mulai Lomba</label>
        <input type="date" name="tanggal_mulai_lomba"
            value="<?php echo e(old('tanggal_mulai_lomba', \Carbon\Carbon::parse($lomba->tanggal_mulai_lomba)->format('Y-m-d'))); ?>">
        <?php $__errorArgs = ['tanggal_mulai_lomba'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
        <div class="error-message"><?php echo e($message); ?></div>
        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

        <label>Tanggal Akhir Lomba</label>
        <input type="date" name="tanggal_akhir_lomba"
            value="<?php echo e(old('tanggal_akhir_lomba', \Carbon\Carbon::parse($lomba->tanggal_akhir_lomba)->format('Y-m-d'))); ?>">
        <?php $__errorArgs = ['tanggal_akhir_lomba'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
        <div class="error-message"><?php echo e($message); ?></div>
        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

        <label>Tanggal Mulai Pengumpulan</label>
        <input type="date" name="tanggal_mulai_pengumpulan"
            value="<?php echo e(old('tanggal_mulai_pengumpulan', \Carbon\Carbon::parse($lomba->tanggal_mulai_pengumpulan)->format('Y-m-d'))); ?>">
        <?php $__errorArgs = ['tanggal_mulai_pengumpulan'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
        <div class="error-message"><?php echo e($message); ?></div>
        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

        <label>Tanggal Akhir Pengumpulan</label>
        <input type="date" name="tanggal_akhir_pengumpulan"
            value="<?php echo e(old('tanggal_akhir_pengumpulan', \Carbon\Carbon::parse($lomba->tanggal_akhir_pengumpulan)->format('Y-m-d'))); ?>">
        <?php $__errorArgs = ['tanggal_akhir_pengumpulan'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
        <div class="error-message"><?php echo e($message); ?></div>
        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

        <label>Tanggal Pengumuman</label>
        <input type="date" name="tanggal_pengumuman"
            value="<?php echo e(old('tanggal_pengumuman', \Carbon\Carbon::parse($lomba->tanggal_pengumuman)->format('Y-m-d'))); ?>">
        <?php $__errorArgs = ['tanggal_pengumuman'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
        <p class="error-message"><?php echo e($message); ?></p>
        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

        <label>Jumlah Pemenang Lomba</label>
        <input type="number" name="jumlah_pemenang" value="<?php echo e(old('jumlah_pemenang', $lomba->jumlah_pemenang)); ?>">
        <?php $__errorArgs = ['jumlah_pemenang'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
        <p class="error-message"><?php echo e($message); ?></p>
        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

        <label>Fee (Jika tidak berbayar ketik '0')</label>
        <input type="number" name="fee" value="<?php echo e(old('fee', $lomba->fee)); ?>">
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

        <label>Pilih Juri</label>
        <select name="pilih_juri" class="form-control">
            <option value="">(Pilih Juri)</option>
            <?php $__currentLoopData = $juriList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $username): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option value="<?php echo e($username); ?>" <?php echo e(old('pilih_juri', $lomba->pilih_juri) == $username ? 'selected' : ''); ?>>
                <?php echo e($username); ?>

            </option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
        <?php $__errorArgs = ['pilih_juri'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
        <div class="error-message"><?php echo e($message); ?></div>
        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

        <label>Pilih Juri Opsional 1</label>
        <select name="pilih_juri_opsional_1" class="form-control">
            <option value="">(Opsional)</option>
            <?php $__currentLoopData = $juriList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $username): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option value="<?php echo e($username); ?>"
                <?php echo e(old('pilih_juri_opsional_1', $lomba->pilih_juri_opsional_1) == $username ? 'selected' : ''); ?>>
                <?php echo e($username); ?>

            </option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>

        <label>Pilih Juri Opsional 2</label>
        <select name="pilih_juri_opsional_2" class="form-control">
            <option value="">(Opsional)</option>
            <?php $__currentLoopData = $juriList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $username): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option value="<?php echo e($username); ?>"
                <?php echo e(old('pilih_juri_opsional_2', $lomba->pilih_juri_opsional_2) == $username ? 'selected' : ''); ?>>
                <?php echo e($username); ?>

            </option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>

        <label>Buku Panduan</label>
        <input type="file" name="buku_panduan">
        <?php $__errorArgs = ['buku_panduan'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
        <div class="error-message"><?php echo e($message); ?></div>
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
<?php echo $__env->make('layout.admin-layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Dokumen\Smest 8\Tugas Akhir\Penilaian_Lomba\resources\views/admin/lomba-edit.blade.php ENDPATH**/ ?>