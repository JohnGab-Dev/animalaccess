<?= $this->extend('layouts/clinicLayout')?>
<?= $this->Section('content')?>

<div class="w-full h-screen flex justify-between relative font-medium">
    <?= $this->include('components/sidebar')?>
    <?= $this->include('components/clinic-nav-res')?>
    <?= $this->include('components/toastify')?>
    <div class="mainC w-full lg:w-[81%] h-[100dvh] bg-neutral-200 fixed top-0 right-0 duration-300 flex flex-col overflow-y-auto scr">
        <?= $this->include('components/clinicNav')?>
        <?= $this->include('components/addService')?>
        <?= $this->include('components/editServ')?>

        <div class="w-full h-full px-3 md:px-5 flex flex-col gap-2 text-sm pb-4 overflow-y-auto pt-2">
            <div class="w-auto h-auto md:h-10 flex flex-col md:flex-row gap-3 items-center justify-between py-0.5 text-sm ">
                <div class="w-auto h-10 md:h-full bg-white flex items-center justify-center rounded-lg">
                    <a href="/clinic/servCat" class="<?= current_url() == base_url('/clinic/products') ? 'bg-blue-900 text-white' : 'hover'?> font-medium justify-center rounded-lg px-3 h-full flex items-center">Service Category</a>
                    
                    <a href="/clinic/services" class="<?= current_url() == base_url('/clinic/services') ? 'bg-blue-900 text-white' : 'hover'?> font-medium justify-center rounded-lg px-3 h-full flex items-center">Services</a>
                </div>

                <form action="/clinic/services/filterServ" method="post" class="flex flex-col md:flex-row items-center gap-2 md:gap-1 w-full md:w-[60%]">
                    <?= csrf_field()?>
                    <div class="w-full md:w-[35%] h-10 has-[select:focus]:border-blue-600 has-[select:focus]:border-2 flex items-center gap-1 bg-white px-2 rounded-full shadow-md">
                        <label for="col" class="text-xs text-slate-500 text-right">Search by:</label>
                        <select name="col" id="col" class="w-[80%] md:w-auto h-8 outline-none" >
                            <option value="Name">Name</option>
                            <option value="Type">Category</option>
                            <option value="Status">Availability</option>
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

            <div class=" w-full h-auto md:h-full bg-white rounded-xl flex gap-2 shadow-lg px-3 text-sm py-2">

                <div class="w-full h-full overflow-y-auto scr flex flex-col gap-4">
                    <div class="flex items-center justify-between">
                        <h1 class="font-medium">All Services We Offer</h1>
                        <button class="servPlus hover:bg-green-700 duration-300 px-2 py-1 bg-green-600 rounded-lg text-white font-medium active:opacity-50"><i class="fa-solid fa-plus"></i> Add Services</button>
                    </div>
                    
                    <table class="dataTable w-full display duration-300">
                        <thead>
                            <tr class="text-left">
                                <th>Name</th>
                                <th>Category</th>
                                <th>Price Range(Php)</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody class="text-sm">
                            <?php 
                            if(!empty($services)):
                            ?>
                            <?php 
                            foreach($services as $service):
                            ?>
                            <tr class="">
                                <td class=""><?= esc($service['servName'])?></td>  
                                <td><?= esc($service['servType'])?></td>
                                <td class=""><?= esc($service['servPrice'])?></td>
                                <td class=" text-green-500 font-semibold">
                            <?php 
                                if($service['servStatus'] == 'Available'):
                                ?>
                                    <span class=" bg-green-200 text-green-600 rounded-md text-center px-1">Available</span>
                                    <?php 
                                else:
                                ?>
                                    <span class=" bg-red-200 text-red-600 rounded-md text-center px-1">Unavailable</span>
                                    <?php 
                                endif;
                                ?>
                                </td>
                                <td class="text-base">
                                    <button onclick=" editPop(<?= esc($service['servId'])?>)" class="cursor-pointer p-1 rounded-md text-xs bg-blue-600 hover:bg-blue-700 active:opacity-50 text-white"><i class="fa-solid fa-pencil"></i> Edit</button>
                                    <button onclick="warn(<?= esc($service['servId'])?>)" class="cursor-pointer p-1 rounded-md text-xs bg-red-600 hover:bg-red-700 active:opacity-50 text-white"><i class="fa-solid fa-box-archive"></i> Archive</button>
                            </tr>
                            <?php 
                        endforeach;
                        ?>
                        <?php
                            else:
                        ?>
                            <tr>
                                <td colspan="6" class="text-center">No services found!</td>
                            </tr>
                        <?php 
                        endif;
                        ?>
                        </tbody>
                    </table>
                <?php
                    if (!isset($_GET['search']) && isset($service_count)):
                        $page = isset($_GET['page']) ? (int) $_GET['page'] : 0;
                        if ($page < 0) $page = 0;
                        $total_pages = ceil($service_count / 10);
                        $display_page = $page + 1;
                    ?>
                    <div class="w-full h-auto flex items-center justify-between gap-1">
                        <h1>
                            Showing page <?= $display_page ?> of <?= $total_pages ?> (<?= $service_count ?> entries)
                        </h1>

                        <div class="w-auto flex items-center gap-1">
                            <!-- Previous -->
                            <?php if ($page > 0): ?>
                                <a href="/clinic/services?page=<?= $page - 1 ?>">
                                    <button class="px-2 py-1 text-blue-600 font-medium text-sm active:opacity-80 hover:text-black "><i class="fa-solid fa-chevron-left"></i> Previous </button>
                                </a>
                            <?php endif; ?>
                            <!-- Next -->
                            <?php if ($page < $total_pages - 1): ?>
                                <a href="/clinic/services?page=<?= $page + 1 ?>">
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
</div>

<script>

function warn(n){
        Swal.fire({
            title: "Are you sure you want to hide this service?",
            showDenyButton: true,
            showCancelButton: false,
            confirmButtonText: "Yes",
            denyButtonText: `No, cancel it`
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = "/clinic/services/archiveServ?id=" + n;
            }
        });
    }



</script>

<?= $this->endSection()?>


