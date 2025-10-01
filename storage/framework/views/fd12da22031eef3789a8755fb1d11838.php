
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







.tabs {
    display: flex;
    border-bottom: 2px solid #ddd;
}

.tab {
    padding: 10px 20px;
    cursor: pointer;
    border: none;
    background: none;
    font-size: 16px;
    color: #181E41;
}

.tab.active {
    font-weight: bold;
    border-bottom: 3px solid #181E41;
}

.content {
    display: none;
    padding: 20px;
    border: 1px solid #ddd;
    border-top: none;
}

.content.active {
    display: block;
}
</style>

<div class="event-container" style="background: linear-gradient(214.02deg, #B75CFF 6.04%, #671AE4 92.95%);">
    <div class="event-content">
        <p class="event-title"><?php echo e($lomba->nama_lomba); ?></p>
        <p class="event-description"><?php echo e($lomba->deskripsi_lomba); ?>

        </p>
        <div class="event-buttons">
            <a href="<?php echo e(route('admin.kriteria-crud', ['id_event' => $event->id, 'id_lomba' => $lomba->id_lomba])); ?>">
                <button class="btn event-button">Tambah Kriteria</button>
            </a>
            <?php if($lomba->turunan_lomba !== null): ?>
            <a
                href="<?php echo e(route('babak-selanjutnya.index', ['id_event' => $event->id, 'id_lomba' => $lomba->id_lomba])); ?>">
                <button class="btn event-button">Tambah Peserta Lolos</button>
            </a>
            <?php endif; ?>

            <a href="<?php echo e(route('lomba.edit', ['id_event' => $event->id, 'id_lomba' => $lomba->id_lomba])); ?>">
                <button class="btn event-button">Edit Lomba</button>
            </a>
            <!-- <a href="<?php echo e(route('lomba.edit', ['id_event' => $event->id, 'id_lomba' => $lomba->id_lomba])); ?>">
                <button class="btn event-button">Hapus Lomba</button>
            </a> -->
            <a>
                <form action="<?php echo e(route('lomba.destroy', ['id_event' => $event->id, 'id_lomba' => $lomba->id_lomba])); ?>"
                    method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus lomba ini?');"
                    style="display: inline;">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('DELETE'); ?>
                    <button type="submit" class="btn event-button">Hapus Lomba</button>
                </form>
            </a>
            <a href="<?php echo e(route('generate.berkas', ['id_event' => $event->id, 'id_lomba' => $lomba->id_lomba])); ?>"
                class="btn event-button"
                onclick="return confirm('Generate pengumpulan berkas dari peserta yang sudah mendaftar?')">
                Generate Pengumpulan Berkas
            </a>

            <a href="<?php echo e(route('admin.ahp.index', ['id_event' => $event->id, 'id_lomba' => $lomba->id_lomba])); ?>"
                class="btn btn-success">
                Lihat AHP
            </a>


        </div>
    </div>
</div>








