<?= $this->extend('layouts/clinicLayout')?>
<?= $this->Section('content')?>

<div class="w-full h-screen flex justify-between relative font-medium">
    <?= $this->include('components/sidebar')?>
    <?= $this->include('components/clinic-nav-res')?>
    <?= $this->include('components/toastify')?>
    <div class="mainC w-full lg:w-[81%] h-[100dvh] bg-neutral-200 fixed top-0 right-0 duration-300 flex flex-col overflow-y-auto scr">
        <?= $this->include('components/clinicNav')?>
        <div class="w-full h-full px-3 md:px-5 flex flex-col gap-2 text-sm overflow-y-auto scr pt-2 pb-4">
            <div class="w-auto h-auto md:h-10 flex flex-col md:flex-row items-center justify-between">
                <h1 class="font-medium text-lg">Pet History</h1>

                <form action="/clinic/filter/pet-record" method="post" class="w-full md:w-[40%] h-full flex items-center gap-1">
                    <?= csrf_field()?>
                    <div class="w-[90%] h-10 has-[input:focus]:border-blue-600 has-[input:focus]:border-2 flex items-center gap-1 bg-white px-2 rounded-full shadow-md">
                        <label for="date" class="text-xs text-slate-500 w-[40%]" >Filter by Date:</label>
                       <input type="date" id="date" name="date" class="w-[80%] h-8 outline-none text-base">
                    </div>
                    
                    <button type="submit" class="bg-blue-600 w-16 h-8 rounded-full text-white hover:bg-blue-700 active:opacity-80 font-medium">Filter</button>

                </form>
            </div>

            <div class="w-full h-auto md:h-full bg-white rounded-xl shadow-lg px-3 text-sm flex gap-2 ">
                <div class="w-full h-full overflow-y-auto scr">
                    <div class="w-full h-auto flex flex-col md:flex-row items-center justify-between py-2">
                        <h1>Pet records as of <?= isset($_GET['date']) ? date('F j, Y', strtotime($_GET['date'])) : date('F j, Y')?></h1>
                        <div class="w-full md:w-[40%] h-10 border bg-slate-200 rounded-full has-[input:focus]:border-blue-600 has-[input:focus]:border-2 flex items-center px-4">
                            <input type="search" class="searchbar py-1 px-1 w-full bg-slate-200 outline-none" placeholder="Search here...." onkeyup="myFunction()" autofocus>
                            <i class="fa-solid fa-magnifying-glass"></i>
                        </div>
                    </div>
                    <table class="myTable dataTable w-full display duration-300 ">
                        <thead>
                            <tr class="text-left">
                                <th>Date</th>
                                <th>Pet owner</th>
                                <th>Pet</th>
                                <th>Service Availed</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody class="text-sm">
                        
                            <?php 
                                if(!empty($servs)):
                                foreach($servs as $serv):
                                ?>
                            <tr class="">
                                <?php 
                                    $date_created = date('F j, Y - g:i A', strtotime(esc($serv['date_created'])))
                                ?>
                                <td class=""><?= $date_created?></td>
                                <td class="">
                                        <?php 
                                        if($serv['ownerMname'] == ''){
                                            echo esc($serv['ownerSurname'].", ".$serv['ownerFname']);
                                        }else{
                                            echo esc($serv['ownerSurname'].", ".$serv['ownerFname']." ".$serv['ownerMname'][0].". ");
                                        }
                                        ?>
                                </td>
                                <td class="">
                                       <?= esc($serv['petName'])?>
                                </td>
                                <td class=""><?= esc($serv['servName'])?></td>
                                <td class=" text-base flex items-center gap-2">
                                    <a href="/clinic/pet-record?id=<?= esc($serv['histId'])?>"><button class="p-1 rounded-md text-xs bg-neutral-600 hover:bg-neutral-700 active:opacity-50 text-white"><i class="fa-solid fa-eye"></i> View</button></a>
                                </td>
                            </tr> 
                            <?php endforeach;?> 
                                    
                            <?php 
                                else:
                            ?>
                                <td colspan="5" class="text-center">No records found.</td>
                            <?php endif;?>
                        </tbody>
                    </table>

                    <?php
                    if (!isset($_GET['date']) && isset($count_servcon)):
                        $page = isset($_GET['page']) ? (int) $_GET['page'] : 0;
                        if ($page < 0) $page = 0;
                        $total_pages = ceil($count_servcon / 10);
                        $display_page = $page + 1;
                    ?>
                    <div class="w-full h-auto flex items-center justify-between gap-1 py-4">
                        <h1>
                            Showing page <?= $display_page ?> of <?= $total_pages ?> (<?= $count_servcon ?> entries)
                        </h1>

                        <div class="w-auto flex items-center gap-1">
                            <!-- Previous -->
                            <?php if ($page > 0): ?>
                                <a href="/clinic/pet-records?page=<?= $page - 1 ?>">
                                    <button class="px-2 py-1 text-blue-600 font-medium text-sm active:opacity-80 hover:text-black "><i class="fa-solid fa-chevron-left"></i> Previous </button>
                                </a>
                            <?php endif; ?>
                            <!-- Next -->
                            <?php if ($page < $total_pages - 1): ?>
                                <a href="/clinic/pet-records?page=<?= $page + 1 ?>">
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


