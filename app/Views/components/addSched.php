<div class="cont addDiv trans w-full h-screen flex items-center justify-center fixed top-0 right-0 left-0 z-40 px-3">
    <div class="divAdd w-full sm:w-4/6 md:w-3/6 lg:w-2/6 h-5/5 rounded-2xl bg-white px-4 py-2 flex flex-col gap-4 pb-4">
        <div class="w-full h-auto pb-2 flex justify-between items-start">
            <h1 class="text-lg font-medium flex flex-col"><span><i class="fa-solid fa-plus"></i> Create Schedule</span></h1>
            <p class="closeMod text-lg hover:text-red-600 duration-300 cursor-pointer active:opacity-50"><i class="fa-solid fa-xmark"></i></p>
        </div>
        <form action="/clinic/schedules/addSched" method="post" class="w-full h-auto">
            <?= csrf_field()?>

        <?php if (session()->getFlashdata('errors')): ?>
            <script>
                    $(".addDiv").addClass("active");
            </script>
        <?php endif; ?>

           
            <?php $errors = session('errors'); ?>
            <div class="w-full h-auto flex gap-4">
                <div class="w-full h-full flex flex-col gap-4">

                    <div class="w-full h-auto flex flex-col">
                        <label for="date" class="text-sm">Date</label>
                        <input type="date" name="date" min="<?= date('Y-m-d')?>" class=" w-full h-10 px-2 py-1 outline-none border border-neutral-400 focus:border-blue-600 focus:border-2  rounded-md" value="<?= old('date')?>">    
                    <?php 
                        if(isset($errors)):
                        
                    ?>
                        <p class="text-red-500 text-xs w-full text-left leading-2"><?= $errors->getError('date')?></p>
                       
                    <?php
                        endif;
                    ?>
                    </div>
                    
                    <div class="w-full h-auto flex flex-col">
                        <label for="start" class="text-sm">Start Time</label>
                        <input type="time" name="start" class=" w-full h-10 px-2 py-1 outline-none border border-neutral-400 focus:border-blue-600 focus:border-2  rounded-md" value="<?= old('start')?>"> 
                    <?php 
                        if(isset($errors)):

                    ?>
                        <p class="text-red-500 text-xs w-full text-left leading-2"><?= $errors->getError('start')?></p>
                    <?php
                        endif;
                    ?>
                    </div>

                    <div class="w-full h-auto flex flex-col">
                        <label for="end" class="text-sm">End Time</label>
                        <input type="time" name="end" class=" w-full h-10 px-2 py-1 outline-none border border-neutral-400 focus:border-blue-600 focus:border-2  rounded-md" value="<?= old('end')?>">
                    <?php 
                        if(isset($errors)):

                    ?>
                        <p class="text-red-500 text-xs w-full text-left leading-2"><?= $errors->getError('end')?></p>
                    <?php
                        endif;
                    ?>
                    </div>

                    

                </div>

                
            </div>
            <div class="w-full h-auto flex justify-end">
                <button type="submit" class="submit mt-4 px-3 py-1 rounded-lg bg-blue-600 text-white hover:bg-blue-700 duration-300 text-sm font-medium">Create</button>
            </div>

            <?php
                 session()->remove('errors'); 
            ?>
        </form>
    </div>
</div>

<script>
    $(document).ready(function(){
        $(".openMod").click(function(){
            $(".addDiv").addClass("active")
        })
        $(".closeMod").click(function(){
            $(".addDiv").removeClass("active");
            
        })
        $(".addDiv").mousedown(function(){
            if(!event.target.closest(".divAdd")){
                $(".addDiv").removeClass("active");
                
            }
        })  
    })
</script>