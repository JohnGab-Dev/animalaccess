<?= $this->extend('layouts/mainLayout')?>
<?= $this->section('content')?>
<?= $this->include('components/mainNav')?>


<div class="bg1 w-full h-[100dvh] md:h-screen bg-white text-white" style="background-image: url('<?= base_url()?>assets/imgs/secondbg.png');" id="home">
    <?= $this->include('components/toastify')?>

    <div class="cont w-full h-full pt-40 my-auto pl-20 sm:pl-40">
        <p class="text-xl">Welcome to</p>
        <h1 class="text-4xl sm:text-5xl md:text-7xl ">Animal Access <br> Veterinary Clinic</h1>
        
        <h1 class="mt-10 sm:mt-20 text-3xl sm:text-4xl">We Provide <span class="text-sky-600">best<br> health care</span> for <br>your pet.</h1>
    </div>  
    
</div>

<!-- about -->
<div class="w-full h-auto md:h-screen bg-blue-900 pb-5 md:pb-0 pt-5 flex items-center justify-center" id="about" >
    <div class="w-6/12 h-full hidden lg:inline">
        <div class="w-full h-5/6 flex items-center justify-center relative">
            <div class=" w-[18rem] h-80 px-4 pt-4 bg-amber-50  shadow-lg border absolute right-20 top-32 rotate-[24deg]">
                    <img src="<?= base_url('assets/imgs/FeedbacksBG.png')?>" alt="" class="w-64 h-64 img1">
            </div>
            <div class=" w-[18rem] h-80 px-4 pt-4 bg-amber-50 shadow-lg border z-20 absolute top-16 ">
                <img src="<?= base_url('assets/imgs/about_pic.jpg')?>" alt="" class="w-64 h-64 img2">
            </div>
            <div class=" w-[18rem] h-80 px-4 pt-4 bg-amber-50 border shadow-lg z-10 absolute left-20 top-32 -rotate-[24deg]">
                <img src="<?= base_url('assets/imgs/aavc.jpg')?>" alt="" class="w-64 h-64 img3">
            </div>
        </div>

        <div class="w-full h-10 flex items-center justify-center gap-5">
            <button class="nextl w-10 h-10 text-lg text-sky-800 rounded-full bg-white hover:opacity-80"><i class="fa-solid fa-chevron-left"></i></button>
            <button class="nextr w-10 h-10 text-lg text-sky-800 rounded-full bg-white hover:opacity-80"><i class="fa-solid fa-chevron-right"></i></button>
        </div>
    </div>

    <div class="w-full lg:w-6/12 h-auto flex flex-col items-center px-10 text-white">
        <h1 class="text-3xl sm:text-5xl font-semibold ">ABOUT US</h1><br>
        <p class="text-justify indent-7 leading-7 sm:leading-10">Welcome to Animal Access, your reliable resource for pet wellness and health. Being a committed veterinary clinic, we are dedicated to providing outstanding medical care with professionalism, empathy, and a sincere love for animals. We treat pets with the same consideration and decency that we would like to receive for our own because we recognize that they are more than just animals; they are beloved members of your family.</p><br>
        <a href="/about" class="mt-6"><button class="px-2 py-0.5 rounded-full border border-white hover:bg-white hover:text-blue-900 duration-300 active:opacity-50 font-medium">MORE</button></a>
    </div>
</div>


