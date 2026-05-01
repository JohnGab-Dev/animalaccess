<div onmousedown="closeProfdiv(event)" class="cont editProf trans w-full h-screen flex items-center justify-center fixed top-0 right-0 left-0 z-40 px-3 opacity-0 pointer-events-none">
    <div class="diveditProf w-full sm:w-4/6 md:w-3/6 lg:w-2/6 h-5/5 rounded-2xl bg-white px-4 py-2 flex flex-col gap-4 pb-4">
        <div class="w-full h-auto flex justify-between items-start">
            <h1 class="text-lg font-medium flex flex-col"><span><i class="fa-solid fa-pencil"></i> Change your profile picture</span></h1>
            <span onclick="closeProf()" class="closeAdd text-lg hover:text-red-600 duration-300 cursor-pointer active:opacity-50"><i class="fa-solid fa-xmark"></i></span>
        </div>
         <?php    
            if(!empty($vetowner)):
                    foreach($vetowner as $vetO):
                        if($user['userId'] == $vetO['userId']):
                            $img = esc($vetO['vetProfile']);
                            $id = esc($vetO['vetId']);
                            break;
                        endif;
                    endforeach;
                endif;
                if(!empty($staffs)):
                    foreach($staffs as $staff):
                        if($user['userId'] == $staff['userId']):
                            $img = esc($staff['staffProfile']);
                            $id = esc($staff['staffId']);
                            break;  
                        endif;
                    endforeach;
                endif;    
        ?>
        <form action="/clinic/update-profile" method="post" class="w-full h-full" enctype="multipart/form-data">
            <?= csrf_field()?>
            <script>
                const popCont = document.querySelector(".editProf");
                const popdiv = document.querySelector(".diveditProf");
            </script>

        <?php if (session()->getFlashdata('uperror')): ?>
            <script>
                popCont.classList.add("opacity-1", "pointer-events-auto");
                popCont.classList.remove("opacity-0", "pointer-events-none");
            </script>
        <?php endif; ?>
        <div class="w-full h-full flex items-center gap-3">
            <div class="w-full h-full flex flex-col gap-4">
                <div class="w-full h-1/3 flex flex-col items-center gap-2">
                    <div class="divImg w-[40%] h-[8rem] border-neutral-500 rounded-lg flex items-center justify-center">
                       <?php if(session()->get('user')['userType'] == 'pet_owner'):?>
                            <img src="<?= !empty($owner['ownerProfile']) ? base_url('uploads/'.esc($owner['ownerProfile'])) : base_url('assets/clientDefault.png') ?>" alt="" srcset="" class="img w-full h-full">
                            <input type="hidden" name="id" value="<?= esc($owner['ownerId'])?>">
                            
                        <?php else:?>
                            <img src="<?= !empty($img) ? base_url('uploads/'.$img) : base_url('assets/staffDefault.png')?>" alt="" srcset="" class="img w-full h-full">
                            <input type="hidden" name="id" value="<?= $id?>">
                        <?php endif;?>
                        
                    </div>
                    <div class="w-auto h-auto flex flex-col items-center justify-center text-sm">
                        <label for="profile" class="text-xs px-2 py-1 rounded-lg bg-yellow-600 hover:bg-yellow-700 text-white active:opacity-80"><i class="fa-solid fa-plus"></i> Upload Picture</label>
                        <input type="file" name="profile" id="profile" class="inputImg hidden" accept=".png, .jpg, .jpeg" value="">
                    </div> 
                </div> 
                <div class="w-full h-auto">
                    <button type="submit" class="submit mt-4 w-full py-1 rounded-lg bg-blue-600 text-white hover:bg-blue-700 duration-300 text-sm font-medium">Save Changes</button>
                </div>
            </div>
        </div>
        </form>
    </div>
</div>

<script>
    function openEdit(n){
        popCont.classList.add("opacity-1", "pointer-events-auto");
        popCont.classList.remove("opacity-0", "pointer-events-none");
    }
   function closeProf(n) {
        popCont.classList.remove("opacity-1", "pointer-events-auto");
        popCont.classList.add("opacity-0", "pointer-events-none");
    }

    function closeProfdiv(event) {
        if (!popdiv.contains(event.target)) {
            popCont.classList.remove("opacity-1", "pointer-events-auto");
            popCont.classList.add("opacity-0", "pointer-events-none");
        }
    }

    const img = document.querySelector(".img");
    const inputImg = document.querySelector(".inputImg");
    const text = document.querySelector(".txt");
    const divImg = document.querySelector(".divImg");

    inputImg.addEventListener('change', ()=>{
        img.src = URL.createObjectURL(inputImg.files[0]);
    })
</script>