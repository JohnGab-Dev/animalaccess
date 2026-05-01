<div class="owner w-72 h-5/5 bg-white flex-col absolute right-3 top-14 shadow-md rounded-md z-20 text-sm font-medium p-2 border">
    <div onclick="openEdit()" class="openEdit w-full h-auto rounded-lg flex items-center hover px-2 py-1 gap-2 cursor-pointer">
        <div class="w-auto h-auto flex flex-col">
            <?php    
                if(!empty($vetowner)):
                        foreach($vetowner as $vetO):
                            if($user['userId'] == $vetO['userId']):
                                $img = esc($vetO['vetProfile']);
                                break;
                            endif;
                        endforeach;
                    endif;
                    if(!empty($staffs)):
                        foreach($staffs as $staff):
                            if($user['userId'] == $staff['userId']):
                                $img = esc($staff['staffProfile']);
                                break;
                            endif;
                        endforeach;
                    endif;    
            ?>
            <img src="<?= !empty($img) ? base_url('uploads/'.$img) : base_url('assets/staffDefault.png')?>" alt="" class="w-12 h-12 rounded-full">
        </div>
        <div class="w-auto h-auto flex flex-col">
            <?= view_cell('\App\Cells\ClinicCell::user') ?>
        </div>   
    </div>

    <div class="w-full border"></div>

    <a href="/clinic/changePass" class="w-full h-auto rounded-lg flex items-center  hover px-2 py-2 gap-2 cursor-pointer">
        <div class="w-auto h-auto flex flex-col ">
            <i class="fa-solid fa-pencil text-2xl text-neutral-600"></i>
        </div>
        <div class="w-auto h-auto flex flex-col ">
            <p>Change Password</p>
        </div>  
    </a>

    <a href="<?= session()->get('user')['userType'] == 'vet_owner' || session()->get('user')['userType'] == 'admin' ? '/clinic/archives' : '/clinic/notif'?>" class="w-full h-auto rounded-lg flex items-center  hover px-2 py-2 gap-2 cursor-pointer">
        <div class="w-auto h-auto flex flex-col ">
            <i class="fa-solid fa-box-archive text-2xl text-neutral-600"></i>
        </div>
        <div class="w-auto h-auto flex flex-col ">
            <p>Manage Archives</p>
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
