<nav class="w-full h-16 bg-blue-900 shadow-lg px-5
md:px-10 lg:px-16 flex items-center justify-between z-40 fixed top-0" >

    <span class="openNav cursor-pointer lg:hidden text-white"><i class="fa-solid fa-bars text-xl "></i></span>
    <a href="/petowner/home" class="w-auto h-auto hidden lg:flex items-center">
        <img src="<?= base_url('assets/AnimalAccessLogo2.png')?>" alt="" class="w-10 h-10 mr-1">
        <p class="text-white leading-5 text-2xl">animal access</p>
    </a>

    <div class="w-auto h-auto hidden lg:flex gap-4 items-center text-white text-sm">
        <a href="/petowner/home" class="font-medium border-white hover:border-b-2 px-2 py-1 <?= current_url() == base_url('/petowner/home') || current_url() == base_url('/petowner/manage-pet') ? 'border-b-2' : ''?> ">Home</a>
        <a href="/petowner/appointments" class="font-medium border-white hover:border-b-2 px-2 py-1 <?= current_url() == base_url('/petowner/appointments') ? 'border-b-2' : ''?> ">Appointments</a>
        <a href="/petowner/book-appointment" class="font-medium border-white hover:border-b-2 px-2 py-1 <?= current_url() == base_url('/petowner/book-appointment') ? 'border-b-2' : ''?> ">Book Appointment</a>
        <a href="/petowner/products-view" class="font-medium border-white hover:border-b-2 px-2 py-1 <?= current_url() == base_url('/petowner/products-view') ? 'border-b-2' : ''?> ">Products</a>
    </div>

    <div class="nav-res w-[65%] sm:w-[55%] md:w-[40%] h-screen flex lg:hidden flex-col gap-2 items-center justify-start fixed top-0 left-[-100rem] bg-white z-50 text-black p-4 shadow-lg duration-200">
        <div class="w-full h-auto flex items-center justify-end">
            <p class="closeNav text-lg hover:text-red-600 duration-300 cursor-pointer active:opacity-50"><i class="fa-solid fa-xmark"></i></p>
        </div>
        <a href="/" class=" h-auto flex items-center gap-1 mb-10">
            <img src="<?= base_url('assets/aavc_logoB.png')?>" alt="" class="img-nav w-10"><h1></h1>
            <h1 class="text-lg sm:text-xl font-semibold mt-2">animal access</h1>
        </a>

        <a href="/petowner/home" class="font-medium border-white hover:border-b-2 px-2 py-1 <?= current_url() == base_url('/petowner/home') || current_url() == base_url('/petowner/manage-pet') ? 'bg-neutral-200' : ''?> ">HOME</a>

        <a href="/petowner/appointments" class="font-medium border-white hover:border-b-2 px-2 py-1 <?= current_url() == base_url('/petowner/appointments') ? 'bg-neutral-200' : ''?> ">APPOINTMENTS</a>

        <a href="/petowner/book-appointment" class="font-medium text-center border-white hover:border-b-2 px-2 py-1 <?= current_url() == base_url('/petowner/book-appointment') ? 'bg-neutral-200' : ''?> ">BOOK APPOINTMENT</a>

        <a href="/petowner/products-view" class="font-medium text-center border-white hover:border-b-2 px-2 py-1 <?= current_url() == base_url('/petowner/products-view') ? 'bg-neutral-200' : ''?> ">PRODUCTS</a>
    </div>

    <div class=" w-auto h-auto flex items-center text-white ">
        <div class="toggleNotif w-auto h-auto py-1 px-2 rounded-lg hover:bg-blue-600 flex cursor-pointer text-sm">
            <i class="fa-solid fa-bell text-lg "></i><p class="text-xs font-bold text-red-500">
                <?= view_cell('\App\Cells\ClinicCell::countNotif') ?> 
            </p>
        </div>
        <div class="toggleUser w-auto h-auto flex gap-1 items-center cursor-pointer hover:bg-blue-600 rounded-lg px-2 py-1.5">
            <img src="<?= base_url('assets/clientDefault.png')?>" alt="" class="w-6 h-6 rounded-full">
            <span class="text-xs text-neutral-200"><?= view_cell('\App\Cells\ClinicCell::pet_owner') ?></span>
            <i class="fa-solid fa-caret-down text-sm "></i>
            
        </div>
    </div>
