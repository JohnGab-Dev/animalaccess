<div class="cont addDiv trans w-full h-screen flex items-center justify-center fixed top-0 right-0 left-0 z-40 px-6">
    <div class="divAdd w-full sm:w-[26rem] h-5/5 rounded-2xl bg-white px-4 py-2 flex flex-col gap-4 pb-4">
        <div class="w-full h-12 flex justify-between items-start">
            <h1 class="text-lg font-medium flex flex-col"><span><i class="fa-solid fa-bullhorn"></i> Notify Pet Owners</span><span class="text-xs font-normal">Note: Performing this action will send a notification to pet owners through their portal.</span></h1>
            <p class="closeMod text-lg hover:text-red-600 duration-300 cursor-pointer active:opacity-50"><i class="fa-solid fa-xmark"></i></p>
        </div>
        <form action="/clinic/announce" method="post" class="w-full h-auto">
            <?= csrf_field()?>

        <?php if (session()->getFlashdata('errors')): ?>
            <script>
                    $(".addDiv").addClass("active");
            </script>
        <?php endif; ?>

           
            <?php $errors = session('errors'); ?>
            <div class="w-full h-auto flex gap-4">
                <div class="w-full h-full flex flex-col gap-4">
                    
                   <div class="w-full h-auto flex flex-col mt-2">
                        <label for="desc" class="text-sm">Message</label>
                        <textarea name="desc" id="desc" class=" w-full h-[6.5rem] resize-none px-2 py-1 outline-none border border-neutral-400 focus:border-blue-600 focus:border-2 rounded-md" ><?= old('desc')?></textarea>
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
                <button type="submit" class="submit mt-4 px-3 py-1 rounded-lg bg-blue-600 text-white hover:bg-blue-700 duration-300 text-sm font-medium">Notify</button>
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