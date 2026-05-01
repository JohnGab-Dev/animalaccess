<?= $this->extend('layouts/clinicLayout')?>
<?= $this->Section('content')?>

<div class="w-full h-screen flex justify-between relative font-medium">
    <?= $this->include('components/sidebar')?>
    <?= $this->include('components/toastify')?>
    <?= $this->include('components/clinic-nav-res')?>
    <div class="mainC w-full lg:w-[81%] h-[100dvh] bg-neutral-200 fixed top-0 right-0 duration-300 flex flex-col overflow-y-auto scr">
        <?= $this->include('components/clinicNav')?>
        <div class="w-full h-full px-3 md:px-5 flex flex-col gap-2 text-sm pt-2 pb-4 overflow-y-auto scr">
            <div class="w-auto h-auto md:h-10 flex flex-col md:flex-row items-center justify-end text-sm py-0.5">
                <form action="/clinic/appointments/filter-app" method="post" class="w-full h-full flex items-center gap-1">
                    <?= csrf_field()?>
                    <div class="w-full h-10 has-[input:focus]:border-blue-600 has-[input:focus]:border-2 flex items-center gap-1 bg-white px-2 rounded-full shadow-md">
                        <label for="date" class="text-xs text-slate-500 w-[40%]" >Filter by Date:</label>
                       <input type="date" id="date" name="date" class="w-[80%] h-8 outline-none text-base">
                    </div>
                    
                    <button type="submit" class="bg-blue-600 w-16 h-8 rounded-full text-white hover:bg-blue-700 active:opacity-80 font-medium">Filter</button>
                </form>

            </div>

            <div class="w-full h-auto md:h-full rounded-xl text-sm gap-2 flex flex-col">
                <div class="w-full h-auto md:h-[10%] bg-white flex flex-col md:flex-row items-center justify-between px-4 rounded-lg shadow-lg py-1 md:py-0">
                    <?php
                        $date = date('F j, Y'); 
                        if(isset($_GET['date'])){
                            $date = $_GET['date'];
                            $date = date('F j, Y', strtotime($date));
                        }
                    ?>
                    <h1>Appointments as of <?= esc($date)?></h1>
                    <div class="w-full md:w-[40%] h-[2.2rem] border bg-slate-200 rounded-full has-[input:focus]:border-blue-600 has-[input:focus]:border-2 flex items-center px-4">
                        <input type="search" class="searchbar py-1 px-1 w-full bg-slate-200 outline-none" placeholder="Search here...." onkeyup="Search()" autofocus>
                        <i class="fa-solid fa-magnifying-glass"></i>
                    </div>
                </div>
                
                <div class="con w-full h-auto md:h-[90%] md:overflow-y-auto scr flex flex-wrap gap-2 pb-6">
                    <!-- cards -->
                     <?php 
                        if(!empty($apps)):
                            foreach ($apps as $app):
                     ?>
                    <a href="/clinic/appointments/app-record?id=<?= esc($app['appId'])?>" class="cards w-full sm:w-[40%] md:w-[33%] lg:w-[24.3%] h-auto sm:h-[19rem] bg-white rounded-lg shadow-lg p-2 text-xs overflow-y-auto scr hover:bg-slate-100 duration-300">

                        <div class="w-auto h-auto flex justify-center items-center flex-col mb-2"> 
                            <img src="<?= base_url('assets/petDefault.png')?>" alt="" class="w-[40%] rounded-full">
                            <span class="cardInfo mb-2 text-base"><?= esc($app['petName'])?></span>
                            <div class="w-full flex items-center justify-center gap-2">
                                <span class="cardInfo px-2 py-0.5 rounded-full bg-neutral-200"><?= date('M j, Y', strtotime(esc($app['appDate'])))?></span>
                                <span class="cardInfo px-2 py-0.5 rounded-full bg-neutral-200"><?= date('g:i', strtotime(esc($app['appStart'])))?> - <?= date('g:i', strtotime(esc($app['appEnd'])))?> AM</span>
                            </div>
                            
                        </div>
                        <div class="w-auto h-auto px-2 flex flex-col gap-1 ">
                            <table class="myTable">
                                <tr>
                                    <td class="cardInfo py-0.5 text-neutral-500 w-1/3">Petowner:</td>
                                    <td class="cardInfo py-0.5 w-2/3">
                                        <?php 
                                            if($app['ownerMname'] != ''){
                                                echo esc($app['ownerFname']." ".$app['ownerMname'][0].". ".$app['ownerSurname']);
                                            }else{
                                                echo esc($app['ownerFname']." ".$app['ownerSurname']);
                                            }
                                        ?>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="cardInfo py-0.5 text-neutral-500 w-1/3">Vet:</td>
                                    <td class="cardInfo py-0.5 w-2/3">
                                        <?php 
                                            if(!empty($vetowner)):
                                                foreach($vetowner as $vetO):
                                                    if($app['vetId'] == $vetO['userId']):
                                                        $mname = !empty($vetO['vetMname']) ? " ".$vetO['vetMname'][0].". " : " ";
                                                        echo esc($vetO['vetFname'].$mname.$vetO['vetSurname']);
                                                        break;
                                                    endif;
                                                endforeach;
                                            endif;
                                            if(!empty($vets)):
                                                foreach($vets as $vet):
                                                    if($app['vetId'] == $vet['userId']):
                                                        $mname = !empty($vet['staffMname']) ? " ".$vet['staffMname'][0].". " : " ";
                                                        echo esc($vet['staffFname'].$mname.$vet['staffSurname']);
                                                        break;
                                                    endif;
                                                endforeach;
                                            endif;
                                        ?>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="cardInfo py-0.5 text-neutral-500 w-1/3">Service:</td>
                                    <td class="cardInfo py-0.5 w-2/3"><?= esc($app['servName'])?></td>
                                </tr>
                                <tr>
                                    <td class="cardInfo py-0.5 text-neutral-500 w-1/3">Purpose:</td>
                                    <td class="cardInfo py-0.5 w-2/3"><?= esc($app['appSpecificPurpose'])?></td>
                                </tr>
                                <tr>
                                    
                                    <td class="cardInfo py-0.5 text-neutral-500 w-1/3">Type:</td>
                                    <td class="cardInfo py-0.5 w-2/3"><span class="px-1 <?= $app['appType'] == 'Next Schedule' ? 'bg-blue-200 text-blue-600' : 'bg-purple-200 text-purple-600' ?> rounded-sm"><?= esc($app['appType'])?></span></td>
                                </tr>

                                <tr>
                                    <td class="cardInfo py-0.5 text-neutral-500 w-1/3">Status:</td>
                                    <td class="cardInfo py-0.5 w-2/3"><span class="px-1 <?= $app['appStatus'] == 'Completed' ? 'bg-green-200 text-green-600' : 'bg-red-200 text-red-600'?> rounded-sm "><?= esc($app['appStatus'])?></span></td>
                                </tr>
                            </table>
                        </div>
                    </a>
                    <?php 
                        endforeach;
                    else:
                    ?>
                    <div class="w-full h-[20%] flex items-center justify-center">
                        <h1>No appointments this day</h1>
                    </div>

                <?php 
                    endif;
                ?>
                
            </div>
        </div>
    </div>
</div>
<script>
    const Search = () => {
        let input = document.querySelector(".searchbar");
        let filter = input.value.toUpperCase();
        let container = document.querySelector(".con");
        let cards = container.querySelectorAll(".cards");

        cards.forEach(card => {
            let infos = card.querySelectorAll(".cardInfo"); 
            let match = false;

            infos.forEach(info => {
                let txtValue = info.textContent || info.innerText;
                if (txtValue.toUpperCase().indexOf(filter) > -1) {
                    match = true;
                }
            });

            if (match) {
                card.style.display = ""; 
            } else {
                card.style.display = "none";
            }
        });
    };

    window.addEventListener("load", () => {
    fetch("/clinic/app-scan")
        .then(res => res.json())
        .then(data => console.log(data))
        .catch(err => console.error("App send failed", err));
    });
</script>

<?= $this->endSection()?>