<div class="bg-white rounded-sm h-full shadow-md mb-4 mt-4">
    <h2 class="p-3 text-2xl text-slate-600 font-bold mx-2">Data Peserta Lomba</h2>
    <div class="tabs">
        <button class="tab active" onclick="showTab(event, 'home')">Data Peserta Lomba</button>
        <button class="tab" onclick="showTab(event, 'profile')">Data Pengumpulan Berkas</button>
        <!-- <button class="tab" onclick="showTab(event, 'messages')">Messages</button>
        <button class="tab" onclick="showTab(event, 'settings')">Settings</button> -->
    </div>

    <div id="home" class="content active">
        <h2 class="p-3 text-2xl text-slate-600 font-bold mx-2">Data Peserta Lomba <?php echo e($lomba->nama_lomba); ?></h2>
        <div class="w-full h-full min-h-screen overflow-auto p-2 sm:p-1 md:p-2">
            <div class="w-full overflow-x-auto"></div>
            <table class="table w-full min-w-[800px]">
                <thead>
                    <tr>
                        <th class="p-2 text-center md:text-sm">No</th>
                        <th class="p-2 text-center md:text-sm">Nama Tim</th>
                        <th class="p-2 text-center md:text-sm">Email Ketua</th>
                        <th class="p-2 text-center md:text-sm">Jumlah Anggota</th>
                        <th class="p-2 text-center md:text-sm">Institusi</th>
                        <th class="p-2 text-center md:text-sm">Status</th>
                        <th class="p-2 text-center md:text-sm">Bukti Transfer</th>
                        <th class="p-2 text-center md:text-sm">Aksi</th>
                        <th class="p-2 text-center md:text-sm">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__currentLoopData = $pendaftaran; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td class="text-xs lg:text-sm text-center"><?php echo e($index + 1); ?></td>
                        <td class="text-xs lg:text-sm text-center"><?php echo e($data->nama_tim); ?></td>
                        <td class="text-xs lg:text-sm text-center"><?php echo e($data->email_ketua); ?></td>
                        <td class="text-xs lg:text-sm text-center"><?php echo e($data->jumlah_tim); ?></td>
                        <td class="text-xs lg:text-sm text-center"><?php echo e($data->institusi); ?></td>
                        <!-- <td class="text-xs lg:text-sm text-center"><?php echo e($data->status); ?></td> -->
                        <td class="text-xs lg:text-sm text-center text-center-status">
                            <span class="status-badge 
                        <?php echo e($data->status == 'Belum DiVerifikasi' ? 'status-belum' : ''); ?>

                        <?php echo e($data->status == 'Tidak DiVerifikasi' ? 'status-tidak' : ''); ?>

                        <?php echo e($data->status == 'DiVerifikasi' ? 'status-diverifikasi' : ''); ?>">
                                <?php echo e($data->status); ?>

                            </span>
                        </td>



                        <td class="text-xs lg:text-sm text-center">
                            <?php if($data->bukti_transfer): ?>
                            <a href="<?php echo e(asset('storage/' . $data->bukti_transfer)); ?>" target="_blank">Lihat
                                Bukti</a>
                            <?php else: ?>
                            Tidak ada
                            <?php endif; ?>
                        </td>
                        <td class="text-xs lg:text-sm text-center">
                            <button class="btn btn-info btn-sm toggle-btn"
                                data-id="<?php echo e($data->id_pendaftaran); ?>">Detail</button>
                        </td>
                        <td>
                            <button class="btn btn-success btn-sm update-status" data-id="<?php echo e($data->id_pendaftaran); ?>"
                                data-status="DiVerifikasi">
                                ✅
                            </button>
                            <button class="btn btn-danger btn-sm update-status" data-id="<?php echo e($data->id_pendaftaran); ?>"
                                data-status="Tidak DiVerifikasi">
                                ❌
                            </button>
                        </td>

                    </tr>

                    <!-- Tambahkan baris dropdown yang tersembunyi -->
                    <tr id="detail-<?php echo e($data->id_pendaftaran); ?>" class="hidden bg-gray-100">
                        <td colspan="8">
                            <div class="p-3 rounded">
                                <h3 class="font-bold">Detail Anggota Tim:</h3>

                                <?php
                                $anggota_tim = $data->anggota_tim;
                                $email_anggota = $data->email_anggota;
                                $foto_anggota = $data->foto_anggota;
                                ?>



                                <?php if(!empty($anggota_tim) && is_array($anggota_tim)): ?>
                                <table class="w-full border">
                                    <thead>
                                        <tr class="bg-gray-200">
                                            <th class="p-2 border">Nama & NIM</th>
                                            <th class="p-2 border">Email</th>
                                            <th class="p-2 border">Foto</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php $__currentLoopData = $anggota_tim; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $anggota): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <tr class="text-center border">
                                            <td class="p-2 border"><?php echo e($anggota['nama']); ?> (<?php echo e($anggota['nim']); ?>)
                                            </td>
                                            <td class="p-2 border">
                                                <?php echo e($email_anggota[$index] ?? 'Email tidak tersedia'); ?>

                                            </td>
                                            <td class="p-2 border">
                                                <?php if(isset($foto_anggota[$index])): ?>
                                                <a href="<?php echo e(asset('storage/' . $foto_anggota[$index])); ?>"
                                                    target="_blank">Lihat Foto</a>
                                                <?php else: ?>
                                                Tidak ada foto
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </tbody>
                                </table>
                                <?php else: ?>
                                <p class="text-gray-600">Tidak ada anggota dalam tim ini.</p>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>



                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                </tbody>
            </table>
        </div>
    </div>

    <div id="profile" class="content">
        <h2 class="p-3 text-2xl text-slate-600 font-bold mx-2">Data Pengumpulan Berkas Lomba
            <?php echo e($lomba->nama_lomba); ?>

        </h2>
        <div class="w-full h-full min-h-screen overflow-auto p-2 sm:p-1 md:p-2">
            <div class="w-full overflow-x-auto"></div>
            <table class="table w-full min-w-[800px]">
                <thead>
                    <tr>
                        <th class="p-2 text-center md:text-sm">No</th>
                        <th class="p-2 text-center md:text-sm">Nama Tim</th>
                        <th class="p-2 text-center md:text-sm">Email Ketua</th>
                        <th class="p-2 text-center md:text-sm">Institusi</th>
                        <!-- <th class="p-2 text-center md:text-sm">Status</th> -->
                        <th class="p-2 text-center md:text-sm">Berkas Lomba</th>
                        <!-- <th class="p-2 text-center md:text-sm">Aksi</th> -->
                    </tr>
                </thead>
                <tbody>
                    <?php $__currentLoopData = $pengumpulan; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $upload): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td class="text-xs lg:text-sm text-center"><?php echo e($index + 1); ?></td>
                        <td class="text-xs lg:text-sm text-center"><?php echo e($upload->nama_tim); ?></td>
                        <td class="text-xs lg:text-sm text-center"><?php echo e($upload->email_ketua); ?></td>
                        <td class="text-xs lg:text-sm text-center"><?php echo e($upload->institusi); ?></td>
                        <!-- <td class="text-xs lg:text-sm text-center"><?php echo e($upload->status); ?></td> -->
                        <!-- <td class="text-xs lg:text-sm text-center text-center-status">
                            <span class="status-badge 
                                <?php echo e($upload->status == 'Belum DiVerifikasi' ? 'status-belum' : ''); ?>

                                <?php echo e($upload->status == 'Tidak DiVerifikasi' ? 'status-tidak' : ''); ?>

                                <?php echo e($upload->status == 'DiVerifikasi' ? 'status-diverifikasi' : ''); ?>">
                                <?php echo e($upload->status); ?>

                            </span>
                        </td> -->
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
                        <!-- <td>
                            <button class="btn btn-success btn-sm update-status-pengumpulan"
                                data-id="<?php echo e($upload->id_pengumpulan); ?>" data-status="DiVerifikasi">
                                ✅
                            </button>
                            <button class="btn btn-danger btn-sm update-status-pengumpulan"
                                data-id="<?php echo e($upload->id_pengumpulan); ?>" data-status="Tidak DiVerifikasi">
                                ❌
                            </button>
                        </td> -->

                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                </tbody>
            </table>
        </div>
    </div>
    <!-- <div id="messages" class="content">Ini adalah konten Messages.</div>
    <div id="settings" class="content">Ini adalah konten Settings.</div> -->
