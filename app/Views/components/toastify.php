<?php 
        if(session()->getFlashdata('successLog')):
    ?>
        <script>
            Toastify({
            text: "<?= session()->getFlashdata('successLog')?>",
            className: "font-medium text-green-600 text-sm border-l-4 border-green-600",
            gravity: "top",
            close: true,
            position: "right",
            gravity: "top",
            offset:{
                y: -5
            },
            style: {
                background: "rgb(243 244 246 / var(--tw-bg-opacity, 1))",
            }
            }).showToast();
        </script>
<?php 
     endif; 
?>

<?php 
        if(session()->getFlashdata('success')):
    ?>
        <script>
            Toastify({
            text: "<?= session()->getFlashdata('success')?>",
            className: "font-medium text-green-600 text-sm border-l-4 border-green-600",
            gravity: "top",
            close: true,
            position: "right",
            gravity: "bottom",
            offset:{
                x: 10,
                y: 30
            },
            style: {
                background: "rgb(243 244 246 / var(--tw-bg-opacity, 1))",
            }
            }).showToast();
        </script>
<?php 
     endif; 
?>


<?php 
        if(session()->getFlashdata('error')):
    ?>
        <script>
            Toastify({
            text: "<?= session()->getFlashdata('error')?>",
            className: "font-medium text-red-600 text-sm border-l-4 border-red-600",
            gravity: "top",
            close: true,
            position: "right",
            gravity: "bottom",
            offset:{
                x: 10,
                y: 30
                
            },
            style: {
                background: "rgb(243 244 246 / var(--tw-bg-opacity, 1))",
               
            }
            }).showToast();
        </script>
    <?php 
        endif; 
    ?>

    <?php 
        if(session()->getFlashdata('errors')):
    ?>
        <script>
            Toastify({
            text: "Oops! There are a few issues with your input. Please check and try again.",
            className: "font-medium text-red-600 text-sm border-l-4 border-red-600",
            gravity: "top",
            close: true,
            position: "right",
            gravity: "bottom",
            offset:{
                x: 10,
                y: 30
                
            },
            style: {
                
                background: "rgb(243 244 246 / var(--tw-bg-opacity, 1))",
                
            }
            }).showToast();
        </script>
    <?php 
        endif; 
    ?>


<?php 
        if(session()->getFlashdata('updateErrors')):
    ?>
        <script>
            Toastify({
            text: "Oops! There are a few issues with your input. Please check and try again.",
            className: "font-medium text-red-600 text-sm border-l-4 border-red-600",
            gravity: "top",
            close: true,
            position: "right",
            gravity: "bottom",
            offset:{
                x: 10,
                y: 30
                
            },
            style: {
                
                background: "rgb(243 244 246 / var(--tw-bg-opacity, 1))",
            }
            }).showToast();
        </script>
    <?php 
        endif; 
    ?>

<?php 
        if(session()->getFlashdata('uperror')):
    ?>
        <script>
            Toastify({
            text: "<?= session()->getFlashdata('uperror')?>",
            className: "font-medium text-red-600 text-sm border-l-4 border-red-600",
            gravity: "top",
            close: true,
            position: "right",
            gravity: "bottom",
            offset:{
                x: 10,
                y: 30
                
            },
            style: {
                background: "rgb(243 244 246 / var(--tw-bg-opacity, 1))",
               
            }
            }).showToast();
        </script>
    <?php 
        endif; 
    ?>

<?php 
        if(session()->getFlashdata('qerrors')):
    ?>
        <script>
            Toastify({
            text: "Oops! There are a few issues with your input. Please check and try again.",
            className: "font-medium text-red-600 text-sm border-l-4 border-red-600",
            gravity: "top",
            close: true,
            position: "right",
            gravity: "bottom",
            offset:{
                x: 10,
                y: 30
                
            },
            style: {
                background: "rgb(243 244 246 / var(--tw-bg-opacity, 1))",
               
            }
            }).showToast();
        </script>
    <?php 
        endif; 
    ?>