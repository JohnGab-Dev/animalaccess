<?= $this->extend('layouts/petownerLayout')?>
<?= $this->Section('content')?>

<div class="w-full h-screen relative">
    <?= $this->include('components/clientNavBar')?>
    <?= $this->include('components/editPetProfile')?>
    <?= $this->include('components/toastify')?>

    
<div class="w-full h-auto md:h-screen bg-neutral-200 pt-[4.5rem] pb-4 px-3 flex flex-col gap-2 font-medium">
  <div class="w-full h-full flex flex-col md:flex-row items-stretch gap-2">

    <!-- LEFT COLUMN: PET PROFILE -->
    <div class="w-full md:w-1/3 lg:w-1/4 h-auto md:h-full flex flex-col gap-2">
      <div class="w-full h-full flex-1 border bg-white rounded-xl shadow-lg px-4 py-4 flex flex-col items-center">
        <div class="w-full flex items-center justify-between mb-4">
          <h1 class="font-medium"> Pet Profile</h1>
          <button class="openEdit px-3 py-1 rounded-md bg-blue-600 hover:bg-blue-700 active:opacity-50 text-xs text-white duration-300"><i class="fa-solid fa-pencil"></i> Edit Picture</button>
        </div>

        <div class="w-full h-auto xl:h-full flex flex-col justify-start items-center text-sm gap-2">
          <img src="<?= empty($pet['petProfile']) ? base_url('assets/petDefault.png') : base_url('uploads/'.esc($pet['petProfile']))?>" alt="Pet" class="h-[10rem] w-[10rem] md:h-[8rem] md:w-[8rem] rounded-full border object-cover">
          <h1 class="text-4xl "><?= esc($pet['petName'])?></h1>

          <div class="w-full flex flex-col justify-center p-4 gap-2 border-t">
            <?php 
              $bday = $pet['petBday'];
              $formatted_bday = date("F j, Y", strtotime($bday));
            ?>
            <h1><span class="font-medium text-neutral-500">Birthday:</span> <?= esc($formatted_bday)?></h1>
            <h1><span class="font-medium text-neutral-500">Type:</span> <?= esc($pet['petType'])?></h1>
            <h1><span class="font-medium text-neutral-500">Breed:</span> <?= esc($pet['petBreed'])?></h1>
            <h1><span class="font-medium text-neutral-500">Weight:</span> <?= esc($pet['petWeight'])?> kg</h1>
          </div>
        </div>
      </div>
    </div>

    <!-- RIGHT COLUMN: MEDICAL HISTORY -->
    <div class="w-full md:w-2/3 lg:w-3/4 h-full flex flex-col bg-white rounded-xl shadow-lg overflow-hidden">
      <!-- Sticky Header -->
      <div class="w-full px-4 py-3 flex justify-between items-center sticky top-0 bg-white border-b z-10">
        <h1 class="font-medium">Medical History</h1>
      </div>

      <!-- Scrollable Table -->
      <div class="w-full flex-1 overflow-y-auto px-4 py-4">
        <table class="dataTable display w-full duration-300" id="myTable">
          <thead class="bg-neutral-100 text-left text-sm">
            <tr>
              <th class="py-2 px-2">Date</th>
              <th class="py-2 px-2">Service Conducted</th>
              <th class="py-2 px-2">Action</th>
            </tr>
          </thead>
          <tbody class="text-sm font-medium">
            <?php if(!empty($records)): ?>
              <?php foreach($records as $record): ?>
                <tr class="border-b hover:bg-neutral-50">
                  <?php $date_time = date('F j, Y - g:i A', strtotime(esc($record['date_created']))); ?>
                  <td class="py-2 px-2"><?= $date_time ?></td>
                  <td class="py-2 px-2"><?= esc($record['servName']) ?></td>
                  <td class="py-2 px-2">
                    <a href="/clinic/pet-record?id=<?= $record['histId']?>" class="px-2 py-1 text-blue-600 hover:text-blue-800 cursor-pointer">
                      <button class="px-2 py-1 rounded-lg text-xs bg-blue-600 hover:bg-blue-700 text-white font-medium"><i class="fa-solid fa-eye"></i> View</button>
                    </a>
                  </td>
                </tr>
              <?php endforeach; ?>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>

  </div>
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


</script>

<?= $this->endSection()?>