<!-- notif -->
    <div class="notif hidden w-[20rem] sm:w-[22rem] md:w-96 h-72 rounded-md bg-white absolute z-40 right-3 top-12 shadow-lg overflow-x-auto px-2">
        <div class="w-full h-[2rem] bg-white flex items-center justify-between font-medium p-2">
            <h1 class=" text-sm text-left rounded-t-lg">Notifications</h1>
            <a href="/petowner/notifRead" class="text-xs text-blue-500 hover:underline">Mark all as read</a>
        </div>
        <?= view_cell('\App\Cells\ClinicCell::ownerNotif') ?>
        
    </div>

    <div class="user hidden w-64 h-5/5 bg-white flex-col absolute right-3 top-14 shadow-md rounded-md z-20 text-sm font-medium p-2 border">
        <div class="w-full h-auto rounded-lg flex items-center px-2 py-1 gap-2 cursor-pointer">
            <div class="w-auto h-auto flex flex-col">
                <?= view_cell('\App\Cells\ClinicCell::pet_owner_profile')?>
            </div>
            <div class="w-auto h-auto flex flex-col">
                <?= view_cell('\App\Cells\ClinicCell::petOwner') ?>
                <span class="text-xs text-neutral-500">Petowner in Animal Access</span>
            </div>   
        </div>
        <div class="w-full border"></div>
        <a href="<?= session()->get('user')['userType'] == 'vet_owner' || session()->get('user')['userType'] == 'admin' ? '/clinic/archives' : '/clinic/notif'?>" class="w-full h-auto rounded-lg flex items-center  hover px-2 py-2 gap-2 cursor-pointer">
            <div class="w-auto h-auto flex flex-col ">
                <i class="fa-solid fa-bell text-2xl text-neutral-600"></i>
            </div>
            <div class="w-auto h-auto flex flex-col ">
                <p><?= session()->get('user')['userType'] == 'vet_owner' || session()->get('user')['userType'] == 'admin' ? 'Manage Archives' : 'Notifications'?></p>
            </div>  
        </a>
        <a href="/petowner/changepass" class="w-full h-auto rounded-lg flex items-center  hover px-2 py-2 gap-2 cursor-pointer">
            <div class="w-auto h-auto flex flex-col ">
                <i class="fa-solid fa-pencil text-2xl text-neutral-600"></i>
            </div>
            <div class="w-auto h-auto flex flex-col ">
                <p>Change Password</p>
            </div>  
        </a>
        <a href="/logout" class=" w-full h-auto flex items-center rounded-md hover px-2 py-2 gap-2">
            <div class="w-auto h-auto flex flex-col ">
                <i class="fa-solid fa-right-from-bracket text-2xl text-neutral-600"></i>
            </div>
            <div class="w-auto h-auto flex flex-col ">
                <p>Logout</p>
            </div> 
        </a>
    </div>
    
</nav>

<script>

    $(document).ready(function () {
        // Open Nav
        $(".openNav").click(function (e) {
            e.stopPropagation(); 
            $(".nav-res").removeClass("left-[-100rem]").addClass("left-0");
        });

        
        $(".closeNav").click(function (e) {
            e.stopPropagation();
            $(".nav-res").removeClass("left-0").addClass("left-[-100rem]");
        });

        
        $(document).click(function (e) {
            if (
                !$(e.target).closest(".nav-res").length &&  
                !$(e.target).closest(".openNav").length   
            ) {
                $(".nav-res").removeClass("left-0").addClass("left-[-100rem]");
            }
        });
    });

$(document).ready(function() {
    
    $(".toggleUser").click(function(event) {
        event.stopPropagation();
        $(".user").toggleClass("hidden");
        $(".notif").addClass("hidden");
        $(".toggleUser").toggleClass("bg-blue-600");
        $(".toggleNotif").removeClass("bg-blue-600");
    });

   
    $(".toggleNotif").click(function(event) {
        event.stopPropagation();
        $(".notif").toggleClass("hidden");
        $(".user").addClass("hidden");
        $(".toggleNotif").toggleClass("bg-blue-600");
        $(".toggleUser").removeClass("bg-blue-600");
    });

    
    $(document).click(function(event) {
        if (!$(event.target).closest('.user, .toggleUser, .notif, .toggleNotif').length) {
            $(".user, .notif").addClass("hidden");
            $(".toggleUser, .toggleNotif").removeClass("bg-blue-600");
        }
    });
});


</script>

