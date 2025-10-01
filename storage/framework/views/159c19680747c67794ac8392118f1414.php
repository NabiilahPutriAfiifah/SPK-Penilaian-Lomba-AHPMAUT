<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Main Menu QMS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
    <style>
    body {
        /* background-image: url('/images/bg-main-menu2.png'); */
        background: linear-gradient(113.49deg, #463898 -30.3%, #181E41 58.12%);
        background-size: cover;
        background-position: center;
    }

    .shadow-container {
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
    }

    .card:hover {
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.4);
    }
    </style>
</head>

<body>
    <div class="container px-5 py-4">
        <div class="row mb-4 justify-content-between align-items-center">
            <div class="col-auto d-flex align-items-center text-white">
                <img src="<?php echo e(asset('images/Logo.png')); ?>" width="70" alt="QMS Logo">
                <p class="fs-6 fw-bold m-0 ms-2">Si Laba</p>
            </div>

            <div class="col-auto">
                <div class="card border-1 w-100 rounded-4 text-center shadow-container">
                    <form action="<?php echo e(route('logout')); ?>" method="POST">
                        <?php echo csrf_field(); ?>
                        <button type="submit" class="btn btn-link text-danger text-decoration-none w-100">
                            <div class="card-body d-flex align-items-center justify-content-center">
                                <h6 class="card-title text-secondary m-0 text-danger">Log out</h6>
                                <i class="fa-solid fa-right-from-bracket ms-2 text-danger"></i>
                            </div>
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <div class="rounded-3 p-3 mx-auto text-dark position-relative shadow-container text-center"
            style="background: rgba(255, 255, 255, 0.5); backdrop-filter: blur(10px); border-radius: 12px; max-width: 500px; width: fit-content; box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);">
            <!-- <h2 class="fw-light mb-1">👋🏻 Hi User</h2> -->
            <h2 class="fw-light mb-1">👋🏻 Hi, <?php echo e(Auth::user()->username ?? 'User'); ?></h2>
            <p class="fs-6 m-0">Selamat datang di Si Laba! Pilih kompetisi yang <br> sesuai dengan minat dan
                keahlianmu, <br> dan bersiaplah untuk meraih kemenangan!</p>
        </div>

        <p class="fw-semibold text-secondary text-center mt-4">
            <span><i class="fa-solid fa-grip"></i></span> Event Lomba yang Tersedia
        </p>

        <div class="row row-cols-1 row-cols-sm-2 row-cols-md-4 row-cols-lg-5 mt-3 justify-content-center">
            <!-- <div class="col">
                <div class="card border-1 w-100 rounded-4 h-100 text-center">
                    <a class="text-decoration-none" href="<?php echo e(route('Dashboard')); ?>">
                        <div class="card-body">
                            <img src="<?php echo e(asset('images/itechno.png')); ?>" height="100" alt="Procedure Image">
                            <h6 class="card-title text-secondary mt-3">Itechno Cup 2024</h6>
                        </div>
                    </a>
                </div>
            </div>
            <div class="col">
                <div class="card border-1 w-100 rounded-4 h-100 text-center">
                    <a class="text-decoration-none" href="#">
                        <div class="card-body">
                            <img src="<?php echo e(asset('images/Lomba2.png')); ?>" height="100" alt="Approval Image">
                            <h6 class="card-title text-secondary mt-3">Lomba Inovasi Teknologi Digital</h6>
                        </div>
                    </a>
                </div>
            </div>
            <div class="col">
                <div class="card border-1 w-100 rounded-4 h-100 text-center">
                    <a class="text-decoration-none">
                        <div class="card-body">
                            <img src="<?php echo e(asset('images/Lomba3.png')); ?>" height="100" alt="Product Knowledge Image">
                            <h6 class="card-title text-secondary mt-3">Kompetisi desain UI/UX Kreatif</h6>
                        </div>
                    </a>
                </div>
            </div> -->
            <?php if(Auth::user()->role === 'Super Admin'): ?>
            <div class="col mt-4">
                <div class="card border-1 w-100 rounded-4 h-120 text-center">
                    <a class="text-decoration-none" href="<?php echo e(route('event-create.IndexEvent')); ?>">
                        <div class="card-body">
                            <img src="<?php echo e(asset('images/icon-plus.png')); ?>" height="100" alt="Product Knowledge Image">
                            <h6 class="card-title text-secondary mt-3">Tambah Event</h6>
                        </div>
                    </a>
                </div>
            </div>
            <div class="col mt-4">
                <div class="card border-1 w-100 rounded-4 h-120 text-center">
                    <a class="text-decoration-none" href="<?php echo e(route('role-user.index')); ?>">
                        <div class="card-body">
                            <img src="<?php echo e(asset('images/user.png')); ?>" height="100" alt="Product Knowledge Image">
                            <h6 class="card-title text-secondary mt-3">Tambah Role</h6>
                        </div>
                    </a>
                </div>
            </div>
            <?php endif; ?>


            <?php $__currentLoopData = $events; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $event): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="col mt-4">
                <div class="card border-1 w-100 rounded-4 h-120 text-center">
                    <?php
                    $user = Auth::user(); // Ambil user yang login
                    $userRole = $user->role;
                    $route = '#'; // Default route

                    if ($userRole === 'Super Admin') {
                    $route = route('dashboard.show', ['id' => $event->id]);
                    } elseif ($userRole === 'Admin') {
                    // Cek apakah username admin sesuai dengan nama_admin di event
                    if ($event->nama_admin === $user->username) {
                    $route = route('dashboard.show', ['id' => $event->id]);
                    } else {
                    $route = route('index-juri.IndexJuri', ['id' => $event->id]); // Alihkan seperti juri
                    }
                    } elseif ($userRole === 'Peserta') {
                    $route = route('daftar-lomba/DaftarLomba', ['id' => $event->id]);
                    } elseif ($userRole === 'Juri') {
                    $route = route('index-juri.IndexJuri', ['id' => $event->id]);
                    }
                    ?>

                    <a class="text-decoration-none" href="<?php echo e($route); ?>">
                        <div class="card-body">
                            <?php if($event->gambar_logo): ?>
                            <img src="<?php echo e(asset('storage/'.$event->gambar_logo)); ?>" height="100" alt="Event Image">
                            <?php else: ?>
                            <img src="<?php echo e(asset('images/Lomba2.png')); ?>" height="100" alt="Default Image">
                            <?php endif; ?>
                            <h6 class="card-title text-secondary mt-3"><?php echo e($event->nama_event); ?></h6>
                        </div>
                    </a>
                </div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>


        </div>
    </div>

    <!-- <div class="position-fixed fixed-bottom w-100 p-2 text-center d-flex justify-content-center align-items-center"
        style="height: 2.8rem; position: relative;"
        onmouseover="document.getElementById('hoverText').style.display = 'block'"
        onmouseout="document.getElementById('hoverText').style.display = 'none'">
        <p class="text-secondary text-center mt-1 fw-semibold p-1"
            style="background: rgba(255, 255, 255, 0.5); backdrop-filter: blur(10px); border-radius: 12px; max-width: 500px; width: fit-content;">
            ©Copyright 2024 - QA X PNJ X PENS
        </p>
        <span id="hoverText"
            style="display: none; position: absolute; top: -2rem; background: #333; color: #fff; padding: 0.5rem; border-radius: 5px; font-size: 0.9rem;">
            V.1.0 Nabiilah Putri Afiifah ; V.2.0 Rizal Maulana
        </span>
    </div> -->

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html><?php /**PATH D:\Dokumen\Smest 8\Tugas Akhir\Penilaian_Lomba\resources\views/admin/main-menu.blade.php ENDPATH**/ ?>