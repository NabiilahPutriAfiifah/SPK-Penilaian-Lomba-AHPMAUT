<style>
.bg-white10 {
    background: rgba(255, 255, 255, 0.1);
}

.bg-purple {
    background: linear-gradient(214.02deg, #B75CFF 6.04%, #671AE4 92.95%);
}

.bg-darkblue {
    background: linear-gradient(113.49deg, #984D38 -30.3%, #181E41 58.12%);
}

.button-container {
    display: inline-flex;
    gap: 3px;
}

.button {
    padding: 5px 8px;
    font-size: 10px;
    border-radius: 10px;
    cursor: pointer;
    flex: 1;
    text-align: center;
    white-space: nowrap;
}

.button:hover {
    background: rgba(255, 255, 255, 0.5);
}


.status-badge {
    font-size: 10px;
    padding: 2px 8px;
    border-radius: 15px;
    display: inline-block;
    text-align: center;
    /* Biar teksnya rapi di tengah */
}

.status-belum {
    background-color: yellow;
    color: black;
    font-size: 10px;
    padding: 2px 8px;
    border-radius: 15px;
    display: inline-block;
}

.status-tidak {
    background-color: red;
    color: white;
    font-size: 10px;
    padding: 2px 8px;
    border-radius: 15px;
    display: inline-block;
}

.status-diverifikasi {
    background-color: green;
    color: white;
    font-size: 10px;
    padding: 2px 8px;
    border-radius: 15px;
    display: inline-block;
}

.text-center-status {
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100%;
}
</style>
<div class="bg-white rounded-sm h-full shadow-md mb-4">
    <h2 class="p-3 text-2xl text-slate-600 font-bold mx-2">Data Lomba</h2>
    <div class="w-full min-h-screen overflow-auto p-2 sm:p-1 md:p-2">
        <div class="w-full overflow-x-auto">
            <table class="table w-full min-w-[800px]">
                <thead>
                    <tr class="bg-gray-400/20">
                        <th class="p-2 text-center md:text-sm">NO</th>
                        <th class="p-2 text-center md:text-sm">NAMA LOMBA</th>
                        <th class="p-2 text-center md:text-sm">JUMLAH PESERTA</th>
                        <th class="p-2 text-center md:text-sm">PENGIRIM BERKAS</th>
                        <th class="p-2 text-center md:text-sm">BABAK</th>
                        <th class="p-2 text-center md:text-sm">DAFTAR</th>
                        <th class="p-2 text-center md:text-sm">PENGUMPULAN</th>
                        <th class="p-2 text-center md:text-sm">PENGUMUMAN</th>
                        <th class="p-2 text-center md:text-sm">INFO</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if($lombas->isEmpty()): ?>
                    <tr>
                        <td colspan="8" class="text-center text-gray-500 font-semibold p-4">
                            Belum ada lomba yang tersedia.
                        </td>
                    </tr>
                    <?php else: ?>
                    <?php $__currentLoopData = $lombas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $lomba): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td class="text-xs lg:text-sm text-center"><?php echo e($index + 1); ?></td>
                        <td class="text-xs lg:text-sm text-center"><?php echo e($lomba->nama_lomba); ?></td>
                        <td class="text-xs lg:text-sm text-center"><?php echo e($lomba->total_peserta); ?></td>
                        <td class="text-xs lg:text-sm text-center"><?php echo e($lomba->total_pengumpulan); ?></td>
                        <td class="text-xs lg:text-sm text-center"><?php echo e($lomba->babak); ?></td>
                        <!-- <td class="text-xs lg:text-sm text-center"><?php echo e($lomba->status_lomba); ?></td> -->
                        <td class="text-xs lg:text-sm text-center">
                            <span class="status-badge 
                        <?php echo e($lomba->status_lomba == 'close' ? 'status-tidak' : ''); ?>

                        <?php echo e($lomba->status_lomba == 'open' ? 'status-diverifikasi' : ''); ?>">
                                <?php echo e($lomba->status_lomba); ?>

                            </span>
                        </td>
                        <td class="text-xs lg:text-sm text-center">
                            <span class="status-badge 
                        <?php echo e($lomba->status_pengumpulan == 'close' ? 'status-tidak' : ''); ?>

                        <?php echo e($lomba->status_pengumpulan == 'open' ? 'status-diverifikasi' : ''); ?>">
                                <?php echo e($lomba->status_pengumpulan); ?>

                            </span>
                        </td>
                        <!-- <td class="text-xs lg:text-sm text-center"><?php echo e($lomba->status_pengumpulan); ?></td> -->

                        <!-- <td class="text-xs lg:text-sm text-center text-white">
                            <div class="flex gap-2 justify-center">
                                <form
                                    action="<?php echo e(route('lomba.update-status', ['id' => $lomba->id_lomba, 'type' => 'lomba'])); ?>"
                                    method="POST">
                                    <?php echo csrf_field(); ?>
                                    <button type="submit" class="button bg-purple size2 white">
                                        <?php echo e($lomba->status_lomba === 'open' ? 'Close' : 'Open'); ?> Pendaftaran
                                    </button>
                                </form>
                            </div>
                        </td>
                        <td class="text-xs lg:text-sm text-white">
                            <div class="flex gap-2 justify-center">
                                <form
                                    action="<?php echo e(route('lomba.update-status', ['id' => $lomba->id_lomba, 'type' => 'pengumpulan'])); ?>"
                                    method="POST">
                                    <?php echo csrf_field(); ?>
                                    <button type="submit" class="button bg-purple size2 white">
                                        <?php echo e($lomba->status_pengumpulan === 'open' ? 'Close' : 'Open'); ?>

                                        Pengumpulan
                                    </button>
                                </form>
                            </div>
                        </td> -->
                        <td class="text-xs lg:text-sm text-white">
                            <div class="flex gap-2 justify-center">
                                <form
                                    action="<?php echo e(route('lomba.update-status', ['id' => $lomba->id_lomba, 'type' => 'pengumuman'])); ?>"
                                    method="POST">
                                    <?php echo csrf_field(); ?>
                                    <button type="submit" class="button bg-purple size2 white">
                                        <?php echo e($lomba->status_pengumuman === 'open' ? 'Close' : 'Open'); ?> Hasil Lomba
                                    </button>
                                </form>
                            </div>
                        </td>


                        <td class="text-xs lg:text-sm text-white">
                            <div class="flex gap-2 justify-center">
                                <a href="<?php echo e(route('lomba.edit', ['id_event' => $event->id, 'id_lomba' => $lomba->id_lomba])); ?>"
                                    class="button bg-purple size2 white">Edit</a>
                                <a href="<?php echo e(route('lomba.read', ['id_event' => $event->id, 'id_lomba' => $lomba->id_lomba])); ?>"
                                    class="button bg-darkblue size2 white">Read</a>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</div><?php /**PATH D:\Dokumen\Smest 8\Tugas Akhir\Penilaian_Lomba\resources\views/partials/admin-table.blade.php ENDPATH**/ ?>