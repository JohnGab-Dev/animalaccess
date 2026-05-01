<?= $this->extend('layouts/clinicLayout')?>
<?= $this->Section('content')?>

<div class="w-full h-screen flex justify-between relative font-medium">
    <?= $this->include('components/sidebar')?>
    <?= $this->include('components/clinic-nav-res')?>
    <?= $this->include('components/toastify')?>

    <div class="mainC w-full lg:w-[81%] h-[100dvh] bg-neutral-200 fixed top-0 right-0 duration-300 flex flex-col overflow-y-auto scr">
        <?= $this->include('components/clinicNav')?>
        <?= $this->include('components/updatePet')?>
        <div class="w-full h-full px-3 md:px-5 flex flex-col gap-2 overflow-y-auto scr pb-4 pt-2">
            <div class="w-auto h-10 flex items-center justify-between text-sm">
                <div class="w-auto h-full flex items-center justify-center rounded-full gap-2 px-1">
                    <a href="/clinic/petowners" class="font-medium hover:text-blue-700 duration-300">Petowners</a> 
                    <span> <i class="fa-solid fa-chevron-right"></i> </span>
                    <a href="/clinic/manage-petowners?id=<?= $pet['ownerId']?>" class="font-medium hover:text-blue-700 duration-300" ><?= esc($pet['ownerSurname'])?></a> 
                    <span> <i class="fa-solid fa-chevron-right"></i> </span>
                    <p class=" font-medium" ><?= esc($pet['petName'])?></p> 
                    
                </div>

                <div class=" w-auto h-full flex items-center gap-3 relative">
                     <?php if(session()->get('user')['userType'] == 'vet_owner' || session()->get('user')['userType'] == 'admin'):?>
                    <span class="openOp bg-blue-900 shadow-md active:opacity-50 text-white cursor-pointer font-semibold hover:bg-blue-950 px-2 py-1 rounded-full">
                        Options <i class="fa-solid fa-chevron-down"></i>
                    </span>
                    <?php endif;?>
                        <div class="options w-64 h-5/5 hidden flex-col bg-white rounded-lg shadow-md z-30 absolute top-[2rem] right-[-0.5rem] p-2 font-medium">
                            <span class="editPet w-full h-auto rounded-lg flex items-center  hover px-2 py-2 gap-2 cursor-pointer">
                                <div class="w-auto h-auto flex flex-col ">
                                    <i class="fa-solid fa-pencil text-2xl text-blue-600"></i>
                                </div>
                                <div class="w-auto h-auto flex flex-col ">
                                    <p>Edit Information</p>
                                </div>  
                            </span>

                            <span onclick="warnDisPet(<?= esc($pet['petId'])?>)" class="w-full h-auto rounded-lg flex items-center  hover px-2 py-2 gap-2 cursor-pointer">
                                <div class="w-auto h-auto flex flex-col ">
                                    <i class="fa-solid fa-box-archive text-2xl text-red-600"></i>
                                </div>
                                <div class="w-auto h-auto flex flex-col ">
                                    <p>Archive Pet</p>
                                </div>  
                            </span>
                        </div>
                </div>

            </div>

            <div class="w-full h-auto md:h-full bg-white rounded-xl shadow-lg text-sm flex flex-col md:flex-row">
                <div class="w-full md:w-[25%] border-b md:border-r h-auto md:h-full py-2">
                    <h1 class="ml-4 font-medium">Pet</h1>
                    <div class="w-full h-auto md:h-2/5 flex flex-col items-center justify-center">
                        <img src="<?= empty($pet['petProfile']) ? base_url('assets/petDefault.png') : base_url('uploads/'.esc($pet['petProfile']))?>" alt="" class=" w-[9rem] h-[9rem] rounded-full">
                        <h1 class="font-semibold text-xl text-center"><?= esc($pet['petName'])?></h1>
                    </div>

                    <div class="w-full h-auto md:h-3/5 flex flex-col justify-start p-4 gap-2 border-y ">
                        <?php 
                            $bday = $pet['petBday'];
                            $formatted_bday = date("F j, Y", strtotime($bday));
                        ?>
                        <h1><span class="text-neutral-500">Birthday:</span>  <?= esc($formatted_bday)?></h1>
                        <h1><span class="text-neutral-500">Type:</span>  <?= esc($pet['petType'])?></h1>
                        <h1><span class="text-neutral-500">Breed:</span>  <?= esc($pet['petBreed'])?></h1>
                        <h1><span class="text-neutral-500">Weight:</span>  <?= esc($pet['petWeight'])?> kg</h1>
                    </div>
                </div>

                <div class="w-full md:w-[75%] border-l h-full flex flex-col overflow-y-auto scr">
                    <div class="w-full px-4 py-2 h-auto flex justify-between sticky top-0 bg-white rounded-t-xl">
                        <h1 class=" font-medium">Medical History</h1>
                    </div>

                    <div class="con w-full h-full px-4 gap-6 pb-4 overflow-auto scr">
                        <table class="dataTable display w-full duration-300" id="myTable">
                            <thead>
                                <tr class="text-left">
                                    <th>Date</th>
                                    <th>Service Conducted</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody class="text-sm font-medium">
                                <?php 
                                if(!empty($records)):
                                    foreach($records as $record):
                                    ?>
                                <tr class="">
                                    <?php
                                        $date_time = date('F j, Y - g:i A', strtotime(esc($record['date_created'])));
                                    ?>
                                    <td><?= $date_time?></td>
                                    <td><?= esc($record['servName'])?></td>
                                    <td>
                                        <a href="/clinic/pet-record?id=<?= $record['histId']?>" class="px-1 py-0.5 font-medium hover:text-neutral-700 cursor-pointer"><button class="p-1 rounded-md text-xs bg-neutral-600 hover:bg-neutral-700 active:opacity-50 text-white"><i class="fa-solid fa-eye"></i> View</button></a>
                                    </td>
                                </tr>
                                <?php 
                                    endforeach;
                            ?>
                            <?php endif;?>

                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div> 


<script>
    function warnDisPet(n){
        Swal.fire({
            title: "Are you sure you want to hide this pet?",
            showDenyButton: true,
            showCancelButton: false,
            confirmButtonText: "Yes",
            denyButtonText: `No, cancel it`
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = "/clinic/manage-pet/arhive-pet?id=" + n;
            }
        });
    }

    const openOp = document.querySelector(".openOp");
    const options = document.querySelector(".options");
    
    openOp.addEventListener("click", (event) => {
        event.stopPropagation(); 
        options.classList.toggle("hidden");
    });
    document.addEventListener("click", (event) => {
        if (!openOp.contains(event.target) && !options.contains(event.target)) {
            if (!options.classList.contains("hidden")) {
                options.classList.add("hidden");
            }
        }
    });
</script>
<?= $this->endSection()?>


