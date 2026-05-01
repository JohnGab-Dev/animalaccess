<?= $this->extend('layouts/mainLayout') ?>
<?= $this->section('content') ?>
<?= $this->include('components/mainNav') ?>

<?php
if (!isset($scheds) || !is_array($scheds)) {
    $scheds = [];
}

if (isset($_GET['month']) && isset($_GET['year'])) {
    $month = intval($_GET['month']);
    $year  = intval($_GET['year']);
} else {
    $month = intval(date('n'));
    $year  = intval(date('Y')); 
}


if ($month < 1) { $month = 1; }
if ($month > 12) { $month = 12; }

$prevMonth = $month - 1;
$prevYear  = $year;
if ($prevMonth < 1) { $prevMonth = 12; $prevYear = $year - 1; }

$nextMonth = $month + 1;
$nextYear  = $year;
if ($nextMonth > 12) { $nextMonth = 1; $nextYear = $year + 1; }

$monthName = date('F', mktime(0, 0, 0, $month, 1, $year));
?>

<div class="bg2 w-full h-[20rem] flex flex-col items-center justify-center gap-2 text-white" style="background-image: url('<?= base_url()?>assets/imgs/ServicesBG.png');">
    <h1 class="text-[4rem] md:text-[5rem] mt-20 leading-tight text-center">Clinic's Calendar</h1>
</div>

<div class="w-full h-auto flex flex-col">
    <div class="w-full h-auto lg:h-screen flex flex-col md:flex-row gap-2 text-sm px-5 lg:px-10 pb-5 pt-5 font-medium">
        <div class="md:w-[60%] lg:w-[70%] h-[90%] text-base flex flex-col gap-2">
            <div class="w-full h-full flex flex-col gap-2 p-2">
                <div class="w-full h-auto flex items-center justify-between text-sm lg:text-base">
                    
                    <h1 class="font-semibold text-4xl"><?= $monthName ?></h1>
                    <h1 class="font-semibold text-4xl"> <?= $year ?></h1>
                    
                </div>

                <div class="w-full h-auto flex items-center justify-between">
                    
                    <div class="w-full h-auto flex items-center gap-4">
                        <span class="text-green-600"><i class="fa-solid fa-circle text-xs text-green-300"></i> Available</span>
                        <span class="text-red-600"><i class="fa-solid fa-circle text-xs text-red-300"></i> Unavailable</span>
                        <span class="text-neutral-600"><i class="fa-solid fa-circle text-xs text-neutral-300"></i> No Schedule</span>
                    </div>
                    <div class="w-auto h-auto flex items-center gap-2">
                        
                        <a href="<?= base_url('clinic-calendar?month=' . $prevMonth . '&year=' . $prevYear) ?>">
                            <button class="px-2 py-0.5 text-white rounded-full bg-blue-600 hover:bg-blue-700 active:opacity-80">
                                <i class="fa-solid fa-chevron-left"></i>
                            </button>
                        </a>
                        
                        <a href="<?= base_url('clinic-calendar?month=' . $nextMonth . '&year=' . $nextYear) ?>">
                            <button class="px-2 py-0.5 text-white rounded-full bg-blue-600 hover:bg-blue-700 active:opacity-80">
                                <i class="fa-solid fa-chevron-right"></i>
                            </button>
                        </a>
                    </div>
                </div>

                <!-- Calendar -->
                <div class="w-full h-full text-base border md:border-none">
                    <!-- Days of the week -->
                    <div class="w-full h-[10%] flex">
                        <?php foreach (['Sun','Mon','Tue','Wed','Thu','Fri','Sat'] as $day): ?>
                            <div class="w-[14.28%] h-full border text-center p-1 font-semibold "><?= $day ?></div>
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
                            <div class="w-[14.28%] h-1/5 border">
                            </div>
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
                                            if($sch['schedStatus'] === 'Available'){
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
                                    

                                    $link = "/clinic-calendar?date=".esc($date_each);

                                    if(isset($_GET['month']) && isset($_GET['year'])){
                                        $link = "/clinic-calendar?date=".esc($date_each)."&month=".esc($_GET['month']."&year=".esc($_GET['year']));
                                    }
                                ?>
                            <!-- Calendar cell -->
                            <a href="<?= $link?>" class="w-[14.28%] h-1/5 border p-1 flex gap-1 items-start justify-start hover:bg-blue-700 <?= $sty?> duration-300 hover:text-white">

                                <div class="flex items-center gap-1">
                                    <span><?= $j ?></span>
                                    <?php 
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
                                    <?php endif;?> 
                                </div>
                                
                            </a>
                        <?php endfor; ?>

                        <!-- Fill extra boxes -->
                        <?php for ($k = 0; $k < $addGrid; $k++): ?>
                            <div class="w-[14.28%] h-1/5 border"></div>
                        <?php endfor; ?>
                    </div>
                </div>

            </div>
        </div>

        <!-- Right side schedules -->
        <div class="md:w-[40%] lg:w-[30%] h-full flex flex-col gap-2 border rounded-lg p-2 text-xs overflow-y-auto">
            <div class="w-full h-8 flex items-start justify-between text-sm">
                <h1 class="text-sm">Available Schedules <?= isset($_GET['date']) ? "for ".date('F j, Y', strtotime($_GET['date'])) : ''?></h1>
            </div>
            <div class="w-full h-[90%] overflow-y-auto scr flex flex-col gap-4 pb-4">
                <?php if (!empty($scheds)): ?>
                    <?php foreach ($scheds as $sched): ?>
                        <div class="w-full min-h-[4rem] border rounded-lg bg-slate-100 flex items-center px-4 justify-between flex-shrink-0 shadow-md text-xs">
                            <h1><?= date('F j, Y', strtotime(esc($sched['schedDate']))) ?> <br> <?= date('g:i A', strtotime(esc($sched['schedStart']))) ?> - <?= date('g:i A', strtotime(esc($sched['schedEnd']))) ?></h1>
                            
                            <h1 class="flex items-center gap-4">
                                <span class="<?= $sched['schedStatus'] == 'Available' ? 'bg-green-200 text-green-600' : 'bg-red-200 text-red-600' ?> rounded-full px-3 py-1 text-xs sm:text-sm"><?= $sched['schedStatus'] ?></span>
                                <?php if ($sched['schedStatus'] == 'Available'): ?>
                                    <a href="/petowner/book-appointment"><button class="cursor-pointer px-2 py-0.5 bg-blue-600 font-medium rounded-md hover:bg-blue-700 text-white active:opacity-80 text-xs sm:text-sm">Book</button></a>
                                <?php endif; ?>
                            </h1>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="w-full h-[10rem] flex items-center justify-center text-base">
                        <h1>No available schedules in this date</h1>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <?= $this->include('components/mainFooter')?>
</div>

<script>
    $(document).ready(function(){
        $(".left").click(function(){
            $(".scr").scrollLeft($(".scr").scrollLeft() - 315);
        })
        $(".right").click(function(){
            $(".scr").scrollLeft($(".scr").scrollLeft() + 315);
        })
    })

    window.addEventListener("load", () => {
    fetch("/clinic/sched-scan")
        .then(res => res.json())
        .then(data => console.log(data))
        .catch(err => console.error("App send failed", err));
    });
</script>

<?= $this->endSection() ?>
