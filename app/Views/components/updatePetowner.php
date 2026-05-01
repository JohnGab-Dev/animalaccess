<div class="cont updateClient trans w-full h-screen flex items-center justify-center fixed top-0 right-0 left-0 z-40 px-3">
    <div class="divUpdate w-full sm:w-4/6 md:w-3/6 lg:w-2/6 h-5/5 rounded-2xl bg-white px-4 py-2 flex flex-col gap-4 pb-4">
        <div class="w-full h-auto pb-2 flex justify-between items-start">
            <h1 class="text-sm md:text-lg font-medium flex flex-col"><span><i class="fa-solid fa-pencil"></i> Edit Pet Owner Information</span></h1>
            <p class="closeAdd text-lg hover:text-red-600 duration-300 cursor-pointer active:opacity-50"><i class="fa-solid fa-xmark"></i></p>
        </div>
        <form action="/clinic/manage-petowners/update-petowner?id=<?= esc($owner['ownerId'])?>" method="post" class="w-full h-auto">
            <?= csrf_field()?>

        <?php if (session()->getFlashdata('updateErrors')): ?>
            <script>
                    $(".updateClient").addClass("active");
            </script>
        <?php endif; ?>
           
            <?php $errors = session('updateErrors'); ?>
            <div class="w-full h-auto flex gap-4">
                <div class="w-full h-full flex flex-col gap-4">

                    <div class="w-full h-auto flex flex-col">
                        <label for="fname" class="text-sm">Firstname</label>
                        <input type="text" name="fname" class=" w-full h-10 px-2 py-1 outline-none border border-neutral-400 focus:border-blue-600 focus:border-2  rounded-md" value="<?= $owner['ownerFname']?>">
                    <?php 
                        if(isset($errors)):
                        
                    ?>
                        <p class="text-red-500 text-xs w-full text-left leading-2"><?= $errors->getError('fname')?></p>
                       
                    <?php
                        endif;
                    ?>
                    </div>

                    <div class="w-full h-auto flex flex-col">
                        <label for="mname" class="text-sm">Middlename</label>
                        <input type="text" name="mname" class=" w-full h-10 px-2 py-1 outline-none border border-neutral-400 focus:border-blue-600 focus:border-2  rounded-md" value="<?= $owner['ownerMname']?>" > 
                    <?php 
                        if(isset($errors)):

                    ?>
                        <p class="text-red-500 text-xs w-full text-left leading-2"><?= $errors->getError('mname')?></p>
                    <?php
                        endif;
                    ?>
                    </div>
                    
                    
                    <div class="w-full h-auto flex flex-col">
                        <label for="lname" class="text-sm">Surname</label>
                        <input type="text" name="lname" class=" w-full h-10 px-2 py-1 outline-none border border-neutral-400 focus:border-blue-600 focus:border-2  rounded-md" value="<?= $owner['ownerSurname']?>" >
                    <?php 
                        if(isset($errors)):

                    ?>
                        <p class="text-red-500 text-xs w-full text-left leading-2"><?= $errors->getError('lname')?></p>
                    <?php
                        endif;
                    ?>
                    </div>

                    <div class="w-full h-auto flex flex-col">
                        <label for="cpnum" class="text-sm">Contact Number</label>
                        <input type="text" name="cpnum" id="cpnum" class=" w-full h-10 px-2 py-1 outline-none border border-neutral-400 focus:border-blue-600 focus:border-2  rounded-md" value="<?= $owner['ownerCpnum']?>">
                    <?php 
                        if(isset($errors)):

                    ?>
                        <p class="text-red-500 text-xs w-full text-left leading-2"><?= $errors->getError('cpnum')?></p>
                    <?php
                        endif;
                    ?>
                    </div>
                    
                    
                    <div class="w-full h-auto flex flex-col">
                        <label for="address" class="text-sm">Address</label>
                        <input type="text" name="address" class=" w-full h-10 px-2 py-1 outline-none border border-neutral-400 focus:border-blue-600 focus:border-2  rounded-md" value="<?= $owner['ownerAddress']?>" >
                    <?php 
                        if(isset($errors)):

                    ?>
                        <p class="text-red-500 text-xs w-full text-left leading-2"><?= $errors->getError('address')?></p>
                    <?php
                        endif;
                    ?>
                    </div>

                </div>

            
            </div>
            <div class="w-full h-auto flex justify-end">
                <button type="submit" class="submit mt-4 px-3 py-1 rounded-lg bg-blue-600 text-white hover:bg-blue-700 duration-300 text-sm font-medium">Save Changes</button>
            </div>

            <?php
                session()->remove('updateErrors'); 
            ?>

            
        </form>
    </div>
</div>

<script>
    $(document).ready(function(){
        $(".editUser").click(function(){
            $(".updateClient").addClass("active")
        })
        $(".closeAdd").click(function(){
            $(".updateClient").removeClass("active");
            
        })
        $(".updateClient").mousedown(function(){
            if(!event.target.closest(".divUpdate")){
                $(".updateClient").removeClass("active");
                
            }
        })  
    })
</script>