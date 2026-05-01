<?= $this->extend('layouts/clinicLayout')?>
<?= $this->Section('content')?>

<div class="w-full h-screen flex justify-between relative font-medium">
    <?= $this->include('components/sidebar')?>
    <?= $this->include('components/clinic-nav-res')?>
    <?= $this->include('components/toastify')?>
    <div class="mainC w-full lg:w-[81%] h-[100dvh] bg-neutral-200 fixed top-0 right-0 duration-300 flex flex-col overflow-y-auto scr">
        <?= $this->include('components/clinicNav')?>
        <?= $this->include('components/viewseller')?>

        <div class="w-full h-full px-3 md:px-5 flex flex-col gap-2 text-sm overflow-y-auto pb-4 pt-2 scr">
            <div class="w-auto h-auto md:h-10 flex flex-col md:flex-row gap-2 items-center justify-between py-0.5 text-sm">
                <div class="w-auto h-10 md:h-full text-xs md:text-sm bg-white flex items-center justify-center rounded-lg flex-shrink-0">
                    <a href="/clinic/prodCat" class="<?= current_url() == base_url('/clinic/prodCat') ? 'bg-blue-900 text-white' : 'hover'?> font-medium justify-center rounded-lg px-3 h-full flex items-center">Products Category</a>
                    <a href="/clinic/products" class="<?= current_url() == base_url('/clinic/products') ? 'bg-blue-900 text-white' : 'hover'?> font-medium justify-center rounded-lg px-3 h-full flex items-center">Products</a>
                    <a href="/clinic/products-expiry" class="<?= current_url() == base_url('/clinic/products-expiry') ? 'bg-blue-900 text-white' : 'hover'?> font-medium justify-center px-3 h-full flex items-center rounded-lg">Stocks-in</a>
                    <a href="/clinic/products-sold" class="<?= current_url() == base_url('/clinic/products-sold') ? 'bg-blue-900 text-white' : 'hover'?> font-medium justify-center px-3 h-full flex items-center rounded-lg">Stocks-out</a>
                </div>

                <form action="/clinic/products/filterDate" method="post" class="w-full md:w-[50%] h-full flex items-center gap-1">
                    <?= csrf_field()?>
                    <div class="w-[90%] h-10 has-[input:focus]:border-blue-600 has-[input:focus]:border-2 flex items-center gap-1 bg-white px-2 rounded-full shadow-md">
                        <label for="date" class="text-xs text-slate-500 text-right w-[40%]" >Filter by Date checked out:</label>
                       <input type="date" id="date" name="date" class="w-[60%] h-8 outline-none text-base">
                    </div>
                    
                    <button type="submit" class="bg-blue-600 w-16 h-8 rounded-full text-white hover:bg-blue-700 active:opacity-80 font-medium">Filter</button>

                </form>
                
            </div>


            <div class="w-full h-auto md:h-full rounded-xl text-sm flex gap-2 flex-col md:flex-row">
                <div class="w-full md:w-[50%] h-[80vh] md:h-full flex flex-col border-r py-2 px-2 overflow-y-auto gap-4 bg-white rounded-lg shadow-lg relative">
                    <h1 class="font-medium text-base">Record sold or used items</h1>
                    <form action="/clinic/products/filterProducts" method="post" class="flex flex-col md:flex-row items-center gap-2 md:gap-1 w-full">
                        <?= csrf_field()?>
                        <div class="w-full md:w-[30%] h-10 has-[select:focus]:border-blue-600 has-[select:focus]:border-2 flex items-center gap-1 bg-slate-200 px-2 rounded-full shadow-md">
                            <label for="col" class="text-xs text-slate-500 text-right" >Filter:</label>
                            <select name="col" id="col" class="w-[80%] md:w-[60%] h-8 outline-none bg-slate-200" >
                                <option value="Name">Name</option>
                                <option value="Type">Category</option>
                                <option value="Price">Price</option>
                            </select>
                        </div>
                        <div class="w-full md:w-[70%] h-10 border bg-slate-200 rounded-full has-[input:focus]:border-blue-600 has-[input:focus]:border-2 flex items-center pl-4 shadow-md">
                            <input type="search" name="search" class=" py-1 px-1 w-full outline-none bg-slate-200" placeholder="Search here...." onkeyup="Search()" autofocus>
                            <button type="submit" class="bg-blue-800 w-16 h-full rounded-r-full hover:bg-blue-900 active:opacity-80">
                                <i class="fa-solid fa-magnifying-glass text-white"></i>
                            </button>
                            
                        </div>
                    </form>
                    <?php
                        session()->remove('errors'); 
                    ?>

                    <table class="dataTable w-full display duration-300">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Stock</th>
                                <th>Price</th>
                                <th>QTY</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                                if(!empty($prods)):
                                    foreach($prods as $prod):
                            ?>
                            <tr>
                                <td><?= esc($prod['prodName'])?></td>
                                <td><?= esc($prod['prodStock'])?></td>
                                <td>P<?= esc($prod['prodPrice'])?></td>
                                <td>
                                    <form action="/clinic/products/checkout?id=<?= $prod['prodId']?>" method="post">
                                        <?= csrf_field()?>
                                        <input type="number" name="qty" id="qty" max="<?= esc($prod['prodStock'])?>" class=" w-[4rem] p-1 text-xs outline-none focus:border-blue-500 border-2 border-neutral-400 bg-neutral-100 rounded-md" value="" placeholder="QTY"> 
                                </td>
                                <td>
                                        <button type="submit" class="submit px-1 rounded-sm bg-green-600 text-white hover:bg-green-700 duration-300 text-sm">Checkout</button>
                                    </form>
                                </td>
                            </tr>
                            <?php endforeach;?>
                            <?php else:?>
                                <tr>
                                    <td colspan="7" class="text-center">Search for products first</td>
                                </tr>
                            <?php endif;?>
                            <?php ?>
                        </tbody>
                    </table>
                    <?php if(session()->has('serv')):?>
                        <div class="w-full border h-20 sticky bottom-0 z-20 left-0 right-0 p-2 text-xs shadow-lg bg-white rounded-lg">
                            <h1><span class="text-red-600">*</span>Note: If done adding product used in a service conducted, click done button below.</h1>
                            <a href="/clinic/pet-record?id=<?= session()->get('serv')['histId']?>"><button type="submit" class="shadow-lg hover:bg-green-700 duration-300 px-4 py-1 bg-green-600 rounded-lg text-white font-medium active:opacity-50 float-end text-base"><i class="fa-solid fa-check-to-slot"></i> Done Recording</button></a>
                        </div>
                    <?php endif;?>

                </div>
                <div class="w-full md:w-[50%] h-[80vh] md:h-full p-2 overflow-y-auto flex flex-col gap-2 bg-white rounded-lg shadow-lg flex-shrink-0">
                    <h1 class="font-medium text-base">History of stocks sold or used </h1>
                    <!-- searchbar here -->
                        <div class="w-full h-10 border bg-slate-200 rounded-full has-[input:focus]:border-blue-600 has-[input:focus]:border-2 flex items-center px-4">
                            <input type="search" onkeyup="myFunction()" class="searchbar py-1 px-1 w-full outline-none bg-slate-200" placeholder="Search here...." onkeyup="Search()" autofocus>
                            <i class="fa-solid fa-magnifying-glass"></i>
                        
                        </div>
                    <table class="myTable dataTable w-full display duration-300 " >
                        <thead>
                            <tr class="text-left">
                                <th>Date </th>
                                <th>Product</th>
                                <th>QTY</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody class="text-sm">
                            <?php
                             if(!empty($prodouts)):
                            ?>
                                <?php
                                 foreach($prodouts as $prodout):
                                ?>
                            <tr>
                                <td>
                                    <?php 
                                        $date_sold = $prodout['date_created'];
                                        $date_sold = date("m/d/Y", strtotime($date_sold));
                                        echo esc($date_sold);
                                    ?>
                                </td>
                                
                                <td><?= esc($prodout['prodName'])?></td>
                                <td><?= esc($prodout['stockoutQTY'])?></td>
                                <td class="flex items-center gap-1 flex-wrap">
                                    <button type="button" onclick="warn(<?= esc($prodout['stockoutId'])?>)" class="p-1 rounded-md text-xs bg-red-600 hover:bg-red-700 active:opacity-50 text-white"><i class="fa-solid fa-arrow-rotate-left"></i> Return</button>

                                     <button type="button" onclick="editPop(<?= esc($prodout['stockoutId'])?>)" class=" p-1 rounded-md text-xs bg-neutral-600 hover:bg-neutral-700 active:opacity-50 text-white"><i class="fa-solid fa-eye"></i> View</button>
                                </td>
                                    
                            </tr>
                                <?php
                             endforeach;
                            ?>
                            <?php else:?>
                            <tr>
                                <td colspan="7" class="text-center">No checked out items!</td>
                            </tr>
                            <?php 
                        endif;
                        ?>
                            
                        </tbody>
                    </table>

                    <?php
                    if (!isset($_GET['date']) && isset($out_count)):
                        $page = isset($_GET['page']) ? (int) $_GET['page'] : 0;
                        if ($page < 0) $page = 0;
                        $total_pages = ceil($out_count / 10);
                        $display_page = $page + 1;
                    ?>
                    <div class="w-full h-auto flex items-center justify-between gap-1 py-4">
                        <h1>
                            Showing page <?= $display_page ?> of <?= $total_pages ?> (<?= $out_count ?> entries)
                        </h1>

                        <div class="w-auto flex items-center gap-1">
                            <!-- Previous -->
                            <?php if ($page > 0): ?>
                                <a href="/clinic/products-sold?page=<?= $page - 1 ?>">
                                    <button class="px-2 py-1 text-blue-600 font-medium text-sm active:opacity-80 hover:text-black "><i class="fa-solid fa-chevron-left"></i> Previous </button>
                                </a>
                            <?php endif; ?>
                            <!-- Next -->
                            <?php if ($page < $total_pages - 1): ?>
                                <a href="/clinic/products-sold?page=<?= $page + 1 ?>">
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

    function warn(n){
            Swal.fire({
                title: "This action was meant only for returning products... Would you like to continue?",
                showDenyButton: true,
                showCancelButton: false,
                confirmButtonText: "Yes",
                denyButtonText: `No, cancel it`
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = "/clinic/products/returnProd?id=" + n;
                }
            });
        }


</script>


<?= $this->endSection()?>


