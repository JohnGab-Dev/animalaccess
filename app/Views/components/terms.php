<div onclick="closeqdiv(event)" class="cont addDiv1 trans w-full h-screen flex items-start justify-center fixed top-0 right-0 left-0 z-40 px-3 opacity-0 pointer-events-none py-5 overflow-y-auto scr">
    <div class="divAdd1 w-full md:w-3/6 h-5/5 rounded-2xl bg-white px-4 py-2 flex flex-col gap-4 pb-4">
        <div class="w-full h-auto flex justify-end items-start pb-2">
            
            <p onclick="closeq()" class=" text-lg hover:text-red-600 duration-300 cursor-pointer active:opacity-50"><i class="fa-solid fa-xmark"></i></p>
        </div>
        <div class="w-full h-auto px-5 pb-5 text-sm">
            <h1 class="text-3xl font-medium text-center"><span>Terms and Conditions</span></h1>

            <br>
            
            <h1 class=" font-medium">Effective Date: 2025</h1>
            <p class="text-justify">By signing in on our website, you agree to be bound by the following Terms and Conditions. Please read them carefully before registration or logging in.</p><br>


            <h1 class=" font-medium text-justify">1. Acceptance of Terms<span class="font-normal"> - by using this site and registering an account with Animal Access Veterinary Clinic, you agree to comply with these Terms and our Privacy Policy. If you do not agree, please do not use our site.</span></h1>

            <h1 class=" font-medium text-justify">2. Account Registration<span class="font-normal"> - to book appointments or access client services, you must create an account with accurate, complete, and up-to-date information. You are responsible for maintaining the confidentiality of your login details.</span></h1>
            

            <h1 class=" font-medium text-justify">3. Appointment Booking<span class="font-normal"> - by using this site and registering an account with Animal Access Veterinary Clinic, you agree to comply with these Terms and our Privacy Policy. If you do not agree, please do not use our site.</span></h1>

            <h1 class=" font-medium text-justify">4. Acceptance of Terms<span class="font-normal"> - you agree to use our online booking system responsibly. We ask that you book appointments with accurate pet and owner details.</span></h1>

            <h1 class=" font-medium text-justify">5. Pet Health Records and Information<span class="font-normal"> - by creating an account, you consent to the collection and secure storage of your pet's health records and personal information as described in our Privacy Policy. This data will only be used for providing veterinary care and related communications.</span></h1>
            

            <h1 class=" font-medium text-justify">6. Communication<span class="font-normal"> - you agree to receive email communications related to your appointments.</span></h1>

            <h1 class=" font-medium text-justify">7. Liability<span class="font-normal"> - Animal Access Veterinary Clinic is not liable for any damages arising from misuse of the website, delays in service, or technical issues. Our liability is limited to the fullest extent permitted by applicable law.</span></h1>

            <h1 class=" font-medium text-justify">8. Governing Law<span class="font-normal"> - these Terms shall be governed by the laws of Philippines, and any disputes shall be subject to the jurisdiction of local courts.</span></h1><br>

            <h1 class="text-justify">Upon registration, you confirm that you have read and agree to these Terms and Conditions.</h1>

            <div class="w-full h-auto flex justify-end">
                <button onclick="closeq()" class="px-4 py-1 font-semibold bg-neutral-600 text-white hover:bg-neutral-700 duration-300 rounded-md active:bg-opacity-80">Close</button>
            </div>
            
        </div>
    </div>
</div>


<script>
    const popCont1 = document.querySelector(".addDiv1");
    const popdiv1 = document.querySelector(".divAdd1");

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