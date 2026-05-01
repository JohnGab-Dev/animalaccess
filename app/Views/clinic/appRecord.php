<?= $this->extend('layouts/clinicLayout')?>
<?= $this->Section('content')?>

<?= $this->include('components/toastify')?>
<nav class="w-full h-16 bg-white shadow-md flex items-center justify-end fixed top-0 px-4 md:px-10 lg:px-20 flex-shrink-0">
     
    
    <?= $this->include('components/clinic-nav-res')?>   
    <?php if(session()->get('user')['userType'] == 'pet_owner'):?>
        <a href="/petowner/appointments"><button class="px-3 py-1 rounded-lg bg-black text-white hover:bg-neutral-700 duration-300 text-sm font-medium active:opacity-80"><i class="fa-solid fa-arrow-left"></i> <span class="hidden md:inline">Back to Appointments</span></button></a>
    <?php else:?>
        <a href="/clinic/appointments"><button class="px-3 py-1 rounded-lg bg-black text-white hover:bg-neutral-700 duration-300 text-sm font-medium active:opacity-80"><i class="fa-solid fa-arrow-left"></i> <span class="hidden md:inline">Back to Appointments</span></button></a>
    <?php endif;?>
    
</nav>

<div class=" w-full h-auto flex flex-col items-center gap-3 bg-neutral-200 pt-20 pb-10 font-medium px-4">
    <div class="printDiv w-full md:w-5/6 lg:w-4/6 h-5/5 bg-white p-4">
        <div class="w-full h-1/5 flex justify-center items-center gap-2">
            <div class="w-auto h-auto flex items-center gap-2 border-r-2 border-blue-600 p-2">
                <img src="<?= base_url('assets/aavc_logoB.png')?>" alt="" class="w-[3rem]">
                
            </div>
            <div class="w-auto h-auto flex flex-col items-start">
                <span class="mt-1 text-3xl font-semibold" >Animal Access Veterinary Clinic</span>
                <span class="text-xs leading-5">Cagayan Valley Road, Brgy. Sapang Putol, San Ildefonso, Bulacan, Philippines (3010)</span>
                <span class="text-xs leading-5">+63 9055847896 | animal.access@gmail.com | animalaccess.net</span>
            </div>
        </div>

        <div class="w-full h-auto mt-10">
            <div class="w-full h-auto mb-5">
                <h1 class="text-2xl text-center">Appointment Confirmation</h1>
            </div>
            <table class=" w-full border text-sm dataTable display">
            
                <tr>
                    <td class="w-1/3">Date:</td>
                    <td><?= date('F j, Y', strtotime(esc($app['appDate'])))?></td>
                </tr>

                <tr>
                    <td class="w-1/3">Time:</td>
                    <td><?= date('g:i A', strtotime(esc($app['appStart'])))?> - <?= date('g:i A', strtotime(esc($app['appEnd'])))?></td>
                </tr>

                <tr>

                    <td class="w-1/3">Pet Owner:</td>
                    <td>
                        <?php
                            if($app['ownerMname'] != ''){
                                echo esc($app['ownerFname']." ".$app['ownerMname'][0].". ".$app['ownerSurname']);
                            }else{
                                echo esc($app['ownerFname']." ".$app['ownerSurname']);
                            }
                        ?>  
                    </td>
                </tr>

                <tr>
                    <td class="w-1/3">Pet:</td>
                    <td><?= esc($app['petName'])?></td>
                </tr>

                <tr>
                    <td class="w-1/3" >Veterinarian:</td>
                    <td>
                        <?php 
                            if(!empty($vetowner)):
                                foreach($vetowner as $vetO):
                                    if($app['vetId'] == $vetO['userId']):
                                        $mname = !empty($vetO['vetMname']) ? " ".$vetO['vetMname'][0].". " : " ";
                                        echo esc($vetO['vetFname'].$mname.$vetO['vetSurname']);
                                        break;
                                    endif;
                                endforeach;
                            endif;
                            if(!empty($vets)):
                                foreach($vets as $vet):
                                    if($app['vetId'] == $vet['userId']):
                                        $mname = !empty($vet['staffMname']) ? " ".$vet['staffMname'][0].". " : " ";
                                        echo esc($vet['staffFname'].$mname.$vet['staffSurname']);
                                        break;
                                    endif;
                                endforeach;
                            endif;
                        ?>
                    </td>
                </tr>   
                <tr>
                    <td class="w-1/3">Service:</td>
                    <td><?= esc($app['servName'])?></td>
                </tr>

                <tr>
                    <td class="w-1/3">Purpose:</td>
                    <td><?= esc($app['appSpecificPurpose'])?></td>
                </tr>

                <tr>
                    <td class="w-1/3">Status:</td>
                    <td><?= esc($app['appStatus'])?></td>
                </tr>


            </table>
        </div>

        <div class="w-full h-[10rem] flex flex-col items-end justify-center pr-10" >
            <h1 class="underline">
                <?php 
                    if(!empty($vetowner)):
                        foreach($vetowner as $vetO):
                            if($app['vetId'] == $vetO['userId']):
                                $mname = !empty($vetO['vetMname']) ? " ".$vetO['vetMname'][0].". " : " ";
                                echo esc($vetO['vetFname'].$mname.$vetO['vetSurname']);
                                break;
                            endif;
                        endforeach;
                    endif;
                    if(!empty($vets)):
                        foreach($vets as $vet):
                            if($app['vetId'] == $vet['userId']):
                                $mname = !empty($vet['staffMname']) ? " ".$vet['staffMname'][0].". " : " ";
                                echo esc($vet['staffFname'].$mname.$vet['staffSurname']);
                                break;
                            endif;
                        endforeach;
                    endif;
                ?>       
            </h1>
            <h1 class="mr-[2rem]">Veterinarian</h1>
        </div>
        
    </div>
    <?php if(session()->get('user')['userType'] == 'pet_owner'):?>
    <?php else:?>
    <form action="/clinic/appointments/app-done?id=<?= esc($app['appId'])?>" method="post" class="w-4/6 h-auto flex justify-end gap-4 text-xs md:text-sm">
        <?= csrf_field()?>
        <?php if($app['appStatus'] != 'Completed'):?>
        <button type="submit" name="done" value="1" class="shadow-lg hover:bg-blue-700 duration-300 h-10 px-1 py-1 bg-blue-600 rounded-lg text-white font-medium active:opacity-50"><i class="fa-solid fa-check"></i> Mark as done</button>

        <button type="submit" name="done" value="2" class="shadow-lg hover:bg-green-700 duration-300 h-10 px-1 py-1 bg-green-600 rounded-lg text-white font-medium active:opacity-50"><i class="fa-solid fa-plus"></i> Add new log</button>
        <?php endif;?>

        <button type="button" onclick="window.print()" class="shadow-lg hover:bg-neutral-500 duration-300 h-10 px-2 py-1 bg-neutral-400 rounded-lg text-white font-medium active:opacity-50"><i class="fa-solid fa-print"></i> Print</button>
    </form>
    <?php endif?>
</div>

<?= $this->endSection()?>