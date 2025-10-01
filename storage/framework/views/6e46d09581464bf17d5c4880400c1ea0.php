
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

.event-buttons {
    display: flex;
    gap: 15px;
}

.event-button {
    background: #df4adf;
    padding: 0.25rem 1rem;
    border-radius: 0.5rem;
    font-weight: bold;
    font-size: 14px;
}

.event-button i {
    margin-right: 0.5rem;
}

.bg-purple {
    background: linear-gradient(214.02deg, #B75CFF 6.04%, #671AE4 92.95%);
}

.bg-darkblue {
    background: linear-gradient(113.49deg, #984D38 -30.3%, #181E41 58.12%);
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
    <div class="header">Daftar Lomba</div>
    <!-- <form action="<?php echo e(route('pendaftaran.store')); ?>" method="POST" enctype="multipart/form-data">
        <?php echo csrf_field(); ?>
        <input type="hidden" name="id_user" value="<?php echo e($user->id); ?>">
        <input type="hidden" name="id_event" value="<?php echo e($event->id); ?>">
        <input type="hidden" name="id_lomba" value="<?php echo e($lomba->id_lomba); ?>">
        <input type="hidden" name="status" value="Belum DiVerifikasi">

        <label for="nama_tim">Nama Tim:</label>
        <input type="text" name="nama_tim" >

        <label for="email_ketua">Email Ketua Tim:</label>
        <input type="email" name="email_ketua" >

        <label for="no_telp_ketua">No Telp Ketua:</label>
        <input type="text" name="no_telp_ketua" >

        <label for="institusi">Institusi:</label>
        <input type="text" name="institusi" >

        <label for="jumlah_tim">Jumlah Anggota Tim:</label>
        <input type="number" name="jumlah_tim" id="jumlah_tim" >

        <div id="anggota-container">
            <label>Data Anggota:</label>
        </div>
        <div class="event-buttons text-white">
            <button type="button" class="btn event-button mb-2" onclick="tambahAnggota()"><i
                    class="fa-solid fa-plus"></i>Tambah Anggota</button>
        </div>

        <input type="hidden" name="lomba_diikuti" value="<?php echo e($lomba->nama_lomba); ?>">

        <div class="mb-3">
            <label for="lomba_diikuti" class="form-label">Lomba yang Diikuti:</label>
            <input type="text" class="form-control" id="lomba_diikuti" value="<?php echo e($lomba->nama_lomba); ?>" readonly>
        </div>

        <label for="bukti_transfer">Upload Bukti Transfer:</label>
        <input type="file" name="bukti_transfer" >


        <div class="button-container">
            <button type="submit" class="button submit-btn">Daftar</button>
            <button type="button" class="button back-btn" onclick="window.history.back();">Kembali</button>
        </div>
    </form> -->
    <form action="<?php echo e(route('pendaftaran.store')); ?>" method="POST" enctype="multipart/form-data">
        <?php echo csrf_field(); ?>
        <input type="hidden" name="id_user" value="<?php echo e($user->id); ?>">
        <input type="hidden" name="id_event" value="<?php echo e($event->id); ?>">
        <input type="hidden" name="id_lomba" value="<?php echo e($lomba->id_lomba); ?>">
        <input type="hidden" name="status" value="Belum DiVerifikasi">

        <label for="nama_tim">Nama Tim:</label>
        <input type="text" name="nama_tim" value="<?php echo e(old('nama_tim')); ?>">
        <?php $__errorArgs = ['nama_tim'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
        <div class="error-message"><?php echo e($message); ?></div>
        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

        <label for="email_ketua">Email Ketua Tim:</label>
        <input type="email" name="email_ketua" value="<?php echo e(old('email_ketua')); ?>">
        <?php $__errorArgs = ['email_ketua'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
        <div class="error-message"><?php echo e($message); ?></div>
        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

        <label for="no_telp_ketua">No Telp Ketua:</label>
        <input type="text" name="no_telp_ketua" value="<?php echo e(old('no_telp_ketua')); ?>">
        <?php $__errorArgs = ['no_telp_ketua'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
        <div class="error-message"><?php echo e($message); ?></div>
        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

        <label for="institusi">Institusi:</label>
        <input type="text" name="institusi" value="<?php echo e(old('institusi')); ?>">
        <?php $__errorArgs = ['institusi'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
        <div class="error-message"><?php echo e($message); ?></div>
        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

        <label for="jumlah_tim">Jumlah Anggota Tim:</label>
        <input type="number" name="jumlah_tim" id="jumlah_tim" value="<?php echo e(old('jumlah_tim')); ?>">
        <?php $__errorArgs = ['jumlah_tim'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
        <div class="error-message"><?php echo e($message); ?></div>
        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

        <div id="anggota-container">
            <label>Data Anggota (Ketua wajib isi juga):</label>
        </div>
        <div class="event-buttons text-white">
            <button type="button" class="btn event-button mb-2" onclick="tambahAnggota()">
                <i class="fa-solid fa-plus"></i> Tambah Anggota
            </button>
        </div>

        <input type="hidden" name="lomba_diikuti" value="<?php echo e($lomba->nama_lomba); ?>">

        <div class="mb-3">
            <label for="lomba_diikuti" class="form-label">Lomba yang Diikuti:</label>
            <input type="text" class="form-control" id="lomba_diikuti" value="<?php echo e($lomba->nama_lomba); ?>" readonly>
        </div>

        <label for="bukti_transfer">Upload Bukti Transfer (.jpg):</label>
        <input type="file" name="bukti_transfer">
        <?php $__errorArgs = ['bukti_transfer'];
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
            <button type="submit" class="button submit-btn">Daftar</button>
            <button type="button" class="button back-btn" onclick="window.history.back();">Kembali</button>
        </div>
    </form>

</div>



<script>
function tambahAnggota() {
    let container = document.getElementById('anggota-container');
    let index = container.children.length; // Hitung jumlah anggota yang sudah ditambahkan

    let anggotaDiv = document.createElement('div');
    anggotaDiv.innerHTML = `
        <label>Nama Anggota:</label>
        <input type="text" name="anggota_tim[${index}][nama]" >
        
        <label>NIM Anggota:</label>
        <input type="text" name="anggota_tim[${index}][nim]" >

        <label>Email Anggota:</label>
        <input type="email" name="email_anggota[${index}]" >

        <label>Foto Anggota:</label>
        <input type="file" name="foto_anggota[${index}]" accept="image/*" >
    `;
    container.appendChild(anggotaDiv);
}

$(document).ready(function() {
    $('.select2').select2({
        placeholder: "Pilih Lomba",
        allowClear: true
    });
});
</script>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layout.admin-layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Dokumen\Smest 8\Tugas Akhir\Penilaian_Lomba\resources\views/peserta/pendaftaran-peserta.blade.php ENDPATH**/ ?>