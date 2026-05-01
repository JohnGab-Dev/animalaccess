<div class="cont addServ trans w-full h-screen flex items-center justify-center fixed top-0 right-0 left-0 z-40 px-3">
    <div class="divAddserv w-full sm:w-4/6 md:w-3/6 lg:w-2/6 h-5/5 rounded-2xl bg-white px-4 py-2 flex flex-col gap-4 pb-4">
        <div class="w-full h-auto flex justify-between items-start">
            <h1 class="text-lg font-medium flex flex-col"><span><i class="fa-solid fa-plus"></i> Add service</span></h1>
            <p class="closeAdd text-lg hover:text-red-600 duration-300 cursor-pointer active:opacity-50"><i class="fa-solid fa-xmark"></i></p>
        </div>
        <form action="/clinic/services/addServ" method="post" class="w-full h-auto">
            <?= csrf_field()?>

        <?php if (session()->getFlashdata('errors')): ?>
            <script>
                    $(".addServ").addClass("active");
            </script>
        <?php endif; ?>

        <?php $errors = session('errors'); ?>
        <div class="w-full h-full flex items-center gap-3">
            <div class="w-full h-full">
                <div class="w-full h-auto flex gap-4">
                    <div class="w-full h-full flex flex-col gap-4">
                        <div class="w-full h-auto flex flex-col">
                            <label for="servName" class="text-sm">Name of service</label>
                            <input type="text" name="servName" id="servName" class=" w-full h-10 px-2 py-1 outline-none border border-neutral-400 focus:border-blue-600 focus:border-2 rounded-md" value="<?= old('servName')?>"> 
                        <?php 
                            if(isset($errors)):

                        ?>
                            <p class="text-red-500 text-xs w-full text-left leading-2"><?= $errors->getError('servName')?></p>
                        <?php
                            endif;
                        ?>
                        </div>

                        <div class="w-full h-auto flex flex-col">
                            <label for="cat" class="text-sm">Category</label>
                            <select name="cat" id="cat" class=" w-full h-10 px-2 py-1 outline-none border border-neutral-400 focus:border-blue-600 focus:border-2 rounded-md">
                                <option value="">--SELECT--</option>
                                <?php if(!empty($servCats)):?>
                                    <?php foreach($servCats as $servCat):?>
                                        <option value="<?= $servCat['servcatId']?>" <?= $servCat['servcatId'] == old('cat') ? 'selected' : ''?>><?= esc($servCat['servType'])?></option>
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
                            <label for="price" class="text-sm">Price Range(Php)</label>
                            <input type="text" name="price" id="price" class=" w-full h-10 px-2 py-1 outline-none border border-neutral-400 focus:border-blue-600 focus:border-2 rounded-md" value="<?= old('price')?>"> 
                        <?php 
                            if(isset($errors)):

                        ?>
                            <p class="text-red-500 text-xs w-full text-left leading-2"><?= $errors->getError('price')?></p>
                        <?php
                            endif;
                        ?>
                        </div>
                            
                        <div class="w-full h-auto flex flex-col">
                            <label for="desc" class="text-sm">Description of service</label>
                            <textarea name="desc" id="desc" class=" w-full h-24 resize-none px-2 py-1 outline-none border border-neutral-400 focus:border-blue-600 focus:border-2 rounded-md" value="<?= old('desc')?>" ></textarea>
                            <?php 
                                if(isset($errors)):

                            ?>
                                <p class="text-red-500 text-xs w-full tex   t-left leading-2"><?= $errors->getError('desc')?></p>
                            <?php
                                endif;
                            ?>
                        </div>

                    </div>
                </div>
            <div class="w-full h-auto flex justify-end">
                <button type="submit" class="submit mt-4 px-3 py-1 rounded-lg bg-blue-600 text-white hover:bg-blue-700 duration-300 text-sm">Add</button>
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
        $(".servPlus").click(function(){
            $(".addServ").addClass("active")
        })
        $(".closeAdd").click(function(){
            $(".addServ").removeClass("active");
            
        })
        $(".addServ").mousedown(function(){
            if(!event.target.closest(".divAddserv")){
                $(".addServ").removeClass("active");
                
            }
        })  
    })
</script>