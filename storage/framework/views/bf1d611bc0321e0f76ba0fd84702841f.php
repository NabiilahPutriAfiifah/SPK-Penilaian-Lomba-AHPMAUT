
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
        <p class="event-title"><?php echo e($lomba->nama_lomba); ?></p>
        <p class="event-description"><?php echo e($lomba->deskripsi_lomba); ?>

        </p>
        <div class="event-buttons">
            <a href="<?php echo e(route('juri.index', ['id_event' => $event->id, 'id_lomba' => $lomba->id_lomba])); ?>">
                <button class="btn event-button">Tambah Kriteria</button>
            </a>
            <!-- <a href="<?php echo e(route('berita-acara.show', ['id_event' => $event->id, 'id_lomba' => $lomba->id_lomba])); ?>"
                target="_blank" style="margin-right:10px;">
                <button class="btn event-button">Lihat Berita Acara</button>
            </a>
            <a href="<?php echo e(route('berita-acara.pdf', ['id_event' => $event->id, 'id_lomba' => $lomba->id_lomba])); ?>">
                <button class="btn event-button">Download Berita Acara</button>
            </a> -->
            <!-- Tombol trigger -->
            <button class="btn event-button" onclick="openModal()">
                Download Berita Acara
            </button>

            <!-- Modal -->
            <div id="beritaAcaraModal" class="modal">
                <div class="modal-content">
                    <h3 class="text-lg font-semibold mb-4">Form Berita Acara</h3>

                    <form action="<?php echo e(route('berita-acara.pdf')); ?>" method="POST" target="_blank">
                        <?php echo csrf_field(); ?>
                        <input type="hidden" name="id_event" value="<?php echo e($event->id); ?>">
                        <input type="hidden" name="id_lomba" value="<?php echo e($lomba->id_lomba); ?>">

                        <div class="mb-4">
                            <h4 class="font-bold">Nama Juri</h4>
                            <ul>
                                <?php $__currentLoopData = $juriUsers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $juri): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <li>
                                    <input type="text" name="juriList[]" id="juriInput<?php echo e($index); ?>"
                                        value="<?php echo e($juri->nama); ?> (<?php echo e($juri->username); ?>)" readonly>
                                </li>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </ul>
                        </div>


                        <div class="mb-4">
                            <h4 class="font-bold">Tanggal Penilaian</h4>
                            <input type="text" name="tanggal_penilaian" id="tanggalPenilaianInput"
                                value="<?php echo e($tanggalSekarang); ?>">
                        </div>

                        <div class="modal-actions">
                            <button type="button" onclick="closeModal()" class="btn-close">Kembali</button>
                            <button type="submit" class="btn-save">Save / Download</button>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>
</div>





<div class="bg-white rounded-sm h-full shadow-md mb-4 mt-4">
    <h2 class="p-3 text-2xl text-slate-600 font-bold mx-2">Data Lomba</h2>
    <div class="w-full h-full min-h-screen overflow-auto p-2 sm:p-1 md:p-2">
        <div class="w-full overflow-x-auto">
            <table class="table w-full min-w-[800px]">
                <thead>
                    <tr class="bg-gray-400/20">
                        <th class="p-2 text-center md:text-sm">No</th>
                        <th class="p-2 text-center md:text-sm">Nama Tim</th>
                        <th class="p-2 text-center md:text-sm">Status</th>
                        <th class="p-2 text-center md:text-sm">Berkas Lomba</th>
                        <?php if(Auth::user()->role === 'Juri'): ?>
                        <th class="p-2 text-center md:text-sm">Nilai</th>
                        <?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php $__currentLoopData = $pengumpulan; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $upload): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr class="line">
                        <td class="text-xs lg:text-sm text-center"><?php echo e($index + 1); ?></td>
                        <td class="text-xs lg:text-sm text-center"><?php echo e($upload->nama_tim); ?></td>

                        <!-- <?php if(Auth::user()->role === 'Admin' || Auth::user()->role === 'Super Admin'): ?>
                        <td class="text-xs lg:text-sm text-center text-center-status">
                            <?php
                            $statusClass = match($upload->status_penilaian) {
                            'Belum Dinilai' => 'status-belum',
                            'Sudah Dinilai' => 'status-diverifikasi',
                            default => 'status-default',
                            };
                            ?>
                            <span class="status-badge <?php echo e($statusClass); ?>">
                                <?php echo e($upload->status_penilaian); ?>

                            </span>
                        </td>
                        <?php endif; ?>
                        <?php if(Auth::user()->role === 'Juri'): ?>
                        <td class="text-xs lg:text-sm text-center"><?php echo e($upload->status_penilaian); ?></td>
                        <?php endif; ?> -->


                        <td class="text-xs lg:text-sm text-center text-center-status">
                            <?php
                            $statusClass = match($upload->status_penilaian) {
                            'Belum Dinilai' => 'status-belum',
                            'On Progress' => 'status-default',
                            'Sudah Dinilai' => 'status-diverifikasi',
                            default => 'status-default',
                            };
                            ?>
                            <span class="status-badge <?php echo e($statusClass); ?>">
                                <?php echo e($upload->status_penilaian); ?>

                            </span>
                        </td>

                        <td class="text-xs lg:text-sm text-center">
                            <?php if(!empty($upload->file_berkas_lomba) && is_array($upload->file_berkas_lomba)): ?>
                            <?php $__currentLoopData = $upload->file_berkas_lomba; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $berkas): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <a href="<?php echo e(asset('storage/' . $berkas)); ?>" target="_blank" class="btn btn-primary btn-sm">
                                Berkas <?php echo e($index + 1); ?>

                            </a>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            <?php else: ?>
                            Tidak ada
                            <?php endif; ?>
                        </td>

                        <?php if(Auth::user()->role === 'Juri'): ?>
                        <td class="text-xs lg:text-sm text-center text-white">
                            <?php if($upload->show_nilai_button): ?>
                            <a href="<?php echo e(route('nilai.create', ['id_event' => $event->id, 'id_lomba' => $lomba->id_lomba, 'id_pengumpulan' => $upload->id_pengumpulan])); ?>"
                                class="button bg-purple size2 white">Nilai</a>

                            <?php else: ?>
                            <span class="badge bg-success"> </span>
                            <?php endif; ?>
                            <?php if(!$upload->show_nilai_button): ?>
                            <a href="<?php echo e(route('nilai.edit', ['id_event' => $event->id, 'id_lomba' => $lomba->id_lomba, 'id_pengumpulan' => $upload->id_pengumpulan])); ?>"
                                class="button bg-darkblue size2 white">Edit Nilai</a>
                            <?php endif; ?>
                        </td>
                        <?php endif; ?>


                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                </tbody>
            </table>
        </div>
    </div>

</div>
<!-- featured section starts -->

<!-- featured section ends -->

<?php $__env->stopSection(); ?>
<script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>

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

<script>
function openModal() {
    document.getElementById("beritaAcaraModal").style.display = "flex";
}

function closeModal() {
    document.getElementById("beritaAcaraModal").style.display = "none";
}
</script>
<?php echo $__env->make('layout.admin-layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Dokumen\Smest 8\Tugas Akhir\Penilaian_Lomba\resources\views/juri/list-peserta.blade.php ENDPATH**/ ?>