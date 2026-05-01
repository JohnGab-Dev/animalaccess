<?= $this->extend('layouts/petownerLayout')?>
<?= $this->Section('content')?>

<div class="w-full h-screen relative font-medium">
    <?= $this->include('components/clientNavBar')?>
    <?= $this->include('components/addReview')?>
    
    <div class="w-full h-full bg-neutral-200 pt-[4.5rem] pb-4 px-3 flex items-center justify-center gap-2 font-medium">
       <div class="w-full md:w-4/5 h-full bg-white rounded-lg shadow-lg p-4 text-sm overflow-x-auto" >
            <h1>History of Appointments</h1>
            <table class="dataTable w-full display duration-300" id="myTable">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Time</th>
                        <th>Pet</th>
                        <th>Service</th>
                        <th>Type</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                    <?php
                        if(!empty($apps)):
                            foreach($apps as $app):
                    ?>
                    <tr>
                        <td><?= date('F j, Y', strtotime(esc($app['appDate'])))?></td>
                        <td><?= date('g:i A', strtotime(esc($app['appStart'])))?> - <?= date('g:i A', strtotime(esc($app['appEnd'])))?></td>
                        <td><?= esc($app['petName'])?></td>
                        <td><?= esc($app['servName'])?></td>
                        <td><span class="px-1 rounded-sm <?= $app['appType'] == 'Next Schedule' ? 'bg-blue-200 text-blue-600' : 'bg-purple-200 text-purple-600' ?>"><?= esc($app['appType'])?></span></td>
                        <td><span class="px-1 <?= $app['appStatus'] == 'Completed' ? 'bg-green-200 text-green-600' : 'bg-red-200 text-red-600'?> rounded-sm"><?= esc($app['appStatus'])?></span></td>
                        <td>
                            <a href="/clinic/appointments/app-record?id=<?= $app['appId']?>"><button class="px-2 py-1 rounded-lg text-xs bg-blue-600 hover:bg-blue-700 text-white  font-medium"><i class="fa-solid fa-eye"></i> View</button></a>
                        </td>
                    </tr>
                    <?php endforeach;?>
                    <?php endif;?>
                </tbody>
            </table>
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
            <p class="text-sm text-gray-600">
                We’d love to hear about your experience with us and your furry friend! 🐶🐱
            </p>
            <p class="text-sm text-gray-600">
                Your feedback helps us improve our services and make every visit even better.
            </p>
        </div>

            <button class="popbtn w-full px-4 py-2 rounded-xl bg-green-500 text-white hover:bg-green-600 duration-300 text-sm font-semibold shadow-md hover:shadow-lg active:scale-95">
                Rate us
            </button>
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

    window.addEventListener("load", () => {
        fetch("/clinic/email-send")
            .then(res => res.json())
            .then(data => console.log(data))
            .catch(err => console.error("Email send failed", err));
    });

        $(document).ready(function(){
        $('.popbtn').click(function(){
            $('.review').addClass('active');
        })

        $('.review').click(function(){
            if(!(event.target).closest('.form')){
                $('.review').removeClass('active');
            }
        })

        $('.closeRev').click(function(){
            $('.review').removeClass('active');
        })
    });

    const slideup = document.querySelector(".animate-slideUp");

    function closeSlideUp(){
        slideup.classList.replace("flex", "hidden");
    }

</script>

<?= $this->endSection()?>