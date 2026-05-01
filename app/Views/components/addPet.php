<div class="cont addPet trans w-full h-screen flex items-start justify-center fixed top-0 right-0 left-0 z-40 px-3 py-5 overflow-y-auto scr">
    <div class="divAddpet w-full sm:w-[28rem] h-auto rounded-2xl bg-white p-6 flex flex-col gap-4 pb-4">
        <div class="w-full h-auto pb-2 flex justify-between items-start">
            <h1 class="text-lg font-medium flex flex-col">
                <span><i class="fa-solid fa-plus"></i> Add Pet</span>
            </h1>
            <p class="closeAdd text-lg hover:text-red-600 duration-300 cursor-pointer active:opacity-50">
                <i class="fa-solid fa-xmark"></i>
            </p>
        </div>

        <form action="/clinic/manage-petowners/add-pet?id=<?= esc($owner['ownerId'])?>" method="post" class="w-full h-auto">
            <?= csrf_field() ?>

            <?php if (session()->getFlashdata('errors')): ?>
                <script>$(".addPet").addClass("active");</script>
            <?php endif; ?>

            <?php $errors = session('errors'); ?>

            <div class="w-full h-auto flex flex-col gap-4">
                <!-- PET NAME -->
                <div class="w-full flex flex-col">
                    <label for="name" class="text-sm">Pet Name</label>
                    <input type="text" name="name" value="<?= old('name')?>" placeholder="Enter pet name" class="w-full h-10 px-2 py-1 outline-none border border-neutral-400 focus:border-blue-600 focus:border-2 rounded-md">
                    <?php if(isset($errors)): ?>
                        <p class="text-red-500 text-xs"><?= $errors->getError('name')?></p>
                    <?php endif; ?>
                </div>

                <!-- BIRTHDAY -->
                <div class="w-full flex flex-col">
                    <label for="bday" class="text-sm">Birthday</label>
                    <input type="date" name="bday" value="<?= old('bday')?>" class="w-full h-10 px-2 py-1 outline-none border border-neutral-400 focus:border-blue-600 focus:border-2 rounded-md">
                    <?php if(isset($errors)): ?>
                        <p class="text-red-500 text-xs"><?= $errors->getError('bday')?></p>
                    <?php endif; ?>
                </div>

                <!-- TYPE -->
                <div class="w-full flex flex-col">
                    <label for="type" class="text-sm">Type</label>
                    <select id="petType" name="type" class="w-full h-10 px-2 py-1 outline-none border border-neutral-400 focus:border-blue-600 focus:border-2 rounded-md">
                        <option value="" disabled <?= old('type') ? '' : 'selected'?>>Select pet type</option>
                        <option value="Dog" <?= old('type') == 'Dog' ? 'selected' : '' ?>>Dog</option>
                        <option value="Cat" <?= old('type') == 'Cat' ? 'selected' : '' ?>>Cat</option>
                        <option value="Rabbit" <?= old('type') == 'Rabbit' ? 'selected' : '' ?>>Rabbit</option>
                        <option value="Bird" <?= old('type') == 'Bird' ? 'selected' : '' ?>>Bird</option>
                        <option value="Hamster" <?= old('type') == 'Hamster' ? 'selected' : '' ?>>Hamster</option>
                        <option value="Guinea Pig" <?= old('type') == 'Guinea Pig' ? 'selected' : '' ?>>Guinea Pig</option>
                        <option value="Turtle" <?= old('type') == 'Turtle' ? 'selected' : '' ?>>Turtle</option>
                        <option value="Reptile" <?= old('type') == 'Reptile' ? 'selected' : '' ?>>Reptile</option>
                        <option value="Others" <?= old('type') == 'Others' ? 'selected' : '' ?>>Others</option>
                    </select>
                    <input type="text" id="otherType" name="other_type" value="<?= old('other_type')?>" class="mt-2 <?= old('type') == 'Others' ? '' : 'hidden' ?> w-full h-10 px-2 py-1 outline-none border border-neutral-400 focus:border-blue-600 focus:border-2 rounded-md" placeholder="Enter other pet type">
                    <?php if(isset($errors)): ?>
                        <p class="text-red-500 text-xs"><?= $errors->getError('type')?></p>
                    <?php endif; ?>
                </div>

                <!-- BREED -->
                <div class="w-full flex flex-col">
                    <label for="breed" class="text-sm">Breed</label>
                    <select id="petBreed" name="breed" class="w-full h-10 px-2 py-1 outline-none border border-neutral-400 focus:border-blue-600 focus:border-2 rounded-md">
                        <option value="" disabled>Select breed</option>
                    </select>
                    <input type="text" id="otherBreed" name="other_breed" value="<?= old('other_breed')?>" class="mt-2 hidden w-full h-10 px-2 py-1 outline-none border border-neutral-400 focus:border-blue-600 focus:border-2 rounded-md" placeholder="Enter other breed">
                    <?php if(isset($errors)): ?>
                        <p class="text-red-500 text-xs"><?= $errors->getError('breed')?></p>
                    <?php endif; ?>
                </div>

                <!-- WEIGHT -->
                <div class="w-full flex flex-col">
                    <label for="weight" class="text-sm">Weight (kg)</label>
                    <input type="number" step="any" name="weight" value="<?= old('weight')?>" placeholder="Enter pet's weight" class="w-full h-10 px-2 py-1 outline-none border border-neutral-400 focus:border-blue-600 focus:border-2 rounded-md">
                    <?php if(isset($errors)): ?>
                        <p class="text-red-500 text-xs"><?= $errors->getError('weight')?></p>
                    <?php endif; ?>
                </div>
            </div>

            <div class="w-full flex justify-end">
                <button type="submit" class="submit mt-4 px-3 py-1 rounded-lg bg-blue-600 text-white hover:bg-blue-700 duration-300 text-sm font-medium">Add</button>
            </div>

            <?php session()->remove('errors'); ?>
        </form>
    </div>
