
    <?php
            if(session()->getFlashdata('error')):
        ?>
            <div class="error w-full h-auto mb-3">
                <div class="w-full h-5/5 rounded-full flex items-stretch gap-2 bg-red-100">
                    <div class="w-16 h-full py-1 border-r flex items-center justify-center bg-red-600 text-white rounded-l-full">
                        <i class="fa-solid fa-triangle-exclamation text-2xl"></i>
                    </div>

                    <div class="w-5/6 h-5/5 py-1 flex flex-col items-start justify-center ">
                        <p class="text-red-600 text-sm leading-5 font-medium"><?= session()->getFlashdata('error')?></p>
                    </div>
                </div>
            </div>
            
        <?php
            endif;
        ?>

        <?php
            if(session()->getFlashdata('success')):
        ?>
            <div class="success w-full h-auto mb-3">
                <div class="w-full h-5/5 rounded-full flex items-stretch gap-2 bg-green-100">
                    <div class="w-16 py-1 border-r flex items-center justify-center bg-green-600 text-white rounded-l-full">
                        <i class="fa-solid fa-circle-check text-2xl"></i>
                    </div>

                    <div class="w-5/6 h-5/5 py-1 flex flex-col items-start justify-center">
                        
                        <p class="text-green-600 text-sm leading-5 font-medium"><?= session()->getFlashdata('success')?></p>
                    </div>
                </div>
            </div>
            
        <?php
                 
            endif;
        ?>

<script>
    const error = document.querySelector('.error');
    const success = document.querySelector('.success');

    setTimeout(()=>{
        error.classList.add('hidden');
    }, 10000)

    setTimeout(()=>{
        success.classList.add('hidden');
    }, 10000)



</script>