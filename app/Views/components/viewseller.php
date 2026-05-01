<?php if(!empty($prodouts)):?>   
    <?php foreach($prodouts as $prodout):?>
<div onmousedown="closeEditdiv(<?= esc($prodout['stockoutId'])?>, event)" class="cont editDiv<?= esc($prodout['stockoutId'])?> trans w-full h-screen flex items-center justify-center fixed top-0 right-0 left-0 z-40 opacity-0 pointer-events-none px-3">
    <div class="divEdit<?= esc($prodout['stockoutId'])?> w-full sm:w-4/6 md:w-3/6 lg:w-2/6 h-5/5 rounded-2xl bg-white px-4 py-2 flex flex-col gap-4 pb-4">
        <div class="w-full h-auto flex justify-between items-start">
            <h1 class="text-lg font-medium flex flex-col"><span><i class="fa-solid fa-circle-info"></i> Details of Transaction</span></h1>
            <p onclick="closeEdit(<?= esc($prodout['stockoutId'])?>)" class="text-lg hover:text-red-600 duration-300 cursor-pointer active:opacity-50"><i class="fa-solid fa-xmark"></i></p>
        </div>

        <div class="w-full h-auto">
            <table class=" w-full border text-sm dataTable display">
            
                <tr>
                    <td class="w-1/3">Date and time:</td>
                    <td><?= date('F j, Y g:i A', strtotime(esc($prodout['date_created'])))?></td>
                </tr>

                <tr>
                    <td class="w-1/3">Item:</td>
                    <td><?= esc($prodout['prodName'])?></td>
                </tr>

                <tr>
                    <td class="w-1/3">Quantity:</td>
                    <td><?= esc($prodout['stockoutQTY'])?></td>
                </tr>

                <tr>
                    <td class="w-1/3">Seller:</td>
                    <td> 
                        <?php 
                            if(!empty($vetowner)):
                                foreach($vetowner as $vetO):
                                    if($prodout['userId'] == $vetO['userId']):
                                        $mname = !empty($vetO['vetMname']) ? " ".$vetO['vetMname'][0].". " : " ";
                                        echo esc($vetO['vetFname'].$mname.$vetO['vetSurname']);
                                        break;
                                    endif;
                                endforeach;
                            endif;
                            if(!empty($vets)):
                                foreach($vets as $vet):
                                    if($prodout['userId'] == $vet['userId']):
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
                    <td class="w-1/3">Seller Email Account:</td>
                    <td><?= esc($prodout['userEmail'])?></td>
                </tr>

            </table>
        </div>
    </div>
</div>
<?php endforeach;?>
<?php endif;?>

<script>
    function editPop(n) {
        const popCont = document.querySelector(".editDiv" + n);
        popCont.classList.add("opacity-1", "pointer-events-auto");
        popCont.classList.remove("opacity-0", "pointer-events-none");
    }

    function closeEdit(n) {
        const popCont = document.querySelector(".editDiv" + n);
        popCont.classList.remove("opacity-1", "pointer-events-auto");
        popCont.classList.add("opacity-0", "pointer-events-none");
    }

    function closeEditdiv(n, event) {
        const popCont = document.querySelector(".editDiv" + n);
        const popdiv = document.querySelector(".divEdit" + n);

        if (!popdiv.contains(event.target)) {
            popCont.classList.remove("opacity-1", "pointer-events-auto");
            popCont.classList.add("opacity-0", "pointer-events-none");
        }
    }

</script>