<?= $this->extend('layouts/clinicLayout')?>
<?= $this->Section('content')?>

<div class="w-full h-screen flex justify-between relative font-medium">
    <?= $this->include('components/sidebar')?>
    <?= $this->include('components/clinic-nav-res')?>
    <?= $this->include('components/toastify')?>
    <?= $this->include('components/addSched')?>
    <?= $this->include('components/quicksched')?>
    <div class="mainC w-full lg:w-[81%] h-[100dvh] bg-neutral-200 fixed top-0 right-0 duration-300 flex flex-col overflow-y-auto scr">
        <?= $this->include('components/clinicNav')?>
        <?= $this->include('components/editSched')?>
        
        <div class="w-full h-full px-3 md:px-5 flex flex-col text-sm overflow-y-auto scr pb-4 pt-2">

            <div class="w-full h-auto md:h-full flex flex-col md:flex-row gap-2 text-sm md:overflow-y-auto scr">
                <div class="w-full md:w-[50%] h-[90dvh] md:h-full text-xs flex flex-col gap-2">
                    <div class="w-full h-[75%] flex flex-col gap-2 bg-white rounded-lg shadow-lg p-2">
                        <?php
                                if(isset($_GET['month']) && isset($_GET['year'])){
                                    $year = $_GET['year'];
                                    $month = $_GET['month'];
                                    $day = 01;
                                    $monthName = date('F', strtotime("$year-$month-01"));

                                }else{
                                    $year = date('Y');
                                    $month = date('n');
                                    $day = 01;
                                    $monthName = date('F');
                                }     
                            ?>
                        <div class="w-auto h-auto flex items-center justify-between gap-2">
                            <h1 class="font-semibold text-2xl"><?= $monthName ?></h1>
                            <h1 class="font-semibold text-2xl"> <?= $year ?></h1>
                            
                        </div>

                        <div class="w-full h-auto flex items-center justify-between">
                            

                            <div class="w-auto h-auto flex items-center gap-2">
                                <span class="text-green-600"><i class="fa-solid fa-circle text-xs text-green-300"></i> Available</span>
                                <span class="text-red-600"><i class="fa-solid fa-circle text-xs text-red-300"></i> Unavailable</span>
                                <span class="text-neutral-600"><i class="fa-solid fa-circle text-xs text-neutral-300"></i> No Schedule</span>
                            </div>
                                <?php
                                    $prevMonth = date('m', mktime(0, 0, 0, $month - 1, 1, $year));
                                    $prevYear  = date('Y', mktime(0, 0, 0, $month - 1, 1, $year));

                                    $nextMonth = date('m', mktime(0, 0, 0, $month + 1, 1, $year));
                                    $nextYear  = date('Y', mktime(0, 0, 0, $month + 1, 1, $year));
                                ?>
                                <div class="w-auto h-auto flex items-center gap-2">
                                    <!-- Previous month -->
                                    <a href="/clinic/schedules?month=<?= $prevMonth ?>&year=<?= $prevYear ?>">
                                        <button class="px-2 py-0.5 text-white rounded-full bg-blue-600 hover:bg-blue-700 active:opacity-80">
                                            <i class="fa-solid fa-chevron-left"></i>
                                        </button>
                                    </a>

                                    <!-- Next month -->
                                    <a href="/clinic/schedules?month=<?= $nextMonth ?>&year=<?= $nextYear ?>">
                                        <button class="px-2 py-0.5 text-white rounded-full bg-blue-600 hover:bg-blue-700 active:opacity-80">
                                            <i class="fa-solid fa-chevron-right"></i>
                                        </button>
                                    </a>
                                </div>
                        </div>
                    <!-- calendar -->
                        <div class="w-full h-[80%] md:h-[70%] text-sm">
                    <!-- Days of the week -->
                            <div class="w-full h-[10%] flex text-xs md:text-sm">
                                <?php foreach (['Sun','Mon','Tue','Wed','Thu','Fri','Sat'] as $day): ?>
                                    <div class="w-[14.28%] h-full border text-center font-semibold"><?= $day ?></div>
                                <?php endforeach; ?>
                            </div>

                            <?php
                                // Basic calendar logic
                                $firstDay = strtotime("$year-$month-01");
                                $daysInMonth = date("t", $firstDay);
                                $startDay = date("w", $firstDay);
                                $addGrid = 35 - ($daysInMonth + $startDay);
                            ?>

                            <!-- Calendar body -->
                            <div class="w-full h-[90%] flex flex-wrap items-start">
                                <!-- Empty boxes before the 1st day -->
                                <?php for ($i = 0; $i < $startDay; $i++): ?>
                                    <div class="w-[14.28%] h-1/6 md:h-1/5 border"></div> 
                                <?php endfor; ?>

                                <!-- Days of the month -->
                                <?php for ($j = 1; $j <= $daysInMonth; $j++): ?>
                                    <?php
                                        $today = ($month == date('n') && $year == date('Y')) ? date('j') : 0;
                                        $date_each = date('Y-m-d', strtotime("$year-$month-$j"));
                                        $todayDate = date('Y-m-d');
                                        $matched = 0;

                                        if (!empty($schedules)) {
                                            foreach ($schedules as $sch) {
                                                $schedDate = date('Y-m-d', strtotime($sch['schedDate']));
                                                if ($date_each === $schedDate) {
                                                    if($sch['schedStatus'] == 'Available'){
                                                        $matched = 1;
                                                        break;
                                                    }else{
                                                        $matched = 2;
                                                    }
                                                }
                                            }
                                        }
                                    ?>
                                    <?php 
                                        $sty = "";
                                        $fullDate = date('Y-m-d', strtotime("$year-$month-$j"));
                                        if($fullDate == $todayDate && !isset($_GET['date'])){
                                            $sty = "bg-blue-600 text-white";
                                        }else if(isset($_GET['date']) && $fullDate == $_GET['date']){
                                            $sty = "bg-blue-600 text-white";
                                        }


                                        $link = "/clinic/schedules?date=".esc($date_each);

                                        if(isset($_GET['month']) && isset($_GET['year'])){
                                            $link = "/clinic/schedules?date=".esc($date_each)."&month=".esc($_GET['month']."&year=".esc($_GET['year']));
                                        }
                                    
                                    ?>
                                    <!-- Calendar cell -->
                                    <a href="<?= $link?>" class="w-[14.28%] h-1/6 md:h-1/5 border p-1 flex gap-1 items-start justify-start hover:bg-blue-700 <?= $sty?> duration-300 hover:text-white">
                                        <div class="flex items-center gap-1">
                                        <span><?= $j ?></span>
                                        <?php 
                                            $fullDate = date('Y-m-d', strtotime("$year-$month-$j"));
                                                if($fullDate >= $todayDate):
                                            ?>
                                            <?php if ($matched == 1): ?>
                                                <!-- Available -->
                                                <i class="fa-solid fa-circle text-xs text-green-400"></i>
                                            <?php elseif ($matched == 2): ?>
                                                <!-- Unavailable -->
                                                <i class="fa-solid fa-circle text-xs text-red-400"></i>
                                            <?php else: ?>
                                                <!-- No schedule -->
                                                <i class="fa-solid fa-circle text-xs text-neutral-400"></i>
                                            <?php endif; ?>
                                        <?php endif; ?>
                                        </div>
                                    </a>
                                <?php endfor; ?>

                                <!-- Fill extra boxes -->
                                <?php for ($k = 0; $k < $addGrid; $k++): ?>
                                    <div class="w-[14.28%] h-1/6 md:h-1/5 border"></div>
                                <?php endfor; ?>
                            </div>
                        </div>
                    </div>
                    <div class="w-full h-[25%] flex flex-col items-center gap-2 bg-white rounded-lg shadow-lg p-2 text-base">   
                        <h1 class="text-left w-full">Summary</h1>
                        <div class="w-full flex flex-col md:flex-row gap-2 flex-1">
                            <div class="flex-1 bg-green-300 rounded-2xl p-2 flex flex-col items-center justify-center gap-2">
                                <h1 class="text-sm text-center font-medium">Available</h1>
                                <h1 class="text-2xl"><?= $count_avail ?? 0 ?></h1>
                            </div>

                            <div class="flex-1 bg-red-300 rounded-2xl p-2 flex flex-col items-center justify-center gap-2">
                                <h1 class="text-sm text-center font-medium">Unavailable</h1>
                                <h1 class="text-2xl"><?= $count_unavail ?? 0 ?></h1>
                            </div>
                        </div>
                    </div>

                    
                    
                </div>

                <div class="w-full md:w-[50%] h-full flex flex-col gap-2 bg-white rounded-lg shadow-lg p-2 text-xs ">
                    <div class="w-full h-auto pb-1 flex items-start justify-between text-sm">
                        <h1 class="text-base">Schedules <?= isset($_GET['date']) ? date('F j, Y', strtotime($_GET['date'])) : 'Today'?></h1>
                        <div class="w-auto h-auto flex items-center gap-2">
                            <button onclick="openq()" class="openMod1 hover:bg-neutral-700 duration-300 px-2 py-1 bg-neutral-600 rounded-lg text-white font-medium active:opacity-80"><i class="fa-solid fa-bolt-lightning"></i> Quick Create</button>
                            <button type="button" class="openMod hover:bg-green-700 duration-300 px-2 py-1 bg-green-600 rounded-lg text-white font-medium active:opacity-80"><i class="fa-solid fa-plus"></i> Create</button>
                        </div>
                        
                       
                    </div>
                    <div class="w-full h-[90%] overflow-y-auto scr flex flex-col gap-4 pb-4 ">
                    <?php
                        if(!empty($scheds)):
                            foreach ($scheds as $sched):
                    ?>
                        <div class="w-full min-h-[4rem] border rounded-lg bg-slate-100 flex items-center px-4 justify-between text-sm flex-shrink-0 shadow-md">
                            <h1><?= date('F j, Y', strtotime(esc($sched['schedDate'])))?> <br> <?= date('g:i A', strtotime(esc($sched['schedStart'])))?> - <?= date('g:i A', strtotime(esc($sched['schedEnd'])))?></h1>

                                
                            <span class="<?= $sched['schedStatus'] == 'Available' ? 'bg-green-200 text-green-600' : 'bg-red-200 text-red-600'?> rounded-full px-3 py-1 text-xs"><?= $sched['schedStatus']?></span>
                            <?php if( $sched['schedStatus'] == 'Available'):?>
                            <button onclick="editPop(<?= esc($sched['schedId'])?>)" class="cursor-pointer px-3 py-1 bg-blue-600 font-medium rounded-md hover:bg-blue-700 text-white active:opacity-80 text-xs"><i class="fa-solid fa-pencil"></i> Edit</button>
                            <?php endif;?>
                            
                        </div>
                        <?php
                            endforeach;
                        else:
                        ?>
                            <div class="w-full h-[10rem] flex items-center justify-center text-base">
                                <h1>No schedules in this date</h1>
                            </div>
                        <?php
                            endif;
                        ?>

                       
                    </div>
                    
                </div>
                
            </div>
        </div>
    </div>
</div>
<script>
    function warn(n){
        Swal.fire({
            title: "Are you sure you want to cancel this event?",
            showDenyButton: true,
            showCancelButton: false,
            confirmButtonText: "Yes",
            denyButtonText: `No, cancel it`
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = "/clinic/archivePetowner" + n;
            }
        });
    }

    window.addEventListener("load", () => {
    fetch("/clinic/sched-scan")
        .then(res => res.json())
        .then(data => console.log(data))
        .catch(err => console.error("App send failed", err));
    });

</script>

<?= $this->endSection()?>


