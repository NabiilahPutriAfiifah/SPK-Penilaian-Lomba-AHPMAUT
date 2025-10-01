<header class="bg-white shadow-md flex items-center justify-between p-4"
    style="background: linear-gradient(113.49deg, #463898 -30.3%, #181E41 58.12%); position: sticky; top: 0;">
    <div class="flex items-center">
        
        <button class=" sm:hidden border-gray-100 border-2 rounded-sm" id="hamburger-menu-admin">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="rgba(23,15,15,1)" width="32">
                <path d="M3 4H21V6H3V4ZM3 11H21V13H3V11ZM3 18H21V20H3V18Z"></path>
            </svg>
        </button>
        <!-- Logo -->
        <div class="text-2xl font-bold text-white ml-4 tracking-wide " style="font-family: Boogaloo">
            Si Laba</div>
    </div>
    <div class="flex items-center">
        <!-- User Profile -->
        <div class="ml-4 relative">
            <button class="flex gap-2 items-center" id="profile-dropdown">
                <div class="text-right  sm:block">
                    <p class="text-sm text-white -mb-1"><?php echo e(Auth::user()->username ?? 'User'); ?></p>
                    <p class="text-sm text-white italic "><?php echo e(Auth::user()->email ?? 'User'); ?></p>
                </div>
                <div class="w-10 h-10 rounded-full overflow-hidden">
                    <img class="w-full h-full object-cover" src="<?php echo e(asset('images/user.png')); ?>" alt="User Profile">
                </div>
                <svg id="dropdown-icon" class="fill-current" width="12" height="8" viewBox="0 0 12 8" fill="none"
                    style="color: #FFFFFF" xmlns="http://www.w3.org/2000/svg">
                    <path fill-rule="evenodd" clip-rule="evenodd"
                        d="M0.410765 0.910734C0.736202 0.585297 1.26384 0.585297 1.58928 0.910734L6.00002 5.32148L10.4108 0.910734C10.7362 0.585297 11.2638 0.585297 11.5893 0.910734C11.9147 1.23617 11.9147 1.76381 11.5893 2.08924L6.58928 7.08924C6.26384 7.41468 5.7362 7.41468 5.41077 7.08924L0.410765 2.08924C0.0853277 1.76381 0.0853277 1.23617 0.410765 0.910734Z"
                        fill="" />
                </svg>
            </button>
            <div id="profile-dropdown-menu"
                class="hidden absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg py-2 z-20">
                <!-- <a href="#" class="block px-4 py-2 text-gray-800 hover:bg-gray-100">
                    <div class="flex gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="rgba(1,1,1,1)" width="18">
                            <path
                                d="M4 22C4 17.5817 7.58172 14 12 14C16.4183 14 20 17.5817 20 22H18C18 18.6863 15.3137 16 12 16C8.68629 16 6 18.6863 6 22H4ZM12 13C8.685 13 6 10.315 6 7C6 3.685 8.685 1 12 1C15.315 1 18 3.685 18 7C18 10.315 15.315 13 12 13ZM12 11C14.21 11 16 9.21 16 7C16 4.79 14.21 3 12 3C9.79 3 8 4.79 8 7C8 9.21 9.79 11 12 11Z">
                            </path>
                        </svg>
                        <p>Profile</p>
                    </div>
                </a> -->
                <a href="<?php echo e(route('MainMenu')); ?>" class="block px-4 py-2 text-gray-800 hover:bg-gray-100">
                    <div class="flex gap-2">
                        <i class="fa-solid fa-bars" width="18"></i>
                        <p>Main Menu</p>
                    </div>
                </a>
                <a href="<?php echo e(route(name: 'index')); ?>" class="block px-4 py-2 text-gray-800 hover:bg-gray-100">
                    <div class="flex gap-2">
                        <i class="fa-solid fa-house-laptop" width="18"></i>
                        <p>Landing Page</p>
                    </div>
                </a>
                <!-- <a href="<?php echo e(route('logout')); ?>" class="block px-4 py-2 text-gray-800 hover:bg-gray-100">
                    <div class="flex gap-2">
                        <i class="fa-solid fa-right-from-bracket" width="18"></i>
                        <p>Logout</p>
                    </div>
                </a> -->
                <form action="<?php echo e(route('logout')); ?>" method="POST" class="block w-full">
                    <?php echo csrf_field(); ?>
                    <button type="submit" class="block px-4 py-2 text-gray-800 hover:bg-gray-100 w-full">
                        <div class="flex gap-2">
                            <i class="fa-solid fa-right-from-bracket" width="18"></i>
                            <p>Logout</p>
                        </div>
                    </button>
                </form>
            </div>
        </div>
    </div>
</header><?php /**PATH D:\Dokumen\Smest 8\Tugas Akhir\Penilaian_Lomba\resources\views/partials/admin-header.blade.php ENDPATH**/ ?>