
<div class="review trans cont w-full h-screen flex items-center justify-center z-50 fixed top-0 left-0 font-medium px-2">
    <form action="/add-review" method="post" class="form w-full sm:w-3/5 md:w-3/6 lg:w-[30%] xl:w-1/5  h-5/5 bg-white rounded-md pt-2 pb-5 px-5">
        <?= csrf_field()?>
        <div class="w-full h-auto">
        
        <?php if (session()->getFlashdata('errors')): ?>
            <script>
                    $('.review').addClass('active');
            </script>
        <?php endif; ?>
            <div class="w-full h-auto flex justify-end items-start">
                <i class="closeRev fa-solid fa-xmark text-lg hover:text-red-600 duration-300 cursor-pointer active:opacity-50"></i>
            </div>
            <h1 class="text-blue-900 text-3xl">Share your feedback</h1>
            
            <?php $errors = session('errors'); ?>
            <p class="mt-3 text-sm">Please rate us.<span class="text-red-500">*</span> </p>
            <div class="w-full h-auto flex items-center gap-2 text-lg text-neutral-400">
                <input type="radio" name="star" id="star1" value="1" class="rdo">
                <label for="star1"><i class="star fa-solid fa-star"></i></label>

                <input type="radio" name="star" id="star2" value="2" class="rdo">
                <label for="star2"><i class="star fa-solid fa-star"></i></label>

                <input type="radio" name="star" id="star3" value="3" class="rdo">
                <label for="star3"><i class="star fa-solid fa-star"></i></label>

                <input type="radio" name="star" id="star4" value="4" class="rdo">
                <label for="star4"><i class="star fa-solid fa-star"></i></label>

                <input type="radio" name="star" id="star5" value="5" class="rdo">
                <label for="star5"><i class="star fa-solid fa-star"></i></label>

            </div>

                <?php 
                    if(isset($errors)):
                ?>
                    <p class="text-red-500 text-xs w-full text-left leading-2"><?= $errors->getError('star')?></p>
                <?php
                    endif;
                ?>
            
            <h1 class="text-xs mt-3">Add your comment here:</h1>
            <textarea name="comment" id="" class="resize-none w-full h-44 border border-neutral-500 outline-none focus:border-blue-600 focus:border-2 rounded-lg px-2 "></textarea>

            <div class="mt-3 w-full h-auto flex items-center jutify-center gap-1">
                <div class="w-full h-auto flex flex-col">
                    <label for="name" class="text-xs">Display Name(Optional)</label>
                    <input type="text" name="name" id="name" class="px-1 h-8 w-full outline-none border border-neutral-500 focus:border-blue-600 focus:border-2 rounded-md">

                    <?php 
                    if(isset($errors)):
                    ?>
                        <p class="text-red-500 text-xs w-full text-left leading-2"><?= $errors->getError('name')?></p>
                    <?php
                        endif;
                    ?>
                </div>

                
            </div>

            <div class="w-full h-auto flex flex-col items-center justify-center mt-3">
                <button type="submit" class="px-10 py-2 bg-blue-600 hover:bg-blue-700 rounded-lg text-white text-xs">Submit</button>
            </div>  
            
        </div>
    </form>
    <?php session()->remove('errors');?>
</div>

<script>
   $(document).ready(function(){
        $(".rdo").click(function(){
            let rating = $(this).val();
            $(".star").css("color", "gray"); 

            
            $(".rdo").each(function(){
                if ($(this).val() <= rating) {
                    $(this).next("label").find("i").css("color", "gold");
                }
            });
        });
    });
</script>
