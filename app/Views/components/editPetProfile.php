<div class="cont addProd trans w-full h-screen flex items-center justify-center fixed top-0 right-0 left-0 z-40 px-4">
    <div class="divAddprod w-full sm:w-4/6 md:w-3/6 lg:w-2/6 2xl:w-1/5 h-5/5 rounded-2xl bg-white px-4 py-2 flex flex-col gap-4 pb-4">
        <div class="w-full h-auto flex justify-between items-start">
            <h1 class="text-lg font-medium flex flex-col"><span><i class="fa-solid fa-plus"></i> Change pets profile picture</span></h1>
            <span class="closeAdd text-lg hover:text-red-600 duration-300 cursor-pointer active:opacity-50"><i class="fa-solid fa-xmark"></i></span>
        </div>
        <form action="/petowner/update-pet?id=<?= esc($pet['petId'])?>" method="post" class="w-full h-full" enctype="multipart/form-data">
            <?= csrf_field()?>

        <?php if (session()->getFlashdata('error')): ?>
            <script>
                    $(".addProd").addClass("active");
            </script>
        <?php endif; ?>
        <?php $errors = session('errors'); ?>
        <div class="w-full h-full flex items-center gap-3">
            <div class="w-full h-full flex flex-col gap-4">
                <div class="w-full h-1/3 flex flex-col items-center gap-2">
                    <div class="divImg w-[40%] h-[8rem] border-neutral-500 rounded-lg flex items-center justify-center">
                        <img src="<?= empty($pet['petProfile']) ? base_url('assets/petDefault.png') : base_url('uploads/'.esc($pet['petProfile']))?>" alt="" srcset="" class="img w-full h-full">
                    </div>
                    <div class="w-auto h-auto flex flex-col items-center justify-center text-sm">
                        <label for="petImg" class="text-xs px-2 py-1 rounded-lg bg-yellow-600 hover:bg-yellow-700 text-white active:opacity-80"><i class="fa-solid fa-plus"></i> Upload Photo</label>
                        <input type="file" name="petImg" id="petImg" class="inputImg hidden" accept=".png, .jpg, .jpeg" value="">
                            <?php 
                                if(isset($errors)):
                            ?>
                                <p class="text-red-500 text-xs w-full text-left leading-2"><?= $errors->getError('petImg')?></p>
                            <?php
                                endif;
                            ?>
                    </div> 
                </div>

                
                <div class="w-full h-auto">
                    <button type="submit" class="submit mt-4 w-full py-1 rounded-lg bg-blue-600 text-white hover:bg-blue-700 duration-300 text-sm font-medium">Save Changes</button>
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
        $(".openEdit").click(function(){
            $(".addProd").addClass("active")
        })
        $(".closeAdd").click(function(){
            $(".addProd").removeClass("active");
            
        })
        $(".addProd").mousedown(function(){
            if(!event.target.closest(".divAddprod")){
                $(".addProd").removeClass("active");
                
            }
        })  
    })

    const img = document.querySelector(".img");
    const inputImg = document.querySelector(".inputImg");
    const text = document.querySelector(".txt");
    const divImg = document.querySelector(".divImg");

    inputImg.addEventListener('change', ()=>{
        img.src = URL.createObjectURL(inputImg.files[0]);
    })
</script>