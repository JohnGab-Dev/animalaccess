<?= $this->extend('layouts/clinicLayout')?>
<?= $this->Section('content')?>

<?= $this->include('components/toastify')?>
<nav class="w-full h-16 bg-white shadow-md flex items-center justify-end fixed top-0 px-4 md:px-10 lg:px-20 flex-shrink-0">
     
    
    <?php if(session()->get('user')['userType'] == 'vet_owner' || session()->get('user')['userType'] == 'admin'):?>
        <a href="/clinic/pet-records"><button class="px-3 py-1 rounded-lg bg-black text-white hover:bg-neutral-700 duration-300 text-sm font-medium active:opacity-80"><i class="fa-solid fa-arrow-left"></i> <span class="hidden md:inline">Back to Pet Records</span> </button></a>
    <?php elseif(session()->get('user')['userType'] == 'vet_staff' || session()->get('user')['userType'] == 'vet'):?>
        <a href="/clinic/manage-pet?id=<?= $pet['petId']?>"><button class="px-3 py-1 rounded-lg bg-black text-white hover:bg-neutral-700 duration-300 text-sm font-medium active:opacity-80"><i class="fa-solid fa-arrow-left"></i> <span class="hidden md:inline">Back to Manage Pet</span></button></a>
    <?php elseif(session()->get('user')['userType'] == 'pet_owner'):?>
        <a href="/petowner/manage-pet?id=<?= $pet['petId']?>"><button class="px-3 py-1 rounded-lg bg-black text-white hover:bg-neutral-700 duration-300 text-sm font-medium active:opacity-80"><i class="fa-solid fa-arrow-left"></i> <span class="hidden md:inline">Back to Manage Pet</span></button></a>
    <?php endif;?>
    
</nav>

