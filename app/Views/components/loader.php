<div class="loading w-full h-screen bg-white flex items-center justify-center fixed top-0 right-0 left-0 z-40">
    <img src="<?= base_url('assets/imgs/loader.gif')?>" alt="" class=" h-80">
</div>

<script>
     const loader = window.addEventListener('load', ()=>{
        const loading = document.querySelector('.loading');
        loading.classList.replace('flex','hidden');
     })
</script>