<!-- services -->
<div class="w-full h-auto px-4 sm:px-16 md:px-28 lg:px-36 flex flex-col pt-24 pb-16 gap-3 text-black" id="services">
    <div class="h-20 w-full flex flex-col items-center justify-center px-2 md:px-20 gap-2">
        <h1 class="text-3xl sm:text-5xl font-semibold">Services</h1>
    </div>

    <div class="w-full h-auto flex flex-col md:flex-row items-center md:gap-2">
        <div class="w-3/4 md:w-1/4 h-full flex flex-col items-center">
            <img src="<?= base_url('assets/imgs/consultation.png')?>" alt="" srcset="" class="h-[17rem]">
            <h1 class="text-xl md:text-base font-semibold md:leading-2">Consultation</h1>
            
        </div>
        <div class="w-3/4 md:w-1/4 h-full flex flex-col items-center">
            <img src="<?= base_url('assets/imgs/surgery.png')?>" alt="" srcset="" class="h-[17rem]">
            <h1 class="text-xl md:text-base font-semibold">Surgery</h1>
            
        </div>
        <div class="w-3/4 md:w-1/4 h-full  flex flex-col items-center">
            <img src="<?= base_url('assets/imgs/vaccination.png')?>" alt="" srcset="" class="h-[17rem]">
            <h1 class="text-xl md:text-base font-semibold">Vaccination</h1>
            
        </div>
        <div class="w-3/4 md:w-1/4 h-full flex flex-col items-center">
            <img src="<?= base_url('assets/imgs/treatment.png')?>" alt="" srcset="" class="h-[17rem]">
            <h1 class="text-xl md:text-base font-semibold">Treatment</h1>
            
        </div>
    </div>

    <div class="w-full h-auto flex flex-col md:flex-row items-center md:gap-2">
        <div class="w-3/4 md:w-1/4 h-full  flex flex-col items-center">
            <img src="<?= base_url('assets/imgs/deworming.png')?>" alt="" srcset="" class="h-[17rem]">
            <h1 class="text-xl md:text-base font-semibold">Deworming</h1>
            
        </div>
        <div class="w-3/4 md:w-1/4 h-full  flex flex-col items-center">
            <img src="<?= base_url('assets/imgs/groom.png')?>" alt="" srcset="" class="h-[17rem]">
            <h1 class="text-xl md:text-base font-semibold">Grooming</h1>
        </div>  
        <div class="w-3/4 md:w-1/4 h-full  flex flex-col items-center">
            <img src="<?= base_url('assets/imgs/labo.png')?>" alt="" srcset="" class="h-[17rem]">
            <h1 class="text-xl md:text-base font-semibold">Laboratory</h1>
            
        </div>
        <div class="w-3/4 md:w-1/4 h-full flex flex-col items-center">
            <img src="<?= base_url('assets/imgs/shelter.png')?>" alt="" srcset="" class="h-[17rem]">
            <h1 class="text-xl md:text-base font-semibold">Confinement</h1>
            
        </div>
    </div>
    

    <div class="w-full h-10 flex items-center justify-center">
        <a href="/services"><button class="hover px-2 py-0.5 rounded-full border border-neutral-600 text-neutral-600 font-medium">View All Details</button></a>
    </div>

    <div class="w-full h-auto flex flex-col pt-10 gap-4 font-medium">
        <?php
            date_default_timezone_set('Asia/Manila');
            $now = date('F j, Y');
        ?>

        <h1>
            <span class="">Available Services today ( <?=$now?> ):</span> 
        <?php if(!empty($servs)):
                foreach($servs as $serv):
            ?>
            <span class="px-2 rounded-sm bg-green-200 text-green-600"><?= esc($serv['servName'])?></span>
        
        <?php   endforeach;
              endif;?>
        </h1>
        
    </div>
</div> 


<!-- products -->

<div id="products" class="w-full pt-20 h-screen bg-neutral-200 flex flex-col items-center gap-10 px-2 md:px-10 lg:px-20 mb-12">

    <h1 class="text-4xl font-semibold">Products</h1>

    <div class="w-full h-[65%] flex duration-300">
        <div class="w-10 md:w-16 h-full flex items-center justify-center">
            <i class="fa-solid fa-chevron-left text-3xl md:text-5xl text-blue-900 cursor-pointer hover:bg-white px-6 py-4 rounded-full z-10 slidel1"></i>
        </div>
        <div class="scr1 w-full sm:w-[90%] h-full flex gap-5 overflow-x-auto py-2 ">
            <div class="w-auto h-full flex gap-6 flex-nowrap">
              <?php 
              if(!empty($prods)):
                        foreach ($prods as $prod):
                ?>
                <div class=" w-[16rem] lg:w-[14rem] h-full bg-white rounded-2xl shadow-lg flex-shrink-0" >
                    <div class="w-full h-4/6 p-2 border-b">
                        <img src="<?= $prod['prodImage'] != '' ? base_url('uploads/'.esc($prod['prodImage'])) : base_url('assets/prodDefault.png')?>" alt="" class="w-full h-full rounded-t-2xl">
                    </div>
                    <div class="w-full h-2/6 p-2 bg-orange-50 flex flex-col items-center justify-center rounded-b-2xl">
                        <h1 class="font-medium text-center"> <?= esc($prod['prodName'])?></h1>
                        <p class="text-neutral-600">Php <?= esc($prod['prodPrice'])?></p>
                    </div>
                </div>
                <?php
                   endforeach;
                  
                  ?>
                <?php endif; ?>

            </div>

        </div>
        <div class="w-10 md:w-16 h-full flex items-center justify-center ">
            <i class="fa-solid fa-chevron-right text-3xl md:text-5xl text-blue-900 cursor-pointer px-6 py-4 rounded-full hover:bg-white slider1"></i>
        </div>

    </div>

    <div class="w-full h-10 flex justify-center">
        <a href="/products"><button class="hover:bg-blue-950 px-4 py-0.5 rounded-full bg-blue-900 text-white font-medium duration-300">View All Products</button></a>
    </div>
</div>

