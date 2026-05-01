<?= $this->extend('layouts/mainLayout')?>
<?= $this->Section('content')?>

<?= $this->include('components/mainNav')?>
<div class="w-full h-auto flex flex-col relative">
    <div class="bg2 w-full h-[26rem] flex items-center justify-center px-10 z-10" style="background-image: url('<?= base_url()?>assets/imgs/ServicesBG.png');">
        <h1 class="text-white text-5xl md:text-7xl">Services</h1>
        
    </div>
    <?= $this->include('components/popService')?>

    <div class="w-full h-auto flex flex-col items-center gap-4 absolute top-2/3 z-20">
        <div class="w-full h-auto px-5 flex items-start justify-center">
            <div class="w-full lg:w-11/12 bg-blue-900 rounded-[2.5rem] mb-10 p-5 flex flex-col gap-6">
    
                <!-- First Row -->
                <div class="w-full flex flex-col md:flex-row gap-4">
                    <!-- Card -->
                    <div class="w-full md:w-1/3 bg-white rounded-xl flex flex-col p-4">
                        <div class="w-full h-28 flex justify-center">
                            <img src="<?= base_url('assets/imgs/consultation.png')?>" alt="" class="w-3/6 h-full object-contain">
                        </div>
                        <h1 class="text-2xl md:text-3xl mb-1">Consultation</h1>
                        <p class="text-justify text-sm leading-7">A thorough veterinary consultation helps detect potential health issues early and provides expert advice on pet care. Whether it's a routine check-up or concerns about your pet’s behavior or diet, we are here to help. Our goal is to keep your pet happy, healthy, and thriving.</p>
                    </div>

                    <div class="w-full md:w-1/3 bg-white rounded-xl flex flex-col p-4">
                        <div class="w-full h-28 flex justify-center">
                            <img src="<?= base_url('assets/imgs/surgery.png')?>" alt="" class="w-3/6 h-full object-contain">
                        </div>
                        <h1 class="text-2xl md:text-3xl mb-1">Surgery</h1>
                        <p class="text-justify text-sm leading-7">We perform both routine and complex surgical procedures with precision and care. From spaying and neutering to life-saving operations, we ensure a safe and comfortable experience for your pet. Our clinic is equipped with modern surgical tools and a dedicated team to provide the best outcomes.</p>
                    </div>

                    <div class="w-full md:w-1/3 bg-white rounded-xl flex flex-col p-4">
                        <div class="w-full h-28 flex justify-center">
                            <img src="<?= base_url('assets/imgs/vaccination.png')?>" alt="" class="w-3/6 h-full object-contain">
                        </div>
                        <h1 class="text-2xl md:text-3xl mb-1">Vaccination</h1>
                        <p class="text-justify text-sm leading-7">Protect your pet from harmful diseases with our comprehensive vaccination services. Vaccinations help build immunity against life-threatening illnesses like rabies, distemper, and parvovirus. A proper vaccination schedule is key to ensuring a long and healthy life for your pet.</p>
                    </div>
                </div>

                <!-- Second Row -->
                <div class="w-full flex flex-col md:flex-row gap-4">
                    <div class="w-full md:w-1/3 bg-white rounded-xl flex flex-col p-4">
                        <div class="w-full h-28 flex justify-center">
                            <img src="<?= base_url('assets/imgs/treatment.png')?>" alt="" class="w-3/6 h-full object-contain">
                        </div>
                        <h1 class="text-2xl md:text-3xl mb-1">Treatment</h1>
                        <p class="text-justify text-sm leading-7">Whether your pet is suffering from infections, allergies, or chronic conditions, we provide expert medical care tailored to their needs. Our clinic uses advanced diagnostic tools to identify the problem and offer the most effective treatment. We are committed to restoring your pet’s health as quickly as possible.</p>
                    </div>

                    <div class="w-full md:w-1/3 bg-white rounded-xl flex flex-col p-4">
                        <div class="w-full h-28 flex justify-center">
                            <img src="<?= base_url('assets/imgs/deworming.png')?>" alt="" class="w-3/6 h-full object-contain">
                        </div>
                        <h1 class="text-2xl md:text-3xl mb-1">Deworming</h1>
                        <p class="text-justify text-sm leading-7">Intestinal parasites can harm your pet’s health, leading to malnutrition and other serious issues. Our deworming services effectively eliminate worms and prevent future infestations. Regular deworming is essential to keeping your pet healthy and free from parasites.</p>
                    </div>

                    <div class="w-full md:w-1/3 bg-white rounded-xl flex flex-col p-4">
                        <div class="w-full h-28 flex justify-center">
                            <img src="<?= base_url('assets/imgs/groom.png')?>" alt="" class="w-3/6 h-full object-contain">
                        </div>
                        <h1 class="text-2xl md:text-3xl mb-1">Grooming</h1>
                        <p class="text-justify text-sm leading-7">Good hygiene is essential for a pet’s overall well-being. Our grooming services include bathing, nail trimming, ear cleaning, and coat maintenance to keep your pet looking and feeling great. Regular grooming also helps in detecting skin issues, parasites, and other health concerns early.</p>
                    </div>
                </div>

                <!-- Third Row -->
                <div class="w-full flex flex-col md:flex-row gap-4">
                    <div class="w-full md:w-1/3 bg-white rounded-xl flex flex-col p-4">
                        <div class="w-full h-28 flex justify-center">
                            <img src="<?= base_url('assets/imgs/shelter.png')?>" alt="" class="w-3/6 h-full object-contain">
                        </div>
                        <h1 class="text-2xl md:text-3xl mb-1">Confinement</h1>
                        <p class="text-justify text-sm leading-7">Some pets require close monitoring and specialized care during recovery from surgery or illness. Our confinement services provide a safe and comfortable space where your pet receives round-the-clock medical attention.</p>
                    </div>

                    <div class="w-full md:w-2/3 bg-white rounded-xl flex flex-col p-4">
                        <div class="w-full flex items-center gap-2">
                            <h1 class="text-2xl md:text-3xl flex items-center gap-2">
                                Laboratory 
                                <img src="<?= base_url('assets/imgs/labo.png')?>" alt="" class="w-24 h-full object-contain">
                            </h1>
                        </div>
                        
                        <div class="mt-2 space-y-2 text-sm leading-6">
                            <div>
                                <h1 class="text-lg font-medium">Complete Blood Count (CBC)</h1>
                                <p>A blood test that evaluates red and white blood cells, platelets, and hemoglobin levels to detect infections, anemia, and other health conditions.</p>
                            </div>

                            <div>
                                <h1 class="text-lg font-medium">Microscopic Examination</h1>
                                <p>Analyzes skin, ear, or fecal samples to identify parasites, bacteria, fungi, or abnormal cells.</p>
                            </div>

                            <div>
                                <h1 class="text-lg font-medium">Progesterone</h1>
                                <p>Determines the optimal breeding time for female pets, increasing the chances of a successful pregnancy.</p>
                            </div>

                            <div>
                                <h1 class="text-lg font-medium">Ultrasound</h1>
                                <p>Non-invasive imaging that provides real-time visuals of internal organs to detect pregnancies, tumors, or other medical conditions.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Buttons -->
                <div class="w-full h-[5.5rem] sm:h-[3rem] flex flex-wrap items-center justify-center gap-4 font-medium mt-4">
                    <button class="popbtn px-8 py-2 rounded-full text-white border border-white hover:opacity-80">All Services</button>
                    <a href="/login">
                        <button class="px-8 py-2 bg-white border border-white rounded-full text-blue-900 hover:opacity-80">Book now</button>
                    </a>
                </div>
            </div>
        </div>
        

        <!-- footer -->
        <?= $this->include('components/mainFooter')?>
    </div>
    
</div>


<?= $this->endSection()?>