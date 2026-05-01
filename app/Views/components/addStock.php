<div class="cont addStock trans w-full h-screen flex items-center justify-center fixed top-0 right-0 left-0 z-40 px-3">
    <div class="divAddstock w-full sm:w-4/6 md:w-3/6 lg:w-2/6 h-5/5 rounded-2xl bg-white px-4 py-2 flex flex-col gap-4 pb-4">
        <div class="w-full h-auto pb-2 flex justify-between items-start">
            <h1 class="text-lg font-medium flex flex-col"><span><i class="fa-solid fa-plus"></i> Add stock of <?= esc($product['prodName'])?></span></h1>
            <p class="closeAdd text-lg hover:text-red-600 duration-300 cursor-pointer active:opacity-50"><i class="fa-solid fa-xmark"></i></p>
        </div>
        <form action="/clinic/products/addStock?id=<?= $product['prodId']?>" method="post" class="w-full h-auto" enctype="multipart/form-data">
            <?= csrf_field()?>

        <?php if (session()->getFlashdata('errors')): ?>
            <script>
                    $(".addStock").addClass("active");
            </script>
        <?php endif; ?>

        <?php $errors = session('errors'); ?>
        <div class="w-full h-full flex items-center gap-3">
            
            <div class="w-full h-full">
           
                <div class="w-full h-auto flex gap-4">
                    <div class="w-full h-full flex flex-col gap-4">
                        <div class="w-full h-auto flex flex-col">
                            <label for="stock" class="text-sm">No .of stocks</label>
                            <input type="number" name="stock" id="stock" class=" w-full h-10 px-2 py-1 outline-none border border-neutral-400 focus:border-blue-600 focus:border-2 rounded-md" value="<?= old('stock')?>"> 
                        <?php 
                            if(isset($errors)):

                        ?>
                            <p class="text-red-500 text-xs w-full text-left leading-2"><?= $errors->getError('stock')?></p>
                        <?php
                            endif;
                        ?>
                        </div>

                        <div class="w-full h-auto flex flex-col">
                            <label for="expiry" class="text-sm">Expiry date</label>
                            <input type="date" name="expiry" id="expiry" class=" w-full h-10 px-2 py-1 outline-none border border-neutral-400 focus:border-blue-600 focus:border-2 rounded-md" value="<?= old('expiry')?>" min="<?= date('Y-m-d')?>"> 
                        <?php 
                            if(isset($errors)):

                        ?>
                            <p class="text-red-500 text-xs w-full text-left leading-2"><?= $errors->getError('expiry')?></p>
                        <?php
                            endif;
                        ?>
                        </div>
                    </div>
                </div>
            <div class="w-full h-auto flex justify-end">
                <button type="submit" class="submit mt-4 px-3 py-1 rounded-lg bg-blue-600 text-white hover:bg-blue-700 duration-300 text-sm font-medium">Add</button>
            </div>

            
            </div>
        </div>
        <?php
            session()->remove('errors'); 
        ?>
        </form>
    </div>
</div>

<script>
    $(document).ready(function(){
        $(".stockPlus").click(function(){
            $(".addStock").addClass("active")
        })
        $(".closeAdd").click(function(){
            $(".addStock").removeClass("active");
            
        })
        $(".addStock").mousedown(function(){
            if(!event.target.closest(".divAddstock")){
                $(".addStock").removeClass("active");
                
            }
        })  
    })


</script>