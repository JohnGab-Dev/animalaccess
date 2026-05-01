<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="<?= csrf_token()?>" content="<?= csrf_hash()?>" class="csrf">
    <title><?= $title ?? 'Animal Access'?></title>
    <link rel="stylesheet" href="<?= base_url('assets/css/style.css')?>">
    <link rel="stylesheet" href="https://cdn.datatables.net/2.2.1/css/dataTables.dataTables.css" />
    <link rel="stylesheet" href="<?= base_url('assets/css/output.css')?>">
    <link rel="shortcut icon" href="<?= base_url('assets/aavc_logoB.png')?>" type="image/x-icon">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/toastify-js/src/toastify.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js" integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.tailwindcss.com"></script>
    <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/toastify-js"></script>
</head>
<body>
    
    <div class="w-full h-auto">
        <?= $this->renderSection('content')?>

        <?= $this->include('components/loader')?>
    </div>
    

    <script src="https://cdn.datatables.net/2.2.1/js/dataTables.js"></script>
    <script>
          
        $(document).ready( function () {
            $('#myTable').DataTable();
        });


    let table = new DataTable('#myTable', {
        responsive: true, 
        paging: true, 
        searching: true,
        ordering: false, 
        pagingType: "simple_numbers",
        info: true, 
        lengthMenu: [10, 20, 30, 40, 50], 
        language: {
            searchPlaceholder: "Search records...",
            search: "",
            paginate: {
                next: "<i class='fa-solid fa-chevron-right text-lg'></i>",
                previous: "<i class='fa-solid fa-chevron-left text-lg'></i>"
                // next: "Next",
                // previous: "Previous",
                // last: "<i class='fa-solid fa-chevron-left text-sm'></i>",
                // first: "<i class='fa-solid fa-chevron-left text-sm'></i>"
            }
        },
        columnDefs: [
        { targets: "_all", className: "dt-left" } 
        ]
    });
    
        window.addEventListener("scroll", function() {
        var navbar = document.querySelector('.nav1');
        var navLogo = document.querySelector('.img-nav');
            
        if (window.scrollY > 100) { 
            navbar.style.backgroundColor = "white"; 
            navbar.style.color = "black"
            navLogo.src = "<?= base_url('assets/AnimalAccessLogo.png') ?>"
        } else {
            navbar.style.backgroundColor = "transparent";
            navbar.style.color = "white"
            navLogo.src = "<?= base_url('assets/AnimalAccessLogo2.png') ?>"
        }
        })  
    </script>
</body>
</html>