</div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
    // Update status Pendaftaran
    $('.update-status').click(function() {
        let id = $(this).data('id');
        let status = $(this).data('status');

        $.ajax({
            url: "<?php echo e(url('/pendaftaran/update-status')); ?>/" + id,
            type: "POST",
            data: {
                _token: "<?php echo e(csrf_token()); ?>",
                status: status
            },
            success: function(response) {
                alert(response.success);
                location.reload();
            }
        });
    });

    // Update status Pengumpulan
    $('.update-status-pengumpulan').click(function() {
        let id = $(this).data('id');
        let status = $(this).data('status');

        $.ajax({
            url: "<?php echo e(url('/pengumpulan/update-status')); ?>/" + id,
            type: "POST",
            data: {
                _token: "<?php echo e(csrf_token()); ?>",
                status: status
            },
            success: function(response) {
                alert(response.success);
                location.reload();
            }
        });
    });
});
</script>



<script>
document.addEventListener("DOMContentLoaded", function() {
    document.querySelectorAll(".toggle-btn").forEach(button => {
        button.addEventListener("click", function() {
            let id_pendaftaran = this.getAttribute("data-id");
            let id_pengumpulan = this.getAttribute("upload-id");

            console.log("Tombol diklik!");
            console.log("ID Pendaftaran:", id_pendaftaran);
            console.log("ID Pengumpulan:", id_pengumpulan);

            let detailRow;
            if (id_pendaftaran) {
                detailRow = document.getElementById("detail-" + id_pendaftaran);
            } else if (id_pengumpulan) {
                detailRow = document.getElementById("detail-" + id_pengumpulan);
            }

            if (detailRow) {
                detailRow.classList.toggle("hidden");
            } else {
                console.log("Detail row tidak ditemukan.");
            }
        });
    });
});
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

<script>
function showTab(event, tabId) {
    let tabs = document.querySelectorAll(".tab");
    let contents = document.querySelectorAll(".content");

    tabs.forEach(tab => tab.classList.remove("active"));
    contents.forEach(content => content.classList.remove("active"));

    event.currentTarget.classList.add("active");
    document.getElementById(tabId).classList.add("active");
}
</script>
<?php echo $__env->make('layout.admin-layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Dokumen\Smest 8\Tugas Akhir\Penilaian_Lomba\resources\views/admin/lomba-read.blade.php ENDPATH**/ ?>