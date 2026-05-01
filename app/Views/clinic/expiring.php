<?= $this->extend('layouts/clinicLayout')?>
<?= $this->Section('content')?>

<div class="w-full h-screen flex justify-between relative font-medium">
    <?= $this->include('components/sidebar')?>
    <?= $this->include('components/clinic-nav-res')?>
    <div class="mainC w-full lg:w-[81%] h-[100dvh] bg-neutral-200 fixed top-0 right-0 duration-300 flex flex-col overflow-y-auto scr">
        <?= $this->include('components/clinicNav')?>
            <div class="w-full h-full px-3 md:px-5 flex flex-col gap-2 pt-2 overflow-y-auto scr pb-4">
                <div class="w-full h-10 flex items-center justify-center md:justify-between">
                    <div class="w-auto h-10 md:h-full bg-white text-xs md:text-sm flex items-center justify-center rounded-lg">
                        <?php if(session()->get('user')['userType'] == 'vet_owner' || session()->get('user')['userType'] == 'admin'):?>
                            <a href="/clinic/reports" class="<?= current_url() == base_url('/clinic/reports') ? 'bg-blue-900 text-white' : 'hover'?> font-medium justify-center rounded-lg px-3 h-full flex items-center">Clinic Report</a>
                            <a href="/clinic/common-cases" class="<?= current_url() == base_url('/clinic/common-cases') ? 'bg-blue-900 text-white' : 'hover'?> font-medium justify-center rounded-lg px-3 h-full flex items-center">Common Cases</a>
                        <?php endif;?>
                        <a href="/clinic/prod-reports" class="<?= current_url() == base_url('/clinic/prod-reports') || current_url() == base_url('/clinic/low-stocks') || current_url() == base_url('/clinic/expiring') ? 'bg-blue-900 text-white' : 'hover'?> font-medium justify-center px-3 h-full flex items-center rounded-lg">Products</a>
                    </div>
                    
                </div>

                <div class="w-full h-full bg-white shadow-md rounded-xl text-xs md:text-sm flex flex-col gap-2 p-2 overflow-y-auto">
                    <div class="w-full h-auto flex items-center justify-between">
                        <div class="w-auto h-auto flex items-center pb-2 text-blue-500">
                            <?php if(session()->get('user')['userType'] == 'vet_owner' || session()->get('user')['userType'] == 'admin'):?>
                                <a href="/clinic/prod-reports" class="<?= current_url() == base_url('/clinic/prod-reports') ? 'underline bg-slate-200' : ''?>  pt-1 px-2 hover:bg-slate-200">Performance</a>
                            <?php endif;?>
                            <a href="/clinic/low-stocks" class="<?= current_url() == base_url('/clinic/low-stocks') ? 'underline bg-slate-200' : ''?> pt-1 px-2 hover:bg-slate-200">Low Stocks</a>
                            <a href="/clinic/expiring" class="<?= current_url() == base_url('/clinic/expiring') ? 'underline bg-slate-200' : ''?> pt-1 px-2 hover:bg-slate-200">Expiring</a>
                        </div>
                        <?php if(!empty($prods)):?>
                            <a href="/clinic/pdf/expiring" target="_blank"><button class="px-2 py-1 rounded-md bg-red-600 hover:bg-red-700 font-medium text-xs md:text-sm text-white mr-1"><i class="fa-regular fa-file-pdf"></i> PDF</button></a>
                        <?php endif;?>
                    </div>
                    <table class="myTable dataTable w-full display duration-300" >
                        <thead>
                            <tr class="text-left">
                                
                                <th>Product Name</th>
                                <th>Img</th>
                                <th>Items</th>
                                <th>Expiry</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody class="text-sm">
                            <?php
                            $count = 0;
                                if(!empty($prods)):
                                    foreach ($prods as $prod):
                            ?>
                            <tr>
                                <td class=""><?= esc($prod['prodName'])?></td>
                                <td class="">
                                    <img src="<?= esc($prod['prodImage']) == '' ? base_url('assets/prodDefault.png') : base_url('uploads/'.esc($prod['prodImage']))?>" alt="" class="w-5 h-5 rounded-full">
                                </td>
                                <td class=""><?= esc($prod['stockinQTY'])?></td>
                                <td class=""><?= date('F j, Y', strtotime(esc($prod['stockinExpiry'])))?></td>
                                <td class="text-xs">
                                    <span class="<?= esc($prod['stockinStatus']) == 'Near Expiry' ? 'bg-yellow-200 text-yellow-600' : 'bg-red-200 text-red-600'?> rounded-md text-center px-1"><?= esc($prod['stockinStatus'])?></span>
                                </td>
                                <td class="text-xs">
                                    <form action="/clinic/expiring/processed?id=<?= esc($prod['stockinId'])?>" method="post">
                                        <?= csrf_field()?>
                                        <button type="submit" name="processed" value="Consumed" class="px-2 py-0.5 rounded-md bg-blue-600 hover:bg-blue-700 active:opacity-50 text-white"><i class="fa-solid fa-cookie-bite"></i> Consumed</button>

                                        <button type="submit" name="processed" value="Returned" class="px-2 py-0.5 rounded-md bg-red-600 hover:bg-red-700 active:opacity-50 text-white"><i class="fa-solid fa-rotate-left"></i> Returned</button>
                                    </form>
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

        <?php
            if (!isset($_GET['search']) && isset($count_of_all)):
                $page = isset($_GET['page']) ? (int) $_GET['page'] : 0;
                if ($page < 0) $page = 0;
                $total_pages = ceil($count_of_all / 10);
                $display_page = $page + 1;
            ?>
            <div class="w-full h-auto flex items-center justify-between gap-1 mt-4">
                <h1>
                    Showing page <?= $display_page ?> of <?= $total_pages ?> (<?= $count_of_all ?> entries)
                </h1>
                <div class="w-auto flex items-center gap-1">
                    <!-- Previous -->
                    <?php if ($page > 0): ?>
                        <a href="/clinic/prod-reports?page=<?= $page - 1 ?>">
                            <button class="px-2 py-1 text-blue-600 font-medium text-sm active:opacity-80 hover:text-black "><i class="fa-solid fa-chevron-left"></i> Previous </button>
                        </a>
                    <?php endif; ?>
                    <!-- Next -->
                    <?php if ($page < $total_pages - 1): ?>
                        <a href="/clinic/prod-reports?page=<?= $page + 1 ?>">
                            <button class="px-2 py-1 text-blue-600 font-medium text-sm active:opacity-80 hover:text-black ">Next <i class="fa-solid fa-chevron-right"></i></button>
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>
                </div>
                
            </div>
    </div>
</div>


<?= $this->endSection()?>


