<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="<?= csrf_token()?>" content="<?= csrf_hash()?>" class="csrf">
    <title><?= $title ?? 'Animal Access'?></title>
    <link rel="stylesheet" href="<?= base_url('assets/css/style.css')?>">
    <link rel="stylesheet" href="https://cdn.datatables.net/2.2.2/css/dataTables.dataTables.css" />
    <link rel="stylesheet" href="<?= base_url('assets/css/output.css')?>">
    <link rel="shortcut icon" href="<?= base_url('assets/aavc_logoB.png')?>" type="image/x-icon">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/toastify-js/src/toastify.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js" integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.tailwindcss.com"></script>
    <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/toastify-js"></script>
</head>
<body>
    <div class="w-full h-auto">
        <?= $this->renderSection('content')?>

        <?= $this->include('components/loader')?>
    </div>
    <script src="https://cdn.datatables.net/2.2.2/js/dataTables.js"></script>
    
    <script>
        $(document).ready( function () {
            $('#myTable', '#myTable2').DataTable();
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
                // next: "Next",
                // previous: "Previous",
                next: "<i class='fa-solid fa-chevron-right text-lg'></i>",
                previous: "<i class='fa-solid fa-chevron-left text-lg'></i>"
            }
        },
        columnDefs: [
        { targets: "_all", className: "dt-left" } 
        ]
    });

    let table2 = new DataTable('#myTable2', {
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
                // next: "Next",
                // previous: "Previous",
                next: "<i class='fa-solid fa-chevron-right text-lg'></i>",
                previous: "<i class='fa-solid fa-chevron-left text-lg'></i>",
            }
        },
        columnDefs: [
        { targets: "_all", className: "dt-left" } 
        ]
    });


    </script>


</body>
</html>