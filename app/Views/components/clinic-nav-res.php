<nav class="nav-res w-[65%] sm:w-[40%] md:w-[30%] lg:hidden h-screen bg-blue-900 fixed top-0 left-[-100rem] duration-300 z-40">
    <div class="w-full h-auto flex items-center justify-end pt-2 px-2">
            <p class="closeNav text-lg text-white hover duration-300 cursor-pointer px-2 active:opacity-50"><i class="fa-solid fa-xmark"></i></p>
        </div>
    <a href="/clinic/dashboard" class="w-full h-16 shadow-md flex items-center justify-center gap-2 hover">
        <img src="<?= base_url('assets/AnimalAccessLogo2.png')?>" alt="" class="w-10 h-10">
        <p class="text-white leading-5 text-2xl">animal<br>access</p>
    </a>

    <div class="w-full h-auto flex flex-col mt-4 gap-2 ">
        <?php if(session()->get('user')['userType'] == 'vet_owner' || session()->get('user')['userType'] == 'admin'):?>
        <a href="/clinic/dashboard" class="<?= current_url() == base_url('/clinic/dashboard') ? 'bg-white' : 'hover text-white'?>  w-full h-10 flex items-center px-4 gap-5 ">
            <div class="w-7 h-auto">
                <i class="fa-solid fa-square-poll-horizontal text-3xl"></i>
            </div>

            <div class="w-auto h-auto">
                <p class="font-semibold">Dashboard</p>
            </div>
        </a>
        <?php endif;?>

        <a href="/clinic/petowners" class="<?= current_url() == base_url('/clinic/petowners') || current_url() == base_url('/clinic/staff') || current_url() == base_url('/clinic/vets') || current_url() == base_url('/clinic/user-entries-petowners') || current_url() == base_url('/clinic/user-entries-staffs') || current_url() == base_url('/clinic/manage-petowners') || current_url() == base_url('/clinic/manage-pet') || current_url() == base_url('/clinic/user-entries-staffs') || current_url() == base_url('/clinic/add-service-log')? 'bg-white' : 'hover text-white'?>  w-full h-10 flex items-center px-4 gap-5 ">
            <div class="w-7 h-auto">
                <i class="fa-solid fa-users text-2xl"></i>
            </div>

            <div class="w-auto h-auto">
                <p class="font-semibold">Users</p>
            </div>
        </a>
        
        <?php if(session()->get('user')['userType'] == 'vet_owner' || session()->get('user')['userType'] == 'vet' || session()->get('user')['userType'] == 'admin'):?>
        <a href="/clinic/pet-records" class="<?= current_url() == base_url('/clinic/pet-records') ? 'bg-white' : 'hover text-white'?>  w-full h-10 flex items-center px-4  gap-5 ">
            <div class="w-7 h-auto">
                <i class="fa-solid fa-book text-2xl"></i>
            </div>
            <div class="w-auto h-auto">
                <p class="font-semibold">Pet Records</p>
            </div>
        </a>
        
        <a href="/clinic/appointments" class="<?= current_url() == base_url('/clinic/appointments') ? 'bg-white' : 'hover text-white'?>  w-full h-10 flex items-center px-4  gap-5 ">
            <div class="w-7 h-auto">
                <i class="fa-solid fa-calendar-check text-2xl"></i>
            </div>
            <div class="w-auto h-auto">
                <p class="font-semibold">Appointments</p>
            </div>
        </a>
        <?php endif;?>
        
        <?php if(session()->get('user')['userType'] == 'vet_owner' || session()->get('user')['userType'] == 'vet' || session()->get('user')['userType'] == 'admin'):?>
        <a href="/clinic/schedules" class="<?= current_url() == base_url('/clinic/schedules') || current_url() == base_url('/clinic/vet-availability') ? 'bg-white' : 'hover text-white'?>  w-full h-10 flex items-center px-4  gap-5 ">
            <div class="w-7 h-auto">
                 <i class="fa-solid fa-calendar-days text-2xl"></i>
            </div>
            <div class="w-auto h-auto">
                <p class="font-semibold">Schedules</p>
            </div>
        </a>
        <?php endif;?>

        <?php if(session()->get('user')['userType'] == 'vet_owner' || session()->get('user')['userType'] == 'admin'):?>
        <a href="/clinic/servCat" class="<?= current_url() == base_url('/clinic/services') || current_url() == base_url('/clinic/servCat')  ? 'bg-white' : 'hover text-white'?>  w-full h-10 flex items-center px-4  gap-5 ">
            <div class="w-7 h-auto">
                 <i class="fa-solid fa-people-carry-box text-2xl"></i>
            </div>
            <div class="w-auto h-auto">
                <p class="font-semibold">Services</p>
            </div>
        </a>
        <?php endif;?>

        <a href="/clinic/prodCat" class="<?= current_url() == base_url('/clinic/products') || current_url() == base_url('/clinic/products/manageProd') || current_url() == base_url('/clinic/prodCat') || current_url() == base_url('/clinic/products-expiry') || current_url() == base_url('/clinic/products-sold') ? 'bg-white' : 'hover text-white'?>  w-full h-10 flex items-center px-4  gap-5 ">
            <div class="w-7 h-auto">
                 <i class="fa-solid fa-cart-shopping text-2xl"></i>
            </div>
            <div class="w-auto h-auto">
                <p class="font-semibold">Products</p>
            </div>
        </a>
        
        <a href="<?= session()->get('user')['userType'] != 'vet_owner' && session()->get('user')['userType'] != 'admin' ? '/clinic/low-stocks' : '/clinic/reports'?>" class="<?= current_url() == base_url('/clinic/reports') || current_url() == base_url('/clinic/prod-reports') || current_url() == base_url('/clinic/common-cases') || current_url() == base_url('/clinic/low-stocks') || current_url() == base_url('/clinic/expiring') ? 'bg-white' : 'hover text-white'?>  w-full h-10 flex items-center px-4  gap-5 ">
            <div class="w-7 h-auto">
                <i class="fa-solid fa-chart-simple text-2xl"></i>
            </div>
            <div class="w-auto h-auto">
                <p class="font-semibold">Reports</p>
            </div> 
        </a>
        
    </div>
</nav>