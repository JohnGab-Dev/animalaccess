<?= $this->extend('layouts/clinicLayout')?>
<?= $this->Section('content')?>

<div class="w-full h-screen flex justify-between relative font-medium">
    <?= $this->include('components/sidebar')?>
    <?= $this->include('components/clinic-nav-res')?>
    <?= $this->include('components/toastify')?>
    <div class="mainC w-full lg:w-[81%] h-[100dvh] bg-neutral-200 fixed top-0 right-0 duration-300 flex flex-col overflow-y-auto scr">
        <?= $this->include('components/clinicNav')?>
        <?= $this->include('components/addStock')?>
        <?= $this->include('components/editProduct')?>
        <?= $this->include('components/editStock')?>

        <div class="w-full h-full px-3 md:px-5 flex flex-col gap-2 overflow-y-auto scr pb-4 pt-2">
            <div class="w-auto h-auto md:h-10 flex items-center justify-between py-0.5 text-sm">
                <div class="w-auto h-10 md:h-full flex items-center justify-center rounded-full gap-2 px-1">
                    <a href="/clinic/products" class=" font-medium hover:text-blue-700 duration-300">Products</a> 
                    <span> <i class="fa-solid fa-chevron-right"></i> </span>
                    <p class=" font-medium" ><?= esc($product['prodName'])?></p> 
                </div>
                <div class="w-auto h-full flex items-center gap-3 relative">

                    <span class="openOp bg-blue-900 shadow-md active:opacity-50 text-white cursor-pointer font-semibold hover:bg-blue-950 px-2 py-1 rounded-full">
                        Options <i class="fa-solid fa-chevron-down"></i>
                    </span>

                        <div class="options w-64 h-5/5 hidden flex-col bg-white rounded-lg shadow-md z-30 absolute top-[2rem] right-[-0.5rem] p-2">
                            
                            
                            <span class="stockPlus w-full h-auto rounded-lg flex items-center  hover px-2 py-2 gap-2 cursor-pointer">
                                <div class="w-auto h-auto flex flex-col ">
                                    <i class="fa-solid fa-plus text-2xl text-green-600"></i>
                                </div>
                                <div class="w-auto h-auto flex flex-col ">
                                    <p>Add Stock</p>
                                </div>  
                            </span>
                            <?php if(session()->get('user')['userType'] == 'vet_owner' || session()->get('user')['userType'] == 'admin'):?>
                            <span class="editProduct w-full h-auto rounded-lg flex items-center  hover px-2 py-2 gap-2 cursor-pointer">
                                <div class="w-auto h-auto flex flex-col ">
                                    <i class="fa-solid fa-pencil text-2xl text-blue-600"></i>
                                </div>
                                <div class="w-auto h-auto flex flex-col ">
                                    <p>Edit Information</p>
                                </div>  
                            </span>
                            <?php endif;?> 
                           
                        </div>
                </div>
            </div>

            <div class=" w-full h-auto md:h-full bg-white rounded-xl shadow-lg px-3 text-sm overflow-y-auto scr py-4 flex flex-col md:flex-row gap-2">
                <div class="w-full md:w-3/12 h-auto md:h-full flex flex-col items-center gap-2  px-2">
                    <h1 class="w-full text-left font-medium">Product</h1>
                    <img src="<?= $product['prodImage'] != '' ? base_url('uploads/'.$product['prodImage']) : base_url('assets/prodDefault.png')?>" alt="" class="w-4/5 h-2/5">
                    <h1 class="text-lg font-semibold text-center"><?= esc($product['prodName'])?></h1>
                    <h1 class="w-full text-left mt-2"><span class="font-medium text-slate-500">Price: </span> Php <?= number_format(esc($product['prodPrice']), 2, '.', ',')?></h1>
                    <h1 class="w-full text-left"><span class="font-medium text-slate-500">Stock Status: </span> <span class="px-1 rounded-sm <?= esc($product['prodStatus']) == 'Good' ? 'bg-green-200' : 'bg-red-200'?>"><?= $product['prodStatus']?></span></h1>
                    <h1 class="w-full text-left font-medium text-slate-500">Description: </h1>

                    <?php
                        $maxLength = 100;
                        if (strlen($product['prodDesc']) > $maxLength) {
                            $text = substr($product['prodDesc'], 0, $maxLength) . '...';
                        }else{
                            $text = $product['prodDesc'];
                        }
                        ?>
                    <h1 class="w-full text-left"><?= esc($text)?></h1>
                </div>

                <div class="w-full md:w-9/12 h-auto md:h-full flex flex-col ">
                    <h1 class="w-full text-left font-medium mb-2">Summary</h1>
                    <div class="w-full h-auto md:h-1/5 flex flex-col md:flex-row gap-2 md:gap-4">
                        <div class="w-full md:w-1/3 h-auto md:h-full shadow bg-red-300 rounded-2xl p-2 flex items-center gap-2">
                            <div class="w-3/6 h-auto md:h-full flex flex-col items-center justify-center">
                                <h1 class="text-sm text-center font-medium">Total <br> Stocks</h1>
                            </div>
                            <div class="w-3/6 h-auto md:h-full flex flex-col items-center justify-center">
                                <h1 class="text-5xl"><?= esc($product['prodStock']) ?? 0?></h1>
                            </div>
                            
                        </div>
                        <div class="w-full md:w-1/3 h-auto md:h-full shadow bg-blue-300 rounded-2xl p-2 flex items-center gap-2">
                            <div class="w-3/6 h-full flex flex-col items-center justify-center">
                                <h1 class="text-sm text-center font-medium">Last Batch of <br> Stocks in</h1>
                            </div>
                            <div class="w-3/6 h-full flex flex-col items-center justify-center">
                                <h1 class="text-5xl"><?= isset($newerStock['stockinQTY']) ? esc($newerStock['stockinQTY']) : '0' ?></h1>
                            </div>
                            
                        </div>

                        <div class="w-full md:w-1/3 h-auto md:h-full shadow bg-orange-300 rounded-2xl p-2 flex items-center gap-2">
                            <div class="w-3/6 h-full flex flex-col items-center justify-center">
                                <h1 class="text-sm text-center font-medium">Stocks to <br> Expire</h1>
                            </div>
                            <div class="w-3/6 h-full flex flex-col items-center justify-center">
                                <h1 class="text-5xl"><?= esc($stocks_to_expire['Eqty']) ?? 0?></h1>
                            </div>
                            
                        </div>


                    </div>
                    <div class="w-full h-[80vh] md:h-4/5 overflow-y-auto scr text-xs">
                        <table class="dataTable w-full display duration-300" id="myTable">
                            <thead>
                                <tr class="text-left">
                                    <th>Delivery Date</th>
                                    <th>Stocks</th>
                                    <th>Expiry Date</th>
                                    <th>Expiry Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody class="text-xs">
                                <?php if(isset($stocks)):?>
                                <?php foreach($stocks as $stock):?>
                                <tr class="">
                                    <?php
                                        $date_delivered = (new DateTime($stock['created_at']))->format('F j, Y');
                                        $expiry = (new DateTime($stock['stockinExpiry']))->format('F j, Y');
                                    ?>
                                    <td class="py-2"><?= esc($date_delivered)?></td>
                                    <td class="py-2"><?= esc($stock['stockinQTY'])?></td>
                                    <td class="py-2"><?= esc($expiry)?></td>
                                    <td class="py-2 text-green-500 font-semibold">
                                        
                                        <span class=" <?= $stock['stockinStatus'] == 'Good' ? 'bg-green-200 text-green-600' : 'bg-red-200 text-red-600'?>  rounded-md text-center px-1"><?= esc($stock['stockinStatus'])?></span>
                                        
                                    </td>
                                    <td class="py-2 text-base">
                                        <?php if(session()->get('user')['userType'] == 'vet_owner' || session()->get('user')['userType'] == 'admin'):?>
                                        <button onclick=" editPop(<?= esc($stock['stockinId'])?>)"    class="popEditStock cursor-pointer p-1 rounded-md text-xs bg-blue-600 hover:bg-blue-700 active:opacity-50 text-white"><i class="fa-solid fa-pencil"></i> Edit</button>
                                        <?php else:?>
                                            <span class="text-neutral-500 text-xs">prohibited</span>
                                        <?php endif;?>
                                    </td>
                                </tr>
                                <?php endforeach;?>
                                <?php endif;?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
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
                window.location.href = "/admin/products/archive/" + n;
            }
        });
    }

    const openOp = document.querySelector(".openOp");
    const options = document.querySelector(".options");
    
    openOp.addEventListener("click", (event) => {
        event.stopPropagation(); 
        options.classList.toggle("hidden");
    });
    document.addEventListener("click", (event) => {
        if (!openOp.contains(event.target) && !options.contains(event.target)) {
            if (!options.classList.contains("hidden")) {
                options.classList.add("hidden");
            }
        }
    });
</script>

<?= $this->endSection()?>


