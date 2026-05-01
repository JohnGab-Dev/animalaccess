<div class="popup trans w-full h-screen flex items-center justify-center cont fixed top-0 z-40 px-5">
    <div class="serv w-full md:w-4/5 h-4/5 bg-white rounded-2xl pt-2 pb-4 px-4">
        <div class="w-full h-auto flex justify-end items-start">
            <i class="closeServ fa-solid fa-xmark text-lg hover:text-red-600 duration-300 cursor-pointer active:opacity-50"></i>
        </div>
        <div class="w-full h-auto text-center mb-2"> 
            <h1 class="font-medium text-lg">All Services We Offer</h1>
        </div>
        <div class="scr w-full h-5/6 overflow-auto text-sm">
            <table class="dataTable display w-full">
                <thead>
                    <tr class="text-left">
                        <th class="">No.</th>
                        <th class="">Name of Service</th>
                        <th class="">Description</th>
                        <th class="">Cost (Php)</th>
                        <th class="">Availability</th>
                        <th class="">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                        if(!empty($servs)):
                            $count = 0;
                            foreach ($servs as $serv):
                                $count++;
                    ?>
                    <tr>
                        <td class=""><?= $count?></td>
                        <td class=""><?= esc($serv['servName'])?></td>
                        <td class=""><?= esc($serv['servDesc'])?></td>
                        <td class=""><?= esc($serv['servPrice'])?></td>
                        <td class="">
                            <span class="<?= $serv['servStatus'] == 'Available' ? 'bg-green-200 text-green-600' : 'bg-red-200 text-red-600'?> px-2 rounded-lg font-medium"><?= esc($serv['servStatus'])?></span>
                        </td>
                        <td><a href="/login"><button class="px-1 py-0.5 bg-blue-600 hover:bg-blue-700 active:opacity-50 rounded-md text-white font-medium">Book</button></a></td>
                    </tr>

                    <?php endforeach;?>
                    <?php else:?>
                        <td colspan="5" class="text-center">No services found!</td>
                    <?php endif;?>
                </tbody>
            </table>
        </div>
        
    </div>
</div>

<script>
    $(document).ready(function(){
        $(".popbtn").click(function(){
            $(".popup").addClass('active')
        })

        $('.popup').mousedown(function(){
            if(!(event.target).closest('.serv')){
                $('.popup').removeClass('active');
            }
        })

        $('.closeServ').click(function(){
            $('.popup').removeClass('active');    
            
        })
    })
</script>