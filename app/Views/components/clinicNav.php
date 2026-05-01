<nav class="w-full h-16 bg-white shadow-md flex items-center justify-between px-4 relative flex-shrink-0">
    <img src="<?= base_url('assets/imgs/toggleBar.png')?>" alt="" class="openNav lg:hidden active:opacity-50 w-8 h-8 cursor-pointer rounded-md hover:bg-neutral-200 duration-300">
    
    <img onclick = "toggleBtn()" src="<?= base_url('assets/imgs/toggleBar.png')?>" alt="" class="toggle hidden lg:inline active:opacity-50 w-8 h-8 cursor-pointer rounded-md hover:bg-neutral-200 duration-300">

    <div class="w-auto h-full flex items-center justify-center">
        <div class="notif active:opacity-80 w-auto h-auto py-1 px-2 rounded-lg hover:bg-blue-200 flex cursor-pointer">
            <i class="fa-solid fa-bell text-blue-800 text-xl "></i><p class="text-xs font-bold text-red-600">
                <?= view_cell('\App\Cells\ClinicCell::countNotif') ?> 
            </p>
        </div>

        <div class="ownerBtn active:opacity-80 w-auto h-auto flex items-center cursor-pointer hover:bg-blue-200 rounded-lg px-2 py-1 gap-1">
            
            <i class="fa-solid fa-circle-user text-2xl text-blue-800"></i>
            <div class="flex flex-col items-start justify-center gap-0">
                <?= view_cell('\App\Cells\ClinicCell::userName') ?>
            </div>
            
            <i class="fa-solid fa-caret-down text-sm "></i>
        </div>
    </div>
</nav>
<?= view_cell('\App\Cells\ClinicCell::index') ?>
<?= view_cell('\App\Cells\ClinicCell::userProfile') ?>

<?= $this->include('components/notifOwner')?>
<?= $this->include('components/clinicPopup')?>
<?= $this->include('components/userUpProfile')?>

<script>

    const sideB = document.querySelector('.sideB');
    const mainC = document.querySelector('.mainC');

    function toggleBtn() {
        if (sideB.classList.contains('lg:left-[-19%]')) {
            sideB.classList.replace('lg:left-[-19%]', 'lg:left-0');
        } else {
            sideB.classList.replace('lg:left-0', 'lg:left-[-19%]');
        }

        if (mainC.classList.contains('lg:w-full')) {
            mainC.classList.replace('lg:w-full', 'lg:w-[81%]');
        } else {
            mainC.classList.replace('lg:w-[81%]', 'lg:w-full');
        
        }
    };



    $(document).ready(function () {
        // Open Nav
        $(".openNav").click(function (e) {
            e.stopPropagation(); 
            $(".nav-res").removeClass("left-[-100rem]").addClass("left-0");
        });

        // Close Nav
        $(".closeNav").click(function (e) {
            e.stopPropagation();
            $(".nav-res").removeClass("left-0").addClass("left-[-100rem]");
        });

        // Click outside to close
        $(document).click(function (e) {
            if (
                !$(e.target).closest(".nav-res").length &&  
                !$(e.target).closest(".openNav").length   
            ) {
                $(".nav-res").removeClass("left-0").addClass("left-[-100rem]");
            }
        });
    });

    //notif and popup

    const adminBtn = document.querySelector('.ownerBtn');   
    const admin = document.querySelector('.owner');

    adminBtn.addEventListener('mousedown', (e) => {
        e.stopPropagation();
        adminBtn.classList.toggle("bg-blue-200");
        admin.classList.toggle("active");

        const notifC = document.querySelector('.notifC');
        const notifBtn = document.querySelector('.notif');
        if (notifC && notifBtn) {
            notifC.classList.remove("active");
            notifBtn.classList.remove("bg-blue-200");
        }
    });

    window.addEventListener('mousedown', (e) => {
        if (!admin.contains(e.target) && e.target !== adminBtn) {
            adminBtn.classList.remove("bg-blue-200");
            admin.classList.remove("active");
        }
    });

    const notifC = document.querySelector('.notifC');
    const notifBtn = document.querySelector('.notif');

    notifBtn.addEventListener('mousedown', (e) => {
        e.stopPropagation();
        notifC.classList.toggle("active");
        notifBtn.classList.toggle("bg-blue-200");

        if (admin && adminBtn) {
            admin.classList.remove("active");
            adminBtn.classList.remove("bg-blue-200");
        }
    });

    window.addEventListener('mousedown', (e) => {
        if (!notifC.contains(e.target) && e.target !== notifBtn) {
            notifC.classList.remove("active");
            notifBtn.classList.remove("bg-blue-200");
        }
    });
</script>