<div class=" w-full h-auto flex flex-col items-center gap-3 bg-neutral-200 pt-20 pb-10 font-medium px-4">
    <div class="printDiv w-full md:w-5/6 lg:w-4/6 h-5/5 bg-white p-4 overflow-x-auto">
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
                <h1 class="text-2xl text-center">Medical Record</h1>
            </div>
            <table class=" w-full border text-sm dataTable display">
            
                <tr>
                    <td class="w-1/3">Date:</td>
                    <td><?= date('F j, Y', strtotime(esc($record['date_created'])))?></td>
                </tr>

                <tr>
                    <td class="w-1/3">Time:</td>
                    <td><?= date('g:i A', strtotime(esc($record['date_created'])))?></td>
                </tr>

                <tr>

                    <td class="w-1/3">Pet Owner:</td>
                    <td>
                        <?php 
                            if($pet['ownerMname'] != ''){
                                echo esc($pet['ownerFname']." ".$pet['ownerMname'][0].". ".$pet['ownerSurname']);
                            }else{
                                echo esc($pet['ownerFname']." ".$pet['ownerSurname']);
                            }
                        ?>
                    </td>
                </tr>

                <tr>
                    <td class="w-1/3">Pet:</td>
                    <td><?= esc($pet['petName'])?></td>
                </tr>

                <tr>
                    <td class="w-1/3">Weight:</td>
                    <td><?= esc($record['histUpdated_weight'])?></td>
                </tr>

                <tr>
                    <td class="w-1/3" ><?= $vetType == 'vet_owner' || $vetType == 'vet' ? 'Veterinarian' : 'Groomer/Staff'?>:</td>
                    <td>
                        <?php 
                            $mname = $vet['mname'] ?? '';
                            echo esc($vet['fname']." ".($mname != '' ? $mname[0].". " : "").$vet['surname']);
                        ?>
                    </td>
                </tr>
                <tr>
                    <td class="w-1/3">Assisted by:</td>
                    <td>
                        <?php 
                            if($staff['staffMname'] != ''){
                                echo esc($staff['staffFname']." ".$staff['staffMname'][0].". ".$staff['staffSurname']);
                            }else{
                                echo esc($staff['staffFname']." ".$staff['staffSurname']);
                            }
                        ?>
                    </td>
                </tr>
                <tr>
                    <td colspan="2" class="text-center bg-neutral-200">Results on Service Conducted</td>
                </tr>
                <tr>
                    <td class="w-1/3">Service Conducted:</td>
                    <td><?= esc($serv['servName'])?></td>
                </tr>

                <tr>
                    <td class="w-1/3">Vital Signs:</td>
                    <td><?= esc($record['histVitalsign'])?></td>
                </tr>

                <tr>
                    <td class="w-1/3">Diagnosis:</td>
                    <td><?= esc($record['histDiagnosis'])?></td>
                </tr>

                <tr>
                    <td class="w-1/3">Treatment:</td>
                    <td><?= esc($record['histTreatment'])?></td>
                </tr>

                <tr>
                    <td class="w-1/3">Prescription:</td>
                    <td><?= esc($record['histPrescription'])?></td>
                </tr>

                <tr>
                    <td class="w-1/3">Notes:</td>
                    <td><?= esc($record['histNote'])?></td>
                </tr>

                <tr>
                    <td class="w-1/3">Products used/checked out:</td>
                    <td>
                        <?php if(!empty(esc($prodUsed))):
                                foreach ($prodUsed as $prod):
                            ?>
                            <li><?= esc($prod['stockoutQTY'])?> item/s of <?= esc($prod['prodName'])?></li>
                        <?php 
                                endforeach;
                            else:?>
                            <span>N/A</span>
                        <?php endif;?>
                    </td>
                </tr>

                <tr>
                    <td class="w-1/3">Next Schedule:</td>
                    <td>
                        <?php if(!empty($nv)):?>
                        <?= date('F j, Y', strtotime(esc($nv['appDate'])))?> | <?=date('g:i A', strtotime(esc($nv['appStart']))) ?> - <?=date('g:i A', strtotime(esc($nv['appEnd']))) ?>
                        <?php else:?>
                            <span> N/A</span>
                        <?php endif;?>
                    </td>
                </tr>


            </table>
        </div>

        <div class="w-full h-[10rem] flex flex-col items-end justify-center pr-10" >
            <h1 class="underline">
                <?php 
                    if($vetType != 'vet_staff'){
                        $mname = $vet['mname'] ?? '';
                        echo esc($vet['fname']." ".($mname != '' ? $mname[0].". " : "").$vet['surname']);
                    }else{
                ?>
                Charlotte V. Salvador
                <?php }?>
            </h1>
            <h1 class="mr-[2rem]">Veterinarian</h1>
        </div>
        
    </div>
    <?php if(session()->get('user')['userType'] != 'pet_owner'):?>
        <form action="/clinic/add-product-used?servconId=<?= $record['servConId']?>&histId=<?= $record['histId']?>" method="post" class="w-4/6 h-auto flex justify-end gap-4">
            <?= csrf_field()?>
            <?php if(date('Y-m-d', strtotime($record['date_created'])) == date('Y-m-d')):?>
                <button type="submit" class="shadow-lg hover:bg-blue-950 duration-300 h-10 px-3 py-1 bg-blue-900 rounded-lg text-sm md:text-base text-white font-medium active:opacity-50"><i class="fa-solid fa-file-medical"></i> Record Product Usage</button>
            <?php endif;?>
            <button type="button" onclick="window.print()" class="shadow-lg hover:bg-neutral-700 duration-300 h-10 text-sm md:text-base px-3 py-1 bg-neutral-600 rounded-lg text-white font-medium active:opacity-50"><i class="fa-solid fa-print"></i> Print</button>
        </form>
    <?php endif;?>
</div>


<script>
    window.addEventListener("load", () => {
        fetch("/clinic/email-send")
            .then(res => res.json())
            .then(data => console.log(data))
            .catch(err => console.error("Email send failed", err));
        });
</script>
<?= $this->endSection()?>