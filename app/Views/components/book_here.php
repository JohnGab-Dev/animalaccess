<?php
    if(!empty($scheds)):
        foreach ($scheds as $sched):
?>
<div onmousedown="closeEditdiv(<?= $sched['schedId']?>, event)" class="cont editDiv<?= $sched['schedId']?> trans w-full h-screen flex items-center justify-center fixed top-0 right-0 left-0 z-40 opacity-0 pointer-events-none px-4">
    <div class="divEdit<?= $sched['schedId']?> w-full sm:w-4/6 md:w-3/6 lg:w-2/6 h-5/5 rounded-2xl bg-white px-4 py-2 flex flex-col gap-4 pb-4">
        <div class="w-full h-16 flex justify-between items-start">
            <h1 class="text-lg font-medium flex flex-col"><span><i class="fa-solid fa-book"></i> Book an appointment for <br> <span class="text-sm text-blue-900"><?= date('F j, Y', strtotime(esc($sched['schedDate'])))?> | <?= date('g:i A', strtotime(esc($sched['schedStart'])))?> - <?= date('g:i A', strtotime(esc($sched['schedEnd'])))?></span> </span></h1>
            <p onclick="closeEdit(<?= $sched['schedId']?>)" class="text-lg hover:text-red-600 duration-300 cursor-pointer active:opacity-50"><i class="fa-solid fa-xmark"></i></p>
        </div>
        <form action="/petowner/book?id=<?= $sched['schedId']?>" method="post" class="w-full h-auto" enctype="multipart/form-data">
            <?= csrf_field()?>
        <?php if (session()->getFlashdata('errors')): ?>
            <script>
                document.addEventListener("DOMContentLoaded", function() {
                    const popE = document.querySelector(".editDiv" + <?= session()->getFlashdata('errorId') ?>);
                    if (popE) {
                        popE.classList.add("opacity-1", "pointer-events-auto");
                        popE.classList.remove("opacity-0", "pointer-events-none");
                    }
                });
            </script>
        <?php endif; ?>
        <?php $errors = session('errors'); ?>
        <div class="w-full h-full flex flex-col items-center gap-3">
            
                <div class="w-full h-auto flex flex-col ">
                    <label for="petId" class="text-sm">Select which pet</label>
                    <select name="petId" id="petId" class=" w-full h-10 px-2 py-1 outline-none border border-neutral-400 focus:border-blue-600 focus:border-2 rounded-md">
                        <option value="">--Select--</option>
                        <?php 
                            if(!empty($pets)):
                                foreach ($pets as $pet):
                        ?>
                        <option value="<?= esc($pet['petId'])?>" <?=  esc($pet['petId']) == old('petId') ? 'selected' : '' ?>><?= esc($pet['petName'])?></option>
                         <?php 
                                endforeach;
                            endif;
                        ?>
                        
                    </select>
                    <?php 
                        if(isset($errors)):
                        
                    ?>
                        <p class="text-red-500 text-xs w-full text-left leading-2"><?= $errors->getError('petId')?></p>
                    
                    <?php
                        endif;
                    ?>
                </div>
                <div class="w-full h-auto flex flex-col">
                    <label for="servId" class="text-sm">Service</label>
                    <select name="servId" id="servId" class=" w-full h-10 px-2 py-1 outline-none border border-neutral-400 focus:border-blue-600 focus:border-2  rounded-md" >
                        <option value="">--Select--</option>
                        
                        <?php
                            if(!empty($servs)):
                                foreach ($servs as $serv):
                        ?>
                            <option value="<?= esc($serv['servId'])?>" <?= esc($serv['servId'] == old('servId') ? 'selected' : '')?> ><?= esc($serv['servName']) ?></option>
                        <?php 
                                endforeach;
                            endif;
                        ?>
                    </select>
                    <?php 
                        if(isset($errors)):
                        
                    ?>
                        <p class="text-red-500 text-xs w-full text-left leading-2"><?= $errors->getError('servId')?></p>
                    
                    <?php
                        endif;
                    ?>
                </div>
                <div class="w-full h-auto flex flex-col">
                    <label for="vetId" class="text-sm">Veterinarian</label>
                    <select name="vetId" id="vetId" class=" w-full h-10 px-2 py-1 outline-none border border-neutral-400 focus:border-blue-600 focus:border-2  rounded-md" placeholder="Enter pet name here">
                        <option value="">--Select--</option>
                        <option value="<?= esc($vetowner['userId'])?>" <?= old('vetId') == $vetowner['userId'] ? 'Selected' : ''?>>
                            <?php
                                $mname = !empty($vetowner['vetMname']) ? " ".$vetowner['vetMname'][0].". " : " ";
                                echo esc($vetowner['vetFname'].$mname.$vetowner['vetSurname']);
                            ?>
                        </option>
                        <?php
                            if(!empty($vets)):
                                foreach ($vets as $vet):
                        ?>
                            <option value="<?= esc($vet['userId'])?>" <?= old('vetId') == esc($vet['userId'] ? 'selected' : '')?>><?= esc($vet['staffFname'])." ".esc($vet['staffSurname'])?></option>
                        <?php 
                                endforeach;
                            endif;
                        ?>
                    </select>
                    <?php 
                        if(isset($errors)):
                        
                    ?>
                        <p class="text-red-500 text-xs w-full text-left leading-2"><?= $errors->getError('vetId')?></p>
                    
                    <?php
                        endif;
                    ?>
                </div>

                <div class="w-full h-auto flex flex-col mb-3">
                    <label for="purp" class="text-sm">Purpose</label>
                    <textarea name="purp" id="purp" class=" w-full h-20 resize-none px-2 py-1 outline-none border border-neutral-400 focus:border-blue-600 focus:border-2  rounded-md" value="<?= old('purp')?>"></textarea>
                    <?php 
                        if(isset($errors)):
                        
                    ?>
                        <p class="text-red-500 text-xs w-full text-left leading-2"><?= $errors->getError('purp')?></p>
                    
                    <?php
                        endif;
                    ?>
                </div>
                
            <div class="w-full h-auto flex justify-end">
                <button type="submit" class="submit px-3 py-1 rounded-lg bg-blue-600 text-white hover:bg-blue-700 duration-300 text-sm font-medium active:opacity-80">Save</button>
            </div>
        </div>
        </form>
    </div>
</div>
<?php endforeach;?>
<?php endif;?>

<script>
    function editPop(n) {
        const popCont = document.querySelector(".editDiv" + n);
        popCont.classList.add("opacity-1", "pointer-events-auto");
        popCont.classList.remove("opacity-0", "pointer-events-none");
    }

    function closeEdit(n) {
        const popCont = document.querySelector(".editDiv" + n);
        popCont.classList.remove("opacity-1", "pointer-events-auto");
        popCont.classList.add("opacity-0", "pointer-events-none");
    }

    function closeEditdiv(n, event) {
        const popCont = document.querySelector(".editDiv" + n);
        const popdiv = document.querySelector(".divEdit" + n);

        if (!popdiv.contains(event.target)) {
            popCont.classList.remove("opacity-1", "pointer-events-auto");
            popCont.classList.add("opacity-0", "pointer-events-none");
        }
    }

</script>