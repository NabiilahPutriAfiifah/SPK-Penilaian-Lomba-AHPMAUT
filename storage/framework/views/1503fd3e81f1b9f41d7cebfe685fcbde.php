<?php $__env->startSection('body'); ?>

<body class="bg-gray-100 text-gray-900"
    style="font-family: poppins; background: linear-gradient(113.49deg, #463898 -30.3%, #181E41 58.12%);">
    <!-- <div class="flex relative"> -->
    <div class="relative">
        <!-- Sidebar -->
        <?php echo $__env->make('partials.admin-sidebar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

        <!-- Main content -->
        <div class="sm:ml-64 flex-1 flex flex-col min-h-screen">
            <!-- Header -->
            <?php echo $__env->make('partials.admin-header', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

            <!-- Content -->
            <main class="flex-1 p-4">
                <?php echo $__env->yieldContent('content'); ?>
            </main>
        </div>
    </div>
</body>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layout.head', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Dokumen\Smest 8\Tugas Akhir\Penilaian_Lomba\resources\views/layout/admin-layout.blade.php ENDPATH**/ ?>