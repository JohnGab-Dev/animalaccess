<?= $this->extend('layouts/clinicLayout')?>
<?= $this->Section('content')?>

<div class="w-full h-screen flex justify-between relative font-medium">
    <?= $this->include('components/sidebar')?>
    <?= $this->include('components/clinic-nav-res')?>
    <?= $this->include('components/toastify')?>
    <div class="mainC w-full lg:w-[81%] h-[100dvh] bg-neutral-200 fixed top-0 right-0 duration-300 flex flex-col overflow-y-auto scr">
        <?= $this->include('components/clinicNav')?>
        <?= $this->include('components/addProduct')?>

        <div class="w-full h-full px-3 md:px-5 flex flex-col gap-2 text-sm overflow-y-auto scr pb-4 pt-2">
            <div class="w-auto h-auto md:h-10 flex flex-col md:flex-row gap-3 items-center justify-between py-0.5 text-sm">
                <div class="w-auto h-10 md:h-full text-xs md:text-sm bg-white flex items-center justify-center rounded-lg">
                    <a href="/clinic/prodCat" class="<?= current_url() == base_url('/clinic/prodCat') ? 'bg-blue-900 text-white' : 'hover'?> font-medium justify-center rounded-lg px-3 h-full flex items-center">Products Category</a>
                    <a href="/clinic/products" class="<?= current_url() == base_url('/clinic/products') ? 'bg-blue-900 text-white' : 'hover'?> font-medium justify-center rounded-lg px-3 h-full flex items-center">Products</a>
                    <a href="/clinic/products-expiry" class="<?= current_url() == base_url('/clinic/products-expiry') ? 'bg-blue-900 text-white' : 'hover'?> font-medium justify-center px-3 h-full flex items-center rounded-lg">Stocks-in</a>
                    <a href="/clinic/products-sold" class="<?= current_url() == base_url('/clinic/products-sold') ? 'bg-blue-900 text-white' : 'hover'?> font-medium justify-center px-3 h-full flex items-center rounded-lg">Stocks-out</a>
                </div>
                 <form action="/clinic/products/filterProd" method="post" class="flex flex-col md:flex-row items-center md:gap-1 w-full md:w-[50%] gap-2">
                    <?= csrf_field()?>
                    <div class="w-full md:w-[40%] h-10 has-[select:focus]:border-blue-600 has-[select:focus]:border-2 flex items-center gap-1 bg-white px-2 rounded-full shadow-md">
                        <label for="col" class="text-xs text-slate-500 text-right" >Search by:</label>
                        <select name="col" id="col" class="w-[80%] md:w-[60%] h-8 outline-none" >
                            <option value="Name">Name</option>
                            <option value="Type">Category</option>
                            <option value="Price">Price</option>
                            <option value="Status">Availability</option>
                        </select>
                    </div>
                    <div class="w-full md:w-[60%] h-10 border bg-white rounded-full has-[input:focus]:border-blue-600 has-[input:focus]:border-2 flex items-center pl-4 shadow-md">
                        <input type="search" name="search" class="searchbar py-1 px-1 w-full outline-none" placeholder="Search here...." onkeyup="Search()" autofocus>
                        <button type="submit" class="bg-blue-800 w-16 h-full rounded-r-full hover:bg-blue-900 active:opacity-80">
                            <i class="fa-solid fa-magnifying-glass text-white"></i>
                        </button>
                        
                    </div>
                </form>
            </div>  


            <div class="w-full h-auto md:h-full bg-white rounded-xl shadow-lg text-sm overflow-y-auto">
                
                <div class="w-full h-16 flex items-center justify-between sticky top-0 bg-white px-4">
                    <h1 class="text-xl">Products Lists</h1>
                    <button class="productPlus hover:bg-green-700 duration-300 px-2 py-1 bg-green-600 rounded-lg text-white font-medium active:opacity-50"><i class="fa-solid fa-plus"></i> Add Product</span></button>
                </div>
                <?php 
                if(!empty($products)): 
                    ?>
                <div class="con w-full h-auto flex flex-wrap gap-4 px-3 md:px-8">
                <?php 
                foreach($products as $product):
                    ?>
                    <div class="prods w-full md:w-[49%] h-auto md:h-48 rounded-xl border shadow-md flex p-3 gap-2 md:text-base">
                        <img src="<?= !empty($product['prodImage']) ? base_url('uploads/').$product['prodImage'] : base_url('assets/prodDefault.png') ?>" alt="" class="h-full w-5/12 rounded-xl">

                        <div class=" w-3/6 h-full flex flex-col justify-center gap-1 text-xs md:text-sm">
                            <h1 class="h1"><span class="text-slate-500">Name: </span><?= esc($product['prodName'])?></h1>
                            <h1 class=""><span class="text-slate-500">Category: </span> <?= esc($product['prodType'])?></h1>
                            <h1><span class="text-slate-500">Stocks: </span><?= esc($product['prodStock'])?><h1>
                            <h1><span class="text-slate-500">Price: </span>Php <?= number_format(esc($product['prodPrice']), 2, '.', ',')?>
                              </h1>
                            <h1><span class="text-slate-500">Status: </span> <span class="px-1 py-0.5 text-xs font-medium rounded-sm <?= esc($product['prodStatus']) == 'Good' ? 'bg-green-200' : 'bg-red-200'?>"><?= esc($product['prodStatus'])?></span> 
                              </h1>
                            <h1 class="">
                                
                                <div class="w-auto h-auto flex gap-1">
                                    <span class="text-slate-500">Action:</span>
                                    <a href="/clinic/products/manageProd?id=<?= $product['prodId']?>"><button class="p-1 rounded-md text-xs bg-green-600 hover:bg-green-700 active:opacity-50 text-white"><i class="fa-solid fa-gear"></i> Manage</button></a>
                                    <?php if(session()->get('user')['userType'] == 'vet_owner' || session()->get('user')['userType'] == 'admin'):?>
                                        <button onclick="warn(<?= esc($product['prodId'])?>)" class="p-1 rounded-md text-xs bg-red-600 hover:bg-red-700 active:opacity-50 text-white font-medium cursor-pointer"><i class="fa-solid fa-box-archive"></i> Archive</button>
                                    <?php endif;?>
                                </div>
                            </h1>   
                        </div>
                    </div>
                    <?php 
                    endforeach;
                    ?>
                    <?php
                            else:
                        ?>
                    <div class="w-full h-[20rem] flex items-center justify-center">
                        <h1 class="">No products found!</h1>
                    </div>
                    
                <?php 
                endif; 
                ?> 


            </div>

                <?php
                    if (!isset($_GET['search']) && isset($count_of_prods)):
                        $page = isset($_GET['page']) ? (int) $_GET['page'] : 0;
                        if ($page < 0) $page = 0;
                        $total_pages = ceil($count_of_prods / 10);
                        $display_page = $page + 1;
                    ?>
                    <div class="w-full h-auto flex items-center justify-between gap-1 px-8 py-6">
                        <h1>
                            Showing page <?= $display_page ?> of <?= $total_pages ?> (<?= $count_of_prods ?> entries)
                        </h1>

                        <div class="w-auto flex items-center gap-1">
                            <!-- Previous -->
                            <?php if ($page > 0): ?>
                                <a href="/clinic/products?page=<?= $page - 1 ?>">
                                    <button class="px-2 py-1 text-blue-600 font-medium text-sm active:opacity-80 hover:text-black "><i class="fa-solid fa-chevron-left"></i> Previous </button>
                                </a>
                            <?php endif; ?>
                            <!-- Next -->
                            <?php if ($page < $total_pages - 1): ?>
                                <a href="/clinic/products?page=<?= $page + 1 ?>">
                                    <button class="px-2 py-1 text-blue-600 font-medium text-sm active:opacity-80 hover:text-black ">Next <i class="fa-solid fa-chevron-right"></i></button>
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endif; ?>
        </div>
    </div>
</div>

<script>

function warn(n){
        Swal.fire({
            title: "Are you sure you want to hide this product?",
            showDenyButton: true,
            showCancelButton: false,
            confirmButtonText: "Yes",
            denyButtonText: `No, cancel it`
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = "/clinic/products/archiveProd?id=" + n;
            }
        });
    }

const Search = () => {
    var input, filter, container, products, prodName, i, txtValue;
    input = document.querySelector(".searchbar");
    filter = input.value.toUpperCase();
    container = document.querySelector(".con");
    products = container.querySelectorAll(".prods"); 

    for (i = 0; i < products.length; i++) {
        prodName = products[i].querySelector(".h1"); 
        
        if (prodName) { 
            txtValue = prodName.textContent || prodName.innerText;
            if (txtValue.toUpperCase().indexOf(filter) > -1) {
                products[i].style.display = ""; 
            } else {
                products[i].style.display = "none"; 
            }
        }
    }
};

</script>

<?= $this->endSection()?>


