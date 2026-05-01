<?= $this->extend('layouts/clinicLayout')?>
<?= $this->Section('content')?>

<?= $this->include('components/toastify')?>
<nav class="w-full h-16 bg-white shadow-md flex items-center justify-between fixed top-0 px-3 md:px-10 lg:px-20 flex-shrink-0">
       
    <h1 class="font-medium ">Change User Password</h1>
    <a href="/clinic/dashboard"><button class="px-3 py-1 rounded-lg bg-black text-white hover:bg-neutral-700 duration-300 text-sm font-medium active:opacity-80"><i class="fa-solid fa-arrow-left"></i> <span class="hidden md:inline"><?= session()->get('user')['userType'] == 'vet_owner' || session()->get('user')['userType'] == 'admin' ? 'Back to dashboard' : 'Back'?></span></button></a>
     
</nav>

<div class=" w-full h-[100dvh] lg:h-screen flex items-center justify-center bg-neutral-200 pt-5 px-3">
        <form action="/clinic/changePass-attempt" method="post" class="sm:w-5/6 md:w-3/5 lg:w-2/6 h-5/5 rounded-3xl bg-white shadow-lg py-8 px-10">
            <?= csrf_field()?>
            <div class="w-full h-auto flex items-center mb-5 gap-2">
                <img src="<?= base_url()?>/assets/aavc_logoB.png" alt="" class="h-20 ">
                <h1 class="text-2xl md:text-4xl text-blue-600 font-medium mt-2">Change your Password</h1>
               
            </div>
        
        <?php $errors = session('errors'); ?>
        
        <div class="w-full h-12 bg-neutral-100 border border-neutral-400 has-[input:focus]:border-blue-600 has-[input:focus]:border-2 rounded-full flex items-center px-4 mt-2" >
            <label for="opass"><i class="fa-solid fa-lock text-neutral-500 text-lg"></i></label>
            <input type="password" id="opass" name="opass" class="py-1 px-2 h-full rounded-full outline-none bg-neutral-100 w-full" placeholder="Enter old password">
        </div>
            <?php 
                if(isset($errors)):
            ?>
                <p class="text-red-500 text-xs w-full pl-2 text-left leading-5"><?= $errors->getError('opass')?></p>
            <?php
                endif;
            ?>

        <div class="w-full h-12 bg-neutral-100 border border-neutral-400 has-[input:focus]:border-blue-600 has-[input:focus]:border-2 rounded-full flex items-center px-4 mt-2" >
            <label for="npass"><i class="fa-solid fa-lock text-neutral-500 text-lg"></i></label>
            <input type="password" id="npass" name="npass" class="py-1 px-2 h-full rounded-full outline-none bg-neutral-100 w-full" placeholder="Enter New Password">
        </div>
            <?php 
                if(isset($errors)):
            ?>
                <p class="text-red-500 text-xs w-full pl-2 text-left leading-5"><?= $errors->getError('npass')?></p>
            <?php
                endif;
            ?>

        <div class="w-full h-12 bg-neutral-100 border border-neutral-400 has-[input:focus]:border-blue-600 has-[input:focus]:border-2 rounded-full flex items-center px-4 mt-2" >
            <label for="cpass"><i class="fa-solid fa-lock text-neutral-500 text-lg"></i></label>
            <input type="password" id="cpass" name="cpass" class="py-1 px-2 h-full rounded-full outline-none bg-neutral-100 w-full" placeholder="Confirm New Password">
        </div>
            <?php 
                if(isset($errors)):
            ?>
                <p class="text-red-500 text-xs w-full pl-2 text-left leading-5"><?= $errors->getError('cpass')?></p>
            <?php
                endif;
            ?>
        
        <?php session()->remove('errors'); ?>

        <div class="w-full h-10 flex items-center justify-center mt-2">
            <button type="submit" class="px-7 py-2 rounded-full bg-blue-600 text-white text-sm hover:bg-blue-700 active:opacity-80 font-medium">Save Changes</button>
        </div>
        
        
        </form>
    </div>

<?= $this->endSection()?>