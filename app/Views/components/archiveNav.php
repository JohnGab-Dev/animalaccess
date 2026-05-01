<div class="w-full md:w-1/5 h-auto md:h-full border flex items-center md:items-start flex-row md:flex-col gap-2 bg-blue-900 text-white rounded-lg md:rounded-l-lg p-2 overflow-x-auto text-xs md:text-sm">
        <h1 class="text-2xl text-center font-bold mb-10 w-full px-2 hidden md:inline">Archive</h1>
        <?php if(session()->get('user')['userType'] == 'vet_owner' || session()->get('user')['userType'] == 'admin'):?>
            <a href="/clinic/archives" class="py-2 w-full <?= current_url() == base_url('/clinic/archives') ? 'bg-white text-black' : ''?>  hover:bg-white px-2 rounded-md hover:text-black duration-300"> <i class="fa-solid fa-users"></i> Pet Owners</a>
            <a href="/clinic/archives/pets" class="<?= current_url() == base_url('/clinic/archives/pets') ? 'bg-white text-black' : ''?> py-2 w-full hover:bg-white px-2 rounded-md hover:text-black duration-300"> <i class="fa-solid fa-paw"></i> Pets</a>
            <a href="/clinic/archives/staffs" class="<?= current_url() == base_url('/clinic/archives/staffs') ? 'bg-white text-black' : ''?> py-2 w-full hover:bg-white px-2 rounded-md hover:text-black duration-300"><i class="fa-solid fa-user-tie"></i> Staffs</a>
            <a href="/clinic/archives/products" class="<?= current_url() == base_url('/clinic/archives/products') ? 'bg-white text-black' : ''?> py-2 w-full hover:bg-white px-2 rounded-md hover:text-black duration-300"><i class="fa-solid fa-box"></i> Products</a>
            <a href="/clinic/archives/services" class="<?= current_url() == base_url('/clinic/archives/services') ? 'bg-white text-black' : ''?> py-2 w-full hover:bg-white px-2 rounded-md hover:text-black duration-300"><i class="fa-solid fa-people-carry-box"></i> Services</a>
        <?php endif;?>
        <a href="/clinic/notif" class="<?= current_url() == base_url('/clinic/notif') ? 'bg-white text-black' : ''?> py-2 w-full hover:bg-white px-2 rounded-md hover:text-black duration-300"><i class="fa-solid fa-bell"></i> Notifications</a>

         <?php if(session()->get('user')['userType'] == 'vet_owner' || session()->get('user')['userType'] == 'admin'):?>
        <a href="/clinic/user-activities" class="<?= current_url() == base_url('/clinic/user-activities') ? 'bg-white text-black' : ''?> py-2 w-full hover:bg-white px-2 rounded-md hover:text-black duration-300"><i class="fa-solid fa-clipboard-list"></i> User Activities</a>
        <?php endif;?>
    </div>