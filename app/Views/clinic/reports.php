<?= $this->extend('layouts/clinicLayout')?>
<?= $this->Section('content')?>

<div class="w-full h-screen flex justify-between relative font-medium">
    <?= $this->include('components/sidebar')?>
    <?= $this->include('components/clinic-nav-res')?>
    <?= $this->include('components/toastify')?>
    <div class="mainC w-full lg:w-[81%] h-[100dvh] bg-neutral-200 fixed top-0 right-0 duration-300 flex flex-col overflow-y-auto scr">
        <?= $this->include('components/clinicNav')?>
            <div class="w-full h-auto md:h-full px-3 md:px-5 flex flex-col gap-2 pb-4 pt-2 overflow-y-auto scr">
                <div class="w-full h-auto md:h-10 flex flex-col md:flex-row items-center justify-center md:justify-between relative">
                    <div class="w-auto h-10 md:h-full bg-white shadow-md text-xs md:text-sm flex items-center justify-center rounded-lg">
                        <a href="/clinic/reports" class="<?= current_url() == base_url('/clinic/reports') ? 'bg-blue-900 text-white' : 'hover'?> font-medium justify-center rounded-lg px-3 h-full flex items-center">Clinic Report</a>
                        <a href="/clinic/common-cases" class="<?= current_url() == base_url('/clinic/common-cases') ? 'bg-blue-900 text-white' : 'hover'?> font-medium justify-center rounded-lg px-3 h-full flex items-center">Common Cases</a>
                        <a href="/clinic/prod-reports" class="<?= current_url() == base_url('/clinic/prod-reports') || current_url() == base_url('/clinic/low-stocks') || current_url() == base_url('/clinic/expiring') ? 'bg-blue-900 text-white' : 'hover'?> font-medium justify-center px-3 h-full flex items-center rounded-lg">Products</a>
                    </div>
                    <form action="/clinic/reports/filter" method="post" class="flex items-center gap-2 md:gap-1 w-full md:w-[22%] text-sm mt-2 md:mt-0">
                    <?= csrf_field()?>
                        
                        <div class="w-[80%] md:w-[82%] h-10 has-[select:focus]:border-blue-600 has-[select:focus]:border-2 flex items-center bg-white px-2 rounded-full shadow-md">
                            <label for="year" class="text-xs text-slate-500 text-right">Year:</label>
                            <select name="year" id="year" class="w-[80%] h-8 outline-none" >
                                <?php if(!empty($years)):
                                        foreach ($years as $year):
                                    ?>
                                <option value="<?= esc($year['years'])?>"><?= esc($year['years'])?></option>
                                 <?php 
                                        endforeach;
                                    endif;
                                    ?>
                            </select>
                        </div>

                        <button type="submit" class="bg-blue-600 w-16 h-8 rounded-full text-white hover:bg-blue-700 active:opacity-80 font-medium">Filter</button>
                    </form>
                </div>

                <div class="w-full h-auto md:h-full rounded-xl text-sm flex flex-col gap-2 ">
                    <div class="w-full h-auto md:h-full flex flex-col md:flex-row gap-2 overflow-hidden">
                        <div class="w-full md:w-1/2 h-auto md:h-full flex flex-col gap-2">
                            <div class="w-full h-[10rem] md:h-2/6 bg-white shadow-md rounded-lg p-2 flex flex-col gap-2">
                                <div class="w-full h-auto flex items-center">
                                    <h1 class="font-medium text-xs md:text-sm">Monthly Service Performance</h1>
                                </div>
                                <div class="w-full h-[80%] flex gap-2">
                                    <div class="w-1/2 h-auto md:h-full border bg-orange-300 rounded-2xl p-2 flex flex-col items-start justify-start gap-3">
                                        <h1 class="text-xs md:text-sm font-medium">Average Logs per Day</h1>
                                        <h1 class="text-5xl text-center w-full"><?= !empty($total_service) ? number_format(($total_service / $total_count), 0) : 0?></h1>
                                    </div>

                                    <div class="w-1/2 h-full border bg-blue-300 rounded-2xl p-2 flex flex-col items-start justify-start gap-3">
                                        <h1 class="text-xs md:text-sm font-medium">Total Logs</h1>
                                        <h1 class="text-5xl text-center w-full"><?= !empty($total_service) ? $total_service : 0?></h1>
                                    </div>
                                </div>
                                

                            </div>
                            <div class="w-full h-[15rem] md:h-4/6 bg-white shadow-md rounded-lg p-2">
                                <canvas id="myChart1"></canvas>
                            </div>
                        </div>
                        
                        <div class="w-full md:w-1/2 h-[80vh] md:h-full border bg-white shadow-md rounded-lg p-2 overflow-y-auto">
                            <div class="w-full h-auto flex items-center justify-between pb-2">
                                <?php
                                    $yr = "";
                                    if(isset($_GET['year'])){
                                        $yr = '('.$_GET['year'].')';
                                    }
                                ?>
                                <h1 class="">
                                    Summary<?= $yr?>
                                </h1>
                                <?php if(!empty($perMonths)):?>
                                    <?php 
                                        $link = "/clinic/pdf/report";
                                        if(isset($_GET['year'])){
                                            $yr = $_GET['year'];
                                            $link = "/clinic/pdf/report?year=".$yr;
                                        }  
                                    ?>
                                    <a href="<?= $link?>" target="_blank"><button class="px-2 py-1 rounded-md bg-red-600 hover:bg-red-700 font-medium text-xs md:text-sm text-white mr-1"><i class="fa-regular fa-file-pdf"></i> PDF</button></a>
                                <?php endif;?>
                            </div>
                            <table class="w-full reports display dataTable">
                                <thead>
                                    <tr>
                                        <th class="py-1 bg-neutral-100">Month</th>
                                        <th class="py-1 bg-neutral-100">Numbers Conducted</th>  
                                        <th>Percentage <br>(Monthly Services/*)</th>
                                    </tr>
                                </thead>
                                <tbody class="">
                                    <?php 
                                        if(!empty($perMonths)):
                                            foreach ($perMonths as $perMonth):
                                    ?>
                                    <tr>
                                        <td class="text-center"><?= date('F', mktime(0, 0, 0, $perMonth['mt'], 1))?></td>
                                        <td class="text-center"><?= esc($perMonth['ct'])?></td>
                                        <td>
                                            <?php 
                                                $cons = (int)($perMonth['ct'] ?? 0);
                                                $total     = (int)($total_service ?? 1);

                                                $percent = $total > 0 ? ($cons / $total) * 100 : 0;
                                            ?>
                                            <span class="px-1 py-0.5 <?= $percent > 0.00 ? 'bg-green-200 text-green-600' : 'bg-yellow-200 text-yellow-600'?> rounded-md text-xs" ><?= number_format($percent, 2, '.', '') . '%';?></span>
                                        </td>
                                    </tr>
                                    <?php endforeach;
                                        else:
                                    ?>
                                        <tr>
                                            <td colspan="6" class="text-center">No products found!</td>
                                        </tr>
                                    <?php endif;?>

                                    
                                </tbody>
                            </table>
                        </div>

                        
                    </div>
                    
                </div>
                
            </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels"></script>
<script>
    window.addEventListener("load", () => {
        fetch("/clinic/expiry-scan")
            .then(res => res.json())
            .then(data => console.log(data))
            .catch(err => console.error("Notification send failed", err));
        });

</script>
<script>

    const ctb = document.getElementById('myChart1');

    new Chart(ctb, {
    type: 'bar',
    data: {
        labels: [
            <?php 
                if(!empty($perMonths)):
                    foreach ($perMonths as $perMonth):
            ?>
                '<?= date('F', mktime(0, 0, 0, $perMonth['mt'], 1))?>',
            <?php
                endforeach;
            else:
            ?>
            <?= 'January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'?>
            <?php
                endif;
            ?>
        ],
        datasets: [{
        label: 'Overall Pet owner and pet visits per Month',
        data: [
            <?php 
                if(!empty($perMonths)):
                    foreach ($perMonths as $perMonth):
            ?>
                <?= esc($perMonth['ct'])?>,
            <?php
                endforeach;
            else:
            ?>
            <?= 0,0,0,0,0,0,0,0,0,0,0,0?>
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
            max: <?= $total_service + 2?>,
        }
        },
        responsive: true, 
        maintainAspectRatio: false,
        plugins: {
            legend: {
                display: false 
            },
            datalabels: {
                anchor: 'end',   
                align: 'top',   
                color: 'black',     
                font: {
                weight: '',
                size: 14
                },
                formatter: (value) => value 
            }
            }
        },
        plugins: [ChartDataLabels] 
    
    });
   
</script>

<?= $this->endSection()?>


