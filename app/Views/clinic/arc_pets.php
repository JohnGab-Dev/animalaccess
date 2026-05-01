<?= $this->extend('layouts/clinicLayout')?>
<?= $this->Section('content')?>

<?= $this->include('components/toastify')?>
<nav class="w-full h-16 bg-white shadow-md flex items-center justify-between fixed top-0 px-4 md:px-10 lg:px-20 flex-shrink-0">
       
    <div class="w-auto h-auto flex items-center gap-2">
        <span class=" h-full flex items-center gap-1">
            <img src="<?= base_url('assets/aavc_logoB.png')?>" alt="" class="img-nav w-8 md:w-10"><h1></h1>
            <h1 class=" text-xl text-blue-600 font-semibold mt-2">animal access</h1>
        </span>
    </div>
    <a href="/clinic/dashboard"><button class="px-3 py-1 rounded-lg bg-black text-white hover:bg-neutral-700 duration-300 text-sm font-medium active:opacity-80"><i class="fa-solid fa-arrow-left"></i> <span class="hidden lg:inline">Back to Dashboard</span></button></a>
     
</nav>

<div class=" w-full h-screen flex flex-col md:flex-row items-center justify-center bg-neutral-200 pt-20 pb-4 px-3 lg:px-10 font-medium gap-2 md:gap-0">
    <?= $this->include('components/archiveNav')?>

    <div class="w-full lg:w-4/5 h-full border bg-white rounded-lg md:rounded-r-lg p-4 text-sm overflow-y-auto">
        <div class="w-full h-auto flex flex-col md:flex-row items-center justify-between pb-1">
            <h1 class="text-base py-1">Pets with Hidden Information</h1> 
            <div class="w-full md:w-[50%] h-10 border bg-slate-200 rounded-full has-[input:focus]:border-blue-600 has-[input:focus]:border-2 flex items-center px-4 flex-shrink-0">
                <input type="search" name="search"  onkeyup="myFunction()" class="searchbar py-1 px-1 w-full outline-none bg-slate-200" placeholder="Search here...." onkeyup="Search()" autofocus>
                <i class="fa-solid fa-magnifying-glass"></i>
            </div>
        </div>
        <table class="myTable dataTable w-full display duration-300" >
            <thead>
                <tr class="text-left">
                    <th>Pet</th>
                    <th>Owner</th>
                    <th>Birthday</th>
                    <th>Weight</th>
                    <th>Type</th>
                    <th>Breed</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody class="contents text-sm">
            <?php 
                if(!empty($pets)):
            ?>
                <?php 
                    foreach($pets as $pet):
                    ?>
                <tr class="">
                    <td class="">
                        <?= esc($pet['petName'])?>
                    </td>
                    <td class="">
                        <?php 
                            if($pet['ownerMname'] != ''){
                                echo esc($pet['ownerSurname'].", ".$pet['ownerFname']." ".$pet['ownerMname'][0]);
                            }else{
                                echo esc($pet['ownerSurname'].", ".$pet['ownerFname']);
                            }
                        ?>
                    </td>
                    <td class=""><?= date('F j, Y', strtotime(esc($pet['petBday'])))?></td>
                    <td class=""><?= esc($pet['petWeight'])?> kg</td>
                    <td class=""><?= esc($pet['petType'])?></td>
                    <td class=""><?= esc($pet['petBreed'])?></td>
                    <td class=" text-base flex items-center gap-1 flex-wrap">
                        
                        <button onclick="warn(<?= esc($pet['petId'])?>)" class="p-1 rounded-md text-xs bg-green-600 hover:bg-green-700 active:opacity-50 text-white"><i class="fa-solid fa-rotate-left"></i> Restore</button>

                        <button onclick="warnDel(<?= esc($pet['petId'])?>)" class="p-1 rounded-md text-xs bg-red-600 hover:bg-red-700 active:opacity-50 text-white"><i class="fa-solid fa-trash"></i> Delete</button>
                    </td>
                </tr>
                <?php 
                endforeach
            ;?> 
            <?php
                else:
            ?>
                <tr>
                    <td colspan="7" class="text-center">No pets hidden or disabled!</td>
                </tr>
            <?php 
                endif;
            ?>
            </tbody>
        </table>
        <?php
            if (!isset($_GET['search']) && isset($count_of_all)):
                $page = isset($_GET['page']) ? (int) $_GET['page'] : 0;
                if ($page < 0) $page = 0;
                $total_pages = ceil($count_of_all / 10);
                $display_page = $page + 1;
            ?>
            <div class="w-full h-auto flex items-center justify-between gap-1 mt-4">
                <h1>
                    Showing page <?= $display_page ?> of <?= $total_pages ?> (<?= $count_of_all ?> entries)
                </h1>
                <div class="w-auto flex items-center gap-1">
                    <!-- Previous -->
                    <?php if ($page > 0): ?>
                        <a href="/clinic/archives/pets?page=<?= $page - 1 ?>">
                            <button class="px-2 py-1 text-blue-600 font-medium text-sm active:opacity-80 hover:text-black "><i class="fa-solid fa-chevron-left"></i> Previous </button>
                        </a>
                    <?php endif; ?>
                    <!-- Next -->
                    <?php if ($page < $total_pages - 1): ?>
                        <a href="/clinic/archives/pets?page=<?= $page + 1 ?>">
                            <button class="px-2 py-1 text-blue-600 font-medium text-sm active:opacity-80 hover:text-black ">Next <i class="fa-solid fa-chevron-right"></i></button>
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<script>

        function myFunction() {
        var input, filter, table, tbody, tr, td, i, j, txtValue, found;
        input = document.querySelector(".searchbar");
        filter = input.value.toUpperCase();
        table = document.querySelector(".myTable");
        tbody = table.getElementsByTagName("tbody")[0]; 
        tr = tbody.getElementsByTagName("tr");

       
        for (i = 0; i < tr.length; i++) {
            td = tr[i].getElementsByTagName("td");
            found = false;

          
            for (j = 0; j < td.length; j++) {
            if (td[j]) {
                txtValue = td[j].textContent || td[j].innerText;
                if (txtValue.toUpperCase().indexOf(filter) > -1) {
                found = true;
                break;
                }
            }
            }
            tr[i].style.display = found ? "" : "none";
        }
    }
    function warn(n){
        Swal.fire({
            title: "Are you sure you want to restore this pet information?",
            showDenyButton: true,
            showCancelButton: false,
            confirmButtonText: "Yes",
            denyButtonText: `No, cancel it`
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = "/clinic/archives/restore-pet?id=" + n;
            }
        });
    }

    function warnDel(n){
        Swal.fire({
            title: "Are you sure you want to delete this pet?",
            showDenyButton: true,
            showCancelButton: false,
            confirmButtonText: "Yes",
            denyButtonText: `No, cancel it`
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = "/clinic/archive-pet/delete?id=" + n;
            }
        });
    }

</script>

<?= $this->endSection()?>