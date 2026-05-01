<?= $this->extend('layouts/clinicLayout')?>
<?= $this->Section('content')?>

<div class="w-full h-screen flex justify-between relative font-medium">
    <?= $this->include('components/sidebar')?>
    <?= $this->include('components/clinic-nav-res')?>
    <div class="mainC w-full lg:w-[81%] h-[100dvh] bg-neutral-200 fixed top-0 right-0 duration-300 flex flex-col overflow-y-auto scr">
        <?= $this->include('components/clinicNav')?>

        <div class="w-full h-full px-3 md:px-5 flex flex-col gap-2 text-sm overflow-y-auto scr pb-4 pt-2">
            <div class="w-auto h-auto md:h-10 flex flex-col md:flex-row gap-2 items-center justify-between py-0.5 text-sm">
                <div class="w-auto h-10 md:h-full bg-white flex items-center justify-center rounded-lg text-xs md:text-sm flex-shrink-0 overflow-x-auto flex-nowrap">
                    <a href="/clinic/prodCat" class="<?= current_url() == base_url('/clinic/prodCat') ? 'bg-blue-900 text-white' : 'hover'?> font-medium justify-center rounded-lg px-3 h-full flex items-center">Products Category</a>
                    <a href="/clinic/products" class="<?= current_url() == base_url('/clinic/products') ? 'bg-blue-900 text-white' : 'hover'?> font-medium justify-center rounded-lg px-3 h-full flex items-center">Products</a>
                    <a href="/clinic/products-expiry" class="<?= current_url() == base_url('/clinic/products-expiry') ? 'bg-blue-900 text-white' : 'hover'?> font-medium justify-center px-3 h-full flex items-center rounded-lg">Stocks-in</a>
                    <a href="/clinic/products-sold" class="<?= current_url() == base_url('/clinic/products-sold') ? 'bg-blue-900 text-white' : 'hover'?> font-medium justify-center px-3 h-full flex items-center rounded-lg">Stocks-out</a>
                </div>

               <form action="/clinic/products/filterStock" method="post" class="w-full md:w-[50%] h-full flex items-center gap-1">
                    <?= csrf_field()?>
                    <div class="w-[90%] h-10 has-[input:focus]:border-blue-600 has-[input:focus]:border-2 flex items-center gap-1 bg-white px-2 rounded-full shadow-md">
                        <label for="date" class="text-xs text-slate-500 text-right" >Filter by Date Delivered:</label>
                       <input type="date" id="date" name="search" class="w-[60%] h-8 outline-none text-base">
                    </div>
                    
                    <button type="submit" class="bg-blue-600 w-16 h-8 rounded-full text-white hover:bg-blue-700 active:opacity-80 font-medium">Filter</button>

                </form>

                
                
            </div>
            <div class="w-full h-auto md:h-full bg-white rounded-xl shadow-lg px-3 text-sm overflow-y-auto scr pb-4">
                <div class="w-full h-auto flex items-center justify-between gap-4 py-4">
                        <h1 class="font-medium">Product Deliveries</h1>
                        <!-- searchbar here -->
                        <div class="w-[50%] h-10 border bg-slate-200 rounded-full has-[input:focus]:border-blue-600 has-[input:focus]:border-2 flex items-center px-4">
                            <input type="search" name="search"  onkeyup="myFunction()" class="searchbar py-1 px-1 w-full outline-none bg-slate-200" placeholder="Search here...." onkeyup="Search()" autofocus>
                            <i class="fa-solid fa-magnifying-glass"></i>
                        
                        </div>
                </div>
                <table class="myTable dataTable w-full display duration-300" >
                    <thead>
                        <tr class="text-left">
                            <th>Stocks added</th>
                            <th>Image</th>
                            <th>Product</th>
                            <th>Expiry Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm">
                        <?php 
                        if(!empty($stockins)):
                        foreach($stockins as $stock):
                            ?>
                        <tr class="">
                            <td class=""><?= esc($stock['stockinQTY'])?></td>
                            <td class="">
                                <img src="<?= esc($stock['prodImage']) == '' ? base_url('assets/prodDefault.png') : base_url('uploads/'.esc($stock['prodImage']))?>" alt="" class="w-5 h-5 rounded-full">
                            </td>
                            <td class=""><?= esc($stock['prodName'])?></td>
                            <td class=" text-green-500 font-semibold">
                                    <span class=" <?= esc($stock['stockinStatus']) == 'Good' ? 'bg-green-200 text-green-600' : 'bg-red-200 text-red-600'?> rounded-md text-center px-1"><?= esc($stock['stockinStatus'])?></span>
                            </td>
                            <td>
                                <a href="/clinic/products/manageProd?id=<?= esc($stock['prodID'])?>" ><button class="p-1 rounded-md text-xs bg-green-600 hover:bg-green-700 active:opacity-50 text-white"><i class="fa-solid fa-gear"></i> Manage</button></a>
                            </td>
                                
                        </tr>
                        <?php 
                        endforeach;
                        
                        ?>
                        <?php else:?>
                            <tr>
                                <td colspan="7" class="text-center">No deleveries found!</td>
                            </tr>
                        <?php endif;?>
                    </tbody>
                </table>
                <?php
                    if (!isset($_GET['search']) && isset($count_stocks)):
                        $page = isset($_GET['page']) ? (int) $_GET['page'] : 0;
                        if ($page < 0) $page = 0;
                        $total_pages = ceil($count_stocks / 10);
                        $display_page = $page + 1;
                    ?>
                    <div class="w-full h-auto flex items-center justify-between gap-1 py-4">
                        <h1>
                            Showing page <?= $display_page ?> of <?= $total_pages ?> (<?= $count_stocks ?> entries)
                        </h1>

                        <div class="w-auto flex items-center gap-1">
                            <!-- Previous -->
                            <?php if ($page > 0): ?>
                                <a href="/clinic/products-expiry?page=<?= $page - 1 ?>">
                                    <button class="px-2 py-1 text-blue-600 font-medium text-sm active:opacity-80 hover:text-black "><i class="fa-solid fa-chevron-left"></i> Previous </button>
                                </a>
                            <?php endif; ?>
                            <!-- Next -->
                            <?php if ($page < $total_pages - 1): ?>
                                <a href="/clinic/products-expiry?page=<?= $page + 1 ?>">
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


