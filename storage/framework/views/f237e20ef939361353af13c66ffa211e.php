
<?php $__env->startSection('content'); ?>


<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Lomba Peserta</title>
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
</style>

<div class="container">
    <div class="header">Upload Berkas Lomba</div>
    <!-- <form>
        <label>Nama Tim </label>
        <input type="text" placeholder="Nama / Nama Tim">

        <label>Email Ketua Tim</label>
        <input type="text" placeholder="Email Ketua Tim">

        <label>No WA Ketua Tim</label>
        <input type="text" placeholder="No WA Ketua Tim">

        <label>Jumlah Tim</label>
        <input type="text" placeholder="Jumlah Tim">

        <label>Nama Anggota Tim dan NIM</label>
        <textarea placeholder="Nama Anggota dan NIM" rows="4"></textarea>

        <label>Email Anggota</label>
        <textarea placeholder="Email Anggota" rows="4"></textarea>

        <label>Lomba Yang Diikuti</label>
        <select>
            <option>Desain Web</option>
            <option>Animasi</option>
            <option>Cipta Inovasi</option>
            <option>Animasi</option>
            <option>Bisnis TIK</option>
        </select>

        <label>Upload Berkas Lomba</label>
        <input type="file">
        <input type="file">
        <input type="file">

        <div class="button-container">
            <button type="submit" class="button submit-btn">Submit</button>
            <button type="back" class="button back-btn"><a href="<?php echo e(route('DaftarLomba')); ?>">Kembali</a></button>
        </div>
    </form> -->

    <form action="<?php echo e(route('pengumpulan.store')); ?>" method="POST" enctype="multipart/form-data">
        <?php echo csrf_field(); ?>
        <input type="hidden" name="id_user" value="<?php echo e($user->id); ?>">
        <input type="hidden" name="id_event" value="<?php echo e($event->id); ?>">
        <input type="hidden" name="id_lomba" value="<?php echo e($lomba->id_lomba); ?>">
        <input type="hidden" name="status" value="Belum DiVerifikasi">

        <div class="mb-3">
            <label for="nama_tim" class="form-label">Nama Tim:</label>
            <select class="form-control select2" id="nama_tim" name="nama_tim" required>
                <option value="">Pilih Tim</option>
                <?php if($pendaftaranPeserta): ?>
                <option value="<?php echo e($pendaftaranPeserta->nama_tim); ?>" selected><?php echo e($pendaftaranPeserta->nama_tim); ?>

                </option>
                <?php endif; ?>
            </select>
        </div>

        <label for="email_ketua">Email Ketua:</label>
        <input type="email" name="email_ketua" id="email_ketua" value="<?php echo e($pendaftaranPeserta->email_ketua ?? ''); ?>"
            required>

        <label for="no_telp_ketua">No. Telp Ketua:</label>
        <input type="text" name="no_telp_ketua" id="no_telp_ketua"
            value="<?php echo e($pendaftaranPeserta->no_telp_ketua ?? ''); ?>" required>

        <label for="institusi">Institusi:</label>
        <input type="text" name="institusi" id="institusi" value="<?php echo e($pendaftaranPeserta->institusi ?? ''); ?>">

        <div class="mb-3">
            <label for="lomba_diikuti" class="form-label">Lomba yang Diikuti:</label>
            <select class="form-control select2" id="lomba_diikuti" name="lomba_diikuti" required>
                <option value="">Pilih Lomba</option>
                <?php $__currentLoopData = $lombas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($l->nama_lomba); ?>" <?php if(isset($pendaftaranPeserta) && $pendaftaranPeserta->id_lomba ==
                    $l->id_lomba): ?> selected <?php endif; ?>>
                    <?php echo e($l->nama_lomba); ?>

                </option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>

        <!-- <label for="file_berkas_lomba">Upload Berkas (PDF/DOC/ZIP):</label>
        <input type="file" name="file_berkas_lomba[]" multiple> -->

        <div id="anggota-container">
            <label>Upload Berkas:</label>
        </div>
        <!-- <button type="button" onclick="tambahFile()">Tambah Berkas</button> -->
        <div class="event-buttons text-white">
            <button type="button" class="btn event-button mb-2" onclick="tambahFile()"><i
                    class="fa-solid fa-plus"></i>Tambah Berkas</button>
        </div>
        <br>
        <br>

        <div class="button-container">
            <button type="submit" class="button submit-btn">Kumpulkan</button>
            <button type="button" class="button back-btn" onclick="window.history.back();">Kembali</button>
        </div>
    </form>
</div>


<script>
function tambahFile() {
    let container = document.getElementById('anggota-container');
    let index = container.children.length; // Hitung jumlah anggota yang sudah ditambahkan

    let anggotaDiv = document.createElement('div');
    anggotaDiv.innerHTML = `
        <label>File Lomba:</label>
        <input type="file" name="file_berkas_lomba[]" accept="file/*" required>
    `;
    container.appendChild(anggotaDiv);
}
</script>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layout.admin-layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Dokumen\Smest 8\Tugas Akhir\Penilaian_Lomba\resources\views/peserta/upload-berkas.blade.php ENDPATH**/ ?>