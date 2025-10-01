<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- swiperjs cdn link -->
    <link rel="stylesheet" href="https://unpkg.com/swiper@7/swiper-bundle.min.css" />

    <!-- font awesome cdn link -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta2/css/all.min.css" />

    <!-- google font link -->
    <link
        href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,500;0,700;1,400&family=Poppins:wght@400;500;700&display=swap"
        rel="stylesheet" />

    <link href='https://unpkg.com/boxicons@2.0.7/css/boxicons.min.css' rel='stylesheet'>

    <meta http-equiv="Content-Security-Policy" content="upgrade-insecure-requests">
    <!-- custom css link -->
    <link rel="stylesheet" href="<?php echo e(asset('css/landing.css')); ?>">
    <title>Si Laba</title>
</head>

<body>
    <!-- header section starts -->
    <header class="header bg-white10">
        <div class="container">
            <!-- <img src="<?php echo e(asset('images/Logo.png')); ?>" alt="" class="logocompetition"> -->
            <h1>Si Laba</h1>
            <!-- <div class="menu">
                <form action="" class="search-form">
                    <label for="search-box" class="fas fa-search"></label>
                    <input type="search" id="search-box" placeholder="Cari lomba yang diinginkan">
                </form>
                <a href="#Definition" class="menuresponsive">Home</a>
                <a href="#Lomba" style="font-size: 18px;">Lomba</a>
                <a href="#faq" style="font-size: 18px;">FAQ</a>
                <a href="#partnership" style="font-size: 18px;">Partnership</a>
                <a href="dashboard.html" style="font-size: 18px;">Dashboard</a>
                <a class="btn bg-purple wallet" href="/landing_page/login">Login</a>
            </div> -->
            <div class="menu">
                <form action="" class="search-form">
                    <label for="search-box" class="fas fa-search"></label>
                    <input type="search" id="search-box" placeholder="Cari lomba yang diinginkan">
                </form>
                <a href="#Definition" class="menuresponsive">Home</a>
                <a href="#Lomba" style="font-size: 18px;">Lomba</a>
                <a href="#faq" style="font-size: 18px;">FAQ</a>
                <a href="#partnership" style="font-size: 18px;">Partnership</a>

                <?php if(auth()->guard()->check()): ?>
                <!-- Jika sudah login, tampilkan dashboard -->
                <a href="<?php echo e(route(name: 'MainMenu')); ?>" style="font-size: 18px;">Dashboard</a>
                <a class="btn bg-purple wallet" href="<?php echo e(route('logout')); ?>"
                    onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                    Logout
                </a>
                <form id="logout-form" action="<?php echo e(route('logout')); ?>" method="POST" style="display: none;">
                    <?php echo csrf_field(); ?>
                </form>
                <?php else: ?>
                <!-- Jika belum login, tampilkan tombol login -->
                <a class="btn bg-purple wallet" href="/landing_page/login">Login</a>
                <?php endif; ?>
            </div>


            <div class="fas fa-wallet" id="wallet"></div>
            <div class="fas fa-bars" id="bar"></div>
        </div>
        <!-- scroll effect -->
        <script src="https://unpkg.com/scrollreveal"></script>
    </header>
    <!-- header section ends -->


    <!-- home section starts -->
    <section id="home" class="spacetop3 spacebottom10">
        <div class="container">
            <div class="row jc-between ai-center col-reverse-s">
                <div class="col6 col12-s spacebottom3-s" style="margin-top: 400px;">
                    <div class=" colorfulblocks">
                        <img src="images/competition.png" alt="" class="img-responsive float"
                            style="width: 500px; margin-top: 150px; margin-left: 200px;">
                    </div>
                    <div class="manflying">
                        <img src="img\104-removebg-preview.png" alt="" class="img-responsive float"
                            style="width: 800px;">
                    </div>
                </div>
                <div class="col6 col12-s ta-center-s">
                    <!-- <img src="img/Metaverse (Facebook Post).png" alt="" class="logocompetition2 ta-center"> -->
                    <h1 class="bold size4 ta-center">Hi, <?php echo e(Auth::user()->username ?? 'User'); ?></h1><br>
                    <p class="size2 spacebottom3 halfwhite ta-center">
                        "Jelajahi tantangan seru dan tunjukkan kemampuan terbaikmu di Si Laba! </br>
                        Raih prestasi, kembangkan bakat, dan jadilah yang terbaik."
                    </p>
                    <a href="#Definition" class="btn bg-purple size2 white purplebutton">Jelajahi Lomba!</a>
                </div>
            </div>
        </div>
    </section>
    <!-- home section ends -->

    <!-- about section starts -->
    <section id="Definition" class="spacer10">
        <div class="container">
            <h1 class="bold size4 ta-center">Si Laba</h1><br>
            <p class="spacebottom3 halfwhite size2 ta-center">
                <strong>Si Laba</strong> adalah ajang bergengsi bagi pelajar untuk menunjukkan bakat,
                keterampilan, dan kreativitas mereka dalam berbagai bidang. Lebih dari sekadar lomba, ini adalah
                kesempatan untuk belajar, berjejaring, dan meraih pencapaian luar biasa! Kami percaya bahwa setiap
                mahasiswa memiliki potensi luar biasa yang layak untuk ditampilkan dan dihargai.
            </p>
            <div class="row ai-center jc-between flexcol-s">
                <div class="col6 col12-s ta-center-s">
                    <h3 class="size3 bold">Tunjukkan Bakat, Rebut Kemenangan!</h3>
                    <p class="size2 spacetop1 spacebottom3 halfwhite">
                        Jelajahi berbagai kompetisi dan temukan yang paling sesuai dengan bakat serta minatmu! Pilih
                        lomba yang mendukung perjalananmu, memperkaya pengalaman, dan membuka peluang baru. Jangan
                        lewatkan kesempatan untuk berkembang, unjuk kemampuan, dan melangkah lebih dekat menuju
                        impianmu. Daftar sekarang dan buktikan potensimu!" <br>
                    </p>
                    <a href="#Lomba" class="btn bg-purple size2 white">Daftar Sekarang</a>
                </div>
                <div class="col5 col10-s spacebottom2-s">
                    <img src="<?php echo e(asset('images/meta1.png')); ?>" class="img-responsive float">
                </div>
            </div>
        </div>
    </section>
    <!-- about section ends -->


    <section id="Lomba" class="spacetop10">
        <div class="container">
            <h1 class="bold size4 ta-center">Event Lomba</h1>
            <p class="spacebottom3 halfwhite size2 ta-center">
                Lomba-lomba seru menantimu! Pilih kompetisi yang sesuai dengan minat dan kemampuanmu, lalu daftarkan
                dirimu untuk mulai bersaing dan berprestasi. Jangan lewatkan kesempatan ini. lihat daftar lomba yang
                tersedia di bawah!</p><br>

            <?php $__currentLoopData = $events; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $event): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php if($event->status_event != 'sudah selesai'): ?>
            <!-- Cek status_event -->
            <div class="row ai-center jc-between flexcol-s spacetop4 spacebottom4 spacebottom10">
                <?php if($index % 2 == 0): ?>
                
                <div class="col5 col10-s spacebottom2-s"
                    style="display: flex; justify-content: center; align-items: center;">
                    <img src="<?php echo e(asset('storage/' . $event->gambar_logo)); ?>" class="img-responsive imghover"
                        alt="<?php echo e($event->nama_event); ?>"
                        style="border-radius:10%; max-height: 400px; max-width:400px; width: auto;">
                </div>
                <div class="col6 col12-s ta-center-s">
                    <h3 class="size3 bold"><?php echo e($event->nama_event); ?></h3>
                    <p class="size2 spacetop1 spacebottom3 halfwhite"><?php echo e($event->deskripsi_event); ?></p>
                    <a href="#collections" class="btn bg-purple size2 white">Daftar Sekarang</a>
                </div>
                <?php else: ?>
                
                <div class="col6 col12-s ta-center-s">
                    <h3 class="size3 bold"><?php echo e($event->nama_event); ?></h3>
                    <p class="size2 spacetop1 spacebottom3 halfwhite"><?php echo e($event->deskripsi_event); ?></p>
                    <a href="#collections" class="btn bg-purple size2 white">Daftar Sekarang</a>
                </div>
                <div class="col5 col10-s spacebottom2-s"
                    style="display: flex; justify-content: center; align-items: center;">
                    <img src="<?php echo e(asset('storage/' . $event->gambar_logo)); ?>" class="img-responsive imghover"
                        alt="<?php echo e($event->nama_event); ?>"
                        style="border-radius:10%; max-height: 400px; max-width:400px; width: auto;">
                </div>
                <?php endif; ?>
            </div>
            <?php endif; ?>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>



            <!-- <div class="row ai-center jc-between flexcol-s">
                <div class="col5 col10-s spacebottom2-s"
                    style="display: flex; justify-content: center; align-items: center;">
                    <img src="<?php echo e(asset('images/itechno.png')); ?>" class="img-responsive imghover" alt=""
                        style="border-radius:10%; max-height: 400px; width: auto;">
                </div>
                <div class="col6 col12-s ta-center-s">
                    <h3 class="size3 bold">Itechno Cup 2024</h3>
                    <p id="text" class="size2 spacetop1 spacebottom3 halfwhite">
                        Seiring pesatnya perkembangan teknologi, generasi Z yang antusias dituntut meningkatkan
                        kapasitas diri melalui pelatihan, kursus, sertifikasi, serta mengembangkan ide, kreasi, dan
                        inovasi. Untuk mendukung hal tersebut, Himpunan Mahasiswa Teknik Informatika dan Komputer
                        Politeknik Negeri Jakarta (HIMATIK PNJ) mengadakan Informatics Technologies and Computer Cup
                        (ITechno Cup) 2024 bertema "One Step Forward for Technology Innovation and Collaboration" berupa
                        kompetisi teknologi dan informatika serta seminar bagi mahasiswa/i dan siswa/i SMA/K
                        se-Indonesia.
                    </p>
                    <a href="#collections" class="btn bg-purple size2 white">Daftar Sekarang</a>
                </div>
            </div> -->
        </div>
    </section>

    <!-- <section id="about" class="spacer10">
        <div class="container">
            <div class="row ai-center jc-between flexcol-s">
                <div class="col6 col12-s ta-center-s">
                    <h3 class="size3 bold">Lomba Inovasi Teknologi Digital</h3>
                    <p id="text" class="size2 spacetop1 spacebottom3 halfwhite">
                        Lomba ini bertujuan untuk mendorong kreativitas dan inovasi dalam dunia teknologi digital.
                        Peserta diharapkan dapat menciptakan solusi teknologi baru yang dapat mengatasi tantangan yang
                        ada dalam kehidupan sehari-hari. Dengan menggabungkan keahlian dalam pemrograman, desain, dan
                        pengembangan aplikasi, lomba ini memberikan kesempatan bagi generasi muda untuk menunjukkan
                        potensi mereka di bidang digital.
                    </p>
                    <a href="#collections" class="btn bg-purple size2 white">Daftar Sekarang</a>
                </div>
                <div class="col5 col10-s spacebottom2-s"
                    style="display: flex; justify-content: center; align-items: center;">
                    <img src="<?php echo e(asset('images/Lomba2.png')); ?>" class="img-responsive imghover" alt=""
                        style="border-radius:10%; max-height: 400px; width: auto;">
                </div>
            </div>
        </div>
    </section>

    <section id="about" class="spacer10">
        <div class="container">
            <div class="row ai-center jc-between flexcol-s">
                <div class="col5 col10-s spacebottom2-s"
                    style="display: flex; justify-content: center; align-items: center;">
                    <img src="<?php echo e(asset('images/Lomba3.png')); ?>" class="img-responsive imghover" alt=""
                        style="border-radius:10%; max-height: 400px; width: auto;">
                </div>
                <div class="col6 col12-s ta-center-s">
                    <h3 class="size3 bold">Kompetisi Desain UI/UX Kreatif</h3>
                    <p id="text" class="size2 spacetop1 spacebottom3 halfwhite">
                        Kompetisi ini mengajak para desainer untuk merancang antarmuka pengguna yang tidak hanya estetis
                        tetapi juga fungsional. Dalam lomba ini, peserta diharapkan dapat menciptakan desain yang mampu
                        memberikan pengalaman pengguna terbaik. Penilaian akan dilakukan berdasarkan kreativitas,
                        usability, dan dampak desain terhadap interaksi pengguna, yang merupakan aspek penting dalam
                        pengembangan aplikasi dan website masa kini.</p>
                    <a href="#collections" class="btn bg-purple size2 white">Daftar Sekarang</a>
                </div>
            </div>
        </div>
    </section>

    <section id="about" class="spacer10">
        <div class="container">
            <div class="row ai-center jc-between flexcol-s">
                <div class="col6 col12-s ta-center-s">
                    <h3 class="size3 bold">Lomba Karya Tulis Ilmiah Pengertian</h3>
                    <p id="text" class="size2 spacetop1 spacebottom3 halfwhite">
                        PLomba ini bertujuan untuk memberikan platform bagi para pelajar dan mahasiswa untuk menunjukkan
                        kemampuan mereka dalam menulis karya ilmiah. Dengan fokus pada penelitian dan penemuan terbaru,
                        peserta diharapkan dapat menyajikan ide-ide inovatif yang dapat berkontribusi pada perkembangan
                        ilmu pengetahuan dan teknologi. Lomba ini tidak hanya menguji kemampuan menulis, tetapi juga
                        keterampilan analitis dan metodologi penelitian yang mendalam.
                    </p>
                    <a href="#collections" class="btn bg-purple size2 white">Daftar Sekarang</a>
                </div>
                <div class="col5 col10-s spacebottom2-s"
                    style="display: flex; justify-content: center; align-items: center;">
                    <img src="<?php echo e(asset('images/Lomba4.png')); ?>" class="img-responsive imghover" alt=""
                        style="border-radius:10%; max-height: 400px; width: auto;">
                </div>
            </div>
        </div>
    </section>

    <section id="about" class="spacer10">
        <div class="container">
            <div class="row ai-center jc-between flexcol-s">
                <div class="col5 col10-s spacebottom2-s"
                    style="display: flex; justify-content: center; align-items: center;">
                    <img src="<?php echo e(asset('images/Lomba5.png')); ?>" class="img-responsive imghover" alt=""
                        style="border-radius:10%; max-height: 400px; width: auto;">
                </div>
                <div class="col6 col12-s ta-center-s">
                    <h3 class="size3 bold">Festival Seni dan Budaya Nusantara</h3>
                    <p id="text" class="size2 spacetop1 spacebottom3 halfwhite">
                        Festival ini adalah ajang untuk merayakan dan melestarikan kekayaan seni dan budaya Indonesia.
                        Peserta dapat menunjukkan berbagai bentuk seni, mulai dari tari, musik, teater, hingga seni
                        rupa, yang mencerminkan keragaman budaya Indonesia. Melalui festival ini, diharapkan dapat
                        meningkatkan apresiasi masyarakat terhadap warisan budaya lokal dan memperkenalkan keunikan
                        budaya Indonesia ke dunia internasional.
                    </p>
                    <a href="#collections" class="btn bg-purple size2 white">Daftar Sekarang</a>
                </div>
            </div>
        </div>
    </section> -->




    <!-- FAQ section starts -->
    <section class="spacer10" id="faq">
        <div class="container">
            <h1 class="bold size4 ta-center">Pertanyaan Umum<br>Tentang Lomba</h1>
            <p class="spacebottom3 halfwhite size2 ta-center">
                Punya pertanyaan? Kami telah merangkum beberapa pertanyaan yang mungkin ada di pikiran Anda.
            </p>
            <div class="row jc-between">
                <div class="box-faq col6 col12-s">
                    <div class="box spacebottom5">
                        <div class="title row jc-between">
                            <h3 class="size2 halfwhite">Apa tujuan dari website ini?
                            </h3>
                            <i class="fas fa-angle-down size2 halfwhite"></i>
                        </div>
                        <p class="answer size2 spacetop1 "> Website ini dibuat untuk memberikan
                            informasi dan platform bagi peserta yang ingin mengikuti berbagai lomba dan kompetisi
                            yang diselenggarakan. Di sini, peserta dapat mendaftar, melihat jadwal lomba, serta
                            memperoleh informasi lengkap tentang persyaratan dan ketentuan lomba.</p>
                    </div>
                    <div class="box spacebottom5">
                        <div class="title row jc-between">
                            <h3 class="size2 halfwhite">Bagaimana cara mendaftar lomba?</h3>
                            <i class="fas fa-angle-down size2 halfwhite"></i>
                        </div>
                        <p class="answer size2 spacetop1 ">Untuk mendaftar,
                            pengguna dapat memilih lomba yang diinginkan melalui halaman utama, kemudian mengisi
                            formulir pendaftaran dengan lengkap. Setelah itu, pengguna akan menerima email
                            konfirmasi pendaftaran dan informasi lebih lanjut mengenai lomba yang diikuti.
                        </p>
                    </div>
                    <div class="box spacebottom5">
                        <div class="title row jc-between">
                            <h3 class="size2 halfwhite">Apa saja syarat untuk mengikuti lomba?</h3>
                            <i class="fas fa-angle-down size2 halfwhite"></i>
                        </div>
                        <p class="answer size2 spacetop1 ">Setiap lomba memiliki
                            syarat dan ketentuan yang berbeda. Untuk mengetahui persyaratan lengkap, pengguna dapat
                            mengakses halaman detail lomba yang diinginkan. Pastikan untuk memeriksa dokumen dan
                            kriteria yang dibutuhkan sebelum melakukan pendaftaran.</p>
                    </div>
                </div>
                <div class="box-faq col6 col12-s">
                    <div class="box spacebottom5">
                        <div class="title row jc-between">
                            <h3 class="size2 halfwhite">Kapan jadwal lomba akan diumumkan? </h3>
                            <i class="fas fa-angle-down size2 halfwhite"></i>
                        </div>
                        <p class="answer size2 spacetop1 ">Jadwal lomba dan informasi
                            terkait tanggal penting, seperti waktu pendaftaran dan pengumuman hasil, dapat ditemukan
                            di masing-masing halaman lomba. Silahkan cek secara
                            rutin untuk memastikan peserta mendapatkan informasi terkini.</p>
                    </div>
                    <div class="box spacebottom5">
                        <div class="title row jc-between">
                            <h3 class="size2 halfwhite">Apakah bisa mengikuti lebih dari satu lomba? </h3>
                            <i class="fas fa-angle-down size2 halfwhite"></i>
                        </div>
                        <p class="answer size2 spacetop1 ">Pendaftaran untuk beberapa lomba tergantung pada ketentuan
                            masing-masing event. Setiap
                            lomba memiliki persyaratan dan aturan yang berbeda. Pastikan untuk memeriksa buku
                            panduan dan ketentuan yang tersedia pada setiap event untuk mengetahui apakah Anda bisa
                            mengikuti lebih dari satu lomba.</p>
                    </div>
                    <div class="box spacebottom5">
                        <div class="title row jc-between">
                            <h3 class="size2 halfwhite">Bagaimana cara mengetahui hasil lomba? </h3>
                            <i class="fas fa-angle-down size2 halfwhite"></i>
                        </div>
                        <p class="answer size2 spacetop1 "> Hasil lomba akan
                            diumumkan di website setelah proses penilaian selesai. Peserta yang telah mengikuti
                            lomba dapat mengunjungi halaman dashbord hasil masing masing event lomba atau memeriksa
                            email untuk mendapatkan informasi lebih lanjut mengenai hasil dan penghargaan yang diterima.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- FAQ section ends -->

    <!-- partner section starts -->
    <section class="spacer5 spacer0-xs" id="partnership">
        <h1 class="bold size4 ta-center">Partnership</h1><br><br>
        <div class="container row jc-between jc-around-md mt-5">
            <img src="<?php echo e(asset('images/himatikkotak.png')); ?>" alt="" class="height10 img-responsive-md">
            <img src="<?php echo e(asset('images/hme.png')); ?>" alt="" class="height10 img-responsive-md">
            <img src="<?php echo e(asset('images/hms.png')); ?>" alt="" class="height10 img-responsive-md spacetop1-md">
            <img src="<?php echo e(asset('images/hman.png')); ?>" alt="" class="height10 img-responsive-md spacetop1-md">
            <img src="<?php echo e(asset('images/hmja.png')); ?>" alt="" class="height10 img-responsive-md spacetop1-md">
            <img src="<?php echo e(asset('images/hmgp.jpg')); ?>" alt="" class="height10 img-responsive-md spacetop1-md">
            <img src="<?php echo e(asset('images/hmm.jpeg')); ?>" alt="" class="height10 img-responsive-md spacetop1-md">
        </div>
    </section>
    <!-- partner section ends -->

    <!-- footer section starts -->
    <footer class="spacer10">
        <div class="container row jc-between flexcol-s ta-center-s">
            <div class="row flexcol spacebottom3-s">
                <a href="#home" class="size2 bold white">Si Laba</a>
                <p class="size2 halfwhite spacetop2">
                    Si Laba adalah wadah <br>
                    bagi para pelajar untuk berkompetisi, <br>
                    mengasah keterampilan, dan <br> meraih pencapaian.
                </p>
            </div>
            <div class="row flexcol spacebottom3-s">
                <a href="#about" class="bold size2 white">About</a>
                <a href="#" class="size2 halfwhite spacetop2">Product</a>
                <a href="#" class="size2 halfwhite spacetop2">Resource</a>
                <a href="#" class="size2 halfwhite spacetop2">Term & Condition</a>
                <a href="#" class="size2 halfwhite spacetop2">FAQ</a>
            </div>
            <div class="row flexcol spacebottom3-s">
                <a href="#" class="bold size2 white">Company</a>
                <a href="#" class="size2 halfwhite spacetop2">Our Team</a>
                <a href="#" class="size2 halfwhite spacetop2">Partner With Us</a>
                <a href="#" class="size2 halfwhite spacetop2">Privacy & Policy</a>
                <a href="#" class="size2 halfwhite spacetop2">Features</a>
            </div>
            <div class="row flexcol spacebottom3-s">
                <h5 class="bold size2">Contact</h5>
                <a href="#" class="size2 halfwhite spacetop2">+012 3456789</a>
                <a href="#" class="size2 halfwhite spacetop2">xyz@gmail.com</a>
                <div class="row jc-between spacetop2 jc-evenly-s">
                    <a href="#" class="fab fa-youtube size2 halfwhite spacetop2"></a>
                    <a href="#" class="fab fa-discord size2 halfwhite spacetop2"></a>
                    <a href="#" class="fab fa-instagram size2 halfwhite spacetop2"></a>
                </div>
            </div>
        </div>
        <p class="size2 halfwhite spacetop5 ta-center">Coppy Right by <span class="white bold">Nabiilah Putri
                Afiifah</span>, Partnered by <span class="white bold">HIMATIK</span>, and <span
                class="white bold">JTIK</span><br>| 2025 |
        </p>
        <!-- APP JS -->
        <script src="./app.js"></script>

        <!-- end of login -->

    </footer>
    <!-- footer section ends -->

    <script src="https://unpkg.com/swiper@7/swiper-bundle.min.js"></script>
    <!-- custom js file link -->
    <!-- <script src="js/script.js"></script>
    <script src="js/login.js"></script> -->
    <script src="<?php echo e(asset('js/landing.js')); ?>"></script>
    <script src="<?php echo e(asset('js/login.js')); ?>"></script>
    <script>
    ScrollReveal({
        reset: true,
        distance: '60px',
        duration: 2500,
        delay: 250
    });
    ScrollReveal().reveal('.spacer10', {
        delay: 350,
        origin: 'left'
    });
    ScrollReveal().reveal('.col5 col10-s spacebottom2-s .img-responsive imghover', {
        delay: 450,
        origin: 'bottom'
    })

    document.addEventListener("DOMContentLoaded", function() {
        const texts = document.querySelectorAll('#text');
        texts.forEach(function(text) {
            let content = text.innerText || text.textContent;
            let words = content.split(/\s+/);
            if (words.length > 50) {
                let truncated = words.slice(0, 50).join(' ') +
                    "...";
                text.innerText = truncated;
            }
        });
    });
    </script>
</body>

</html><?php /**PATH D:\Dokumen\Smest 8\Tugas Akhir\Penilaian_Lomba\resources\views/landing_page/index.blade.php ENDPATH**/ ?>