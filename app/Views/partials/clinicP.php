<span>
    <?php 
    $pos = '';
        if(!empty($vetowner)):
            foreach($vetowner as $vetO):
                if($user['userId'] == $vetO['userId']):
                    $mname = !empty($vetO['vetMname']) ? " ".$vetO['vetMname'][0].". " : " ";
                    echo esc($vetO['vetFname'].$mname.$vetO['vetSurname']);
                    $pos = 'Owner of Animal Access';
                    break;
                endif;
            endforeach;
        endif;
        if(!empty($staffs)):
            foreach($staffs as $staff):
                if($user['userId'] == $staff['userId']):
                    $mname = !empty($staff['staffMname']) ? " ".$staff['staffMname'][0].". " : " ";
                    echo esc($staff['staffFname'].$mname.$staff['staffSurname']);
                    
                    if($user['userType'] == 'vet'){
                        $pos = 'Veterinarian at Animal Access';
                    }else{
                        $pos = 'Staff at Animal Access';
                    }
                    break;
                endif;
            endforeach;
        endif;
    ?>
</span>

<span class="text-xs text-neutral-500"> 
    <?= $pos?>
</span>