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

    <meta http-equiv="Content-Security-Policy" content="upgrade-insecure-requests">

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
                <h2>Form Input Role User</h2>
                <form action="<?php echo e(route('register-role.store')); ?>" method="post">
                    <?php echo csrf_field(); ?>
                    <div class="mb-3">
                        <label for="username" class="form-label">Username</label>
                        <input type="text" class="form-control" name="username" value="<?php echo e(old('username')); ?>">
                        <?php $__errorArgs = ['username'];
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
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" name="email" value="<?php echo e(old('email')); ?>">
                        <?php $__errorArgs = ['email'];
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
                        <label for="nama" class="form-label">Nama</label>
                        <input type="text" class="form-control" name="nama" value="<?php echo e(old('nama')); ?>">
                        <?php $__errorArgs = ['nama'];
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
                        <label for="password" class="form-label">Password</label>
                        <input type="password" class="form-control" name="password">
                        <?php $__errorArgs = ['password'];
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
                        <label for="role" class="form-label">Role (Opsional)</label>
                        <select class="form-control" name="role">
                            <option value="">Tidak Ada Role</option>
                            <option value="Super Admin" <?php echo e(old('role') == 'Super Admin' ? 'selected' : ''); ?>>Super Admin
                            </option>
                            <option value="Admin" <?php echo e(old('role') == 'Admin' ? 'selected' : ''); ?>>Admin</option>
                            <option value="Juri" <?php echo e(old('role') == 'Juri' ? 'selected' : ''); ?>>Juri</option>
                            <option value="Peserta" <?php echo e(old('role') == 'Peserta' ? 'selected' : ''); ?>>Peserta</option>
                        </select>
                        <?php $__errorArgs = ['role'];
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
                        <label for="event" class="form-label">Event yang di jurikan:</label>
                        <select class="form-control select2" id="event" name="event">
                            <option value="">Pilih Lomba</option>
                            <?php $__currentLoopData = $events; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $event): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($event->id); ?>" <?php echo e(old('event') == $event->id ? 'selected' : ''); ?>>
                                <?php echo e($event->nama_event); ?>

                            </option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                        <?php $__errorArgs = ['event'];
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

            <div class="col-md-6">
                <h2>Index Table</h2>
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Username</th>
                            <th>Email</th>
                            <th>Nama</th>
                            <th>Role</th>
                            <th>Event Juri</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <td><?php echo e($index + 1); ?></td>
                            <td><?php echo e($user->username); ?></td>
                            <td><?php echo e($user->email); ?></td>
                            <td><?php echo e($user->nama); ?></td>
                            <td><?php echo e($user->role ?? 'Tidak Ada Role'); ?></td>
                            <td><?php echo e($user->event ?? '-'); ?></td>
                            <td>
                                <!-- <button class="btn btn-success btn-sm">Edit</button> -->
                                <button class="btn btn-success btn-sm" data-bs-toggle="modal"
                                    data-bs-target="#editModal<?php echo e($user->id); ?>">Edit</button>

                                <!-- <button class="btn btn-danger btn-sm">Delete</button> -->
                                <form action="<?php echo e(route('role-user.destroy', $user->id)); ?>" method="POST"
                                    style="display:inline-block;">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('DELETE'); ?>
                                    <button type="submit" class="btn btn-danger btn-sm"
                                        onclick="return confirm('Apakah Anda yakin ingin menghapus user ini?')">Delete</button>
                                </form>
                            </td>
                        </tr>


                        <!-- Modal -->
                        <div class="modal fade" id="editModal<?php echo e($user->id); ?>" tabindex="-1"
                            aria-labelledby="editModalLabel<?php echo e($user->id); ?>" aria-hidden="true">
                            <div class="modal-dialog">
                                <form action="<?php echo e(route('role-user.update', $user->id)); ?>" method="POST">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('PUT'); ?>
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="editModalLabel<?php echo e($user->id); ?>">Edit User</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                aria-label="Tutup"></button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="mb-3">
                                                <label>Username</label>
                                                <input type="text" name="username" class="form-control"
                                                    value="<?php echo e($user->username); ?>" required>
                                            </div>
                                            <div class="mb-3">
                                                <label>Email</label>
                                                <input type="email" name="email" class="form-control"
                                                    value="<?php echo e($user->email); ?>" required>
                                            </div>
                                            <div class="mb-3">
                                                <label>Nama</label>
                                                <input type="text" name="nama" class="form-control"
                                                    value="<?php echo e($user->nama); ?>">
                                            </div>
                                            <div class="mb-3">
                                                <label>Role</label>
                                                <select name="role" class="form-control">
                                                    <option value="">Tidak Ada Role</option>
                                                    <option value="Super Admin"
                                                        <?php echo e($user->role == 'Super Admin' ? 'selected' : ''); ?>>
                                                        Super Admin</option>
                                                    <option value="Admin"
                                                        <?php echo e($user->role == 'Admin' ? 'selected' : ''); ?>>Admin
                                                    </option>
                                                    <option value="Juri" <?php echo e($user->role == 'Juri' ? 'selected' : ''); ?>>
                                                        Juri</option>
                                                </select>
                                            </div>
                                            <div class="mb-3">
                                                <label>Event</label>
                                                <select name="event" class="form-control">
                                                    <option value="">-</option>
                                                    <?php $__currentLoopData = $events; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $event): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                    <option value="<?php echo e($event->id); ?>"
                                                        <?php echo e($user->event == $event->id ? 'selected' : ''); ?>>
                                                        <?php echo e($event->nama_event); ?>

                                                    </option>
                                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                </select>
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
        placeholder: "Pilih Role",
        allowClear: true
    });
});
</script>


</html><?php /**PATH D:\Dokumen\Smest 8\Tugas Akhir\Penilaian_Lomba\resources\views/admin/role-user.blade.php ENDPATH**/ ?>