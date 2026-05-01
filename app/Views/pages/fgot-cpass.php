<?= $this->extend('layouts/mainLayout')?>
<?= $this->Section('content')?>
    <div class="bg-cover bg-top bg-no-repeat w-full h-[100dvh] flex items-center justify-center px-2 lg:px-0" style="background-image: url('<?= base_url()?>assets/imgs/mainBg.png');">
        <form action="/forgotpass/validatePassword" method="post" class="w-full sm:w-[26rem] h-5/5 rounded-3xl bg-white shadow-lg py-8 px-10">
            <?= csrf_field()?>    
        <div class="w-full h-auto flex items-center mb-5 gap-2">
                <img src="<?= base_url()?>/assets/aavc_logoB.png" alt="" class="h-20 ">
                <h1 class="text-4xl text-blue-600 font-medium mt-2">Reset Password</h1>
               
            </div>
            <h1 class="text-neutral-500 text-sm my-2 ml-2">Please set your new password.</h1>

            <?= $this->include('components/errors')?>
        
        <?php $errors = session('errors'); ?>

        
        <div class="w-full h-12 bg-neutral-100 border border-neutral-400 has-[input:focus]:border-blue-600 has-[input:focus]:border-2 rounded-full flex items-center px-4 mt-2" >
            <label for="pass"><i class="fa-solid fa-lock text-neutral-500 text-lg"></i></label>
            <input type="password" id="pass" name="pass" class="py-1 px-2 h-full rounded-full outline-none bg-neutral-100 w-full focus" placeholder="New password" autofocus>
        </div>
            <?php 
                if(isset($errors)):
            ?>
                <p class="text-red-500 text-xs w-full pl-2 text-left leading-5"><?= $errors->getError('pass')?></p>
            <?php
                endif;
            ?>
        
        
        <div class="w-full h-12 bg-neutral-100 border border-neutral-400 has-[input:focus]:border-blue-600 has-[input:focus]:border-2 rounded-full flex items-center px-4 mt-2" >
            <label for="cpass"><i class="fa-solid fa-lock text-neutral-500 text-lg"></i></label>
            <input type="password" id="cpass" name="cpass" class="py-1 px-2 h-full rounded-full outline-none bg-neutral-100 w-full" placeholder="Confirm Password">
        </div>
            <?php 
                if(isset($errors)):
            ?>
                <p class="text-red-500 text-xs w-full pl-2 text-left leading-5"><?= $errors->getError('cpass')?></p>
            <?php
                endif;
            ?>
        
        <?php session()->remove('errors'); ?>

        <div class="w-full h-10 flex items-center justify-center mt-4">
            <button type="submit" class="px-7 py-2 rounded-full bg-blue-600 text-white text-sm hover:bg-blue-700 active:opacity-80 font-medium">Save Changes</button>
        </div>
        </form>
    </div>

<?= $this->endSection()?>