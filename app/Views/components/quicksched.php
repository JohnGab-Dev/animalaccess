<div onclick="closeqdiv(event)" class="cont addDiv1 trans w-full h-screen flex items-center justify-center fixed top-0 right-0 left-0 z-50 px-3 opacity-0 pointer-events-none">
    <div class="divAdd1 w-full sm:w-4/6 md:w-3/6 lg:w-2/6 h-5/5 rounded-2xl bg-white px-4 py-2 flex flex-col gap-4 pb-4">
        <div class="w-full h-auto flex justify-between items-start pb-2">
            <h1 class="text-lg font-medium flex flex-col"><span><i class="fa-solid fa-bolt-lightning"></i> Quickly Create Set of Schedule</span><span class="text-xs font-normal">Automatically generates hourly schedules (9 AM – 6 PM) for the selected date.</span></h1>
            <p onclick="closeq()" class="text-lg hover:text-red-600 duration-300 cursor-pointer active:opacity-50"><i class="fa-solid fa-xmark"></i></p>
        </div>
        <form action="/clinic/schedules/quickSched" method="post" class="w-full h-auto">
            <?= csrf_field()?>
        <script>
            const popCont1 = document.querySelector(".addDiv1");
            const popdiv1 = document.querySelector(".divAdd1");
        </script>

        <?php if (session()->getFlashdata('qerrors')): ?>
            <script>
                popCont1.classList.add("opacity-1", "pointer-events-auto");
                popCont1.classList.remove("opacity-0", "pointer-events-none");
            </script>
        <?php endif; ?>

           
            <?php $errors = session('qerrors'); ?>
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
                </div>

                
            </div>
            <div class="w-full h-auto flex justify-end">
                <button type="submit" class="submit mt-4 px-3 py-1 rounded-lg bg-blue-600 text-white hover:bg-blue-700 duration-300 text-sm font-medium">Create</button>
            </div>

            <?php
                 session()->remove('qerrors'); 
            ?>
        </form>
    </div>
</div>

<script>
    function openq(n){
        popCont1.classList.add("opacity-1", "pointer-events-auto");
        popCont1.classList.remove("opacity-0", "pointer-events-none");
    }
   function closeq(n) {
        popCont1.classList.remove("opacity-1", "pointer-events-auto");
        popCont1.classList.add("opacity-0", "pointer-events-none");
    }

    function closeqdiv(event) {
        if (!popdiv1.contains(event.target)) {
            popCont1.classList.remove("opacity-1", "pointer-events-auto");
            popCont1.classList.add("opacity-0", "pointer-events-none");
        }
    }
</script>