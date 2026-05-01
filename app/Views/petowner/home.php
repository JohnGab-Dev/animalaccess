<?= $this->extend('layouts/petownerLayout')?>
<?= $this->Section('content')?>

<div class="w-full h-auto md:h-screen relative">
    <?= $this->include('components/clientNavBar')?>
    <?= $this->include('components/toastify')?>
    <?= $this->include('components/userUpProfile')?>
    <?= $this->include('components/addPet-UV')?>
    
    <div class="w-full h-auto md:h-screen bg-neutral-200 pt-[4.5rem] pb-4 px-3 flex flex-col font-medium">
        <div class="w-full h-full flex flex-col md:flex-row gap-2">

            <!-- LEFT COLUMN -->
            <div class="w-full md:w-1/3 lg:w-1/4 h-full flex flex-col gap-2">
                
                <!-- Profile Card -->
                <div class="flex-1 flex flex-col border bg-white rounded-xl shadow-lg p-4">
                    <div class="flex items-center justify-between mb-2">
                        <h1 class="font-medium">My Profile</h1>
                        <button onclick="openEdit()" class="openEdit px-3 py-1 rounded-md bg-blue-600 hover:bg-blue-700 active:opacity-50 text-xs text-white duration-300"><i class="fa-solid fa-pencil"></i> Edit Picture</button>
                    </div>
                    <div class="flex flex-col items-center justify-center text-sm flex-1">

                    <?php
                        $img = base_url('assets/clientDefault.png'); 
                        if(!empty($owner['ownerProfile'])){
                            $img = base_url('uploads/'.esc($owner['ownerProfile']));
                        }
                        $id = $owner['ownerId'];
                    ?>
                    <img src="<?= $img?>" alt="" class="h-[7rem] w-[7rem] rounded-full border">
                    <h1 class="text-lg mt-2"><?= esc($owner['ownerFname'])?></h1>

                    <div class="w-full flex flex-col justify-center mt-4 gap-2 px-2">
                        <h1><span class="font-medium text-neutral-400">Email: </span> <?= esc($owner['userEmail'])?></h1>
                        <h1><span class="font-medium text-neutral-400">Contact: </span> <?= esc($owner['ownerCpnum'])?></h1>
                        <h1><span class="font-medium text-neutral-400">Address: </span> <?= esc($owner['ownerAddress'])?></h1>
                    </div>
                    </div>
                </div>

                <!-- Upcoming Appointment -->
                <div class="flex-1 border bg-white rounded-xl shadow-lg p-3 flex flex-col justify-between">
                    <h1 class="font-medium mb-2">Upcoming Appointment</h1>
                    <?php if(!empty($app)):?>
                    <div class="flex items-center gap-3">
                        <?php 
                        if(!empty($pets)):
                            foreach($pets as $pet):
                            if($app['petId'] == $pet['petId']):
                                $img = esc($pet['petProfile']);
                            endif;
                            endforeach;
                        endif;
                        ?>
                        <img src="<?= empty($img) ? base_url('assets/petDefault.png') : base_url('uploads/'.$img)?>" alt="" class="h-[5rem] w-[5rem] rounded-full border">
                        <div class="flex flex-col text-xs gap-1">
                        <h1 class="font-medium"><span class="text-neutral-400">Pet: </span>
                            <?php 
                            if(!empty($pets)):
                                foreach($pets as $pet):
                                if($app['petId'] == $pet['petId']): ?>
                                    <?= esc($pet['petName'])?>
                                <?php endif;
                                endforeach;
                            endif;
                            ?>
                        </h1>
                        <h1><span class="text-neutral-400">Purpose:</span> <?= esc($app['appSpecificPurpose'])?></h1>
                        <h1><span class="text-neutral-400">Date:</span> <?= date('F j, Y', strtotime(esc($app['appDate'])))?></h1>
                        <h1><span class="text-neutral-400">Time:</span> <?= date('g:i A', strtotime(esc($app['appStart'])))?> - <?= date('g:i A', strtotime(esc($app['appEnd'])))?></h1>
                        </div>
                    </div>

                    <div class="flex justify-end mt-2">
                        <a href="/clinic/appointments/app-record?id=<?= $app['appId']?>">
                        <button class="px-2 py-1 rounded-lg text-sm bg-blue-600 hover:bg-blue-700 text-white font-medium active:opacity-50"><i class="fa-solid fa-eye"></i> View Appointment</button>
                        </a>
                    </div>
                    <?php else:?>
                    <div class="flex-1 flex items-center justify-center">
                        <h1>No upcoming appointment</h1>
                    </div>
                    <?php endif;?>
                </div>
            </div>

            <div class="w-full md:w-2/3 lg:w-3/4 h-full flex flex-col bg-white rounded-xl shadow-lg overflow-hidden">
            
            
            <div class="w-full px-4 py-3 flex flex-col md:flex-row justify-between items-center sticky top-0 bg-white border-b z-10">
                <h1 class="font-medium text-left w-full md:w-auto">Pets</h1>
                <div class="w-full md:w-[50%] h-10 border bg-neutral-100 rounded-full focus-within:border-blue-600 focus-within:border-2 flex items-center px-4">
                <input type="search" class="searchbar py-1 px-1 w-full bg-neutral-100 outline-none" placeholder="Search pet name..." onkeyup="Search()">
                <i class="fa-solid fa-magnifying-glass ml-2"></i>
                </div>
            </div>

            
            <div class="con w-full flex-1 overflow-y-auto px-4 py-4 flex flex-wrap gap-4">
                <?php if(!empty($pets)): ?>
                <?php foreach($pets as $pet): ?>
                <div class="pets w-full sm:w-full lg:w-[34%] xl:w-[32%] h-52 flex gap-2 border rounded-xl shadow-md p-2">
                    <div class="w-1/2 flex justify-center items-center">
                        <img src="<?= empty($pet['petProfile']) ? base_url('assets/petDefault.png') : base_url('uploads/'.esc($pet['petProfile']))?>" alt="pet" class="w-[8rem] h-[8rem] rounded-full object-cover">
                    </div>
                    <div class="w-1/2 flex flex-col justify-center text-xs gap-2">
                        <h1 class="h1">Name: <span class="font-medium"><?= esc($pet['petName'])?></span></h1>
                        <?php 
                        $diff = date_diff(date_create($pet['petBday']), date_create(date("Y-m-d")));
                        $age_display = ($diff->y ? $diff->y.' year'.($diff->y>1?'s':'') : '') . 
                                        ($diff->m ? ' '.$diff->m.' month'.($diff->m>1?'s':'') : '');
                        if($age_display === '') $age_display = 'Less than a month';
                        ?>
                        <h1>Age: <span class="font-medium"><?= esc($age_display)?></span></h1>
                        <h1>Type: <span class="font-medium"><?= esc($pet['petType'])?></span></h1>
                        <h1>Breed: <span class="font-medium"><?= esc($pet['petBreed'])?></span></h1>
                        <h1>Status: <span class="font-medium">
                            <span class="p-1 text-xs rounded-md <?= $pet['petClinicState'] == 'Verified' ? 'bg-green-200 text-green-600' :  'bg-yellow-200 text-yellow-600'?>"><?= esc($pet['petClinicState'])?></span></span>
                        </h1>
                        <div class="flex gap-2 items-center">
                        <span>Actions:</span>
                        <a href="/petowner/manage-pet?id=<?= esc($pet['petId'])?>">
                            <button class="px-2 py-1 rounded-lg text-xs bg-blue-600 hover:bg-blue-700 text-white font-medium active:opacity-50"><i class="fa-solid fa-eye"></i> View</button>
                        </a>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
                <?php else: ?>
                <div class="w-full flex-1 flex items-center justify-center">
                    <h1>No pets found!</h1>
                </div>
                <?php endif; ?>
            </div>
            </div>

            </div>
        </div>

        <div class="w-80 sm:w-96 bg-white/95 backdrop-blur-md fixed bottom-6 right-6 z-30 rounded-2xl shadow-2xl border border-green-100 p-5 font-medium animate-slideUp flex flex-col">
            <div class="w-full flex items-center justify-between mb-3">
                <h1 class="text-lg font-semibold text-gray-800 flex items-center gap-2">
                    🐾 Hi, Pet Owner!
                </h1>
                <p onclick="closeSlideUp()" class="closeAdd text-lg hover:text-red-600 duration-300 cursor-pointer active:opacity-50">
                    <i class="fa-solid fa-xmark"></i>
                </p>
            </div>

            <div class="space-y-2 mb-4">
                <p class="text-sm text-gray-600">Want to add a pet but not ready to avail any clinic services yet?</p>
                <p class="text-sm text-gray-600">No worries! You can now register your pet without visiting the clinic.</p>
                <p class="text-sm text-gray-600">Plus, adding unverified pets gives you access to special system features!</p>
            </div>

            <button onclick="openq()" class="  w-full px-4 py-2 rounded-xl bg-green-500 text-white hover:bg-green-600 duration-300 text-sm font-semibold shadow-md hover:shadow-lg active:scale-95">
                <i class="fa-solid fa-plus mr-1"></i> Add a Pet
            </button>
        </div>


</div>

<script>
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

    const slideup = document.querySelector(".animate-slideUp");

    function closeSlideUp(){
        slideup.classList.replace("flex", "hidden");
    }


    window.addEventListener("load", () => {
    fetch("/clinic/app-scan")
        .then(res => res.json())
        .then(data => console.log(data))
        .catch(err => console.error("App send failed", err));
    });
</script>


<?= $this->endSection()?>