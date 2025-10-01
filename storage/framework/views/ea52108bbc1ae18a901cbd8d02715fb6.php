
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
    <h2 class="p-3 text-2xl text-slate-600 font-bold mx-2">Data Kriteria Lomba <?php echo e($lomba->nama_lomba); ?> yang sudah diset
        Admin
    </h2>
    <div class="w-full overflow-auto p-2 sm:p-1 md:p-2">
        <div class="w-full overflow-x-auto">
            <!-- <table class="table w-full min-w-[800px]">
                <thead>
                    <tr class="bg-gray-400/20">
                        <th class="p-2 text-center md:text-sm">NO</th>
                        <th class="p-2 text-center md:text-sm">NAMA KRITERIA</th>
                        <th class="p-2 text-center md:text-sm">DESKRIPSI KRITERIA</th>
                        <th class="p-2 text-center md:text-sm">BOBOT</th>
                        <th class="p-2 text-center md:text-sm">JENIS</th>
                        <th class="p-2 text-center md:text-sm">HASIL BOBOT</th>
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
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    <?php endif; ?>
                </tbody>
            </table> -->

            <table class="table w-full min-w-[800px]">
                <thead>
                    <tr class="bg-gray-400/20">
                        <th class="p-2 text-center md:text-sm">NO</th>
                        <th class="p-2 text-center md:text-sm">NAMA KRITERIA</th>
                        <th class="p-2 text-center md:text-sm">DESKRIPSI KRITERIA</th>
                        <th class="p-2 text-center md:text-sm">JENIS</th>
                        <th class="p-2 text-center md:text-sm">BOBOT (%)</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if($criteria->isEmpty()): ?>
                    <tr>
                        <td colspan="5" class="text-center text-gray-500 font-semibold p-4">
                            Belum ada kriteria yang tersedia.
                        </td>
                    </tr>
                    <?php else: ?>
                    <?php $__currentLoopData = $criteria; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td class="text-xs lg:text-sm text-center"><?php echo e($index + 1); ?></td>
                        <td class="text-xs lg:text-sm text-center"><?php echo e($item->name); ?></td>
                        <td class="text-xs lg:text-sm text-center"><?php echo e($item->description); ?></td>
                        <td class="text-xs lg:text-sm text-center"><?php echo e(ucfirst($item->attribute)); ?></td>
                        <td class="text-xs lg:text-sm text-center"><?php echo e($item->weight * 100); ?>%</td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    <?php endif; ?>
                </tbody>
            </table>

        </div>
    </div>
</div>




