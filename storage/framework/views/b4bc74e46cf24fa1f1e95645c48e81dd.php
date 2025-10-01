<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Input & Table</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css">
    <!-- Tambahkan jQuery jika belum ada -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <!-- Select2 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/css/select2.min.css" rel="stylesheet" />

    <!-- Select2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/js/select2.min.js"></script>

    <style>
    .back-button {
        display: inline-flex;
        align-items: center;
    }

    .btn-back {
        display: inline-flex;
        justify-content: center;
        align-items: center;
        border-radius: 20%;
        padding: 10px 20px;
        background-color: #6c5ce7;
        color: white;
        text-decoration: none;
        font-size: 16px;
        transition: 0.3s;
    }

    .btn-back:hover {
        background-color: #4834d4;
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
</head>

<body>
    <div class="container mt-5">
        <div style="width: 100%; display: flex; align-items: center; padding: 10px;">
            <div class="back-button">
                <a href="/admin/main-menu" class="btn-back">
                    <i class="fa-solid fa-arrow-left"></i>Kembali
                </a>
            </div>
        </div>
        <div class="row">
            <!-- Bagian Form -->
            <div class="col-md-6">
                <h2>Form Input</h2>
                <form action="<?php echo e(route('event-create.StoreEvent')); ?>" id="formInput" method="post"
                    enctype="multipart/form-data">
                    <?php echo csrf_field(); ?>

                    <div class="mb-3">
                        <label for="nama_admin" class="form-label">Admin Event</label>
                        <select class="form-control select2" id="nama_admin" name="nama_admin" required>
                            <option value="">Pilih Admin</option>
                            <?php $__currentLoopData = $admins; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $admin): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($admin->username); ?>"><?php echo e($admin->username); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                        <?php $__errorArgs = ['nama_admin'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <div class="error-message"><?php echo e($message); ?></div>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <input type="hidden" name="status_event" value="belum mulai">


                    <div class="mb-3">
                        <label for="nama_event" class="form-label">Nama Event</label>
                        <input type="text" class="form-control" id="nama_event" name="nama_event" required>
                        <?php $__errorArgs = ['nama_event'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <div class="error-message"><?php echo e($message); ?></div>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>


                    <div class="mb-3">
                        <label for="gambar_logo" class="form-label">Logo Event</label>
                        <input type="file" class="form-control" id="gambar_logo" name="gambar_logo">
                        <?php $__errorArgs = ['gambar_logo'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <div class="error-message"><?php echo e($message); ?></div>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <div class="mb-3">
                        <label for="deskripsi_event" class="form-label">Deskripsi Event</label>
                        <textarea class="form-control" id="deskripsi_event" name="deskripsi_event" rows="3"></textarea>
                        <?php $__errorArgs = ['deskripsi_event'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <div class="error-message"><?php echo e($message); ?></div>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <div class="mb-3">
                        <label for="tanggal_mulai_event" class="form-label">Tanggal Mulai Event</label>
                        <input type="date" class="form-control" id="tanggal_mulai_event" name="tanggal_mulai_event">
                        <?php $__errorArgs = ['tanggal_mulai_event'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <div class="error-message"><?php echo e($message); ?></div>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <div class="mb-3">
                        <label for="tanggal_selesai_event" class="form-label">Tanggal Selesai Event</label>
                        <input type="date" class="form-control" id="tanggal_selesai_event" name="tanggal_selesai_event">
                        <?php $__errorArgs = ['tanggal_selesai_event'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <div class="error-message"><?php echo e($message); ?></div>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <div class="mb-3">
                        <label for="buku_panduan" class="form-label">Buku Panduan</label>
                        <input type="file" class="form-control" id="buku_panduan" name="buku_panduan" accept=".pdf">
                        <?php $__errorArgs = ['buku_panduan'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <div class="error-message"><?php echo e($message); ?></div>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <div class="mb-3">
                        <label for="file_opsional_1" class="form-label">File Opsional 1</label>
                        <input type="file" class="form-control" id="file_opsional_1" name="file_opsional_1"
                            accept=".pdf">
                        <?php $__errorArgs = ['file_opsional_1'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <div class="error-message"><?php echo e($message); ?></div>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <div class="mb-3">
                        <label for="file_opsional_2" class="form-label">File Opsional 2</label>
                        <input type="file" class="form-control" id="file_opsional_2" name="file_opsional_2"
                            accept=".pdf">
                        <?php $__errorArgs = ['file_opsional_2'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <div class="error-message"><?php echo e($message); ?></div>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <button type="submit" class="btn btn-primary">Submit</button>
                </form>


            </div>

            <!-- Bagian Tabel -->
            <div class="col-md-6">
                <h2>Index Table</h2>
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Event</th>
                            <th>Admin</th>
                            <th>Tanggal Mulai</th>
                            <th>Tanggal Selesai</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__currentLoopData = $events; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $event): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <td><?php echo e($index + 1); ?></td>
                            <td><?php echo e($event->nama_event); ?></td>
                            <td><?php echo e($event->nama_admin); ?></td>
                            <td><?php echo e($event->tanggal_mulai_event ?? '-'); ?></td>
                            <td><?php echo e($event->tanggal_selesai_event ?? '-'); ?></td>
                            <td><?php echo e($event->status_event ?? 'Tidak Ada Status'); ?></td>
                            <td>
                                <!-- <button class="btn btn-success btn-sm">Edit</button>
                                <button class="btn btn-danger btn-sm">Delete</button> -->

                                <button class="btn btn-success btn-sm" data-bs-toggle="modal"
                                    data-bs-target="#editModal<?php echo e($event->id); ?>">Edit</button>

                                <form action="<?php echo e(route('event-lomba.destroy', $event->id)); ?>" method="POST"
                                    style="display:inline-block;">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('DELETE'); ?>
                                    <button type="submit" class="btn btn-danger btn-sm"
                                        onclick="return confirm('Apakah Anda yakin ingin menghapus event ini?')">Delete</button>
                                </form>
                                <!-- <form action="<?php echo e(route('event.updateStatus', $event->id)); ?>" method="POST">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('PUT'); ?>
                                    <button type="submit" class="btn btn-primary">Update Status Event</button>
                                </form> -->
                            </td>
                        </tr>

                        <!-- Modal -->
                        <div class="modal fade" id="editModal<?php echo e($event->id); ?>" tabindex="-1"
                            aria-labelledby="editModalLabel<?php echo e($event->id); ?>" aria-hidden="true">
                            <div class="modal-dialog">
                                <form action="<?php echo e(route('event-lomba.update', $event->id)); ?>" method="POST">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('PUT'); ?>
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="editModalLabel<?php echo e($event->id); ?>">Edit Event</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                aria-label="Tutup"></button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="mb-3">
                                                <label>Nama Event</label>
                                                <input type="text" name="nama_event" class="form-control"
                                                    value="<?php echo e(old('nama_event', $event->nama_event)); ?>" required>
                                            </div>

                                            <input type="hidden" name="status_event" value="belum mulai">

                                            <div class="mb-3">
                                                <label>Logo Event</label>
                                                <input type="file" name="gambar_logo" class="form-control">
                                            </div>
                                            <div class="mb-3">
                                                <label>Deskripsi</label>
                                                <textarea name="deskripsi_event" class="form-control"
                                                    rows="4"><?php echo e(old('deskripsi_event', $event->deskripsi_event)); ?></textarea>
                                            </div>
                                            <div class="mb-3">
                                                <label>Tanggal Mulai Event</label>
                                                <input type="date" name="tanggal_mulai_event" class="form-control"
                                                    value="<?php echo e(old('tanggal_mulai_event', $event->tanggal_mulai_event)); ?>"
                                                    required>
                                            </div>
                                            <div class="mb-3">
                                                <label>Tanggal Selesai Event</label>
                                                <input type="date" name="tanggal_selesai_event" class="form-control"
                                                    value="<?php echo e(old('tanggal_selesai_event', $event->tanggal_selesai_event)); ?>"
                                                    required>
                                            </div>
                                            <div class="mb-3">
                                                <label>Buku Panduan (.pdf)</label>
                                                <a href="<?php echo e(asset('storage/'.$event->buku_panduan)); ?>"
                                                    target="_blank"><?php echo e($event->buku_panduan); ?></a>
                                                <input type="file" name="buku_panduan" class="form-control">
                                                <?php $__errorArgs = ['buku_panduan'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                                <p class="error-message"><?php echo e($message); ?></p>
                                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                            </div>
                                            <div class="mb-3">
                                                <label>File Lainnya (Opsional)</label>
                                                <input type="file" name="file_opsional_1" class="form-control">
                                                <?php $__errorArgs = ['file_opsional_1'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                                <p class="error-message"><?php echo e($message); ?></p>
                                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="submit" class="btn btn-primary">Simpan</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>


<!-- Bootstrap CSS (kalau belum ada) -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Bootstrap JS + Popper -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
$(document).ready(function() {
    $('.select2').select2({
        placeholder: "Pilih Admin",
        allowClear: true
    });
});
</script>


</html><?php /**PATH D:\Dokumen\Smest 8\Tugas Akhir\Penilaian_Lomba\resources\views/admin/event-create.blade.php ENDPATH**/ ?>