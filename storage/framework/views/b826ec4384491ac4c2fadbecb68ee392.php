
<?php $__env->startSection('content'); ?>

<!-- <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;500;600&display=swap"
    rel="stylesheet">
<link rel=" stylesheet" href="https://use.fontawesome.com/releases/v5.14.0/css/all.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.14.0/css/all.min.css"> -->

<!-- <link rel="stylesheet" href="<?php echo e(asset('css/daftar-lomba.css')); ?>"> -->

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
        <p class="event-title"><?php echo e($lomba->nama_lomba); ?></p>
        <p class="event-description"><?php echo e($lomba->deskripsi_lomba); ?>

        </p>
        <button type="button" class="button back-btn" onclick="history.back()">Kembali</button>
    </div>
</div>



<div class="bg-white rounded-sm shadow-md mb-4 mt-4">
    <h2 class="p-3 text-2xl text-slate-600 font-bold mx-2">Data Saran Kriteria Lomba <?php echo e($lomba->nama_lomba); ?> dari Juri
    </h2>
    <div class="w-full overflow-auto p-2 sm:p-1 md:p-2">
        <div class="w-full overflow-x-auto">
            <table class="table w-full min-w-[800px]">
                <thead>
                    <tr class="bg-gray-400/20">
                        <th class="p-2 text-center md:text-sm">NO</th>
                        <th class="p-2 text-center md:text-sm">NAMA KRITERIA</th>
                        <th class="p-2 text-center md:text-sm">DESKRIPSI KRITERIA</th>
                        <th class="p-2 text-center md:text-sm">JENIS</th>
                        <th class="p-2 text-center md:text-sm">HASIL BOBOT</th>
                        <th class="p-2 text-center md:text-sm">ALASAN</th>
                        <?php if(Auth::user()->role === 'Super Admin' || Auth::user()->role === 'Juri' || Auth::user()->role
                        === 'Admin'): ?>
                        <th class="p-2 text-center md:text-sm">INFO</th>
                        <?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php if($kriterias->isEmpty()): ?>
                    <tr>
                        <td colspan="8" class="text-center text-gray-500 font-semibold p-4">
                            Tidak ada saran kriteria.
                        </td>
                    </tr>
                    <?php else: ?>
                    <?php $__currentLoopData = $kriterias; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $juri => $index): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td class="text-xs lg:text-sm text-center"><?php echo e($juri + 1); ?></td>
                        <td class="text-xs lg:text-sm text-center"><?php echo e($index->nama_kriteria); ?></td>
                        <td class="text-xs lg:text-sm text-center"><?php echo e($index->deskripsi_kriteria); ?></td>
                        <td class="text-xs lg:text-sm text-center"><?php echo e($index->jenis_kriteria); ?></td>
                        <td class="text-xs lg:text-sm text-center"><?php echo e($index->hasil_bobot_kriteria); ?>%</td>
                        <td class="text-xs lg:text-sm text-center"><?php echo e($index->alasan); ?></td>
                        <td class="text-xs lg:text-sm text-center">
                            <form action="<?php echo e(route('juri.delete', $index->id_kriteria)); ?>" method="POST"
                                onsubmit="return confirm('Hapus kriteria ini?')">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('DELETE'); ?>
                                <button class="button bg-darkblue size2 text-white">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>






<?php if(Auth::user()->role === 'Super Admin' || Auth::user()->role === 'Juri' || Auth::user()->role === 'Admin'): ?>
<div id="Kriteria" class="container">
    <div class="header">Tambah Kriteria</div>

    <form action="<?php echo e(route('lomba.kriteria', ['id_event' => $event->id, 'id_lomba' => $lomba->id_lomba])); ?>"
        method="POST">
        <?php echo csrf_field(); ?>


        <label for="nama_kriteria" class="form-label">Nama Kriteria</label>
        <input type="text" name="nama_kriteria" required>

        <label for="deskripsi_kriteria" class="form-label">Deskripsi</label>
        <textarea name="deskripsi_kriteria"></textarea>

        <label for="bobot_kriteria" class="form-label">Bobot Kriteria</label>
        <select name="bobot_kriteria" required>
            <option value="">Pilih Bobot Kriteria</option>
            <option value="1">1 - Kurang penting</option>
            <option value="3">3 - Cukup penting</option>
            <option value="5">5 - Penting</option>
            <option value="7">7 - Sangat penting</option>
            <option value="9">9 - Paling penting</option>
        </select>

        <label for="jenis_kriteria" class="form-label">Jenis Kriteria</label>
        <select name="jenis_kriteria" required>
            <option value="">Pilih Jenis Kriteria</option>
            <option value="benefit">Benefit (Semakin tinggi nilainya semakin baik)</option>
            <option value="cost">Cost (Semakin rendah nilainya semakin baik)</option>
        </select>

        <div class="button-container">
            <button type="submit" class="button submit-btn">Submit</button>
        </div>
    </form>
</div>
<?php endif; ?>




