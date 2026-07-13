<nav class="topnav navbar navbar-expand shadow justify-content-between justify-content-sm-start navbar-light bg-white" id="sidenavAccordion">
    <!-- Sidenav Toggle Button-->
    <button class="btn btn-icon btn-transparent-dark order-1 order-lg-0 me-2 ms-lg-2 me-lg-0" id="sidebarToggle">
        <i data-feather="menu"></i>
    </button>

    <!-- Navbar Brand-->
    <a class="navbar-brand pe-3 ps-4 ps-lg-2" href="<?= "https://{$_SERVER['HTTP_HOST']}/inicio"; ?>">
        <img src="<?= "https://{$_SERVER['HTTP_HOST']}/assets/images/logosystem.svg"; ?>" alt="logo" width="165" height="35">
    </a>

    <!-- Navbar Search Input-->
    <form class="form-inline me-auto d-none d-lg-block me-3">
        <div class="input-group input-group-joined input-group-solid">
            <input class="form-control pe-0" type="search" placeholder="Search" aria-label="Search">
            <div class="input-group-text">
                <i data-feather="search"></i>
            </div>
        </div>
    </form>



    <ul class="navbar-nav align-items-center ms-auto">

        <!-- Navbar Items-->
        <!-- Accesos rapidos -->
        <li class="nav-item dropdown no-caret d-none d-md-block me-3">
            <a class="nav-link dropdown-toggle" id="navbarDropdownDocs" href="javascript:void(0);" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <div class="fw-500">Accesos Rápidos</div>
                <svg class="ms-2" width="18" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M10 3a1 1 0 01.707.293l3 3a1 1 0 01-1.414 1.414L10 5.414 7.707 7.707a1 1 0 01-1.414-1.414l3-3A1 1 0 0110 3zm-3.707 9.293a1 1 0 011.414 0L10 14.586l2.293-2.293a1 1 0 011.414 1.414l-3 3a1 1 0 01-1.414 0l-3-3a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                </svg>
            </a>
            <div class="dropdown-menu dropdown-menu-end py-0 me-sm-n15 me-lg-0 o-hidden animated--fade-in-up" aria-labelledby="navbarDropdownAccess" style="min-width: 40rem; max-width: 90vw;">
                <div class="row g-0">
                    <div class="col-md-6 p-3 border-end">
                        <h6 class="dropdown-header text-primary"><i data-feather="anchor" class="me-2"></i>Puertos</h6>
                        <a class="dropdown-item py-2" href="https://www.tps.cl/" target="_blank">
                            <div class="icon-stack bg-primary-soft text-primary me-3">
                                <i data-feather="anchor"></i>
                            </div>
                            <div>
                                <div class="small text-gray-500">Terminal Pacifico Sur</div>
                                TPS
                            </div>
                        </a>
                        <a class="dropdown-item py-2" href="https://www.svti.cl/plani/planificacion.pdf" target="_blank">
                            <div class="icon-stack bg-primary-soft text-primary me-3">
                                <i data-feather="anchor"></i>
                            </div>
                            <div>
                                <div class="small text-gray-500">San Vicente Terminal Internacional</div>
                                SVTI
                            </div>
                        </a>
                        <a class="dropdown-item py-2" href="https://www.dpworld.com/es/san-antonio/port-services/shipping-planning" target="_blank">
                            <div class="icon-stack bg-primary-soft text-primary me-3">
                                <i data-feather="anchor"></i>
                            </div>
                            <div>
                                <div class="small text-gray-500">Dubai Ports World</div>
                                DP World
                            </div>
                        </a>
                        <a class="dropdown-item py-2" href="https://www.puertocoronel.cl/web_archivos/PlanificacionPuertoCoronel.pdf" target="_blank">
                            <div class="icon-stack bg-primary-soft text-primary me-3">
                                <i data-feather="anchor"></i>
                            </div>
                            <div>
                                <div class="small text-gray-500">Puerto de Coronel</div>
                                Puerto Coronel
                            </div>
                        </a>
                        <div class="dropdown-divider m-0"></div>
                        <a class="dropdown-item py-2" href="https://www.marinetraffic.com/en/ais/home/centerx:-12.0/centery:25.0/zoom:4" target="_blank">
                            <div class="icon-stack bg-primary-soft text-primary me-3">
                                <i data-feather="map"></i>
                            </div>
                            <div>
                                <div class="small text-gray-500">Global Ship Tracking Intelligence</div>
                                MarineTraffic
                            </div>
                        </a>
                    </div>
                    <div class="col-md-6 p-3">
                        <h6 class="dropdown-header text-primary"><i data-feather="grid" class="me-2"></i>Gobierno</h6>
                        <a class="dropdown-item py-2" href="http://comext.aduana.cl:7001/ManifestacionMaritima/" target="_blank">
                            <div class="icon-stack bg-primary-soft text-primary me-3">
                                <i data-feather="file-text"></i>
                            </div>
                            <div>
                                <div class="small text-gray-500">Aduanas de Chile</div>
                                Manifiesto Marítimo
                            </div>
                        </a>
                        <a class="dropdown-item py-2" href="https://isidora.aduana.cl/WebManifiestoAereo/Consultas/CON_ManifiestosxArriboZarpe.jsp" target="_blank">
                            <div class="icon-stack bg-primary-soft text-primary me-3">
                                <i data-feather="send"></i>
                            </div>
                            <div>
                                <div class="small text-gray-500">Aduanas de Chile</div>
                                Manifiesto Aéreo
                            </div>
                        </a>
                        <a class="dropdown-item py-2" href="http://comext.aduana.cl:7001/DespachadoresWeb/autorizacion/login/begin.do" target="_blank">
                            <div class="icon-stack bg-primary-soft text-primary me-3">
                                <i data-feather="lock"></i>
                            </div>
                            <div>
                                <div class="small text-gray-500">Aduanas de Chile</div>
                                Despachadores
                            </div>
                        </a>
                        <div class="dropdown-divider m-0"></div>
                        <a class="dropdown-item py-2" href="https://multipuerto.sag.gob.cl/" target="_blank">
                            <div class="icon-stack bg-primary-soft text-primary me-3">
                                <i data-feather="layers"></i>
                            </div>
                            <div>
                                <div class="small text-gray-500">Servicio Agricola Ganadero</div>
                                SAG Multipuerto
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </li>

        <!-- Documentation Dropdown-->
        <li class="nav-item dropdown no-caret d-none d-md-block me-3">
            <a class="nav-link dropdown-toggle" id="navbarDropdownDocs" href="javascript:void(0);" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <div class="fw-500">Documentación</div>
                <svg class="ms-2" width="18" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M10 3a1 1 0 01.707.293l3 3a1 1 0 01-1.414 1.414L10 5.414 7.707 7.707a1 1 0 01-1.414-1.414l3-3A1 1 0 0110 3zm-3.707 9.293a1 1 0 011.414 0L10 14.586l2.293-2.293a1 1 0 011.414 1.414l-3 3a1 1 0 01-1.414 0l-3-3a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                </svg>
            </a>
            <div class="dropdown-menu dropdown-menu-end py-0 me-sm-n15 me-lg-0 o-hidden animated--fade-in-up" aria-labelledby="navbarDropdownDocs">
                <a class="dropdown-item py-3" href="<?= "https://{$_SERVER['HTTP_HOST']}/anexo51"; ?>">
                    <div class="icon-stack bg-primary-soft text-primary me-4">
                        <i data-feather="book"></i>
                    </div>
                    <div>
                        <div class="small text-gray-500">Organizacion Interna</div>
                        Anexo 51
                    </div>
                </a>
                <div class="dropdown-divider m-0"></div>
                <a class="dropdown-item py-3" href="https://www.aduana.cl/compendio-de-normas-anexo-35/aduana/2007-02-21/134024.html" target="_blank">
                    <div class="icon-stack bg-primary-soft text-primary me-4">
                        <i data-feather="code"></i>
                    </div>
                    <div>
                        <div class="small text-gray-500">Aduanas de Chile</div>
                        Compendio de Normas Anexo 35
                    </div>
                </a>
                <!--  <div class="dropdown-divider m-0"></div>
        <a class="dropdown-item py-3" href="#sb-admin-pro/changelog" target="_blank">
          <div class="icon-stack bg-primary-soft text-primary me-4">
            <i data-feather="file-text"></i>
          </div>
          <div>
            <div class="small text-gray-500">Changelog</div>
            Updates and changes
          </div>
        </a> -->
            </div>
        </li>

        <!-- Navbar Search Dropdown-->
        <li class="nav-item dropdown no-caret me-3 d-lg-none">
            <a class="btn btn-icon btn-transparent-dark dropdown-toggle" id="searchDropdown" href="#" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i data-feather="search"></i>
            </a>
            <!-- Dropdown - Search-->
            <div class="dropdown-menu dropdown-menu-end p-3 shadow animated--fade-in-up" aria-labelledby="searchDropdown">
                <form class="form-inline me-auto w-100">
                    <div class="input-group input-group-joined input-group-solid">
                        <input class="form-control pe-0" type="text" placeholder="Search for..." aria-label="Search" aria-describedby="basic-addon2">
                        <div class="input-group-text">
                            <i data-feather="search"></i>
                        </div>
                    </div>
                </form>
            </div>
        </li>

        <!-- Alerts Dropdown-->
        <li class="nav-item dropdown no-caret d-none d-sm-block me-3 dropdown-notifications">
            <a class="btn btn-icon btn-transparent-dark dropdown-toggle" id="navbarDropdownAlerts" href="javascript:void(0);" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">


                <div class="spinner-grow spinner-grow-xs position-absolute top-20 start-80 translate-middle bg-danger" role="status">
                    <span class="visually-hidden">New alerts<< /span>
                </div>
                <i data-feather="bell"></i>
            </a>
            <div class="dropdown-menu dropdown-menu-end border-0 shadow animated--fade-in-up d-none" aria-labelledby="navbarDropdownAlerts">
                <h6 class="dropdown-header dropdown-notifications-header">
                    <i data-feather="bell" class="me-2"></i>
                    Alerts Center
                </h6>
                <!-- Example Alert 1-->
                <a class="dropdown-item dropdown-notifications-item" href="#!">
                    <div class="dropdown-notifications-item-icon bg-warning">
                        <i data-feather="activity"></i>
                    </div>
                    <div class="dropdown-notifications-item-content">
                        <div class="dropdown-notifications-item-content-details">December 29, 2021</div>
                        <div class="dropdown-notifications-item-content-text">This is an alert message. It's nothing
                            serious, but it requires your attention.</div>
                    </div>
                </a>
                <!-- Example Alert 2-->
                <a class="dropdown-item dropdown-notifications-item" href="#!">
                    <div class="dropdown-notifications-item-icon bg-info">
                        <i data-feather="bar-chart"></i>
                    </div>
                    <div class="dropdown-notifications-item-content">
                        <div class="dropdown-notifications-item-content-details">December 22, 2021</div>
                        <div class="dropdown-notifications-item-content-text">A new monthly report is ready. Click
                            here to view!</div>
                    </div>
                </a>
                <!-- Example Alert 3-->
                <a class="dropdown-item dropdown-notifications-item" href="#!">
                    <div class="dropdown-notifications-item-icon bg-danger">
                        <i class="fas fa-exclamation-triangle"></i>
                    </div>
                    <div class="dropdown-notifications-item-content">
                        <div class="dropdown-notifications-item-content-details">December 8, 2021</div>
                        <div class="dropdown-notifications-item-content-text">Critical system failure, systems
                            shutting down.</div>
                    </div>
                </a>
                <!-- Example Alert 4-->
                <a class="dropdown-item dropdown-notifications-item" href="#!">
                    <div class="dropdown-notifications-item-icon bg-success">
                        <i data-feather="user-plus"></i>
                    </div>
                    <div class="dropdown-notifications-item-content">
                        <div class="dropdown-notifications-item-content-details">December 2, 2021</div>
                        <div class="dropdown-notifications-item-content-text">New user request. Woody has requested
                            access to the organization.</div>
                    </div>
                </a>
                <a class="dropdown-item dropdown-notifications-footer" href="#!">View All Alerts</a>
            </div>
        </li>

        <!-- Messages Dropdown-->
        <li class="nav-item dropdown no-caret d-none d-sm-block me-3 dropdown-notifications">
            <a class="btn btn-icon btn-transparent-dark dropdown-toggle" id="navbarDropdownMessages" href="javascript:void(0);" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i data-feather="mail"></i>
            </a>
            <div class="dropdown-menu dropdown-menu-end border-0 shadow animated--fade-in-up d-none" aria-labelledby="navbarDropdownMessages">
                <h6 class="dropdown-header dropdown-notifications-header">
                    <i data-feather="mail" class="me-2"></i>
                    Message Center
                </h6>
                <!-- Example Message 1  -->
                <a class="dropdown-item dropdown-notifications-item" href="#!">
                    <img class="dropdown-notifications-item-img" src="<?= "https://{$_SERVER['HTTP_HOST']}/assets/profile/profile.svg"; ?>">
                    <div class="dropdown-notifications-item-content">
                        <div class="dropdown-notifications-item-content-text">Lorem ipsum dolor sit amet,
                            consectetur adipisicing elit, sed do eiusmod tempor incididunt ut labore et dolore magna
                            aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut
                            aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate
                            velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non
                            proident, sunt in culpa qui officia deserunt mollit anim id est laborum.</div>
                        <div class="dropdown-notifications-item-content-details">Thomas Wilcox · 58m</div>
                    </div>
                </a>
                <!-- Example Message 2-->
                <a class="dropdown-item dropdown-notifications-item" href="#!">
                    <img class="dropdown-notifications-item-img" src="<?= "https://{$_SERVER['HTTP_HOST']}/assets/profile/profile.svg"; ?>">
                    <div class="dropdown-notifications-item-content">
                        <div class="dropdown-notifications-item-content-text">Lorem ipsum dolor sit amet,
                            consectetur adipisicing elit, sed do eiusmod tempor incididunt ut labore et dolore magna
                            aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut
                            aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate
                            velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non
                            proident, sunt in culpa qui officia deserunt mollit anim id est laborum.</div>
                        <div class="dropdown-notifications-item-content-details">Emily Fowler · 2d</div>
                    </div>
                </a>
                <!-- Example Message 3-->
                <a class="dropdown-item dropdown-notifications-item" href="#!">
                    <img class="dropdown-notifications-item-img" src="<?= "https://{$_SERVER['HTTP_HOST']}/assets/profile/profile.svg"; ?>">
                    <div class="dropdown-notifications-item-content">
                        <div class="dropdown-notifications-item-content-text">Lorem ipsum dolor sit amet,
                            consectetur adipisicing elit, sed do eiusmod tempor incididunt ut labore et dolore magna
                            aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut
                            aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate
                            velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non
                            proident, sunt in culpa qui officia deserunt mollit anim id est laborum.</div>
                        <div class="dropdown-notifications-item-content-details">Marshall Rosencrantz · 3d</div>
                    </div>
                </a>
                <!-- Example Message 4-->
                <a class="dropdown-item dropdown-notifications-item" href="#!">
                    <img class="dropdown-notifications-item-img" src="<?= "https://{$_SERVER['HTTP_HOST']}/assets/profile/profile.svg"; ?>">
                    <div class="dropdown-notifications-item-content">
                        <div class="dropdown-notifications-item-content-text">Lorem ipsum dolor sit amet,
                            consectetur adipisicing elit, sed do eiusmod tempor incididunt ut labore et dolore magna
                            aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut
                            aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate
                            velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non
                            proident, sunt in culpa qui officia deserunt mollit anim id est laborum.</div>
                        <div class="dropdown-notifications-item-content-details">Colby Newton · 3d</div>
                    </div>
                </a>
                <!-- Footer Link-->
                <a class="dropdown-item dropdown-notifications-footer" href="#!">Read All Messages</a>
            </div>
        </li>

        <!-- User Dropdown-->
        <li class="nav-item dropdown no-caret dropdown-user me-3 me-lg-4">
            <a class="btn btn-icon btn-transparent-dark dropdown-toggle" id="navbarDropdownUserImage" href="javascript:void(0);" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><img class="img-fluid" src="<?= "https://{$_SERVER['HTTP_HOST']}/assets/profile/profile.svg"; ?>"></a>
            <div class="dropdown-menu dropdown-menu-end border-0 shadow animated--fade-in-up" aria-labelledby="navbarDropdownUserImage">
                <h6 class="dropdown-header d-flex align-items-center">
                    <img class="dropdown-user-img" src="<?= "https://{$_SERVER['HTTP_HOST']}/assets/profile/profile.svg"; ?>">
                    <div class="dropdown-user-details">
                        <div class="dropdown-user-details-name"><?php echo $_SESSION["nombre"]; ?></div>
                        <div class="dropdown-user-details-email"><?php echo $_SESSION["usuario"]; ?></div>
                    </div>
                </h6>
                <div class="dropdown-divider"></div>
                <a class="dropdown-item" href="#!">
                    <div class="dropdown-item-icon">
                        <i data-feather="settings"></i>
                    </div>
                    Cuenta
                </a>
                <a class="dropdown-item" href="salir">
                    <div class="dropdown-item-icon">
                        <i data-feather="log-out"></i>
                    </div>
                    Salir
                </a>
            </div>
        </li>
    </ul>
</nav>