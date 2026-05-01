<?= $this->extend('layouts/petownerLayout')?>
<?= $this->Section('content')?>

<div class="cont w-full h-screen px-5 flex items-center justify-center font-medium">
    <div class="sm:w-3/6 lg:w-2/6 h-3/5 bg-white p-4 flex flex-col items-center justify-center gap-4 rounded-lg">
        <h1><i class="fa-solid fa-circle-exclamation text-yellow-400 text-7xl"></i></h1>
        <h1 class="text-4xl">Invalid User!</h1>
        <h1 class="text-center">Your account is currently disabled or unverified. Please complete a transaction with the vet before logging in.</h1>
        <a href="/logout"><button class="px-3 py-2 bg-blue-900 hover:bg-blue-950 rounded-md active-opacity-50 text-white">Logout</button></a>
    </div>
</div>


<?= $this->endSection()?>