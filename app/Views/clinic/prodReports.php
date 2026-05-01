<?= $this->extend('layouts/clinicLayout')?>
<?= $this->Section('content')?>

<div class="w-full h-screen flex justify-between relative font-medium">
    <?= $this->include('components/sidebar')?>
    <?= $this->include('components/toastify')?>
    <div class="mainC w-full lg:w-[81%] h-[100dvh] bg-neutral-200 fixed top-0 right-0 duration-300 flex flex-col overflow-y-auto scr">
        <?= $this->include('components/clinicNav')?>
        <?= $this->include('components/clinic-nav-res')?>
            <div class="w-full h-full px-3 md:px-5 flex flex-col gap-2 pb-4 pt-2 overflow-y-auto scr">
                <div class="w-full h-auto md:h-10 flex flex-col md:flex-row items-center justify-center md:justify-between">
                    <div class="w-auto h-10 md:h-full bg-white text-xs md:text-sm flex items-center justify-center rounded-lg">
                        <?php if(session()->get('user')['userType'] == 'vet_owner' || session()->get('user')['userType'] == 'admin'):?>
                            <a href="/clinic/reports" class="<?= current_url() == base_url('/clinic/reports') ? 'bg-blue-900 text-white' : 'hover'?> font-medium justify-center rounded-lg px-3 h-full flex items-center">Clinic Report</a>
                            <a href="/clinic/common-cases" class="<?= current_url() == base_url('/clinic/common-cases') ? 'bg-blue-900 text-white' : 'hover'?> font-medium justify-center rounded-lg px-3 h-full flex items-center">Common Cases</a>
                        <?php endif;?>
                        <a href="/clinic/prod-reports" class="<?= current_url() == base_url('/clinic/prod-reports') || current_url() == base_url('/clinic/low-stocks') || current_url() == base_url('/clinic/expiring') ? 'bg-blue-900 text-white' : 'hover'?> font-medium justify-center px-3 h-full flex items-center rounded-lg">Products</a>
                    </div>

                    <form action="/clinic/product-performance/filter" method="post" class="flex  items-center gap-2 md:gap-1 w-full md:w-[40%] text-sm mt-2 md:mt-0">
                    <?= csrf_field()?>
                        
                        <div class="w-1/3 h-10 has-[select:focus]:border-blue-600 has-[select:focus]:border-2 flex items-center bg-white px-2 rounded-full shadow-md">
                            <select name="month" id="month" class="w-full h-8 outline-none rounded-full" >
                                <option value="">MONTH</option>
                                <option value="1">January</option>
                                <option value="2">February</option>
                                <option value="3">March</option>
                                <option value="4">April</option>
                                <option value="5">May</option>
                                <option value="6">June</option>
                                <option value="7">July</option>
                                <option value="8">August</option>
                                <option value="9">September</option>
                                <option value="10">October</option>
                                <option value="11">November</option>
                                <option value="12">December</option>
                            </select>
                        </div>

                        <div class="w-1/3 h-10 has-[select:focus]:border-blue-600 has-[select:focus]:border-2 flex items-center bg-white px-2 rounded-full shadow-md">
                            <!-- <label for="month" class="text-xs text-slate-500 text-right">Month:</label> -->
                            <select name="day" id="day" class="w-full h-8 outline-none rounded-full" >
                                <option value="">DAY</option>
                                <?php for($i = 1; $i<=31; $i++):?>
                                    <option value="<?= $i?>"><?= $i?></option>
                                <?php endfor;?>
                            </select>
                        </div>

                        <div class="w-1/3 h-10 has-[select:focus]:border-blue-600 has-[select:focus]:border-2 flex items-center bg-white px-2 rounded-full shadow-md">
                            <!-- <label for="year" class="text-xs text-slate-500 text-right">Year:</label> -->
                            <select name="year" id="year" class="w-full h-8 outline-none rounded-full" >
                                <option value="">YEAR</option>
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

                <div class="w-full h-auto md:h-full bg-white shadow-md rounded-xl text-xs md:text-sm flex flex-col gap-2 p-2 overflow-auto scr">
                    <div class="w-full h-auto flex items-center justify-between">
                        <div class="w-auto h-auto flex items-center pb-2 text-blue-500">
                            <?php
                                $mt = "";
                                $yr = "";
                                $txt = "";
                                if(isset($_GET['year']) && isset($_GET['month'])){
                                    $mt = date('F', strtotime('2025-'.$_GET['month'].'-01'));

                                    $txt = '('.$mt.', '.$_GET['year'].')';
                                }else if(isset($_GET['date'])){
                                    $date = $_GET['date'];
                                    $date = date('F j, Y', strtotime($date));
                                    $txt = '('.$date.')';
                                }
                            ?>
                            <?php if(session()->get('user')['userType'] == 'vet_owner' || session()->get('user')['userType'] == 'admin'):?>
                                <a href="/clinic/prod-reports" class="<?= current_url() == base_url('/clinic/prod-reports') ? 'underline bg-slate-200' : ''?>  pt-1 px-2 hover:bg-slate-200">Performance<?= $txt?></a>
                            <?php endif;?>
                            <a href="/clinic/low-stocks" class="<?= current_url() == base_url('/clinic/low-stocks') ? 'underline bg-slate-200' : ''?> pt-1 px-2 hover:bg-slate-200">Low Stocks</a>
                            <a href="/clinic/expiring" class="<?= current_url() == base_url('/clinic/expiring') ? 'underline bg-slate-200' : ''?> pt-1 px-2 hover:bg-slate-200">Expiring</a>

                            
                        </div>
                        
                        <?php if(!empty($prods)):?>
                            <?php 
                                $link = "/clinic/pdf/products";
                                if(isset($_GET['year']) && isset($_GET['month'])){
                                    $yr = $_GET['year'];
                                    $mt = $_GET['month'];
                                    $link = "/clinic/pdf/products?year=".$yr."&month=".$mt;
                                }else if(isset($_GET['date'])){
                                    $dt = $_GET['date'];
                                    $link = "/clinic/pdf/products?date=".$dt;
                                }  
                            ?>
                            <a href="<?= $link?>" target="_blank"><button class="px-2 py-1 rounded-md bg-red-600 hover:bg-red-700 font-medium text-xs md:text-sm text-white mr-1"><i class="fa-regular fa-file-pdf"></i> PDF</button></a>
                        <?php endif;?>
                    </div>

                    <div class="w-full h-full overflow-x-auto">
                        <canvas id="myChart1"></canvas>
                    </div>
                </div>
            </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels"></script>
