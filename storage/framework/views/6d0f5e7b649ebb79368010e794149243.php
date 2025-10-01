<aside
    class="w-52 sm:w-64 bg-slate-800 text-white min-h-screen z-50 -translate-x-full transition duration-500 fixed sm:translate-x-0 sm:fixed"
    id="admin-sidebar" style="background: linear-gradient(113.49deg, #463898 -30.3%, #181E41 58.12%);">
    <div class=" p-4 flex sm:block">
        <a href="#">
            <h1 class="text-xl sm:text-2xl font-bold tracking-wide" style="font-family: Boogaloo">Si Laba
            </h1>
        </a>
        <button class=" border-slate-600 border-2 rounded-sm sm:hidden" id="close-admin-button">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="rgba(255,255,255,1)" width="32">
                <path
                    d="M21 17.9996V19.9996H3V17.9996H21ZM7 3.5V13.5L2 8.49955L7 3.5ZM21 10.9996V12.9996H12V10.9996H21ZM21 3.99955V5.99955H12V3.99955H21Z">
                </path>
            </svg>
        </button>
    </div>

    <nav class="mt-10 p-3">
        <span class="px-2 text-gray-400">Menu</span>
        <div class="w-full h-[1px] bg-gray-400 my-2 rounded-lg"></div>
        <ul>
            <?php echo csrf_field(); ?>
            <?php if(Auth::user()->role === 'Super Admin' || (Auth::user()->role === 'Admin' && Auth::user()->username ===
            $event->nama_admin)): ?>
            <li class="mb-2">
                <a href="<?php echo e(route('dashboard.show', ['id' => $event->id])); ?>"
                    class="flex items-center p-2 text-gray-300 hover:bg-blue-800 hover:text-white rounded-md"
                    <?php if(Route::currentRouteName()=='dashboard.show' ): ?>
                    style="background: linear-gradient(214.02deg, #B75CFF 6.04%, #671AE4 92.95%)" <?php endif; ?>>
                    <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                        xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7l9-5 9 5-9 5-9-5z">
                        </path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 17l9 5 9-5m-9-5v10">
                        </path>
                    </svg>
                    Dashboard
                </a>
            </li>
            <?php endif; ?>
            <?php if(Auth::user()->role === 'Peserta' || Auth::user()->role === 'Super Admin'): ?>
            <li class="mb-2">
                <a href="<?php echo e(route ('daftar-lomba/DaftarLomba', ['id' => $event->id])); ?>"
                    class="flex items-center  p-2 text-gray-300 hover:bg-blue-800 hover:text-white rounded-md"
                    <?php if(Route::currentRouteName()=='daftar-lomba/DaftarLomba' ): ?>
                    style="background: linear-gradient(214.02deg, #B75CFF 6.04%, #671AE4 92.95%)" <?php endif; ?>>
                    <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                        xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 6h16M4 10h16M4 14h16M4 18h16"></path>
                    </svg>
                    Daftar Lomba
                </a>
            </li>
            <?php endif; ?>
            <?php if(Auth::user()->role === 'Super Admin' || Auth::user()->role === 'Juri' || Auth::user()->role === 'Admin'): ?>
            <li class="mb-2">
                <a href="<?php echo e(route('index-juri.IndexJuri', ['id' => $event->id])); ?>"
                    class="flex items-center p-2 text-gray-300 hover:bg-blue-800 hover:text-white rounded-md"
                    <?php if(Route::currentRouteName()=='index-juri.IndexJuri' ): ?>
                    style="background: linear-gradient(214.02deg, #B75CFF 6.04%, #671AE4 92.95%)" <?php endif; ?>>
                    <svg class="w-6 h-6 mr-2" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                        fill="rgba(255,255,255,.7)">
                        <path
                            d="M20 22H4C3.44772 22 3 21.5523 3 21V3C3 2.44772 3.44772 2 4 2H20C20.5523 2 21 2.44772 21 3V21C21 21.5523 20.5523 22 20 22ZM19 20V4H5V20H19ZM8 7H16V9H8V7ZM8 11H16V13H8V11ZM8 15H13V17H8V15Z">
                        </path>
                    </svg>
                    Penilaian Juri
                </a>
            </li>
            <?php endif; ?>
            <li class="mb-2">
                <a href="<?php echo e(route('index-hasil.IndexHasil', ['id' => $event->id])); ?>"
                    class="flex items-center  p-2 text-gray-300 hover:bg-blue-800 hover:text-white rounded-md"
                    <?php if(Route::currentRouteName()=='index-hasil.IndexHasil' ): ?>
                    style="background: linear-gradient(214.02deg, #B75CFF 6.04%, #671AE4 92.95%)" <?php endif; ?>>
                    <svg class="w-6 h-6 mr-2" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                        fill="rgba(255,255,255,.7)">
                        <path
                            d="M21 3C21.5523 3 22 3.44772 22 4V18C22 18.5523 21.5523 19 21 19H6.455L2 22.5V4C2 3.44772 2.44772 3 3 3H21ZM20 5H4V18.385L5.76333 17H20V5ZM13 7V15H11V7H13ZM17 9V15H15V9H17ZM9 11V15H7V11H9Z">
                        </path>
                    </svg>
                    Hasil Lomba
                </a>
            </li>
        </ul>
    </nav>
</aside><?php /**PATH D:\Dokumen\Smest 8\Tugas Akhir\Penilaian_Lomba\resources\views/partials/admin-sidebar.blade.php ENDPATH**/ ?>