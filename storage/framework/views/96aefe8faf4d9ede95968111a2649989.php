
<?php $__env->startSection('content'); ?>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;500;600&display=swap"
    rel="stylesheet">
<link rel=" stylesheet" href="https://use.fontawesome.com/releases/v5.14.0/css/all.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.14.0/css/all.min.css">

<link rel="stylesheet" href="<?php echo e(asset('css/daftar-lomba.css')); ?>">

<style>
.event-container {
    border-radius: 1rem;
    padding: 2rem;
    display: flex;
    align-items: center;
    justify-content: center;
    width: 100%;
}

.event-content {
    max-width: 60%;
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
</style>

<div class="event-container" style="background: linear-gradient(214.02deg, #B75CFF 6.04%, #671AE4 92.95%);">
    <p class="event-title text-white">Pengumuman Hasil Lomba <?php echo e($event->nama_event); ?></p>
    <!-- <div class="event-content">
        <p class="event-title"><?php echo e($event->nama_event); ?></p>
        <p class="event-description"><?php echo e($event->deskripsi_event); ?>

        </p>
        <a href="#">
            <button class="btn event-button">Buku Panduan Penilaian</button>
        </a>
    </div> -->
    <!-- <div class="event-container" style="display: flex; justify-content: center; align-items: center;">
        <?php if($event->gambar_logo): ?>
        <img class="event-image" src="<?php echo e(asset('storage/'.$event->gambar_logo)); ?>" alt="Competition Image"
            style="display: flex; justify-content: center; align-items: center;">
        <?php else: ?>
        <img class="event-image" src="<?php echo e(asset('images/Lomba2.png')); ?>" alt="Default Image"
            style="display: flex; justify-content: center; align-items: center;">
        <?php endif; ?>
    </div> -->
</div>


<div class="list-container">
    <?php if($lombas->isEmpty()): ?>
    <p class="text-center text-gray-500 text-lg font-semibold mt-5">Belum ada lomba yang tersedia</p>
    <?php else: ?>
    <?php $__currentLoopData = $lombas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $lomba): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <div class="nft-list card bg-white10">
        <div class="nft-list-detail">
            <div class="creator creator-2 flex-div">
                <?php if($event->gambar_logo): ?>
                <img src="<?php echo e(asset('storage/'.$event->gambar_logo)); ?>">
                <?php else: ?>
                <img src="<?php echo e(asset('images/itechno.png')); ?>">
                <?php endif; ?>
                <p><?php echo e($event->nama_event); ?></p>
            </div>
            <h1><?php echo e($lomba->nama_lomba); ?></h1>
            <div class="more-detail flex-div">
                <div class="more-detail-price">
                    <p id="text-truncate">
                        <?php echo e($lomba->deskripsi_lomba); ?>

                    </p>
                </div>
            </div>
            <br>
            <div class="more-detail flex-div">
                <div class="more-detail-price">
                    <p>Akhir Pendaftaran</p>
                    <h1><?php echo e($lomba->tanggal_akhir_lomba); ?></h1>
                </div>
                <div class="more-detail-hours">
                    <p>Akhir Pengumpulan</p>
                    <h1><?php echo e($lomba->tanggal_akhir_pengumpulan); ?></h1>
                </div>
            </div>
            <div class="row col8 col9-md jc-between spacebottom4 jc-evenly-s col12-s btn-container text-white">
                <a href="<?php echo e(route('hasil.lomba', ['id_event' => $event->id, 'id_lomba' => $lomba->id_lomba])); ?>"
                    class=" btn bg-purple size2 white">Lihat Hasil Lomba</a>
            </div>
            <?php if(Auth::user()->role === 'Super Admin'): ?>
            <div class="row col8 col9-md jc-between spacebottom4 jc-evenly-s col12-s btn-container text-white">
                <a href="<?php echo e(route('ahp.show', ['id_event' => $event->id, 'id_lomba' => $lomba->id_lomba])); ?>"
                    class="btn bg-white10 size2 white">
                    Lihat Detail Perhitungan AHP
                </a>
                <a href="<?php echo e(route('maut.show', ['id_event' => $event->id, 'id_lomba' => $lomba->id_lomba])); ?>"
                    class="btn bg-white10 size2 white">
                    Lihat Detail Perhitungan MAUT
                </a>
            </div>
            <?php endif; ?>
        </div>
    </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    <?php endif; ?>

</div>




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
<?php echo $__env->make('layout.admin-layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Dokumen\Smest 8\Tugas Akhir\Penilaian_Lomba\resources\views/peserta/hasil-index.blade.php ENDPATH**/ ?>