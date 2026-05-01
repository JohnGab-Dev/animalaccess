<?php if(!empty($staffs)):?>
    <?php foreach($staffs as $staff):?>
<div onmousedown="closeEditdiv(<?= esc($staff['staffId'])?>, event)" class="cont divEdit<?= esc($staff['staffId'])?> trans w-full h-screen flex items-center justify-center fixed top-0 right-0 left-0 z-40 opacity-0 pointer-events-none px-3">
    <div class="divUpdate<?= $staff['staffId']?> w-full sm:w-4/6 md:w-3/6 h-5/5 rounded-2xl bg-white px-4 py-2 flex flex-col gap-4 pb-4">
        <div class="w-full h-auto pb-2 flex justify-between items-start">
            <h1 class="text-lg font-medium flex flex-col"><span><i class="fa-solid fa-pencil"></i> Edit Staff Information</span></h1>
            <p onclick="closeEdit(<?= esc($staff['staffId'])?>)" class="text-lg hover:text-red-600 duration-300 cursor-pointer active:opacity-50"><i class="fa-solid fa-xmark"></i></p>
        </div>
        <form action="/clinic/staff/update-staff?id=<?= $staff['staffId']?>" method="post" class="w-full h-auto">
            <?= csrf_field()?>

        <?php if (session()->getFlashdata('updateErrors')):?>
            <script>
                    document.addEventListener("DOMContentLoaded", function() {
                        const popE = document.querySelector(".divEdit" + <?= session()->getFlashdata('updateErrorId') ?>);
                        if (popE) {
                            popE.classList.add("opacity-1", "pointer-events-auto");
                            popE.classList.remove("opacity-0", "pointer-events-none");
                        }
                    });
            </script>
        <?php endif; ?>
           
            <?php $errors = session('updateErrors'); ?>
            <div class="w-full h-auto flex flex-col md:flex-row gap-4">
                <div class="w-full h-full flex flex-col gap-4">
                    <div class="w-full h-auto flex flex-col">
                        <label for="fname" class="text-sm">Firstname</label>
                        <input type="text" name="fname" class=" w-full h-10 px-2 py-1 outline-none border border-neutral-400 focus:border-blue-600 focus:border-2  rounded-md" value="<?= esc($staff['staffFname'])?>">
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
                        <input type="text" name="mname" class=" w-full h-10 px-2 py-1 outline-none border border-neutral-400 focus:border-blue-600 focus:border-2  rounded-md" value="<?= esc($staff['staffMname'])?>" > 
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
                        <input type="text" name="lname" class=" w-full h-10 px-2 py-1 outline-none border border-neutral-400 focus:border-blue-600 focus:border-2  rounded-md" value="<?= esc($staff['staffSurname'])?>" >
                    <?php 
                        if(isset($errors)):

                    ?>
                        <p class="text-red-500 text-xs w-full text-left leading-2"><?= $errors->getError('lname')?></p>
                    <?php
                        endif;
                    ?>
                    </div>

                    

                </div>
                <div class="w-full h-full flex flex-col gap-4">
                    <div class="w-full h-auto flex flex-col">
                        <label for="cpnum" class="text-sm">Contact Number</label>
                        <input type="number" name="cpnum" id="cpnum" class=" w-full h-10 px-2 py-1 outline-none border border-neutral-400 focus:border-blue-600 focus:border-2  rounded-md" value="<?= esc($staff['staffCpnum'])?>">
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
                        <input type="text" name="address" class=" w-full h-10 px-2 py-1 outline-none border border-neutral-400 focus:border-blue-600 focus:border-2  rounded-md" value="<?= esc($staff['staffAddress'])?>" >
                    <?php 
                        if(isset($errors)):

                    ?>
                        <p class="text-red-500 text-xs w-full text-left leading-2"><?= $errors->getError('address')?></p>
                    <?php
                        endif;
                    ?>
                    </div>

                    <div class="w-full h-auto flex flex-col">
                        <label for="role" class="text-sm">Access Role</label>
                        <select name="role" id="role" class=" w-full h-10 px-2 py-1 outline-none border border-neutral-400 focus:border-blue-600 focus:border-2  rounded-md" >
                            <option value="">--Select--</option>
                            <option value="vet_staff" <?= esc($staff['userType']) == 'vet_staff' ? 'selected' : ''?> >Staff</option>
                            <option value="vet" <?= esc($staff['userType']) == 'vet' ? 'selected' : ''?> >Veterinarian</option>
                        </select>
                        
                    <?php 
                        if(isset($errors)):

                    ?>
                        <p class="text-red-500 text-xs w-full text-left leading-2"><?= $errors->getError('role')?></p>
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

    <?php endforeach;?>
<?php endif;?>

<script>
    function editStaff(n){
        const popCont = document.querySelector(".divEdit" + n);
        popCont.classList.add("opacity-1", "pointer-events-auto");
        popCont.classList.remove("opacity-0", "pointer-events-none");
    }
   function closeEdit(n) {
        const popCont = document.querySelector(".divEdit" + n);
        popCont.classList.remove("opacity-1", "pointer-events-auto");
        popCont.classList.add("opacity-0", "pointer-events-none");
    }

    function closeEditdiv(n, event) {
        const popCont = document.querySelector(".divEdit" + n);
        const popdiv = document.querySelector(".divUpdate" + n);

        if (!popdiv.contains(event.target)) {
            popCont.classList.remove("opacity-1", "pointer-events-auto");
            popCont.classList.add("opacity-0", "pointer-events-none");
        }
    }
</script>
