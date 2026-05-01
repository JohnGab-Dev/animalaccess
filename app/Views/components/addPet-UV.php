<div onclick="closeqdiv(event)" class="cont addDiv1 trans w-full h-screen flex items-start justify-center fixed top-0 right-0 left-0 z-40 px-3 opacity-0 pointer-events-none py-5 overflow-y-auto scr">
    <div class="divAdd1 w-full sm:w-96 rounded-2xl bg-white px-4 py-2 flex flex-col gap-4 pb-4">
        <div class="w-full h-auto flex justify-between items-start pb-2">
            <h1 class="text-lg font-medium flex flex-col"><span><i class="fa-solid fa-plus"></i> Add a Pet</span><span class="text-xs font-normal">Note: Newly added pets are unverified until you avail a clinic service for them.</span></h1>
            <span onclick="closeq()" class="text-lg hover:text-red-600 duration-300 cursor-pointer active:opacity-50"><i class="fa-solid fa-xmark"></i></span>
        </div>
        <form action="/petowner/add-pet?id=<?= esc($owner['ownerId'])?>" method="post" class="w-full h-auto">
            <?= csrf_field() ?>

            <script>
                const popCont1 = document.querySelector(".addDiv1");
                const popdiv1 = document.querySelector(".divAdd1");
            </script>

            <?php if (session()->getFlashdata('errors')): ?>
                <script>
                    popCont1.classList.add("opacity-1", "pointer-events-auto");
                    popCont1.classList.remove("opacity-0", "pointer-events-none");
                </script>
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
                <button type="submit" class="submit mt-4 px-3 py-1 rounded-lg bg-blue-600 text-white hover:bg-blue-700 duration-300 text-sm font-medium">Submit</button>
            </div>

            <?php session()->remove('errors'); ?>
        </form>
    </div>
</div>

<script>
    $(document).ready(function(){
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
    function openq(){
        popCont1.classList.add("opacity-1", "pointer-events-auto");
        popCont1.classList.remove("opacity-0", "pointer-events-none");
    }
   function closeq() {
        popCont1.classList.remove("opacity-1", "pointer-events-auto");
        popCont1.classList.add("opacity-0", "pointer-events-none");
    }

    function closeqdiv(event) {
        if (!popdiv1.contains(event.target)) {
            popCont1.classList.remove("opacity-1", "pointer-events-auto");
            popCont1.classList.add("opacity-0", "pointer-events-none");
        }
    }
</script>