</div>

<script>
    $(document).ready(function(){

        $(".addPetPlus").click(() => $(".addPet").addClass("active"));
        $(".closeAdd").click(() => $(".addPet").removeClass("active"));
        $(".addPet").mousedown(function(event){
            if(!event.target.closest(".divAddpet")){
                $(".addPet").removeClass("active");
            }
        });
        
        const breeds = {
            "Dog": ["Aspin", "Shih Tzu", "Pomeranian", "Labrador Retriever", "Chihuahua", "Poodle", "Siberian Husky", "Others"],
            "Cat": ["Puspin", "Persian", "Siamese", "Maine Coon", "British Shorthair", "Others"],
            "Rabbit": ["Lionhead", "Holland Lop", "Netherland Dwarf", "New Zealand White", "Others"],
            "Bird": ["Lovebird", "Cockatiel", "Parrot", "Budgie", "Others"],
            "Hamster": ["Syrian Hamster", "Dwarf Hamster", "Others"],
            "Guinea Pig": ["American Guinea Pig", "Abyssinian Guinea Pig", "Others"],
            "Turtle": ["Red-Eared Slider", "Sulcata Tortoise", "Box Turtle", "Others"],
            "Reptile": ["Iguana", "Gecko", "Ball Python", "Others"]
        };

        const oldType = "<?= old('type')?>";
        const oldBreed = "<?= old('breed')?>";

        const $breedSelect = $("#petBreed");
        const $otherType = $("#otherType");
        const $otherBreed = $("#otherBreed");

        if (oldType && breeds[oldType]) {
            breeds[oldType].forEach(b => {
                const selected = (b === oldBreed) ? "selected" : "";
                $breedSelect.append(`<option value="${b}" ${selected}>${b}</option>`);
            });
            if (oldBreed === "Others" || oldType === "Others") {
                $otherBreed.removeClass("hidden");
            }
        }

        $("#petType").change(function(){
            const selectedType = $(this).val();
            $breedSelect.empty().append(`<option value="" disabled selected>Select breed</option>`);
            $otherType.addClass("hidden");
            $otherBreed.addClass("hidden");

            if(selectedType === "Others"){
                $otherType.removeClass("hidden");
                $breedSelect.html(`<option value="Others" selected>Others</option>`);
                $otherBreed.removeClass("hidden");
            } else {
                breeds[selectedType]?.forEach(b => {
                    $breedSelect.append(`<option value="${b}">${b}</option>`);
                });
            }
        });

        $("#petBreed").change(function(){
            if($(this).val() === "Others"){
                $otherBreed.removeClass("hidden");
            } else {
                $otherBreed.addClass("hidden");
            }
        });
    });
</script>
