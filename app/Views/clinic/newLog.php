<?= $this->extend('layouts/clinicLayout')?>
<?= $this->Section('content')?>

<div class="w-full h-screen flex justify-between relative font-medium">
    <?= $this->include('components/sidebar')?>
    <?= $this->include('components/clinic-nav-res')?>
    <?= $this->include('components/toastify')?>

    <div class="mainC w-full lg:w-[81%] h-[100dvh] bg-neutral-200 fixed top-0 right-0 duration-300 flex flex-col overflow-y-auto scr">
        <?= $this->include('components/clinicNav')?>

        <div class="w-full h-full px-3 md:px-5 flex flex-col gap-2 pb-4 pt-2 overflow-y-auto scr">
            <div class="w-auto h-8 flex items-center justify-between text-sm">
                <div class="w-auto h-full flex items-center justify-center rounded-full gap-2 px-1">

                    <a href="/clinic/petowners" class="font-medium hover:text-blue-700 duration-300">Petowner</a> 
                    <span> <i class="fa-solid fa-chevron-right"></i> </span>
                    <a href="/clinic/manage-petowners?id=<?= esc($owner['ownerId'])?>" class="font-medium hover:text-blue-700 duration-300" ><?= esc($owner['ownerSurname'])?></a> 
                    <span> <i class="fa-solid fa-chevron-right"></i> </span>
                    <p class=" font-medium" >New Service Log</p> 
                    
                </div>

            </div>

            <div class="w-full h-auto bg-white rounded-xl shadow-lg text-sm flex">
                <div class="w-full border-l h-full flex flex-col">
                    <div class="w-full px-4 py-2 h-auto flex flex-col bg-white rounded-t-xl">
                        <h1 class=" font-medium"><i class="fa-solid fa-plus"></i> Create a New Service Log</h1>
                    </div>

                    <form action="/clinic/add-service-log" method="post" class="w-full h-full flex flex-col px-4 gap-2 overflow-y-auto">
                         <?= csrf_field()?>
                        <?php $errors = session('errors'); ?>

                        <div class="w-full h-auto flex gap-4">
                            <div class="w-1/2 h-auto hidden md:flex flex-col gap-4 p-4">
                                <img src="<?= base_url('/assets/vetmed1.jpeg')?>" alt="" class="w-full">
                            </div>
                        
                            <div class="w-full md:w-1/2 h-auto flex flex-col gap-4 justify-start">
                                <h1 class="text-xs"><span class="text-red-600">*</span>Note: If the field is not applicable, just type N/A</h1>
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
                                    <label for="servId" class="text-sm">Service Conducted</label>
                                    <select name="servId" id="servId" class=" w-full h-10 px-2 py-1 outline-none border border-neutral-400 focus:border-blue-600 focus:border-2  rounded-md" placeholder="Enter pet name here">
                                        <option value="">--Select--</option>
                                        <?php
                                            if(!empty($servs)):
                                                foreach ($servs as $serv):
                                        ?>
                                            <option value="<?= esc($serv['servId'])?>" <?= old('servId') == esc($serv['servId'] ? 'selected' : '')?>><?= esc($serv['servName'])?></option>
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
                                    <label for="staffId" class="text-sm">Assisted by:</label>
                                    <select name="staffId" id="staffId" class=" w-full h-10 px-2 py-1 outline-none border border-neutral-400 focus:border-blue-600 focus:border-2  rounded-md" placeholder="Enter pet name here">
                                        <option value="">--Select--</option>
                                        <?php
                                            if(!empty($staffs)):
                                                foreach ($staffs as $staff):
                                        ?>
                                            <option value="<?= esc($staff['userID'])?>" <?= old('staffId') == esc($staff['userID'] ? 'selected' : '')?>><?= esc($staff['staffFname'])." ".esc($staff['staffSurname'])?></option>
                                        <?php 
                                                endforeach;
                                            endif;
                                        ?>
                                    </select>
                                    <?php 
                                        if(isset($errors)):
                                        
                                    ?>
                                        <p class="text-red-500 text-xs w-full text-left leading-2"><?= $errors->getError('staffId')?></p>
                                    
                                    <?php
                                        endif;
                                    ?>
                                </div>
    
                                <div class="w-full h-auto flex flex-col">
                                    <label for="weight" class="text-sm">Pet's Updated Weight(kg)</label>
                                    <input type="number" step="any" name="weight" id="weight" class=" w-full h-10 px-2 py-1 outline-none border border-neutral-400 focus:border-blue-600 focus:border-2  rounded-md" value="<?= old('weight')?>" placeholder="Current weight">
                                    <?php 
                                        if(isset($errors)):
                                        
                                    ?>
                                        <p class="text-red-500 text-xs w-full text-left leading-2"><?= $errors->getError('weight')?></p>
                                    
                                    <?php
                                        endif;
                                    ?>
                                </div>

                                <div class="w-full h-auto flex flex-col">
                                    <label for="vs" class="text-sm">Vital Signs</label>
                                    <textarea name="vs" id="vs" class=" w-full h-24 px-2 py-1 outline-none border border-neutral-400 focus:border-blue-600 focus:border-2  rounded-md resize-none" value="<?= old('vs')?>" placeholder="Enter vital signs here"></textarea>
                                    <?php 
                                        if(isset($errors)):
                                        
                                    ?>
                                        <p class="text-red-500 text-xs w-full text-left leading-2"><?= $errors->getError('vs')?></p>
                                    
                                    <?php
                                        endif;
                                    ?>
                                </div>
                            </div>
                        </div>
                            

                            <div class="w-full h-auto flex flex-col mb-3">
                                <label for="diagnosis" class="text-sm">Diagnosis</label>
                                <textarea name="diagnosis" id="diagnosis" class=" w-full h-44 resize-none px-2 py-1 outline-none border border-neutral-400 focus:border-blue-600 focus:border-2  rounded-md" value="<?= old('diagnosis')?>" placeholder="Describe the diagnosis done"></textarea>
                                <?php 
                                    if(isset($errors)):
                                    
                                ?>
                                    <p class="text-red-500 text-xs w-full text-left leading-2"><?= $errors->getError('diagnosis')?></p>
                                
                                <?php
                                    endif;
                                ?>
                            </div>

                            <div class="w-full h-auto flex flex-col mb-3">
                                <label for="treat" class="text-sm">Treatment</label>
                                <textarea name="treat" id="treat" class=" w-full h-44 resize-none px-2 py-1 outline-none border border-neutral-400 focus:border-blue-600 focus:border-2  rounded-md" value="<?= old('treat')?>" placeholder="Treatment done"></textarea>
                                <?php 
                                    if(isset($errors)):
                                    
                                ?>
                                    <p class="text-red-500 text-xs w-full text-left leading-2"><?= $errors->getError('treat')?></p>
                                
                                <?php
                                    endif;
                                ?>
                            </div>

                            <div class="w-full h-auto flex flex-col mb-3">
                                <label for="px" class="text-sm">Prescription</label>
                                <textarea name="px" id="px" class=" w-full h-44 resize-none px-2 py-1 outline-none border border-neutral-400 focus:border-blue-600 focus:border-2  rounded-md" value="<?= old('px')?>" placeholder="Medicine recommendations "></textarea>
                                <?php 
                                    if(isset($errors)):
                                    
                                ?>
                                    <p class="text-red-500 text-xs w-full text-left leading-2"><?= $errors->getError('px')?></p>
                                
                                <?php
                                    endif;
                                ?>
                            </div>

                            <div class="w-full h-auto flex flex-col mb-3">
                                <label for="notes" class="text-sm">Notes</label>
                                <textarea name="notes" id="notes" class=" w-full h-44 resize-none px-2 py-1 outline-none border border-neutral-400 focus:border-blue-600 focus:border-2  rounded-md" value="<?= old('notes')?>" placeholder="Any reminders or message "></textarea>
                                <?php 
                                    if(isset($errors)):
                                    
                                ?>
                                    <p class="text-red-500 text-xs w-full text-left leading-2"><?= $errors->getError('notes')?></p>
                                
                                <?php
                                    endif;
                                ?>
                            </div>
                                    
                            <fieldset class="border border-neutral-400 rounded-lg p-4">
                                <legend>Make next schedule of visit here(optional)</legend>

                                <div class="w-full h-auto flex flex-col mb-3">
                                    <label for="nv" class="text-sm">Next Visit</label>
                                    <input type="date" name="nv" id="nv" min="<?= date('Y-m-d')?>" class=" w-full h-10 px-2 py-1 outline-none border border-neutral-400 focus:border-blue-600 focus:border-2  rounded-md" value="<?= old('nv')?>">
                                    <?php 
                                        if(isset($errors)):
                                        
                                    ?>
                                        <p class="text-red-500 text-xs w-full text-left leading-2"><?= $errors->getError('nv')?></p>
                                    
                                    <?php
                                        endif;
                                    ?>
                                </div>

                                <div class="w-full h-auto flex flex-col mb-3">
                                    <label for="start" class="text-sm">Start Time</label>
                                    <input type="time" id="start" name="start" class="w-full h-10 px-2 py-1 outline-none border border-neutral-400 focus:border-blue-600 focus:border-2  rounded-md">
                                    <?php 
                                        if(isset($errors)):
                                        
                                    ?>
                                        <p class="text-red-500 text-xs w-full text-left leading-2"><?= $errors->getError('start')?></p>
                                    
                                    <?php
                                        endif;
                                    ?>
                                    
                                </div>

                                <div class="w-full h-auto flex flex-col mb-3">
                                    <label for="end" class="text-sm">End Time</label>
                                    <input type="time" id="end" name="end" class="w-full h-10 px-2 py-1 outline-none border border-neutral-400 focus:border-blue-600 focus:border-2  rounded-md">
                                    <?php 
                                        if(isset($errors)):
                                        
                                    ?>
                                        <p class="text-red-500 text-xs w-full text-left leading-2"><?= $errors->getError('end')?></p>
                                    
                                    <?php
                                        endif;
                                    ?>
                                    
                                </div>

                                <div class="w-full h-auto flex flex-col mb-3">
                                    <label for="purp" class="text-sm">Purpose</label>
                                    <textarea name="purp" id="purp" class=" w-full h-44 resize-none px-2 py-1 outline-none border border-neutral-400 focus:border-blue-600 focus:border-2  rounded-md" value="<?= old('purp')?>"></textarea>
                                    <?php 
                                        if(isset($errors)):
                                        
                                    ?>
                                        <p class="text-red-500 text-xs w-full text-left leading-2"><?= $errors->getError('purp')?></p>
                                    
                                    <?php
                                        endif;
                                    ?>
                                </div>
                            </fieldset>
                            
                            <div class="w-full h-auto flex justify-end mb-4">
                                <button type="submit" class="submit px-3 py-1 rounded-lg bg-blue-600 text-white hover:bg-blue-700 duration-300 text-sm">Create Service Log</button>
                            </div>
                            
                            
                    
                    </form>
                    <?php session()->remove('errors'); ?>   
                       
                </div>
            </div>
        </div>
    </div>
</div> 


<script>
    function warn(n){
        Swal.fire({
            title: "Are you sure you want to hide and disable this account?",
            showDenyButton: true,
            showCancelButton: false,
            confirmButtonText: "Yes",
            denyButtonText: `No, cancel it`
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = "/admin/users/delete/" + n;
            }
        });
    }

    

</script>
<?= $this->endSection()?>


