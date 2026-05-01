<nav class="nav1 bg-transparent w-full h-16 flex items-center justify-between px-10 md:px-20 lg:px-28 fixed top-0 text-white duration-300 z-30 ">
    <div class="w-auto h-auto flex items-center gap-2">
        <a href="/" class=" h-full flex items-center gap-1">
            <img src="<?= base_url('assets/AnimalAccessLogo2.png')?>" alt="" class="img-nav w-8 md:w-10"><h1></h1>
            <h1 class=" text-xl font-semibold mt-2">animal access</h1>
        </a>
    </div>
    <span class="openNav cursor-pointer"><i class="fa-solid fa-bars text-xl lg:hidden "></i></span>
    <div class=" h-full hidden lg:flex items-center gap-4 mt-2 lg:text-xs xl:text-sm"> 
        <a href="/clinic-calendar" class=" font-semibold  hover:text-blue-500 duration-300">BOOK APPOINTMENT</a>
        <a href="<?= current_url() == base_url('/about') || current_url() == base_url('/services') || current_url() == base_url('/products') || current_url() == base_url('/clinic-calendar') ? '/about' : "#about"?>" class=" font-semibold hover:text-blue-500 duration-300">ABOUT US</a>

        <a href="<?= current_url() == base_url('/services') || current_url() == base_url('/about') || current_url() == base_url('/products') || current_url() == base_url('/clinic-calendar') ? '/services' : "#services"?>" class=" font-semibold  hover:text-blue-500 duration-300">SERVICES</a>

        <a href="<?= current_url() == base_url('/products') || current_url() == base_url('/about') || current_url() == base_url('/services') || current_url() == base_url('/clinic-calendar') ? '/products' : "#products"?>" class=" font-semibold  hover:text-blue-500 duration-300">PRODUCTS</a>

        <a href="#contacts" class=" font-semibold hover:text-blue-500 duration-300">CONTACTS</a>

        <a href="/login"><button class="px-2 py-1 text-xs font-semibold bg-blue-800 rounded-t-md rounded-b-xl text-white hover:bg-blue-900 duration-300">LOG IN</button></a>
    </div>

    <div class="nav-res w-[65%] sm:w-[55%] md:w-[40%] h-screen flex lg:hidden flex-col gap-2 items-center justify-start fixed top-0 right-[-100rem] bg-white z-50 text-black p-4 shadow-lg duration-200">
        <div class="w-full h-auto flex items-center justify-end">
            <p class="closeNav text-lg text-blue-900 hover duration-300 cursor-pointer px-2 active:opacity-50"><i class="fa-solid fa-xmark"></i></p>
        </div>
        <a href="/" class=" h-auto flex items-center gap-1 mb-10">
            <img src="<?= base_url('assets/aavc_logoB.png')?>" alt="" class="img-nav w-10"><h1></h1>
            <h1 class=" text-xl font-semibold mt-2">animal access</h1>
        </a>
        <a href="/clinic-calendar" class=" font-semibold hover:text-blue-500 duration-300 rounded-md p-2 hover:bg-neutral-200 text-center">BOOK APPOINTMENT</a>
        <a href="<?= current_url() == base_url('/about') || current_url() == base_url('/services') || current_url() == base_url('/products') || current_url() == base_url('/clinic-calendar') ? '/about' : "#about"?>" class=" font-semibold hover:text-blue-500 duration-300 rounded-md p-2 hover:bg-neutral-200">ABOUT US</a>

        <a href="<?= current_url() == base_url('/services') || current_url() == base_url('/about') || current_url() == base_url('/products') || current_url() == base_url('/clinic-calendar') ? '/services' : "#services"?>" class=" font-semibold  hover:text-blue-500 duration-300 rounded-md p-2 hover:bg-neutral-200">SERVICES</a>

        <a href="<?= current_url() == base_url('/products') || current_url() == base_url('/about') || current_url() == base_url('/services') || current_url() == base_url('/clinic-calendar') ? '/products' : "#products"?>" class=" font-semibold  hover:text-blue-500 duration-300 rounded-md p-2 hover:bg-neutral-200">PRODUCTS</a>

        <a href="#contacts" class=" font-semibold hover:text-blue-500 duration-300 rounded-md p-2 hover:bg-neutral-200">CONTACTS</a>

        <a href="/login"><button class="px-2 py-1 text-sm font-semibold bg-blue-800 rounded-t-md rounded-b-xl text-white hover:bg-blue-900 duration-300">LOG IN</button></a>
    </div>
</nav>

<script>

    $(document).ready(function () {
        // Open Nav
        $(".openNav").click(function (e) {
            e.stopPropagation(); // Prevent click bubbling
            $(".nav-res").removeClass("right-[-100rem]").addClass("right-0");
        });

        // Close Nav (button)
        $(".closeNav").click(function (e) {
            e.stopPropagation();
            $(".nav-res").removeClass("right-0").addClass("right-[-100rem]");
        });

        // Close Nav when clicking outside
        $(document).click(function (e) {
            if (
                !$(e.target).closest(".nav-res").length &&  // not inside nav
                !$(e.target).closest(".openNav").length     // not the open button
            ) {
                $(".nav-res").removeClass("right-0").addClass("right-[-100rem]");
            }
        });
    });
</script>