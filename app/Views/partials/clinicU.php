<span class="text-neutral-500 text-xs">
    <?php
    if(!empty($vetowner)):
            foreach($vetowner as $vetO):
                if($user['userId'] == $vetO['userId']):
                    $mname = !empty($vetO['vetMname']) ? " ".$vetO['vetMname'][0].". " : " ";
                    echo esc($vetO['vetFname'].$mname.$vetO['vetSurname']);
                    
                    break;
                endif;
            endforeach;
        endif;
        if(!empty($staffs)):
            foreach($staffs as $staff):
                if($user['userId'] == $staff['userId']):
                    $mname = !empty($staff['staffMname']) ? " ".$staff['staffMname'][0].". " : " ";
                    echo esc($staff['staffFname'].$mname.$staff['staffSurname']);
                    
                    break;
                endif;
            endforeach;
        endif;
    ?>
</span>