<div id="Kriteria" class="container">
    <div class="header">
        <h1 style="font-weight: bold;">Tambah Kriteria</h1>
        <p class="event-description">Kriteria Ini tidak langsung di tambahkan oleh juri, tetapi akan di remukan kembali
            oleh admin sebagai bahan pertimbangan Penambahan / Pengubahan kriteria penilaian</p>
    </div>

    <!-- <form action="<?php echo e(route('juri.create', ['id_event' => $event->id, 'id_lomba' => $lomba->id_lomba])); ?>" method="POST">
        <?php echo csrf_field(); ?>
        <div class="mb-3">
            <label>Nama Kriteria</label>
            <input type="text" name="nama_kriteria" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Deskripsi</label>
            <textarea name="deskripsi_kriteria" class="form-control"></textarea>
        </div>
        <div class="mb-3">
            <label>Jenis</label>
            <select name="jenis_kriteria" class="form-control" required>
                <option value="cost">Cost</option>
                <option value="benefit">Benefit</option>
            </select>
        </div>
        <div class="mb-3">
            <label>Hasil Bobot (%)</label>
            <input type="text" name="hasil_bobot_kriteria" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Alasan Mengapa Kriteria-nya di Tambah / di Ubah (Opsional)</label>
            <textarea name="alasan" class="form-control"></textarea>
        </div>
        <div class="button-container">
            <button type="submit" class="button submit-btn">Submit</button>
        </div>
    </form> -->


    <form action="<?php echo e(route('juri.storeMultiple', ['id_event' => $event->id, 'id_lomba' => $lomba->id_lomba])); ?>"
        method="POST">
        <?php echo csrf_field(); ?>

        <div class="mb-3">
            <label>Nama Kriteria</label>
            <input type="text" name="nama_kriteria" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Deskripsi</label>
            <textarea name="deskripsi_kriteria" class="form-control"></textarea>
        </div>
        <div class="mb-3">
            <label>Attribute Kriteria</label>
            <select name="jenis_kriteria" class="form-control" required>
                <option value="">--Pilih Atribut--</option>
                <option value="cost">Cost</option>
                <option value="benefit">Benefit</option>
            </select>
        </div>
        <div class="mb-3">
            <label>Alasan</label>
            <textarea name="alasan" class="form-control"></textarea>
        </div>

        <h5 class="mt-4">Perbandingan bobot per Kriteria:</h5>
        <?php $__currentLoopData = $kriteria; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="mb-3">
            <label>Kriteria sekarang dengan -> <?php echo e($k->nama_kriteria); ?></label>
            <select name="hasil_bobot_kriteria[<?php echo e($k->id); ?>]" class="form-control" required>
                <option value="1">1 → Sama penting</option>
                <option value="3">3 → Sedikit lebih penting</option>
                <option value="5">5 → Lebih penting</option>
                <option value="7">7 → Jauh lebih penting</option>
                <option value="9">9 → Sangat lebih penting</option>
                <option value="1/3">1/3 → Sedikit kurang penting</option>
                <option value="1/5">1/5 → Kurang penting</option>
                <option value="1/7">1/7 → Jauh kurang penting</option>
                <option value="1/9">1/9 → Sangat kurang penting</option>
            </select>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

        <div class="button-container">
            <button type="submit" class="button submit-btn">Submit</button>
        </div>
    </form>


</div>








<div class="bg-white rounded-sm shadow-md mb-4 mt-4">
    <h2 class="p-3 text-2xl text-slate-600 font-bold mx-2">Data Kriteria Lomba <?php echo e($lomba->nama_lomba); ?></h2>
    <div class="w-full overflow-auto p-2 sm:p-1 md:p-2">
        <div class="w-full overflow-x-auto">


            <table class="table w-full min-w-[800px]">
                <thead>
                    <tr>
                        <th>NO</th>
                        <th>NAMA KRITERIA</th>
                        <th>DESKRIPSI</th>
                        <th>JENIS</th>
                        <?php $__currentLoopData = $kriteria; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <th>A<?php echo e($loop->iteration); ?></th>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        <th>ALASAN</th>
                        <th>INFO</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; ?>
                    <?php $__currentLoopData = $groupedKriterias; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $nama_kriteria => $items): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php
                    $first = $items->first();
                    ?>
                    <tr>
                        <td><?php echo e($no++); ?></td>
                        <td><?php echo e($first->nama_kriteria); ?></td>
                        <td><?php echo e($first->deskripsi_kriteria); ?></td>
                        <td><?php echo e($first->jenis_kriteria); ?></td>

                        <?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <td><?php echo e($item->hasil_bobot_kriteria); ?></td>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                        <td><?php echo e($first->alasan); ?></td>
                        <td>
                            <form action="<?php echo e(route('juri.delete', $first->id_kriteria)); ?>" method="POST"
                                onsubmit="return confirm('Hapus kriteria ini?')">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('DELETE'); ?>
                                <button class="button bg-darkblue size2 text-white">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>





            <!-- <table class="table w-full min-w-[800px]">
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
                            Belum ada kriteria yang tersedia.
                        </td>
                    </tr>
                    <?php else: ?>
                    <?php $__currentLoopData = $kriterias; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $kriteria => $index): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td class="text-xs lg:text-sm text-center"><?php echo e($kriteria + 1); ?></td>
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
            </table> -->
        </div>
    </div>
</div>



<?php $__env->stopSection(); ?>
<?php echo $__env->make('layout.admin-layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Dokumen\Smest 8\Tugas Akhir\Penilaian_Lomba\resources\views/juri/kriteria-juri.blade.php ENDPATH**/ ?>