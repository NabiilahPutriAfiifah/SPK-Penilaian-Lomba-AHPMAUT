<?php $__env->startSection('content'); ?>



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
    <?php echo csrf_field(); ?>
    <div class="event-content">
        <p class="event-title"><?php echo e($event->nama_event); ?></p>
        <p class="event-description"><?php echo e($event->deskripsi_event); ?>

        </p>
        <div class="event-buttons">
            <a href="<?php echo e(route('lomba.create', ['id_event' => $event->id])); ?>">
                <button class="btn event-button">
                    <i class="fa-solid fa-file-circle-plus"></i>
                    Tambah Lomba
                </button>
            </a>
            <a href="<?php echo e(route('event-edit.update', $event->id)); ?>">
                <button class="btn event-button">Edit Event</button>
            </a>
            <?php if($event->buku_panduan): ?>
            <a href="<?php echo e(asset('storage/app/public/'.$event->buku_panduan)); ?>">
                <button class="btn event-button">Buku Panduan</button>
            </a>
            <?php endif; ?>
            <?php if($event->file_opsional_1): ?>
            <a href="<?php echo e(asset('storage/' . $event->file_opsional_1)); ?>" target="_blank">
                <button class="btn event-button">File Lainnya</button>
            </a>
            <?php endif; ?>
        </div>
    </div>
    <div class="event-container" style="display: flex; justify-content: center; align-items: center;">
        <?php if($event->gambar_logo): ?>
        <img class="event-image" src="<?php echo e(asset('storage/'.$event->gambar_logo)); ?>" alt="Competition Image"
            style="display: flex; justify-content: center; align-items: center;">
        <?php else: ?>
        <img class="event-image" src="<?php echo e(asset('images/Lomba2.png')); ?>" alt="Default Image"
            style="display: flex; justify-content: center; align-items: center;">
        <?php endif; ?>
    </div>

</div>

<span class=" hidden" id="positiveData">1</span>
<span class="hidden" id="negativeData">2</span>
<span class="hidden" id="neutralData">3</span>
<span class="hidden" id="emptyData">4</span>

<?php echo $__env->make('partials.admin-card', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<div class="grid grid-cols-12 gap-3 min-h-[430px]">
    
    <div class="grid-cols-12 col-span-12 lg:col-span-12">
        <?php echo $__env->make('partials.admin-table', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    </div>
    
    <!-- <div class="grid-cols-12 col-span-12 lg:col-span-4">
        <?php echo $__env->make('partials.admin-chart', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    </div> -->
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layout.admin-layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Dokumen\Smest 8\Tugas Akhir\Penilaian_Lomba\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>