<script>

        const ctb = document.getElementById('myChart1');

        new Chart(ctb, {
            type: 'bar',
            data: {
                labels: [
                <?php if (!empty($prods)): ?>
                    <?php foreach ($prods as $prod): ?>
                        <?php
                            $name = esc($prod['prodName']);
                            // Break the name into lines of max 10 chars each
                            $label = strlen($name) > 12 ? substr($name, 0, 12) . '…' : $name;
                        ?>
                        '<?= $label ?>',
                    <?php endforeach; ?>
                <?php else: ?>
                    'No products sold yet'
                <?php endif; ?>
            ],
                datasets: [{
                    label: 'No. of products sold',
                    data: [
                        <?php if (!empty($prods)): ?>
                            <?php foreach ($prods as $prod): ?>
                                <?= esc($prod['checkouts']) ?>,
                            <?php endforeach; ?>
                        <?php else: ?>
                            0
                        <?php endif; ?>
                    ],
                    backgroundColor: "#1e40af",
                    borderColor: "#1e3a8a",
                    borderWidth: 2
                }]
            },
            options: {
                scales: {
                    x: {
                        ticks: {
                            maxRotation: 0, // prevent slant
                            minRotation: 0  // keep horizontal
                        }
                    },
                    y: {
                        min: 0,
                        max: <?= $total_qty + 2 ?>,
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
            }
        });
        
    
</script>

<?= $this->endSection()?>


