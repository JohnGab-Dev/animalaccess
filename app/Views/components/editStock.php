<?php if(isset($stocks)):?>
<?php foreach($stocks as $stock):?>

<div onmousedown="closeEditdiv(<?= esc($stock['stockinId'])?>, event)" class="cont editStock<?= esc($stock['stockinId'])?> trans w-full h-screen flex items-center justify-center fixed top-0 right-0 left-0 z-40 opacity-0 pointer-events-none px-3">
    <div class="divEditstock<?= esc($stock['stockinId'])?> w-full sm:w-4/6 md:w-3/6 lg:w-2/6 h-5/5 rounded-2xl bg-white px-4 py-2 flex flex-col gap-4 pb-4">
        <div class="w-full h-auto pb-2 flex justify-between items-start">
            <h1 class="text-lg font-medium flex flex-col"><span><i class="fa-solid fa-pencil"></i> Edit stock of <?= esc($product['prodName'])?></span></h1>
            <p onclick="closeEdit(<?= esc($stock['stockinId'])?>)" class="text-lg hover:text-red-600 duration-300 cursor-pointer active:opacity-50"><i class="fa-solid fa-xmark"></i></p>
        </div>
        <form action="/clinic/products/editStock?id=<?= $stock['stockinId']?>" method="post" class="w-full h-auto">
            <?= csrf_field()?>

        <?php if (session()->getFlashdata('uErrors')): ?>
            <script>
                    document.addEventListener("DOMContentLoaded", function() {
                        const popE = document.querySelector(".editStock" + <?= session()->getFlashdata('uErrorId') ?>);
                        if (popE) {
                            popE.classList.add("opacity-1", "pointer-events-auto");
                            popE.classList.remove("opacity-0", "pointer-events-none");
                        }
                    });
            </script>
        <?php endif; ?>


        <?php $errors = session('uErrors'); ?>
        <div class="w-full h-full flex items-center gap-3">
            <div class="w-full h-full">
           
                <div class="w-full h-auto flex gap-4">
                    <div class="w-full h-full flex flex-col gap-4">
                        <div class="w-full h-auto flex flex-col">
                            <label for="stock" class="text-sm">No .of stocks</label>
                            <input type="number" name="stock" id="stock" class=" w-full px-2 py-1 outline-none focus:border-sky-500 border border-neutral-400 bg-neutral-100 rounded-md" value="<?= esc($stock['stockinQTY'])?>" > 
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
                            <input type="date" name="expiry" id="expiry" class=" w-full px-2 py-1 outline-none focus:border-sky-500 border border-neutral-400 bg-neutral-100 rounded-md" value="<?= esc($stock['stockinExpiry'])?>" min="<?= date('Y-m-d')?>"> 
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
                <button type="submit" class="submit mt-4 px-3 py-1 rounded-lg bg-blue-600 text-white hover:bg-blue-700 duration-300 text-sm">Submit</button>
            </div>

            
            </div>
        </div>
        </form>
    </div>
</div>
<?php endforeach;?>
<?php endif;?>

<script>
    function editPop(n) {
        const popCont = document.querySelector(".editStock" + n);
        popCont.classList.add("opacity-1", "pointer-events-auto");
        popCont.classList.remove("opacity-0", "pointer-events-none");
    }

    function closeEdit(n) {
        const popCont = document.querySelector(".editStock" + n);
        popCont.classList.remove("opacity-1", "pointer-events-auto");
        popCont.classList.add("opacity-0", "pointer-events-none");
    }

    function closeEditdiv(n, event) {
        const popCont = document.querySelector(".editStock" + n);
        const popdiv = document.querySelector(".divEditstock" + n);

        if (!popdiv.contains(event.target)) {
            popCont.classList.remove("opacity-1", "pointer-events-auto");
            popCont.classList.add("opacity-0", "pointer-events-none");
        }
    }
</script>