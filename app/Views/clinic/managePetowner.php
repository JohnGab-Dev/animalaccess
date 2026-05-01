    <?= $this->extend('layouts/clinicLayout')?>
    <?= $this->Section('content')?>

    <div class="w-full h-screen flex justify-between relative font-medium">
        <?= $this->include('components/sidebar')?>
        <?= $this->include('components/clinic-nav-res')?>
        <?= $this->include('components/toastify')?>

        <div class="mainC w-full lg:w-[81%] h-[100dvh] bg-neutral-200 fixed top-0 right-0 duration-300 flex flex-col overflow-y-auto scr">
            <?= $this->include('components/clinicNav')?>
            <?= $this->include('components/addPet')?>
            <?= $this->include('components/updatePetowner')?>

            <div class="w-full h-full px-3 md:px-5 flex flex-col gap-2 overflow-y-auto scr pb-4 pt-2">
                <div class="w-auto h-10 flex items-center justify-between text-sm">
                    <div class="w-auto h-full flex items-center justify-center rounded-full gap-2 px-1">

                        <a href="/clinic/petowners" class=" font-medium hover:text-blue-700 duration-300">Petowner</a>

                        <span> <i class="fa-solid fa-chevron-right"></i> </span>
                        <p class=" font-medium" ><?= esc($owner['ownerSurname'])?></p> 
                        
                    </div>

                    <div class=" w-auto h-full flex items-center gap-3 relative">

                        <span class="openOp bg-blue-900 shadow-md active:opacity-50 text-white cursor-pointer font-semibold hover:bg-blue-950 px-2 py-1 rounded-full">
                            Options <i class="fa-solid fa-chevron-down"></i>
                        </span>

                        <div class="options w-64 h-5/5 hidden flex-col bg-white rounded-lg shadow-md z-30 absolute top-[2rem] right-[-0.5rem] p-2">
                            <a href="/clinic/add-service-log?id=<?= esc($owner['ownerId'])?>" class="w-full h-auto rounded-lg flex items-center  hover px-2 py-2 gap-2 cursor-pointer">
                                <div class="w-auto h-auto flex flex-col ">
                                    <i class="fa-solid fa-clipboard-list text-2xl text-green-600"></i>
                                </div>
                                <div class="w-auto h-auto flex flex-col ">
                                    <p>Add Service Log</p>
                                </div>  
                            </a>
                            
                            <span class="addPetPlus w-full h-auto rounded-lg flex items-center  hover px-2 py-2 gap-2 cursor-pointer">
                                <div class="w-auto h-auto flex flex-col ">
                                    <i class="fa-solid fa-plus text-2xl text-green-600"></i>
                                </div>
                                <div class="w-auto h-auto flex flex-col ">
                                    <p>Add pet</p>
                                </div>  
                            </span>
                            <?php if(session()->get('user')['userType'] == 'vet_owner' || session()->get('user')['userType'] == 'admin'):?>
                            <span class="editUser w-full h-auto rounded-lg flex items-center  hover px-2 py-2 gap-2 cursor-pointer">
                                <div class="w-auto h-auto flex flex-col ">
                                    <i class="fa-solid fa-pencil text-2xl text-blue-600"></i>
                                </div>
                                <div class="w-auto h-auto flex flex-col ">
                                    <p>Edit Information</p>
                                </div>  
                            </span>
                           
                            <span onclick="warn(<?= $owner['userId']?>)" class="w-full h-auto rounded-lg flex items-center  hover px-2 py-2 gap-2 cursor-pointer">
                                <div class="w-auto h-auto flex flex-col ">
                                    <i class="fa-solid fa-box-archive text-2xl text-red-600"></i>
                                </div>
                                <div class="w-auto h-auto flex flex-col ">
                                    <p>Disable Account</p>
                                </div>  
                            </span>
                             <?php endif;?>
                        </div>
                    </div>
                </div>

                <div class="w-full h-auto md:h-full bg-white rounded-xl shadow-lg text-sm flex flex-col md:flex-row">
                    <div class="w-full md:w-[25%] border-b md:border-r h-auto md:h-full py-2">
                        <div class="w-full h-auto flex justify-between items-center px-4">
                            <h1 class=" font-medium">Owner</h1>
                        </div>
                        
                        <div class="w-full h-auto md:h-2/5 flex flex-col items-center justify-center">
                            <img src="<?= base_url('assets/clientDefault.png')?>" alt="" class="w-[9rem] h-[9rem] ">
                            <h1 class="font-medium text-xl text-center"><?= esc($owner['ownerFname'])?></h1>   
                        </div>

                        <div class="w-full h-auto md:h-3/5 flex flex-col justify-start border-t p-4 gap-2 overflow-x-auto scr">
                            <h1><span class="text-neutral-500">Email: </span> <?= esc($owner['userEmail'])?></h1>
                            <h1><span class="text-neutral-500">Contact: </span><?= esc($owner['ownerCpnum'])?></h1>
                            <h1><span class="text-neutral-500">Address: </span> <?= esc($owner['ownerAddress'])?></h1>
                        </div>

                    </div>

                    <div class="w-full md:w-[75%] border-l h-full flex flex-col overflow-y-auto scr">
                        <div class="w-full px-4 py-2 h-auto flex justify-between sticky top-0 bg-white rounded-t-xl">
                            <h1 class=" font-medium">Pets</h1>

                            <div class="w-[80%] md:w-[40%] h-8 border bg-neutral-100 rounded-full has-[input:focus]:border-blue-600 has-[input:focus]:border-2 flex items-center px-4">
                                <input type="search" class="searchbar py-1 px-1 w-full bg-neutral-100 outline-none" placeholder="Search pet name...." onkeyup="Search()" autofocus>
                                <i class="fa-solid fa-magnifying-glass"></i>
                            </div>
                        </div>

                        <div class="con w-full h-auto flex flex-wrap px-4 gap-4 pb-4">
                        <?php 
                            if(!empty($pets)):
                        ?>
                            <?php 
                                foreach($pets as $pet):
                            ?>
                            <div class="pets w-full md:w-[48%] h-44 flex gap-2 border rounded-xl shadow-sm shadow-neutral-400 p-1">
                                <div class="w-3/6 h-full flex items-center justify-center">
                                    <img src="<?= empty($pet['petProfile']) ? base_url('assets/petDefault.png') : base_url('uploads/'.esc($pet['petProfile']))?>" alt="cat" class="w-[9rem] h-[9rem] rounded-full">
                                </div>
                        
                                <div class="w-3/6 h-full text-xs flex flex-col gap-0.5 justify-center">
                                    <h1 class="h1"><span class="text-neutral-500">Name:</span> <?= esc($pet['petName'])?></h1>
                                    <?php 
                                        $current_date = date("Y-m-d");
                                        $birthdate = $pet['petBday'];

                                        $diff = date_diff(date_create($birthdate), date_create($current_date));

                                        $years = $diff->y;
                                        $months = $diff->m;

                                        $age_display = '';
                                        if ($years > 0) {
                                            $age_display .= $years . ' year' . ($years > 1 ? 's' : '');
                                        }
                                        if ($months > 0) {
                                            if ($age_display !== '') $age_display .= ', ';
                                            $age_display .= $months . ' month' . ($months > 1 ? 's' : '');
                                        }
                                        if ($age_display === '') {
                                            $age_display = 'Less than a month';
                                        }
                                    ?>
                                    <h1><span class="text-neutral-500">Age:</span> <?= esc($age_display)?></h1>
                                    <h1><span class="text-neutral-500">Type:</span> <?= esc($pet['petType'])?> </h1>
                                    <h1><span class="text-neutral-500">Breed:</span> <?= esc($pet['petBreed'])?></h1>
                                    <h1><span class="text-neutral-500">Status: </span> <span class="font-medium">
                                        <span class="p-1 text-xs rounded-md <?= $pet['petClinicState'] == 'Verified' ? 'bg-green-200 text-green-600' :  'bg-yellow-200 text-yellow-600'?>"><?= esc($pet['petClinicState'])?></span></span>
                                    </h1>
                                    <h1 class=""><span class="text-neutral-500">Actions: </span>
                                        <div class="w-auto h-auto flex gap-1">
                                            <a href="/clinic/manage-pet?id=<?= esc($pet['petId'])?>"><button class="p-1 rounded-md text-xs bg-green-600 hover:bg-green-700 active:opacity-50 text-white"><i class="fa-solid fa-gear"></i> Manage</button></a>
                                            
                                            <?php if(session()->get('user')['userType'] == 'vet_owner' || session()->get('user')['userType'] == 'admin'):?>
                                            <button class="p-1 rounded-md text-xs bg-red-600 hover:bg-red-700 active:opacity-50 text-white font-medium cursor-pointer" onclick="warnDisPet(<?= esc($pet['petId'])?>)"><i class=" fa-solid fa-box-archive"></i> Archive</button>
                                            <?php endif;?>
                                        </div>
                                        
                                    </h1>
                                </div>
                                
                            </div>
                        <?php 
                            endforeach;
                        ?>
                    <?php 
                        else:
                    ?>
                            <div class="pets w-full h-44 flex items-center justify-center">
                            <h1>No pets found!</h1>
                            </div>
                    <?php 
                        endif;
                    ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div> 


    <script>
        window.addEventListener("load", () => {
            fetch("/clinic/pet-scan")
                    .then(res => res.json())
                    .then(data => console.log(data))
                    .catch(err => console.error("Notification send failed", err));
                });


        function warn(n){
            Swal.fire({
                title: "Are you sure you want to disable this account?",
                showDenyButton: true,
                showCancelButton: false,
                confirmButtonText: "Yes",
                denyButtonText: `No, cancel it`
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = "/clinic/petowners/arhive-petowner?id=" + n;
                }
            });
        }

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

    


        const Search = () => {
            var input, filter, container, pets, petsName, i, txtValue;
            input = document.querySelector(".searchbar");
            filter = input.value.toUpperCase();
            container = document.querySelector(".con");
            pets = container.querySelectorAll(".pets"); 

            for (i = 0; i < pets.length; i++) {
                petsName = pets[i].querySelector(".h1"); 
                
                if (petsName) { 
                    txtValue = petsName.textContent || petsName.innerText;
                    if (txtValue.toUpperCase().indexOf(filter) > -1) {
                        pets[i].style.display = ""; 
                    } else {
                        pets[i].style.display = "none"; 
                    }
                }
            }
        };

    </script>
    <?= $this->endSection()?>