<!-- reviews -->
<div class="w-full h-[25rem] flex items-center justify-center px-5 md:px-14 lg:px-28 pb-10">
    <div class=" w-full bg-blue-900 h-full rounded-[3rem]">
        <!-- header -->

        
        <div class="w-full h-24 lg:h-20 flex items-center justify-between px-10 text-white">
            <div class="w-auto h-auto flex flex-col md:flex-row items-start md:items-center gap-1 md:gap-10">
                <h1 class="text-xl md:text-3xl lg:text-4xl">Feedbacks</h1>

                <div class="w-auto h-auto md:h-full flex items-center gap-2 text-yellow-500 text-xs md:text-base">
                    <?php
                    if(!empty($revs)):
                        ?>
                        <?php
                        $count = number_format($ave_rev, 0);
                        for($i = 0; $i<$count; $i++):
                                ?>
                                    <i class="fa-solid fa-star"></i>
                                <?php 
                            endfor;
                        ?>
                    
                        <h1 class="text-white mt-1"><?= esc(number_format($ave_rev, 1, '.', ',')) ?></h1>
                    <?php else:?>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <h1 class="text-white mt-1">5.0 </h1>
                    <?php endif; ?>
                </div>
            </div>
            

            <div class="w-auto h-full flex items-center flex-col lg:flex-row pt-4 gap-2 lg:gap-3">
                
                <div class="w-auto h-auto flex items-center gap-2">
                   <button class="hover slidel px-3 py-1 rounded-full border border-white"><i class="fa-solid fa-chevron-left"></i></button>

                    <button class="hover slider px-3 py-1 rounded-full border border-white"><i class="fa-solid fa-chevron-right"></i></button>
                </div>
            </div>
        </div>

        <div class="scr w-full h-4/6 px-8 overflow-x-auto ">

            <div class="w-max h-full flex items-end gap-6 flex-nowrap overflow-hidden">
                <?php
                 if(!empty($revs)):
                    ?>
                    <?php
                     foreach($revs as $rev):
                        ?>
                <div class="w-[17rem] sm:w-[19rem] h-full rounded-[3rem] bg-white px-4 py-2 flex-shrink-0">
                    <div class="w-auto h-10 flex items-center justify-end gap-2 text-yellow-500 mb-3">
                        <?php 
                            $count = number_format($rev['revRating'], 0);
                            for($i = 0; $i<$count; $i++):
                            ?>
                                    <i class="fa-solid fa-star"></i>
                            <?php 
                        endfor;
                        ?>
                        <h1 class="text-black mt-1"><?= esc($rev['revRating'])?></h1>
                    </div>

                    <h1 class="text-sm text-justify h-[8rem] w-full">
                        <?= $rev['revComment'] != '' ?  esc($rev['revComment']) : 'No comment added'?>
                    </h1>

                    <h2 class="text-xs">
                        <?= $rev['revName']?>
                    </h2>
                    <h2 class="text-xs">
                        <?php
                            $date_created = esc($rev['created_at']);
                            $date_created = date('F d, Y', strtotime($date_created));
                            echo esc($date_created);
                        ?>
                    </h2>
                </div>
                <?php 
                endforeach;
                ?>
                <?php 
                else:
                    ?>
                    <div class="w-full h-full">
                        <h1 class="text-white">No Reviews Yet</h1>
                    </div>
                <?php 
                endif;
                ?>

            </div>
            

        </div>
    </div>
</div>

<!-- footer -->
<?= $this->include('components/mainFooter')?>



<script>
    $(document).ready(function(){
    $(".slidel").click(
        function(){
            $(".scr").scrollLeft($(".scr").scrollLeft() - 315);
        }
    )

    $(".slider").click(
        function(){
            $(".scr").scrollLeft($(".scr").scrollLeft() + 315);
        }
    )

    });

    $(document).ready(function(){
    $(".slidel1").click(
        function(){
            $(".scr1").scrollLeft($(".scr1").scrollLeft() - 248);
        }
    )

    $(".slider1").click(
        function(){
            $(".scr1").scrollLeft($(".scr1").scrollLeft() + 248);
        }
    )

    });

    const imgs = [
        "<?= base_url('assets/imgs/about_pic.jpg')?>",
        "<?= base_url('assets/imgs/aavc.jpg')?>",
        "<?= base_url('assets/imgs/FeedbacksBG.png')?>"
    ];

    $(document).ready(function() {
        let count = 0;

        function updateImages() {
            let nextIndex = (count + 1) % imgs.length;
            let prevIndex = (count - 1 + imgs.length) % imgs.length;

            $(".img1").attr("src", imgs[nextIndex]);
            $(".img2").attr("src", imgs[count]);
            $(".img3").attr("src", imgs[prevIndex]);
        }

        $(".nextr").click(function() {
            count = (count + 1) % imgs.length; 
            updateImages();
        });

        $(".nextl").click(function() {
            count = (count - 1 + imgs.length) % imgs.length; 
            updateImages();
        });
    });



</script>
<?= $this->endSection()?>
