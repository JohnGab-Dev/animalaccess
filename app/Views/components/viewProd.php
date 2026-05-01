<?php if(isset($prods)):?>
<?php foreach($prods as $prod):?>
<div onmousedown="closeEditdiv(<?= $prod['prodId']?>, event)" class="cont editDiv<?= $prod['prodId']?> trans w-full h-screen flex items-center justify-center fixed top-0 right-0 left-0 z-40 opacity-0 pointer-events-none px-3">
    <div class="divEdit<?= $prod['prodId']?> w-full sm:w-4/6 md:w-3/6 lg:w-2/6 h-auto rounded-2xl bg-white shadow-lg px-6 py-5 flex flex-col gap-4 relative">
    <!-- Header -->
    <div class="w-full flex justify-between items-start pb-2">
        <h1 class="text-lg font-semibold flex items-center gap-2 text-gray-800">
            <i class="fa-solid fa-circle-info"></i> Product Details
        </h1>
        <p onclick="closeEdit(<?= $prod['prodId']?>)" 
           class="text-lg hover:text-red-600 duration-300 cursor-pointer active:opacity-50">
            <i class="fa-solid fa-xmark"></i>
        </p>
    </div>

    <!-- Product Image -->
    <div class="w-full h-56 bg-gray-100 rounded-xl overflow-hidden flex items-center justify-center">
        <img src="<?= !empty($prod['prodImage']) ? base_url('uploads/').$prod['prodImage'] : base_url('assets/prodDefault.png') ?>" 
             alt="<?= esc($prod['prodName']) ?>" 
             class="w-full h-full hover:scale-105 duration-300">
    </div>

    <!-- Product Info -->
    <div class="flex flex-col gap-2">
        <h2 class="text-xl font-bold text-gray-900"><?= esc($prod['prodName']) ?></h2>

        <div class="flex items-center justify-between">
            <p class="text-sm text-gray-700">Stock: 
                <span class="font-semibold <?= $prod['prodStock'] <= 5 ? 'text-red-600' : 'text-green-600' ?>">
                    <?= esc($prod['prodStock']) ?>
                </span>
            </p>
            <p class="text-sm font-medium flex items-center gap-1">
                <?php if ($prod['prodStock'] > 0): ?>
                    <span class="w-2 h-2 bg-green-500 rounded-full"></span> 
                    <span class="text-green-700">Available</span>
                <?php else: ?>
                    <span class="w-2 h-2 bg-red-500 rounded-full"></span> 
                    <span class="text-red-700">Out of Stock</span>
                <?php endif; ?>
            </p>
        </div>

        <div class="mt-2">
            <p class="text-sm text-gray-700 leading-relaxed">
                Description: 
                <?= esc($prod['prodDesc']) ?: '<span class="text-gray-400 italic">No description provided.</span>' ?>
            </p>
        </div>
    </div>

    <!-- Footer -->
    <div class="w-full flex justify-end mt-4">
        <button onclick="closeEdit(<?= $prod['prodId']?>)" 
                class="px-4 py-2 bg-neutral-600 text-white text-sm font-medium rounded-md hover:bg-neutral-700 duration-300 active:opacity-50">
            Close
        </button>
    </div>
</div>

</div>
<?php endforeach;?>
<?php endif;?>

<script>
    function editPop(n) {
        const popCont = document.querySelector(".editDiv" + n);
        popCont.classList.add("opacity-1", "pointer-events-auto");
        popCont.classList.remove("opacity-0", "pointer-events-none");
    }

    function closeEdit(n) {
        const popCont = document.querySelector(".editDiv" + n);
        popCont.classList.remove("opacity-1", "pointer-events-auto");
        popCont.classList.add("opacity-0", "pointer-events-none");
    }

    function closeEditdiv(n, event) {
        const popCont = document.querySelector(".editDiv" + n);
        const popdiv = document.querySelector(".divEdit" + n);

        if (!popdiv.contains(event.target)) {
            popCont.classList.remove("opacity-1", "pointer-events-auto");
            popCont.classList.add("opacity-0", "pointer-events-none");
        }
    }

</script>