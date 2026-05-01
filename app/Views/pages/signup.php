<?= $this->extend('layouts/clinicLayout')?>
<?= $this->Section('content')?>
    <?= $this->include('components/terms')?>
    <div class="bg-cover bg-top bg-no-repeat bg-fixed w-full h-auto py-5 px-2 lg:px-0 flex items-center justify-center" style="background-image: url('<?= base_url()?>assets/imgs/mainBg.png');">
        <form action="/signup/validate" method="post" class="w-full sm:w-[28rem] rounded-3xl bg-white shadow-lg p-6">
        <?= csrf_field()?>
        <div class="w-full h-auto flex items-center gap-2 mb-3">
            <img src="<?= base_url()?>/assets/aavc_logoB.png" alt="" class="h-10 md:h-16 mb-2">
            <div class="w-full h-auto">
                <h1 class="text-xl sm:text-2xl text-blue-700 font-medium">Create an Account</h1>
                <h1 class="text-neutral-800 text-sm ml-1">Please fill in all required fields to continue.</h1>
            </div>
        </div>
            
        <?php $errors = session('errors'); ?>

        <h1 class="text-sm ml-2">Name</h1>
        <div class="w-full h-auto flex flex-col items-center gap-2 mb-3">
            <div class="w-full h-auto flex flex-col">
                <div class="w-full h-12 bg-neutral-100 border border-neutral-400 has-[input:focus]:border-blue-600 has-[input:focus]:border-2 rounded-full flex items-center px-4 " >
                    <label for="fname"><i class="fa-solid fa-user text-neutral-500 text-lg"></i></label>
                    <input type="text" id="fname" name="fname" class="py-1 px-2 h-full rounded-full outline-none bg-neutral-100 w-full focus" placeholder="First name " autofocus value="<?= old('fname')?>">
                </div>
                   <?php 
                        if(isset($errors)):

                    ?>
                        <p class="text-red-500 text-xs pl-2 leading-5"><?= $errors->getError('fname')?></p>
                    <?php
                        endif;
                    ?> 
            </div>
            

            <div class="w-full h-auto flex flex-col">
                <div class="w-full h-12 bg-neutral-100 border border-neutral-400 has-[input:focus]:border-blue-600 has-[input:focus]:border-2 rounded-full flex items-center px-4 " >
                    <label for="mname"><i class="fa-solid fa-user text-neutral-500 text-lg"></i></label>
                    <input type="text" id="mname" name="mname" class="py-1 px-2 h-full rounded-full outline-none bg-neutral-100 w-full focus" placeholder="Middle name(Optional)" autofocus value="<?= old('mname')?>"> 
                </div>
            </div>
            
            
            <div class="w-full h-auto flex flex-col">
                <div class="w-full h-12 bg-neutral-100 border border-neutral-400 has-[input:focus]:border-blue-600 has-[input:focus]:border-2 rounded-full flex items-center px-4" >
                    <label for="lname"><i class="fa-solid fa-user text-neutral-500 text-lg"></i></label>
                    <input type="text" id="lname" name="lname" class="py-1 px-2 h-full rounded-full outline-none bg-neutral-100 w-full" placeholder="Last name" value="<?= old('lname')?>">
                </div>
                <?php
                    if(isset($errors)):

                ?>
                    <p class="text-red-500 text-xs pl-2 leading-5"><?= $errors->getError('lname')?></p>
                <?php
                    endif;
                ?>
            </div>
        </div>


        <h1 class="text-sm ml-2">Contact and address</h1>
        <div class="w-full h-auto flex flex-col items-center gap-2 mb-3">

            <div class="w-full h-auto flex flex-col">
                <div class="w-full h-12 bg-neutral-100 border border-neutral-400 has-[input:focus]:border-blue-600 has-[input:focus]:border-2 rounded-full flex items-center px-4" >
                    <label for="email"><i class="fa-regular fa-envelope text-neutral-500 text-lg"></i></label>
                    <input type="email" id="email" name="email" class="py-1 px-2 h-full rounded-full outline-none bg-neutral-100 w-full focus" placeholder="Email" value="<?= old('email')?>">
                    
                </div>
                <?php 
                    if(isset($errors)):

                ?>
                    <p class="text-red-500 text-xs pl-2 leading-5"><?= $errors->getError('email')?></p>
                <?php
                    endif;
                ?>
            </div>
            
            <div class="w-full h-auto flex flex-col">
                <div class="w-full h-12 bg-neutral-100 border border-neutral-400 has-[input:focus]:border-blue-600 has-[input:focus]:border-2 rounded-full flex items-center px-4" >
                    <label for="cpnum"><i class="fa-solid fa-address-book text-neutral-500 text-lg"></i></label>
                    <input type="number" 
                            id="cpnum" 
                            name="cpnum" 
                            class="py-1 px-2 h-full rounded-full outline-none bg-neutral-100 w-full focus"
                            placeholder="Contact number" 
                            value="<?= old('cpnum')?>"
                            oninput="if(this.value.length > 11) this.value = this.value.slice(0,11)">  
                </div>
                <?php 
                    if(isset($errors)):

                ?>
                    <p class="text-red-500 text-xs pl-2 leading-5"><?= $errors->getError('cpnum')?></p>
                <?php
                    endif;
                ?>
            </div>
            
            <div class="w-full h-auto flex flex-col">
                <div class="w-full h-12 bg-neutral-100 border border-neutral-400 has-[input:focus]:border-blue-600 has-[input:focus]:border-2 rounded-full flex items-center px-4" >
                    <label for="address"><i class="fa-solid fa-location-dot text-neutral-500 text-lg"></i></label>
                    <input type="text" id="address" name="address" class="py-1 px-2 h-full rounded-full outline-none bg-neutral-100 w-full" placeholder="Address" value="<?= old('address')?>">
                </div>
                <?php 
                    if(isset($errors)):

                ?>
                    <p class="text-red-500 text-xs pl-2 leading-5"><?= $errors->getError('address')?></p>
                <?php
                    endif;
                ?>
            </div>
            
        </div>

        <h1 class="text-sm ml-2">Set Password</h1>
        <div class="w-full h-auto flex flex-col items-center gap-2 mb-3">
                    
            
            
            <div class="w-full h-auto flex flex-col">
                <div class="w-full h-12 bg-neutral-100 border border-neutral-400 has-[input:focus]:border-blue-600 has-[input:focus]:border-2 rounded-full flex items-center px-4" >
                    <label for="pass"><i class="fa-solid fa-lock text-neutral-500 text-lg"></i></label>
                    <input type="password" id="pass" name="pass" class="py-1 px-2 h-full rounded-full outline-none bg-neutral-100 w-full focus" placeholder="Password" value="<?= old('pass')?>">
                    
                </div>
                <?php 
                if(isset($errors)):

                ?>
                    <p class="text-red-500 text-xs pl-2 leading-5"><?= $errors->getError('pass')?></p>
                <?php
                    endif;
                ?>
            </div>
            
            
            <div class="w-full h-auto flex flex-col">
                <div class="w-full h-12 bg-neutral-100 border border-neutral-400 has-[input:focus]:border-blue-600 has-[input:focus]:border-2 rounded-full flex items-center px-4" >
                    <label for="cpass"><i class="fa-solid fa-lock text-neutral-500 text-lg"></i></label>
                    <input type="password" id="cpass" name="cpass" class="py-1 px-2 h-full rounded-full outline-none bg-neutral-100 w-full focus" placeholder="Confirm Password" value="<?= old('cpass')?>">
                    
                </div>
                <?php 
                    if(isset($errors)):
                ?>
                    <p class="text-red-500 text-xs pl-2 leading-5"><?= $errors->getError('cpass')?></p>
                <?php
                    endif;
                ?>
            </div>
        </div>

        <h1 class="text-sm ml-2">Sign up as</h1>
        <div class="w-full h-auto mb-3">
            <div class="w-full h-auto flex items-center gap-4">
                <input type="radio" name="role" id="role1" class="mode" value="pet_owner">
                <label for="role1" class="w-1/2 px-2 py-2 rounded-full border border-neutral-400 bg-neutral-100 cursor-pointer font-medium text-center hover:bg-neutral-200 duration-300"> Pet Owner</label>
                
                <input type="radio" name="role" id="role3" class="mode" value="vet_staff">
                <label for="role3" class="w-1/2 px-2 py-2 rounded-full border border-neutral-400 bg-neutral-100 cursor-pointer font-medium text-center hover:bg-neutral-200 duration-300"> Staff</label>
            </div>
            <?php 
                    if(isset($errors)):

                ?>
                    <p class="text-red-500 text-xs pl-2 leading-5"><?= $errors->getError('role')?></p>
                <?php
                    endif;
                ?>
            
        </div>

        <div class="w-full h-auto text-sm">
            <div class="flex items-start gap-1">
                <input type="checkbox" name="terms" id="terms" value="agreed" class="mt-1" style="accent-color: rgb(37 99 235 / var(--tw-text-opacity, 1));">
                <label for="terms">I have read and agreed to the <span onclick="openq()" class="text-blue-600 hover:underline">Terms and Conditions</span></label>
            </div>
            <?php 
                if(isset($errors)):
            ?>
                <p class="text-red-500 text-xs pl-2 leading-5"><?= $errors->getError('terms')?></p>
            <?php
                endif;
            ?>
                    
        </div>
        <?php session()->remove('errors'); ?>
        
        <div class="w-full h-10 flex items-center justify-center mt-2">
            
            <button type="submit" class="px-7 py-2 rounded-full bg-blue-600 text-white text-sm hover:bg-blue-700 active:opacity-80 font-medium">Sign up</button>
        </div>

        <div class="w-full border my-4"></div>
        
        <h1 class="text-sm text-center">Already have an account? <a href="/login" class="text-blue-700">Login</a></h1>
        </form>
    </div>

<?= $this->endSection()?>