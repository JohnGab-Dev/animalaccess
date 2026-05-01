<?= $this->extend('layouts/clinicLayout')?>
<?= $this->Section('content')?>

<div class="w-full h-screen flex justify-between relative font-medium">
    <?= $this->include('components/toastify')?>
    <?= $this->include('components/sidebar')?>
    <?= $this->include('components/clinic-nav-res')?>
    <?= $this->include('components/announce')?>

    <div class="mainC w-full lg:w-[81%] h-[100dvh] bg-neutral-200 fixed top-0 right-0 duration-300 flex flex-col overflow-y-auto scr pb-4">
        <?= $this->include('components/clinicNav')?>
        
        <div class="w-full h-auto flex items-center justify-between px-5 py-2">
            <h1 class="font-medium text-lg">Dashboard</h1>
            <button class="openMod px-2 py-1 rounded-md bg-blue-800 hover:bg-blue-900 font-medium text-xs md:text-sm text-white mr-1"><i class="fa-solid fa-bullhorn"></i> Announce</button>
        </div>
        
        <div class="w-full h-auto md:h-full px-3 lg:px-5 flex flex-col gap-2 overflow-y-auto scr">
                <div class="w-full h-auto md:h-[40%] flex flex-col md:flex-row gap-2">
                    <div class="w-full md:w-[80%] h-auto md:h-full rounded-xl bg-white shadow-lg p-3">
                        <div class="w-full h-full flex flex-col md:flex-row gap-4 items-center">
                            <div class="w-full md:w-1/4 h-full border bg-indigo-300 rounded-2xl p-4 flex flex-col items-center justify-center gap-2">
                                <h1 class="text-sm text-center font-medium">Pet Records</h1>
                                <h1 class="text-5xl"><?= esc($count_pet_records) ?? 0?></h1>
                                <i class="fa-regular fa-calendar-minus text-3xl"></i>
                            </div>

                            <div class="w-full md:w-1/4 h-full border bg-purple-300 rounded-2xl p-2 flex flex-col items-center justify-center gap-2">
                                <h1 class="text-sm text-center font-medium">Appointments</h1>
                                <h1 class="text-5xl"><?= esc($count_pending) ?? 0?></h1>
                                <i class="fa-regular fa-clock text-3xl"></i>
                            </div>

                            <div class="w-full md:w-1/4 h-full border bg-orange-300 rounded-2xl p-2 flex flex-col items-center justify-center gap-2">
                                <h1 class="text-sm text-center font-medium">Pet Owners</h1>
                                <h1 class="text-5xl"><?= esc($count_petowners) ?? 0?></h1>
                                <i class="fa-solid fa-users text-3xl"></i>
                            </div>

                            <div class="w-full md:w-1/4 h-full border bg-red-300 rounded-2xl p-2 flex flex-col items-center justify-center gap-2">
                                <h1 class="text-sm text-center font-medium">Pets Registered</h1>
                                <h1 class="text-5xl"><?= esc($count_pets) ?? 0?></h1>
                                <i class="fa-solid fa-paw text-3xl"></i>
                            </div>
                            
                        </div>
                    </div>
                    <div class="w-full md:w-[20%] h-full rounded-xl bg-white shadow-lg p-3 flex flex-col items-center justify-around gap-3">
                        <h1 class="font-medium text-sm md:text-base">Expiring Products</h1>
                        <h1 class="text-6xl"><?= esc($count_expired) ?? 0?></h1>
                        <a href="/clinic/expiring" class="text-blue-600 font-medium">View More</a>
                    </div>
                </div>
                <div class="w-full h-auto md:h-[60%] flex flex-col md:flex-row gap-2">
                    <div class="w-full md:w-3/5 h-auto lg:h-full rounded-xl bg-white shadow-lg p-2 flex gap-1">
                        <canvas id="myChart"></canvas>   
                    </div>

                    <div class="w-full md:w-2/5 h-auto md:h-full rounded-xl bg-white shadow-lg p-2 flex flex-col gap-2">
                        <div class="w-full h-auto flex justify-between items-center">
                            <h1 class="font-medium ">Most Common Pet Cases </h1><span class="text-sm text-blue-600 font-medium"><a href="/clinic/common-cases">View More</a></span>
                        </div>
                        <?php
                        if(!empty($comCases)):
                            $count = 0;
                            foreach ($comCases as $comCase):
                        ?>

                        <div class="w-full h-auto md:h-1/6 rounded-full bg-blue-100 flex  items-center justify-between py-2 md:py-0 px-4 font-medium text-sm">
                            <h1><span class="px-2 rounded-full bg-white border border-blue-900"><?= $count+=1?></span> <?= esc($comCase['servName'])?></h1>
                            <h1><?= esc($comCase['count_com'])?> Total Cases</h1>
                        </div>
                        <?php 
                            endforeach;
                        else:
                        ?>
                            <div class="w-full h-[10rem] flex items-center justify-center text-xs">
                                <h1>No Results Yet</h1>
                            </div>
                        <?php
                            endif;
                        ?>
                    </div>
                </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    window.addEventListener("load", () => {
        fetch("/clinic/expiry-scan")
            .then(res => res.json())
            .then(data => console.log(data))
            .catch(err => console.error("Notification send failed", err));
        });

</script>

<script>
    const ctx = document.getElementById('myChart');

    new Chart(ctx, {
    type: 'line',
    data: {
        labels: [
            <?php 
                if(!empty($servcons)):
                    foreach($servcons as $servcon):
                ?>
                '<?= date('m-d-Y', strtotime($servcon['date_created']))?>', 
            <?php
                    endforeach;?>
            <?php
                else:
            ?>
            '<?= 'day1, day2, day3, day4, day5, day6, day7'?>',
            <?php    
                endif;
            ?>
                
        ],
        datasets: [{
        label: 'Services Conducted in the Last 7 Days',
        data: [
            <?php 
            $count_of_all = 0;
                if(!empty($servcons)):
                    foreach($servcons as $servcon):
                        $count_of_all = $count_of_all + $servcon['count'];
                ?>
                <?= $servcon['count'].", "?>
            <?php
                    endforeach;?>
            <?php
                else:
            ?>
                <?= '0, 0, 0, 0, 0, 0, 0'?>,
            <?php    
                endif;
            ?>
        ],
        backgroundColor: "#1e40af",
        borderColor: "#1e3a8a",
        borderWidth: 2
        }]
    },
    options: {
        scales: {
        y: {
            min: 0,
            max: <?= $count_of_all?>, 
        }
        },
        responsive: true, 
        maintainAspectRatio: false 
    }
    });
</script>

<?= $this->endSection()?>


