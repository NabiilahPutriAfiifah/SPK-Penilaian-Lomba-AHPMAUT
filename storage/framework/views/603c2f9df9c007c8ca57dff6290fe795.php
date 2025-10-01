<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://pro.fontawesome.com/releases/v5.10.0/css/all.css"
        integrity="sha384-AYmEC3Yw5cVb3ZcuHtOA93w35dYTsvhLPVnYs9eStHfGJvOvKxVfELGroGkvsg+p" crossorigin="anonymous" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <meta http-equiv="Content-Security-Policy" content="upgrade-insecure-requests">
    <link rel="stylesheet" href="<?php echo e(asset('css/login.css')); ?>">
    <style>
    .alert {
        position: fixed;
        top: 20px;
        right: 20px;
        background: #caf5bf;
        /* Soft green */
        color: #064e3b;
        padding: 15px 20px;
        border-radius: 8px;
        font-size: 16px;
        font-weight: bold;
        box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);
        z-index: 9999;
        animation: fadeIn 0.5s ease-in-out;
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(-10px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes fadeOut {
        from {
            opacity: 1;
            transform: translateY(0);
        }

        to {
            opacity: 0;
            transform: translateY(-10px);
        }
    }
    </style>
    <title>Si Laba</title>
</head>

<body>
    <div class="d-flex flex-column justify-content-center w-100 h-100"></div>
    <?php if(session('success')): ?>
    <div id="success-alert" class="alert">
        <p>Silahkan login</p>
    </div>
    <?php endif; ?>
    <div class="container">
        <div class="signin-signup">
            <!-- Login -->
            <form action="<?php echo e(route('login')); ?>" method="POST" class="sign-in-form">
                <?php echo csrf_field(); ?>
                <div style="width: 100%; display: flex; align-items: center; padding: 10px;">
                    <div class="back-button">
                        <a href="/" class="btn-back">
                            <i class="fa-solid fa-arrow-left"></i>
                        </a>
                    </div>
                </div>
                <h2 class="title">Login</h2>
                <div class="input-field">
                    <i class="fas fa-user"></i>
                    <input type="text" name="username" placeholder="Username" required>
                </div>
                <div class="input-field">
                    <i class="fas fa-lock"></i>
                    <input type="password" name="password" placeholder="Password" required>
                </div>
                <button type="submit" class="btn">Login</button>
            </form>
            <!-- Register -->
            <form action="<?php echo e(route('register')); ?>" method="POST" class="sign-up-form" id="registerForm">
                <?php echo csrf_field(); ?>
                <h2 class="title">Register</h2>

                <!-- Username -->
                <div class="input-field" id="usernameField">
                    <i class="fas fa-user"></i>
                    <input type="text" name="username" placeholder="Username" required id="username"
                        value="<?php echo e(old('username')); ?>">
                    <div class="error-message" id="usernameError"></div>
                </div>

                <!-- Email -->
                <div class="input-field" id="emailField">
                    <i class="fas fa-envelope"></i>
                    <input type="email" name="email" placeholder="Email" required id="email" value="<?php echo e(old('email')); ?>">
                    <div class="error-message" id="emailError"></div>
                </div>

                <!-- Password -->
                <div class="input-field" id="passwordField">
                    <i class="fas fa-lock"></i>
                    <input type="password" name="password" placeholder="Password" required id="password" minlength="6">
                    <div class="error-message" id="passwordError"></div>
                </div>

                <button type="submit" class="btn" id="submitBtn">Register</button>
            </form>



        </div>
        <div class="panels-container">
            <div class="panel left-panel">
                <div class="content">
                    <h3>Sudah melakukan registrasi?</h3>
                    <p>Ayo login sekarang!</p>
                    <button class="btn" id="sign-in-btn">Login</button>
                </div>
                <img src="<?php echo e(asset('images/register.png')); ?>" alt="" class="image">
            </div>
            <div class="panel right-panel">
                <div class="content">
                    <h3>Selamat datang di Perlombaan Mahasiswa!</h3>
                    <p>Mau mencoba lomba? Segera daftarkan diri kamu!</p>
                    <button class="btn" id="sign-up-btn">Register</button>
                </div>
                <img src="<?php echo e(asset('images/login.png')); ?>" alt="" class="image">
            </div>
        </div>
    </div>
    <script>
    document.getElementById('submitBtn').addEventListener('click', function(e) {
        e.preventDefault(); // Mencegah submit bawaan

        let formRegister = document.getElementById('registerForm');

        // Default: Tidak ada error
        let hasErrorUsername = false;
        let hasErrorEmail = false;
        let hasErrorPassword = false;

        // Validasi Username
        let username = document.getElementById('username');
        let usernameField = document.getElementById('usernameField');
        let usernameError = document.getElementById('usernameError');

        let usernameCheck = fetch(`/check-username/${username.value}`)
            .then(response => response.json())
            .then(data => {
                if (data.exists) {
                    usernameField.classList.add('error');
                    usernameError.textContent = 'Username sudah terpakai';
                    hasErrorUsername = true;
                } else {
                    usernameField.classList.remove('error');
                    usernameError.textContent = '';
                }
            });

        // Validasi Email
        let email = document.getElementById('email');
        let emailField = document.getElementById('emailField');
        let emailError = document.getElementById('emailError');

        let emailCheck = fetch(`/check-email/${email.value}`)
            .then(response => response.json())
            .then(data => {
                if (data.exists) {
                    emailField.classList.add('error');
                    emailError.textContent = 'Email sudah terpakai';
                    hasErrorEmail = true;
                } else {
                    emailField.classList.remove('error');
                    emailError.textContent = '';
                }
            });

        // Validasi Password
        let password = document.getElementById('password');
        let passwordField = document.getElementById('passwordField');
        let passwordError = document.getElementById('passwordError');

        if (password.value.length < 6) {
            passwordField.classList.add('error');
            passwordError.textContent = 'Password minimal 6 karakter';
            hasErrorPassword = true;
        } else {
            passwordField.classList.remove('error');
            passwordError.textContent = '';
        }

        // Menunggu semua validasi selesai sebelum submit form
        Promise.all([usernameCheck, emailCheck]).then(() => {
            if (!hasErrorUsername && !hasErrorEmail && !hasErrorPassword) {
                // alert('test');
                formRegister.submit(); // Kirim form jika tidak ada error
            }
        });
    });
    </script>
    <script>
    setTimeout(() => {
        let alertBox = document.getElementById('success-alert');
        if (alertBox) {
            alertBox.style.animation = "fadeOut 0.5s ease-in-out";
            setTimeout(() => {
                alertBox.remove();
            }, 500);
        }
    }, 5000); // 5 detik
    </script>
    <script src="<?php echo e(asset('js/login.js')); ?>"></script>
    <script src="https://kit.fontawesome.com/your-fontawesome-kit.js" crossorigin="anonymous"></script>
</body>

</html><?php /**PATH D:\Dokumen\Smest 8\Tugas Akhir\Penilaian_Lomba\resources\views//landing_page/login.blade.php ENDPATH**/ ?>