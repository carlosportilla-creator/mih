<?php
require "includes/detacceso.php";
require "includes/header.php";
?>

<div class="bg-white" id="layoutError">
    <div id="layoutError_content">
        <main>
            <div class="container-xl px-4">
                <div class="row gx-4 justify-content-center">
                    <div class="col-lg-6">
                        <div class="text-center mt-4">
                            <img class="img-fluid p-4" src="assets/img/illustrations/404-error.svg" alt="" />
                            <p class="lead">This requested URL was not found on this server.</p>
                            <a class="text-arrow-icon" routerLink="/"><i-feather class="ms-0 me-1" name="arrow-left"></i-feather>Return to Dashboard</a>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>

<?php require "includes/footer.php"; ?>