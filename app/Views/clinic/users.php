<?= $this->extend('layouts/clinicLayout')?>
<?= $this->Section('content')?>

<div class="w-full h-screen flex justify-between relative font-medium">
    <?= $this->include('components/sidebar')?>
    <?= $this->include('components/clinic-nav-res')?>
     <?= $this->include('components/toastify')?>
    <div class="mainC w-full lg:w-[81%] h-[100dvh] bg-neutral-200 fixed top-0 right-0 duration-300 flex flex-col overflow-y-auto scr">
        <?= $this->include('components/clinicNav')?>
        <div class="w-full h-full px-3 md:px-5 flex flex-col gap-2 text-sm overflow-y-auto scr pb-4 pt-2">
            <div class="w-auto h-auto md:h-10 flex flex-col md:flex-row gap-3 items-center justify-between py-0.5">
                <div class="w-auto h-10 md:h-full bg-white flex items-center justify-center rounded-lg ">
                    <a href="/clinic/petowners" class="<?= current_url() == base_url('/clinic/petowners') ? 'bg-blue-900 text-white' : 'hover'?> font-medium justify-center rounded-lg px-3 h-full flex items-center">Pet Owners</a>
                    <?php if(session()->get('user')['userType'] == 'vet_owner' || session()->get('user')['userType'] == 'admin'):?>
                    <a href="/clinic/staff" class="<?= current_url() == base_url('/clinic/staff') ? 'bg-blue-900 text-white' : 'hover'?> font-medium justify-center px-3 h-full flex items-center rounded-lg">Staffs</a>
                    <?php endif;?>
                    <a href="/clinic/user-entries-petowners" class="<?= current_url() == base_url('/clinic/user-entries-petowners') ||  current_url() == base_url('/clinic/user-entries-staffs') ? 'bg-blue-900 text-white' : 'hover'?> font-medium justify-center rounded-lg px-3 h-full flex items-center">User Entries</a>
                </div>

                <form action="/clinic/filter" method="post" class="flex flex-col md:flex-row items-center gap-2 md:gap-1 w-full md:w-[60%]">
                    <?= csrf_field()?>
                    
                    <div class="w-full md:w-[35%] h-10 has-[select:focus]:border-blue-600 has-[select:focus]:border-2 flex items-center bg-white px-2 rounded-full shadow-md">
                        <label for="col" class="text-xs text-slate-500 text-right">Search by:</label>
                        <select name="col" id="col" class="w-[80%] md:w-auto h-8 outline-none" >
                            <option value="Surname">Surname</option>
                            <option value="Fname">First Name</option>
                            <option value="Email">Email</option>
                            <option value="Cpnum">Contact</option>
                            <option value="Address">Address</option>
                        </select>
                    </div>

                    <div class="w-full md:w-[70%] h-10 border bg-white rounded-full has-[input:focus]:border-blue-600 has-[input:focus]:border-2 flex items-center pl-4 shadow-md">
                        <input type="search" name="search" class="searchbar py-1 px-1 w-full outline-none" placeholder="Search here...." autofocus>
                        <button type="submit" class="bg-blue-800 w-16 h-full rounded-r-full hover:bg-blue-900 active:opacity-80">
                            <i class="fa-solid fa-magnifying-glass text-white"></i>
                        </button>
                        
                    </div>
                </form>
                
            </div>

            <div class="w-full h-auto md:h-full bg-white rounded-xl shadow-lg px-3 text-sm overflow-y-auto scr py-4">
                <table class="dataTable w-full display duration-300" >
                    <thead>
                        <tr class="text-left">
                            <th>Fullname</th>
                            <th>No. of Pets</th>
                            <th>Email</th>
                            <th>Contact No.</th>
                            <th>Address</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody class="contents text-sm">
                    <?php 
                        if(!empty($petowners)):
                    ?>
                        <?php 
                            foreach($petowners as $petowner):
                            ?>
                        <tr class="">
                            <td class="">
                                <?php 
                                    if($petowner['ownerMname'] != ''){
                                        echo esc($petowner['ownerSurname'].", ".$petowner['ownerFname']." ".$petowner['ownerMname'][0]);
                                    }else{
                                        echo esc($petowner['ownerSurname'].", ".$petowner['ownerFname']);
                                    }
                                ?>
                            </td>
                            <td class="">
                                <?php
                                    $count = 0;
                                if(isset($pets)):
                                    foreach($pets as $pet):
                                        if($pet['ownerId'] == $petowner['ownerId']):
                                            $count+=1;
                                        endif;
                                    endforeach;
                                endif;
                                    echo $count;
                                ?>
                            </td>
                            <td class=""><?= esc($petowner['userEmail'])?></td>
                            <td class=""><?= esc($petowner['ownerCpnum'])?></td>
                            <td class=""><?= esc($petowner['ownerAddress'])?></td>
                            <td class=" flex items-center gap-2 flex-wrap">
                                <a href="/clinic/manage-petowners?id=<?= esc($petowner['ownerId'])?>"> <button class="p-1 rounded-md text-xs bg-green-600 hover:bg-green-700 active:opacity-50 text-white"><i class="fa-solid fa-gear"></i> Manage</button></a>
                                <?php if(session()->get('user')['userType'] == 'vet_owner' || session()->get('user')['userType'] == 'admin'):?>
                                <button onclick="warn(<?= esc($petowner['userId'])?>)" class="del p-1 rounded-md text-xs bg-red-600 hover:bg-red-700 active:opacity-50 text-white"><i class="fa-solid fa-box-archive"></i> Archive</button>
                                <?php endif;?>
                            </td>
                        </tr>
                        <?php 
                        endforeach
                    ;?> 
                    <?php
                        else:
                    ?>
                    <tr>
                        <td colspan="6" class="text-center">No petowners found!</td>
                    </tr>
                    <?php 
                        endif;
                    ?>

                    </tbody>
                </table>
               <?php
                    if (!isset($_GET['search']) && isset($count_of_owners)):
                        $page = isset($_GET['page']) ? (int) $_GET['page'] : 0;
                        if ($page < 0) $page = 0;
                        $total_pages = ceil($count_of_owners / 10);
                        $display_page = $page + 1;
                    ?>
                    <div class="w-full h-auto flex items-center justify-between gap-1 mt-4">
                        <h1>
                            Showing page <?= $display_page ?> of <?= $total_pages ?> (<?= $count_of_owners ?> entries)
                        </h1>

                        <div class="w-auto flex items-center gap-1">
                            <!-- Previous -->
                            <?php if ($page > 0): ?>
                                <a href="/clinic/petowners?page=<?= $page - 1 ?>">
                                    <button class="px-2 py-1 text-blue-600 font-medium text-sm active:opacity-80 hover:text-black "><i class="fa-solid fa-chevron-left"></i> Previous </button>
                                </a>
                            <?php endif; ?>
                            <!-- Next -->
                            <?php if ($page < $total_pages - 1): ?>
                                <a href="/clinic/petowners?page=<?= $page + 1 ?>">
                                    <button class="px-2 py-1 text-blue-600 font-medium text-sm active:opacity-80 hover:text-black ">Next <i class="fa-solid fa-chevron-right"></i></button>
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php endif; ?>

            </div>
        </div>
    </div>
</div>
<script>
    window.addEventListener("load", () => {
        fetch("/clinic/expiry-scan")
            .then(res => res.json())
            .then(data => console.log(data))
            .catch(err => console.error("Notification send failed", err));
        });

    function warn(n){
        Swal.fire({
            title: "Are you sure you want to hide and disable this account?",
            showDenyButton: true,
            showCancelButton: false,
            confirmButtonText: "Yes",
            denyButtonText: `No, cancel it`
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = "/clinic/petowners/arhive-petowner?id=" + n;
            }
        });
    }

</script>

<?= $this->endSection()?>


