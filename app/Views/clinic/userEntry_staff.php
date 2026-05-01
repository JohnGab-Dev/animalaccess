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
                <div class="w-auto h-10 md:h-full bg-white flex items-center justify-center rounded-lg">
                    <a href="/clinic/petowners" class="<?= current_url() == base_url('/clinic/petowners') ? 'bg-blue-900 text-white' : 'hover'?> font-medium justify-center rounded-lg px-3 h-full flex items-center">Pet Owners</a>
                    <a href="/clinic/staff" class="<?= current_url() == base_url('/clinic/staff') ? 'bg-blue-900 text-white' : 'hover'?> font-medium justify-center px-3 h-full flex items-center rounded-lg">Staffs</a>
                    <a href="/clinic/user-entries-petowners" class="<?= current_url() == base_url('/clinic/user-entries-petowners') || current_url() == base_url('/clinic/user-entries-staffs') ? 'bg-blue-900 text-white' : 'hover'?> font-medium justify-center rounded-lg px-3 h-full flex items-center">User Entries</a>
                </div>
                <form action="/clinic/filter/staff_entry" method="post" class="h-auto md:h-10 flex flex-col md:flex-row items-center gap-2 md:gap-1 w-full md:w-[60%]">
                    <?= csrf_field()?>
                    
                    <div class="w-full md:w-[35%] h-10 has-[select:focus]:border-blue-600 has-[select:focus]:border-2 flex items-center gap-1 bg-white px-2 rounded-full shadow-md">
                        <label for="col" class="text-xs text-slate-500 text-right">Search by:</label>
                        <select name="col" id="col" class="w-[80%] md:w-auto h-8 outline-none" >
                            <option value="Surname">Surname</option>
                            <option value="Fname">First Name</option>
                            <option value="Email">Email</option>
                        </select>
                    </div>

                    <div class="w-full md:w-[70%] h-10 border bg-white rounded-full has-[input:focus]:border-blue-600 has-[input:focus]:border-2 flex items-center pl-4 shadow-md">
                        <input type="search" name="search" class="searchbar py-1 px-1 w-full outline-none" placeholder="Search here...." onkeyup="Search()" autofocus>
                        <button type="submit" class="bg-blue-800 w-16 h-full rounded-r-full hover:bg-blue-900 active:opacity-80">
                            <i class="fa-solid fa-magnifying-glass text-white"></i>
                        </button>
                        
                    </div>
                </form>
            </div>

            <div class="w-full h-auto md:h-full bg-white rounded-xl shadow-lg px-3 text-sm overflow-y-auto scr py-4">
                <div class="w-auto h-auto flex items-center pb-2 text-blue-500">
                    <a href="/clinic/user-entries-petowners" class=" pt-1 px-2 hover:bg-slate-200">Pet owners</a>
                    <a href="/clinic/user-entries-staffs" class="underline pt-1 px-2 bg-slate-200">Staff</a>
                </div>
                <table class="dataTable w-full display duration-300" >
                    <thead>
                        <tr class="text-left">
                            <th>Fullname</th>
                            <th>Email</th>
                            <th>Status</th>
                            
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody class="contents text-sm">
                    <?php 
                        if(isset($staffs)):
                    ?>
                        <?php 
                           foreach($staffs as $staff):
                            ?>
                        <tr class="">
                            <td class="">
                                 <?php
                                    if($staff['staffMname'] != ''){
                                        echo esc($staff['staffSurname'].", ".$staff['staffFname']." ".$staff['staffMname'][0]);
                                    }else{
                                        echo esc($staff['staffSurname'].", ".$staff['staffFname']);
                                    }
                               ?>
                            </td>
                            <td class=""><?= esc($staff['userEmail'])?></td>
                            <td class=""><span class="p-0.5 rounded-sm bg-red-200 text-xs">Unverified</span></td>
                            <td class=" text-xs flex items-center gap-2">
                                <a href="/clinic/user-entries-staffs/accept?id=<?= $staff['userId']?>" class="rounded-md p-1 text-white bg-green-600 hover:bg-green-700 active:opacity-80"><i class="fa-solid fa-check"></i> Accept</a>
                                
                            </td>
                        </tr>
                        <?php 
                        endforeach
                    ;?> 
                    <?php
                        else:
                    ?>
                    <tr>
                        <td colspan="6" class="text-center">No staffs found!</td>
                    </tr>
                    <?php 
                        endif;
                    ?>
                    </tbody>
                </table>
            <?php
                if (!isset($_GET['search']) && isset($count_of_staffs)):
                    $page = isset($_GET['page']) ? (int) $_GET['page'] : 0;
                    if ($page < 0) $page = 0;
                    $total_pages = ceil($count_of_staffs / 10);
                    $display_page = $page + 1;
                ?>
                <div class="w-full h-auto flex items-center justify-between gap-1 mt-4">
                    <h1>
                        Showing page <?= $display_page ?> of <?= $total_pages ?> (<?= $count_of_staffs ?> entries)
                    </h1>
                    <div class="w-auto flex items-center gap-1">
                        <!-- Previous -->
                        <?php if ($page > 0): ?>
                            <a href="/clinic/user-entries-staffs?page=<?= $page - 1 ?>">
                                <button class="px-2 py-1 text-blue-600 font-medium text-sm active:opacity-80 hover:text-black "><i class="fa-solid fa-chevron-left"></i> Previous </button>
                            </a>
                        <?php endif; ?>
                        <!-- Next -->
                        <?php if ($page < $total_pages - 1): ?>
                            <a href="/clinic/user-entries-staffs?page=<?= $page + 1 ?>">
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

<?= $this->endSection()?>


