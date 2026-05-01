<span>
    <?php 
        if($owner['ownerMname'] != ''){
            echo esc($owner['ownerFname']." ".$owner['ownerMname'][0].". ".$owner['ownerSurname']);
        }else{
            echo esc($owner['ownerFname']." ".$owner['ownerSurname']);
        }
    ?>
</span>