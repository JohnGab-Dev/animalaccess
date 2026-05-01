<?= $this->extend('layouts/mainLayout')?>
<?= $this->Section('content')?>
<?= $this->include('components/mainNav')?>

<div class="bg2 w-full h-[20rem] flex flex-col items-center justify-center gap-2 text-white" style="background-image: url('<?= base_url()?>assets/imgs/ServicesBG.png');">
     <h1 class="text-[4rem] md:text-[5rem] mt-20 leading-tight ">About Us</h1>
</div>

<div class="w-full h-auto lg:h-[20rem] flex flex-col items-start justify-center gap-2 py-10 px-5 sm:px-14 md:px-20">
    <h1 class="text-xl font-semibold">Consistent Veterinary Care</h1>
    <h1 class="text-justify indent-10 leading-[2.3rem]"> Our goal at Animal Access is to improve pets' health and well being by providing them with comprehensive veterinary care. With years of experience in the field and a strong commitment to animal care, we provide professional medical solutions that are customized to meet each pet's specific needs. Our aim is to maintain the happiness and health of your furry, through routine examinations and emergency care.</h1>     
    <h1 class="text-justify indent-10 leading-[2.3rem]"> We support a proactive approach to pet care, emphasizing preventive care in addition to illness treatment to help pets live longer, healthier lives. Each pet receives the same degree of care and consideration as if they were our own.</h1>
</div>

<div class="w-full h-auto px-5 sm:px-14 md:px-20 py-5 flex flex-col md:flex-row items-center justify-center gap-16">
    <div class="w-5/6 sm:w-4/6 md:w-2/6 h-80 flex flex-col items-center justify-center">
        <img src="<?= base_url('assets/imgs/staff2.png')?>" alt="" class="w-5/6 h-72">
        <h1 class="text-lg leading-5 text-center">Mrs. Charlotte V. Salvador</h1>
        <p class="text-xs">Veterinarian</p>
    </div>

    <div class="w-full sm:w-5/6 md:w-3/6 h-80 flex flex-col items-start ">
        <img src="<?= base_url('assets/imgs/maps.png')?>" alt="" class="w-full h-72">
        
        <p class="w-full text-xs text-center">Cagayan Valley Road, Brgy. Sapang Putol, San Ildefonso, Bulacan, Philippines</p>
        <p class="w-full text-xs text-center">Address</p>
    </div>
</div>

<div class="w-full px-5 sm:px-14 md:px-20 py-10 h-auto">
    <p class="text-justify indent-10 leading-[2.3rem] ">At Animal Access, we prioritize the general wellness of our pets rather than just treating illnesses. We offer knowledgeable advice catered to to the needs of each animal and instruct pet owners on the best ways to care for their pets. Our clinic is intended to be a friendly environment where owners can feel secure in the treatment that their pets receive and pets feel safe.</p>
</div>  


<div class="w-full px-5 sm:px-14 md:px-20 pb-10 h-auto">
    <div class="w-full h-[20rem] flex items-center gap-4 px-5 py-7 bg-blue-900 rounded-[3rem] ">
        <div class="w-10 h-full flex items-center justify-center ">
            <i class="left fa-solid fa-chevron-left px-5 py-4 rounded-full bg-white hover:opacity-80 cursor-pointer"></i>
        </div>
        <div class="scr w-11/12 h-full overflow-x-auto">

            <div class=" w-max h-full flex gap-10 ">
                <img src="<?= base_url('assets/imgs/AAVC_pic1.jpg')?>" class="w-80 h-full bg-white rounded-2xl">
                <img src="<?= base_url('assets/imgs/AAVC_pic2.jpg')?>" class="w-80 h-full bg-white rounded-2xl">
                <img src="<?= base_url('assets/imgs/AAVC_pic3.jpg')?>" class="w-80 h-full bg-white rounded-2xl">
                <img src="<?= base_url('assets/imgs/AAVC_pic4.jpg')?>" class="w-80 h-full bg-white rounded-2xl">
                <img src="<?= base_url('assets/imgs/AAVC_pic5.jpg')?>" class="w-80 h-full bg-white rounded-2xl">
            </div>
            

        </div>
        <div class="w-10 h-full flex items-center justify-center">
            <i class="right fa-solid fa-chevron-right px-5 py-4 rounded-full bg-white hover:opacity-80 cursor-pointer"></i>
        </div>
    </div>
</div>



<div class="w-full h-auto px-5 sm:px-14 md:px-20 py-10 flex flex-col gap-8">

  <!-- Title and description -->
  <div id="developers" class="w-full flex flex-col items-center justify-center gap-2 text-center">
    <h1 class="text-4xl font-semibold">Developers</h1>
    <p class="text-justify indent-10 leading-relaxed md:leading-8 ">
      We are students from Bulacan Agricultural State College (BASC), a college committed to creating innovative and approachable digital solutions. The purpose of this website is to improve the experience of both pet owners and veterinary professionals by increasing efficiency and optimizing operations. We guarantee smooth access to crucial features like appointment scheduling and pet health records by emphasizing responsiveness, security, and user-friendly design.
    </p>
  </div>

  <!-- Image and info bar (stick together) -->
  <div class="w-full flex flex-col items-center">
    <!-- Wrapper keeps image + info bar tightly grouped -->
    <div class="relative w-full max-w-5xl">
      <!-- Developer Image -->
      <img src="<?= base_url('assets/imgs/dev3.png')?>" 
           alt="Developers" 
           class="w-full h-auto object-contain">

      <!-- Developer Info Bar (attached below image) -->
      <div class="w-full bg-blue-900 rounded-2xl flex flex-wrap justify-center lg:justify-start lg:gap-10 items-center gap-4 sm:gap-8 lg:ml-1 px-6 lg:px-20 py-4">
        <div class="text-center text-white">
          <h1 class="text-sm font-medium">John Caesar Fajardo</h1>
          <p class="text-xs text-neutral-400">Digital Designer</p>
        </div>

        <div class="text-center text-white">
          <h1 class="text-sm font-medium">John Gabriel Completo</h1>
          <p class="text-xs text-neutral-400">Programmer</p>
        </div>

        <div class="text-center text-white">
          <h1 class="text-sm font-medium">Zyrille Ann Liboon</h1>
          <p class="text-xs text-neutral-400">Project Manager</p>
        </div>

        <div class="text-center text-white">
          <h1 class="text-sm font-medium">Jervie M. Cruz</h1>
          <p class="text-xs text-neutral-400">System Analyst</p>
        </div>

        <div class="text-center text-white">
          <h1 class="text-sm font-medium">Roger Batiancila</h1>
          <p class="text-xs text-neutral-400">Research Analyst</p>
        </div>
      </div>
    </div>
  </div>

</div>




<!-- footer -->
<?= $this->include('components/mainFooter')?>


<script>
    $(document).ready(function(){
        $(".left").click(function(){
            $(".scr").scrollLeft($(".scr").scrollLeft() - 315);
        })

        $(".right").click(function(){
            $(".scr").scrollLeft($(".scr").scrollLeft() + 315);
        })
    })
</script>

<?= $this->endSection()?>