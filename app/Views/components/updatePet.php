<div class="cont updatePet trans w-full h-screen flex items-center justify-center fixed top-0 right-0 left-0 z-40 px-3">
    <div class="divUpdatePet w-full sm:w-4/6 md:w-3/6 lg:w-2/6 h-5/5 rounded-2xl bg-white px-4 py-2 flex flex-col gap-4 pb-4">
        <div class="w-full h-auto pb-2 flex justify-between items-start">
            <h1 class="text-lg font-medium flex flex-col"><span><i class="fa-solid fa-pencil"></i> Edit Pet Information</span></h1>
            <p class="closeAdd text-lg hover:text-red-600 duration-300 cursor-pointer active:opacity-50"><i class="fa-solid fa-xmark"></i></p>
        </div>
        <form action="/clinic/manage-pet/update-pet?id=<?= esc($_GET['id'])?>" method="post" class="w-full h-auto">
            <?= csrf_field()?>

        <?php if (session()->getFlashdata('errors')): ?>
            <script>
                    $(".updatePet").addClass("active");
            </script>
        <?php endif; ?>

           
            <?php $errors = session('errors'); ?>
            <div class="w-full h-auto flex gap-4">
                <div class="w-full h-full flex flex-col gap-4">

                    <div class="w-full h-auto flex flex-col">
                        <label for="fname" class="text-sm">Petname</label>
                        <input type="text" name="name" class=" w-full h-10 px-2 py-1 outline-none border border-neutral-400 focus:border-blue-600 focus:border-2  rounded-md" value="<?= esc($pet['petName'])?>">
                    <?php 
                        if(isset($errors)):
                        
                    ?>
                        <p class="text-red-500 text-xs w-full text-left leading-2"><?= $errors->getError('name')?></p>
                       
                    <?php
                        endif;
                    ?>
                    </div>

                    <div class="w-full h-auto flex flex-col">
                        <label for="type" class="text-sm">Birthday</label>
                        <input type="date" name="bday" class=" w-full h-10 px-2 py-1 outline-none border border-neutral-400 focus:border-blue-600 focus:border-2  rounded-md" value="<?= esc($pet['petBday'])?>" > 
                    <?php 
                        if(isset($errors)):

                    ?>
                        <p class="text-red-500 text-xs w-full text-left leading-2"><?= $errors->getError('bday')?></p>
                    <?php
                        endif;
                    ?>
                    </div>
                    
                    
                    <div class="w-full h-auto flex flex-col">
                        <label for="type" class="text-sm">Type</label>
                        <input type="text" name="type" class=" w-full h-10 px-2 py-1 outline-none border border-neutral-400 focus:border-blue-600 focus:border-2  rounded-md" value="<?= esc($pet['petType'])?>" >
                    <?php 
                        if(isset($errors)):

                    ?>
                        <p class="text-red-500 text-xs w-full text-left leading-2"><?= $errors->getError('type')?></p>
                    <?php
                        endif;
                    ?>
                    </div>
                    
                    
                    <div class="w-full h-auto flex flex-col">
                        <label for="breed" class="text-sm">Breed</label>
                        <input type="text" name="breed" class=" w-full h-10 px-2 py-1 outline-none border border-neutral-400 focus:border-blue-600 focus:border-2  rounded-md" value="<?= esc($pet['petBreed'])?>" >
                    <?php 
                        if(isset($errors)):

                    ?>
                        <p class="text-red-500 text-xs w-full text-left leading-2"><?= $errors->getError('breed')?></p>
                    <?php
                        endif;
                    ?>
                    </div>

                    <div class="w-full h-auto flex flex-col">
                        <label for="weight" class="text-sm">Weight(kg)</label>
                        <input type="number" step="any" class=" w-full h-10 px-2 py-1 outline-none border border-neutral-400 focus:border-blue-600 focus:border-2  rounded-md" name="weight" value="<?= esc($pet['petWeight'])?>" >
                    <?php 
                        if(isset($errors)):

                    ?>
                        <p class="text-red-500 text-xs w-full text-left leading-2"><?= $errors->getError('weight')?></p>
                    <?php
                        endif;
                    ?>
                    </div>
                </div>
            </div>
            <div class="w-full h-auto flex justify-end">
                <button type="submit" class="submit mt-4 px-3 py-1 rounded-lg bg-blue-600 text-white hover:bg-blue-700 duration-300 text-sm">Save Changes</button>
            </div>

            <?php
                session()->remove('errors'); 
            ?>

            
        </form>
    </div>
</div>

<script>
    $(document).ready(function(){
        $(".editPet").click(function(){
            $(".updatePet").addClass("active")
        })
        $(".closeAdd").click(function(){
            $(".updatePet").removeClass("active");
            
        })
        $(".updatePet").mousedown(function(){
            if(!event.target.closest(".divUpdatePet")){
                $(".updatePet").removeClass("active");
            }
        })  
    })
</script>