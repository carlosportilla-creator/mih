<?php
require 'includes/detacceso.php';
require 'includes/header.php';
?>
    <main>
        <header class="page-header page-header-compact page-header-light border-bottom bg-white mb-4">
            <div class="container-xxl px-4">
                <div class="page-header-content">
                    <div class="row align-items-center justify-content-between pt-3">
                        <div class="col-auto mb-3">
                            <h1 class="page-header-title"><div class="page-header-icon"><i data-feather="globe"></i></div>Create Certificacion<span id="idDsp"></span> </h1>
                        </div>
                        <div class="col-12 col-xl-auto mb-3">
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb bg-transparent small m-0">
                                    <li class="breadcrumb-item"><a href="inicio">Dashboard</a></li>
                                    <li class="breadcrumb-item"><a href='certificacion'>Panel Certificacion</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Update Certificacion</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
        </header>
        <div class="container-xxl px-4 mt-4">
            <div class="row">
                <div class="col-lg-3">
                    <div class="px-4 px-sm-0">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h3 class="h5">Edit Certificacion: <span id="idDsp"></span> </h3>
                                <p class="mt-1 text-muted"></p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-9">
                    <div class="card mb-4">
                        <div class="card-body">
                            <div class="row">
                               <!-- INGRESO DE  CAMPOS  --> 
                            </div>
                        </div>
                        <div class="card-footer d-flex justify-content-between">
                            <a class="btn btn-outline-dark" href='certificacion'>Return Back</a>
                            <button class="btn btn-dark" type="button" onclick="">Update</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>