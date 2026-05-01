<?= $this->extend('layouts/clinicLayout')?>
<?= $this->Section('content')?>

<div class="w-full h-screen flex justify-between relative font-medium">
    <?= $this->include('components/sidebar')?>
    <?= $this->include('components/clinic-nav-res')?> 
    <div class="mainC w-full lg:w-[81%] h-[100dvh] bg-neutral-200 fixed top-0 right-0 duration-300 flex flex-col overflow-y-auto scr">
        <?= $this->include('components/clinicNav')?>
        <?= $this->include('components/toastify')?>
        <?= $this->include('components/editservCat')?>
 
        <div class="w-full h-full px-3 md:px-5 flex flex-col gap-2 text-sm pb-4 pt-2 overflow-y-auto scr">
            <div class="w-auto h-10 flex items-center justify-center md:justify-between py-0.5 text-sm flex-shrink-0">
                <div class="w-auto h-full bg-white flex items-center justify-center rounded-lg ">
                    <a href="/clinic/servCat" class="<?= current_url() == base_url('/clinic/servCat') ? 'bg-blue-900 text-white' : 'hover'?> font-medium justify-center rounded-lg px-3 h-full flex items-center">Service Category</a>
                    
                    <a href="/clinic/services" class="<?= current_url() == base_url('/clinic/services') ? 'bg-blue-900 text-white' : 'hover'?> font-medium justify-center rounded-lg px-3 h-full flex items-center">Services</a>
                </div>
            </div>

            <div class=" w-full h-auto md:h-full bg-white rounded-xl flex flex-col shadow-lg px-3 text-sm pb-2">
                <div class="w-full h-[8rem] flex flex-col gap-4 py-4 border-b-2">
                    
                    <form action="/clinic/services/addservCat" method="post" class="w-full h-auto flex items-center gap-2">
                        <?= csrf_field()?>
                        <?php $errors = session('errors'); ?>
                        <div class="w-10/12 h-auto flex flex-col">
                            <label for="servType" class="text-sm">Service Type</label>
                            <input type="text" name="servType" id="servType" class=" w-full h-10 px-2 py-1 outline-none border border-neutral-400 focus:border-blue-600 focus:border-2 rounded-md" value="<?= old('servType')?>"> 
                        <?php 
                            if(isset($errors)):

                        ?>
                            <p class="text-red-500 text-xs w-full text-left leading-2"><?= $errors->getError('servType')?></p>
                        <?php
                            endif;
                        ?>
                        </div>
                        <?php session()->remove('errors'); ?>
                        <div class="w-2/12 h-auto">
                            <button type="submit" class="submit mt-4 w-full h-10 rounded-lg bg-green-600 text-white hover:bg-green-700 duration-300 text-sm font-medium active:opacity-80"><i class="fa-solid fa-plus"></i> <span class="hidden md:inline">Add Category</span></button>
                        </div>
                    </form>
                </div>
                <div class="w-full h-full overflow-y-auto scr flex flex-col gap-2 mt-2">
                    <div class="w-full h-auto flex flex-col md:flex-row items-center justify-between gap-2 md:gap-4">
                        <!-- searchbar here -->
                        <div class="w-full h-10 border bg-slate-200 rounded-full has-[input:focus]:border-blue-600 has-[input:focus]:border-2 flex items-center px-4">
                            <input type="search" name="search"  onkeyup="myFunction()" class="searchbar py-1 px-1 w-full outline-none bg-slate-200" placeholder="Search here...." onkeyup="Search()" autofocus>
                            <i class="fa-solid fa-magnifying-glass"></i>
                        
                        </div>
                    </div>
                    
                    <table class="dataTable w-full display duration-300 myTable" >
                        <thead>
                            <tr class="text-left">
                                
                                <th>Category</th>   
                                <th>Services under each category</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody class="text-sm">
                            <?php 
                            if(!empty($servCats)):
                            ?>
                            <?php 
                            foreach($servCats as $servCat):
                            ?>
                            <tr class="">
                            
                                <td class=""><?= esc($servCat['servType'])?></td>  
                                <td class="">
                                    <?php 
                                    $count = 0;
                                        if (!empty($services)):
                                            foreach ($services as $service):
                                                if ($servCat['servcatId'] == $service['servcatId']):  
                                                    $count += 1;
                                                endif;
                                            endforeach;
                                        endif;
                                            echo $count;                               ?>
                                </td>
                                <td class="text-base">
                                    <button onclick=" editPop(<?= esc($servCat['servcatId'])?>)" class="cursor-pointer p-1 rounded-md text-xs bg-blue-600 hover:bg-blue-700 active:opacity-50 text-white"><i class="fa-solid fa-pencil"></i> Edit</button>
                                </td>
                            </tr>
                            <?php 
                        endforeach;
                        ?>
                        <?php
                        else:
                            ?>
                            <tr>
                                <td colspan="6" class="text-center">No service categories yet!</td>
                            </tr>
                            <?php 
                        endif;
                        ?>
                        </tbody>
                    </table>
                </div>
                
                
            </div>
            
        </div>
    </div>
</div>

<script>

    function myFunction() {
        var input, filter, table, tbody, tr, td, i, j, txtValue, found;
        input = document.querySelector(".searchbar");
        filter = input.value.toUpperCase();
        table = document.querySelector(".myTable");
        tbody = table.getElementsByTagName("tbody")[0]; // only target tbody
        tr = tbody.getElementsByTagName("tr");

        // Loop through tbody rows
        for (i = 0; i < tr.length; i++) {
            td = tr[i].getElementsByTagName("td");
            found = false;

            // Loop through all cells in the row
            for (j = 0; j < td.length; j++) {
            if (td[j]) {
                txtValue = td[j].textContent || td[j].innerText;
                if (txtValue.toUpperCase().indexOf(filter) > -1) {
                found = true;
                break;
                }
            }
            }

            // Show row if any cell matches
            tr[i].style.display = found ? "" : "none";
        }
    }



</script>

<?= $this->endSection()?>


