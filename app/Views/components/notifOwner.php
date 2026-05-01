<div class="scr notifC w-[20rem] sm:w-[22.3rem] md:w-96 h-72 rounded-md bg-white absolute z-20 right-2 md:right-3 top-14 shadow-lg p-2  border ">
    <div class="w-full h-[1rem] bg-white flex items-center justify-between font-medium">
        <h1 class=" text-sm text-left rounded-t-lg">Notifications</h1>
        <a href="/clinic/notifRead" class="text-xs text-blue-500 hover:underline">Mark all as read</a>
    </div>

<div class="w-full h-[16rem] overflow-y-auto">
    <?php if(!empty($notifs)):?>
        <?php
        if (!function_exists('timeAgo')) {
            function timeAgo($datetime) {
                $timestamp = strtotime($datetime);
                $diff = time() - $timestamp;

                if ($diff < 60) {
                    return 'just now';
                }

                $minutes = floor($diff / 60);
                $hours = floor($diff / 3600);
                $days = floor($diff / 86400);
                $weeks = floor($diff / 604800);
                $months = floor($diff / 2592000);
                $years = floor($diff / 31536000);

                if ($minutes < 60) {
                    return $minutes . ' min' . ($minutes > 1 ? 's' : '') . ' ago';
                } elseif ($hours < 24) {
                    return $hours . ' hr' . ($hours > 1 ? 's' : '') . ' ago';
                } elseif ($days == 1) {
                    return 'Yesterday';
                } elseif ($days < 7) {
                    return $days . ' day' . ($days > 1 ? 's' : '') . ' ago';
                } elseif ($weeks < 4) {
                    return $weeks . ' week' . ($weeks > 1 ? 's' : '') . ' ago';
                } elseif ($months < 12) {
                    return $months . ' month' . ($months > 1 ? 's' : '') . ' ago';
                } else {
                    return $years . ' year' . ($years > 1 ? 's' : '') . ' ago';
                }
            }
        }
        ?>
        <?php foreach($notifs as $notif):?>
            <?php 
                if($notif['notifTitle'] == 'Product Expiring' || $notif['notifTitle'] == 'Product Expired'){
                    $icon = '<i class="fa-regular fa-clock text-red-600"></i>';
                    $url = 'expiry';
                }else if($notif['notifTitle'] == 'Low Stock Products' || $notif['notifTitle'] == 'Out of Stock Products'){
                    $icon = '<i class="fa-solid fa-arrow-trend-down text-red-600"></i>';
                    $url = 'stock';
                }else{ 
                    $icon = '<i class="fa-solid fa-calendar-days text-slate-700"></i>';
                    $url = 'app';
                }
                if($notif['notifStatus'] == 'UNREAD'){
                    $bg = 'bg-neutral-200';
                }else{
                     $bg = '';
                }
            ?>
        <a href="/clinic/notifRead?id=<?= $notif['notifId']?>&linkto=<?= $url?>" class="hover <?= $bg?> w-full min-h-20 px-4 rounded-md flex flex-col justify-center mb-1">
            <h1 class="font-semibold"></i><?= $icon?> <?= esc($notif['notifTitle'])?></h1>
            <p class="text-xs"><?= esc($notif['notifMsg'])?></p>
            <span class="text-[0.7rem] text-gray-500 italic w-full text-right">
                <?= timeAgo($notif['created_at']) ?>
            </span>
        </a>
        <?php endforeach;?>
    <?php else:?>
        <p class="w-full h-[10rem] flex items-center justify-center">No notifications found!</p>
    <?php endif;?>
</div>
    

</div>
