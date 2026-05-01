<?= $this->extend('layouts/mainLayout')?>
<?= $this->section('content')?>
<?= $this->include('components/mainNav')?>
<?= $this->include('components/viewProd')?>
<div class="w-full h-auto flex flex-col">
    <div class="bg2 w-full h-[20rem] flex items-center justify-center px-10 z-10" style="background-image: url('<?= base_url()?>assets/imgs/ServicesBG.png');">
        <h1 class="text-white text-5xl md:text-7xl mt-24 text-center">Products</h1>
    </div>

    <div class="w-full h-auto px-5 lg:px-7 flex flex-col pb-10">
        <div class="w-full h-16 flex items-center justify-between ">
            <h1 class="hidden lg:inline text-base lg:text-xl font-medium">Filter Products</h1>

            <form action="/filter-prod" method="post" class="flex items-center gap-1 w-full lg:w-[80%]">
                    <?= csrf_field()?>

                    <div class="w-full h-10 border bg-white rounded-full has-[input:focus]:border-blue-600 has-[input:focus]:border-2 flex items-center pl-4 shadow-md">
                        <input type="search" name="search" class="searchbar py-1 px-1 w-full outline-none" placeholder="Search product here...." onkeyup="Search()" autofocus>
                        <button type="submit" class="bg-blue-800 w-16 h-full rounded-r-full hover:bg-blue-900 active:opacity-80">
                            <i class="fa-solid fa-magnifying-glass text-white"></i>
                        </button>
                        
                    </div>
                </form>
        </div>

        <div class="w-full h-auto flex flex-col lg:flex-row gap-12">
            <div class="w-full lg:w-2/12 h-auto mt-2 ">
                <div class="w-full h-auto flex flex-row lg:flex-col font-medium text-lg text-blue-800 overflow-x-auto">
                    <a href="/products" class="cursor-pointer hover:bg-neutral-200 py-2 px-2 <?= !isset($_GET['cat']) ? 'bg-neutral-200' : ''?>">All</a>
                    <?php 
                        if(!empty($prodCats)):
                            foreach ($prodCats as $prodCat):
                        ?>
                        <a href="/products?cat=<?= esc($prodCat['prodcatId'])?>" class="w-auto px-2 lg:w-full cursor-pointer hover:bg-neutral-200 py-2 <?= isset($_GET['cat']) && $_GET['cat'] == esc($prodCat['prodcatId']) ? 'bg-neutral-200' : ''?>"><?= esc($prodCat['prodType'])?></a>
                        <?php endforeach;
                        endif;?>
                </div>
            </div>

            <div class="con w-10/12 h-auto justify-center md:justify-start flex flex-wrap gap-4 overflow-y-auto pb-3">
                <?php 
                if(!empty($prods)):
                        foreach ($prods as $prod):
                ?>
                    
                    <div onclick=" editPop(<?= esc($prod['prodId'])?>)" class="prods w-[17rem] sm:w-[16rem] md:w-[14rem] lg:w-[12.5rem] h-[20rem] border bg-white rounded-2xl shadow-lg flex-shrink-0 hover:opacity-80 cursor-pointer" >
                        <div class="w-full h-4/6 ">
                            <img src="<?= $prod['prodImage'] != '' ? base_url('uploads/'.esc($prod['prodImage'])) : base_url('assets/prodDefault.png')?>" alt="" class="w-full h-full rounded-t-2xl">
                        </div>
                        <div class="w-full h-2/6 p-2 flex flex-col items-center justify-center bg-orange-50 rounded-b-2xl">
                            <h1 class="h1 font-medium text-center"> <?= esc($prod['prodName'])?></h1>
                            <p class="text-neutral-600">Php <?= esc($prod['prodPrice'])?></p>
                        </div>
                    </div>
                <?php   
                endforeach;?>
                <?php else:?>
                    <div class="w-full h-[10rem] flex items-center justify-center">
                        <h1>No products found!</h1>
                    </div>
                <?php endif;?>
            </div>

            
        </div>
            <?php
                if (!isset($_GET['search']) && !isset($_GET['cat']) && isset($count_of_prods)):
                    $page = isset($_GET['page']) ? (int) $_GET['page'] : 0;
                    if ($page < 0) $page = 0;
                    $total_pages = ceil($count_of_prods / 10);
                    $display_page = $page + 1;
                ?>
                <div class="w-full h-auto flex items-center justify-end gap-1 px-8 py-6">
                    
                    <div class="w-auto flex items-center gap-1">
                        <!-- Previous -->
                        <?php if ($page > 0): ?>
                            <a href="/products?page=<?= $page - 1 ?>">
                                <button class="px-2 py-1 text-blue-600 font-medium text-sm active:opacity-80 hover:text-black "><i class="fa-solid fa-chevron-left"></i> Previous </button>
                            </a>
                        <?php endif; ?>
                        <!-- Next -->
                        <?php if ($page < $total_pages - 1): ?>
                            <a href="/products?page=<?= $page + 1 ?>">
                                <button class="px-2 py-1 text-blue-600 font-medium text-sm active:opacity-80 hover:text-black ">Next <i class="fa-solid fa-chevron-right"></i></button>
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endif; ?>
    </div>
</div>

<script>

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

<?= $this->include('components/mainFooter')?>
<?= $this->endSection()?>