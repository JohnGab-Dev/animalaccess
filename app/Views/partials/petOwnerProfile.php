<?php
    $img = base_url('assets/clientDefault.png'); 
    if(!empty($owner['ownerProfile'])){
        $img = base_url('uploads/'.esc($owner['ownerProfile']));
    }

?>

<img src="<?= $img?>" alt="" class="w-12 h-12 rounded-full">