<div class="bg-white rounded-sm h-full shadow-md mb-4 mt-4">
    <h2 class="p-3 text-2xl text-slate-600 font-bold mx-2">Data Kriteria Lomba <?php echo e($lomba->nama_lomba); ?></h2>
    <div class="w-full h-full min-h-screen overflow-auto p-2 sm:p-1 md:p-2">
        <div class="w-full overflow-x-auto">
            <table class="table w-full min-w-[800px]">
                <thead>
                    <tr class="bg-gray-400/20">
                        <th class="p-2 text-center md:text-sm">NO</th>
                        <th class="p-2 text-center md:text-sm">NAMA KRITERIA</th>
                        <th class="p-2 text-center md:text-sm">DESKRIPSI KRITERIA</th>
                        <th class="p-2 text-center md:text-sm">BOBOT</th>
                        <th class="p-2 text-center md:text-sm">JENIS</th>
                        <th class="p-2 text-center md:text-sm">HASIL BOBOT</th>
                        <?php if(Auth::user()->role === 'Super Admin' || Auth::user()->role === 'Juri' || Auth::user()->role
                        === 'Admin'): ?>
                        <th class="p-2 text-center md:text-sm">INFO</th>
                        <?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php if($kriteria->isEmpty()): ?>
                    <tr>
                        <td colspan="8" class="text-center text-gray-500 font-semibold p-4">
                            Belum ada kriteria yang tersedia.
                        </td>
                    </tr>
                    <?php else: ?>
                    <?php $__currentLoopData = $kriteria; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td class="text-xs lg:text-sm text-center"><?php echo e($index + 1); ?></td>
                        <td class="text-xs lg:text-sm text-center"><?php echo e($item->nama_kriteria); ?></td>
                        <td class="text-xs lg:text-sm text-center"><?php echo e($item->deskripsi_kriteria); ?></td>
                        <td class="text-xs lg:text-sm text-center"><?php echo e($item->bobot_kriteria); ?></td>
                        <td class="text-xs lg:text-sm text-center"><?php echo e(ucfirst($item->jenis_kriteria)); ?></td>
                        <td class="text-xs lg:text-sm text-center"><?php echo e($item->hasil_bobot_kriteria); ?>%</td>
                        <?php if(Auth::user()->role === 'Super Admin' || Auth::user()->role === 'Juri' || Auth::user()->role
                        === 'Admin'): ?>
                        <td class="text-xs lg:text-sm text-white">
                            <div class="flex gap-2 justify-center">
                                <button onclick="openModal('<?php echo e($item->id_kriteria); ?>')"
                                    class="button bg-purple size2 white">Edit</button>
                                <!-- <a href="<?php echo e(route('lomba.read', ['id_event' => $event->id, 'id_lomba' => $lomba->id_lomba])); ?>"
                                    class="button bg-darkblue size2 white">Hapus</a> -->
                                <a class="buton bg-darkblue size2 white">
                                    <form
                                        action="<?php echo e(route('lomba.destroy-kriteria', ['id_event' => $event->id, 'id_lomba' => $lomba->id_lomba, 'id_kriteria' => $item->id_kriteria])); ?>"
                                        method="POST"
                                        onsubmit="return confirm('Apakah Anda yakin ingin menghapus kriteria ini?');"
                                        style="display: inline;">
                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('DELETE'); ?>
                                        <button type="submit" class="button bg-darkblue size2 white">Hapus</button>
                                    </form>
                                </a>
                            </div>
                        </td>
                        <?php endif; ?>
                    </tr>
                    <div id="editKriteriaModal-<?php echo e($item->id_kriteria); ?>" class="modal hidden">
                        <div class="modal-content">
                            <span class="close" onclick="closeModal('<?php echo e($item->id_kriteria); ?>')">&times;</span>
                            <div class="header">Edit Kriteria</div>
                            <form
                                action="<?php echo e(route('lomba.update-kriteria', ['id_event' => $event->id, 'id_lomba' => $lomba->id_lomba, 'id_kriteria' => $item->id_kriteria])); ?>"
                                method="POST">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('PUT'); ?>
                                <label for="nama_kriteria" class="form-label">Nama Kriteria</label>
                                <input type="text" name="nama_kriteria" class="form-control"
                                    value="<?php echo e($item->nama_kriteria); ?>" required>

                                <label for="deskripsi_kriteria" class="form-label">Deskripsi</label>
                                <textarea name="deskripsi_kriteria"
                                    class="form-control"><?php echo e($item->deskripsi_kriteria); ?></textarea>

                                <label for="bobot_kriteria" class="form-label">Bobot Kriteria</label>
                                <select name="bobot_kriteria" class="form-control" required>
                                    <?php $__currentLoopData = [1, 3, 5, 7, 9]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($value); ?>"
                                        <?php echo e($item->bobot_kriteria == $value ? 'selected' : ''); ?>><?php echo e($value); ?>

                                    </option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>

                                <label for="jenis_kriteria" class="form-label">Jenis Kriteria</label>
                                <select name="jenis_kriteria" class="form-control" required>
                                    <option value="cost" <?php echo e($item->jenis_kriteria == 'cost' ? 'selected' : ''); ?>>Cost
                                    </option>
                                    <option value="benefit" <?php echo e($item->jenis_kriteria == 'benefit' ? 'selected' : ''); ?>>
                                        Benefit</option>
                                </select>

                                <div class="modal-footer">
                                    <button type="submit" class="button back-btn"
                                        onclick="closeModal('<?php echo e($item->id_kriteria); ?>')">Close</button>
                                    <button type="submit" class="button submit-btn">Save changes</button>
                                </div>
                            </form>
                        </div>
                    </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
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
<?php echo $__env->make('layout.admin-layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Dokumen\Smest 8\Tugas Akhir\Penilaian_Lomba\resources\views/admin/kriteria-crud.blade.php ENDPATH**/ ?>