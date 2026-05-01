<div class="cont prodEdit trans w-full h-screen flex items-center justify-center fixed top-0 right-0 left-0 z-40 px-3">
    <div class="divEditprod w-full sm:w-4/6 md:w-3/5 h-[90vh] md:h-auto rounded-2xl bg-white px-4 py-2 flex flex-col gap-4 pb-4 overflow-hidden">
        <div class="w-full h-10 flex justify-between items-start">
            <h1 class="text-base md:text-lg font-medium flex flex-col"><span><i class="fa-solid fa-pencil"></i> Edit product information</span></h1>
            <p class="closeEdit text-lg hover:text-red-600 duration-300 cursor-pointer active:opacity-50"><i class="fa-solid fa-xmark"></i></p>
        </div>
        <form action="/clinic/products/editProduct?id=<?= $product['prodId']?>" method="post" class="w-full h-full overflow-y-auto scr" enctype="multipart/form-data">
            <?= csrf_field()?>

        <?php if (session()->getFlashdata('updateErrors')):?>
            <script>
                    $(".prodEdit").addClass("active");
            </script>
        <?php endif; ?>

        <?php $errors = session('updateErrors'); ?>
        <div class="w-full h-auto md:h-full flex flex-col md:flex-row items-center gap-3 ">
            <div class="w-full md:w-1/2 h-full flex flex-col gap-4">
                <div class="w-full h-1/3 flex flex-col items-center gap-2">
                    <div class="divImg1 w-[50%] h-[8rem] border-neutral-500 rounded-lg flex items-center justify-center">
                        <img src="<?= $product['prodImage'] == '' ? base_url('assets/prodDefault.png') : base_url('uploads/'.esc($product['prodImage']))?>" alt="" srcset="" class="img1 w-full h-full">
                    </div>
                    <div class="w-auto h-auto flex flex-col items-center justify-center text-sm">
                        <label for="prodImg" class="text-xs px-2 py-1 rounded-lg bg-yellow-600 hover:bg-yellow-700 text-white active:opacity-80"><i class="fa-solid fa-plus"></i> Upload picture</label>
                        <input type="file" name="prodImg" id="prodImg" class="inputImg1 hidden" accept=".png, .jpg, .jpeg" value="">
                            <?php 
                                if(isset($errors)):
                            ?>
                                <p class="text-red-500 text-xs w-full text-left leading-2"><?= $errors->getError('prodImg')?></p>
                            <?php
                                endif;
                            ?>
                    </div> 
                </div>

                <div class="w-full h-2/3 flex flex-col gap-4">
                        <div class="w-full h-auto flex flex-col">
                            <label for="stock" class="text-sm">Stocks</label>
                            <input type="number" name="stock" id="stock" class=" w-full h-10 px-2 py-1 outline-none border border-neutral-400 focus:border-blue-600 focus:border-2 rounded-md" value="<?= esc($product['prodStock'])?>" placeholder="Enter current stocks"> 
                        <?php 
                            if(isset($errors)):

                        ?>
                            <p class="text-red-500 text-xs w-full text-left leading-2"><?= $errors->getError('stock')?></p>
                        <?php
                            endif;
                        ?>
                        </div>

                        <div class="w-full h-auto flex flex-col">
                            <label for="level" class="text-sm">Stock Level Before Alert</label>
                            <input type="number" name="level" id="level" class=" w-full h-10 px-2 py-1 outline-none border border-neutral-400 focus:border-blue-600 focus:border-2 rounded-md" value="<?= esc($product['prodLevelBnotif'])?>" > 
                        <?php 
                            if(isset($errors)):

                        ?>
                            <p class="text-red-500 text-xs w-full text-left leading-2"><?= $errors->getError('level')?></p>
                        <?php
                            endif;
                        ?>
                        </div>
                </div>
            </div>
            <div class="w-full md:w-1/2 h-full">
                <div class="w-full h-5/5 flex flex-col gap-4">
                    <div class="w-full h-auto flex flex-col">
                        <label for="prodName" class="text-sm">Name of product</label>
                        <input type="text" name="prodName" id="prodName" class=" w-full h-10 px-2 py-1 outline-none border border-neutral-400 focus:border-blue-600 focus:border-2 rounded-md" value="<?= esc($product['prodName'])?>" placeholder="Enter name of product"> 
                        <?php 
                            if(isset($errors)):
                        ?>
                            <p class="text-red-500 text-xs w-full text-left leading-2"><?= $errors->getError('prodName')?></p>
                        <?php
                            endif;
                        ?>
                    </div>
                    <div class="w-full h-auto flex flex-col">
                        <label for="cat" class="text-sm">Category</label>
                        <select name="cat" id="cat" class=" w-full h-10 px-2 py-1 outline-none border border-neutral-400 focus:border-blue-600 focus:border-2 rounded-md" value="<?= old('cat')?>" >
                                <option value="">--SELECT--</option>
                                <?php if(!empty($prodCats)):?>
                                <?php foreach($prodCats as $prodCat):?>
                                    <option value="<?= esc($prodCat['prodcatId'])?>" <?= $product['prodcatId'] == $prodCat['prodcatId'] ? 'selected' : '' ?>><?= esc($prodCat['prodType'])?></option>
                                <?php endforeach;?>
                                <?php endif;?>
                                
                        </select>
                        <?php 
                            if(isset($errors)):
                        ?>
                            <p class="text-red-500 text-xs w-full text-left leading-2"><?= $errors->getError('cat')?></p>
                        <?php
                            endif;
                        ?>
                    </div>
                    <div class="w-full h-auto flex flex-col">
                        <label for="price" class="text-sm">Price(Php)</label>
                        <input type="number" step="any" name="price" id="price" class=" w-full h-10 px-2 py-1 outline-none border border-neutral-400 focus:border-blue-600 focus:border-2 rounded-md" value="<?= esc($product['prodPrice'])?>" placeholder="Enter price of new product in Php"> 
                        <?php 
                            if(isset($errors)):
                        ?>
                            <p class="text-red-500 text-xs w-full text-left leading-2"><?= $errors->getError('price')?></p>
                        <?php
                            endif;
                        ?>
                    </div>
                        
                    <div class="w-full h-auto flex flex-col">
                        <label for="desc" class="text-sm">Description</label>
                        <textarea name="desc" id="desc" class=" w-full h-[6.5rem] resize-none px-2 py-1 outline-none border border-neutral-400 focus:border-blue-600 focus:border-2 rounded-md" placeholder="Describe this product"><?= esc($product['prodDesc'])?></textarea>
                        <?php 
                            if(isset($errors)):
                        ?>
                            <p class="text-red-500 text-xs w-full tex   t-left leading-2"><?= $errors->getError('desc')?></p>
                        <?php
                            endif;
                        ?>
                    </div>
                </div>
                <div class="w-full h-auto">
                    <button type="submit" class="submit mt-4 w-full py-1 rounded-lg bg-blue-600 text-white hover:bg-blue-700 duration-300 text-sm">Save Changes</button>
                </div>
            </div>
        </div>
        <?php
            session()->remove('updateError'); 
        ?>
        </form>
    </div>
</div>

<script>
    $(document).ready(function(){
        $(".editProduct").click(function(){
            $(".prodEdit").addClass("active")
        })
        $(".closeEdit").click(function(){
            $(".prodEdit").removeClass("active");
            
        })
        $(".prodEdit").mousedown(function(){
            if(!event.target.closest(".divEditprod")){
                $(".prodEdit").removeClass("active");
                
            }
        })  
    })
    
    const img1 = document.querySelector(".img1");
    const inputImg1 = document.querySelector(".inputImg1");
    const text1 = document.querySelector(".txt1");
    const divImg1 = document.querySelector(".divImg1");

    inputImg1.addEventListener('change', ()=>{
        img1.src = URL.createObjectURL(inputImg1.files[0]);
    })
</script>