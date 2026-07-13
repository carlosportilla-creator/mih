<?php

echo "=>>>>>>>>>>>>>>>>>>>>>>>>>>>";
require "includes/header.php";
?>

<main>
  <header class="page-header page-header-dark bg-gradient-primary-to-secondary pb-10">
    <div class="container-xxl px-4">
      <div class="page-header-content pt-4">
        <div class="row align-items-center justify-content-between">
          <div class="col-xl-8 mt-4">
            <h1 class="page-header-title">
              <div class="page-header-icon">
                <i data-feather="activity"></i>
              </div>
              Dashboard
            </h1>
            <div class="page-header-subtitle">
              <div class="small">
                <span class="fw-500 text-white"> <?php echo date('l', time()); ?></span> <?php echo date('j F Y', time()); ?>
              </div>
            </div>
          </div>
          <div class="col-xl-4 mt-4 text-end">
            <a class="btn btn-sm btn-light text-primary" href="#!">
              <i data-feather="plus" class="me-1"></i>New Operation
            </a>
          </div>
        </div>
      </div>
    </div>
  </header>

  <!-- Main page content-->
  <div class="container-xxl px-4 mt-n10">
    <div class="row">
      <div class="col-xxl-4 col-xl-12 mb-4">
        <div class="card h-100">
          <div class="card-body h-100 p-5">
            <div class="row align-items-center">
              <div class="col-xl-8 col-xxl-12">
                <div class="text-center text-xl-start text-xxl-center mb-4 mb-xl-0 mb-xxl-4">
                  <h1 class="text-primary">Bienvenido a MIHSystem Testing</h1>
                  <p class="text-gray-700 mb-0">MIHSystem es una solución integral diseñada específicamente para atender las necesidades del comercio exterior en Chile. Con un enfoque centrado en la eficiencia y la facilidad de uso, esta plataforma web ofrece una amplia gama de herramientas y funcionalidades para facilitar y optimizar los procesos relacionados con la importación y exportación.</p>
                </div>
              </div>
              <div class="col-xl-4 col-xxl-12 text-center"><img class="img-fluid" src="<?= "https://{$_SERVER['HTTP_HOST']}/assets/images/logosystem.svg"; ?>" style="max-width: 26rem">
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="col-xxl-4 col-xl-6 mb-4">
        <div class="card card-header-actions h-100">
          <div class="card-header">
            Recent Activity
            <div class="dropdown no-caret">
              <button class="btn btn-transparent-dark btn-icon dropdown-toggle" id="dropdownMenuButton" type="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i data-feather="more-vertical" class="text-gray-500"></i>
              </button>
              <div class="dropdown-menu dropdown-menu-end animated--fade-in-up" aria-labelledby="dropdownMenuButton">
                <h6 class="dropdown-header">Filter Activity:</h6>
                <a class="dropdown-item" href="#!"><span class="badge bg-green-soft text-green my-1">Commerce</span></a>
                <a class="dropdown-item" href="#!"><span class="badge bg-blue-soft text-blue my-1">Reporting</span></a>
                <a class="dropdown-item" href="#!"><span class="badge bg-yellow-soft text-yellow my-1">Server</span></a>
                <a class="dropdown-item" href="#!"><span class="badge bg-purple-soft text-purple my-1">Users</span></a>
              </div>
            </div>
          </div>
          <div class="card-body">
            <div class="timeline timeline-xs">
              <!-- Timeline Item 1-->
              <div class="timeline-item">
                <div class="timeline-item-marker">
                  <div class="timeline-item-marker-text">27 min</div>
                  <div class="timeline-item-marker-indicator bg-green"></div>
                </div>
                <div class="timeline-item-content">
                  New order placed!
                  <a class="fw-bold text-dark" href="#!">Order #2912</a>
                  has been successfully placed.
                </div>
              </div>
              <!-- Timeline Item 2-->
              <div class="timeline-item">
                <div class="timeline-item-marker">
                  <div class="timeline-item-marker-text">58 min</div>
                  <div class="timeline-item-marker-indicator bg-blue"></div>
                </div>
                <div class="timeline-item-content">
                  Your
                  <a class="fw-bold text-dark" href="#!">weekly report</a>
                  has been generated and is ready to view.
                </div>
              </div>
              <!-- Timeline Item 3-->
              <div class="timeline-item">
                <div class="timeline-item-marker">
                  <div class="timeline-item-marker-text">2 hrs</div>
                  <div class="timeline-item-marker-indicator bg-purple"></div>
                </div>
                <div class="timeline-item-content">
                  New user
                  <a class="fw-bold text-dark" href="#!">Martin Pereira</a>
                  has registered
                </div>
              </div>
              <!-- Timeline Item 4-->
              <div class="timeline-item">
                <div class="timeline-item-marker">
                  <div class="timeline-item-marker-text">1 day</div>
                  <div class="timeline-item-marker-indicator bg-yellow"></div>
                </div>
                <div class="timeline-item-content">Server activity monitor alert</div>
              </div>
              <!-- Timeline Item 5-->
              <div class="timeline-item">
                <div class="timeline-item-marker">
                  <div class="timeline-item-marker-text">1 day</div>
                  <div class="timeline-item-marker-indicator bg-green"></div>
                </div>
                <div class="timeline-item-content">
                  New order placed!
                  <a class="fw-bold text-dark" href="#!">Order #2911</a>
                  has been successfully placed.
                </div>
              </div>
              <!-- Timeline Item 6-->
              <div class="timeline-item">
                <div class="timeline-item-marker">
                  <div class="timeline-item-marker-text">1 day</div>
                  <div class="timeline-item-marker-indicator bg-purple"></div>
                </div>
                <div class="timeline-item-content">
                  Details for
                  <a class="fw-bold text-dark" href="#!">Marketing and Planning
                    Meeting</a>
                  have been updated.
                </div>
              </div>
              <!-- Timeline Item 7-->
              <div class="timeline-item">
                <div class="timeline-item-marker">
                  <div class="timeline-item-marker-text">2 days</div>
                  <div class="timeline-item-marker-indicator bg-green"></div>
                </div>
                <div class="timeline-item-content">
                  New order placed!
                  <a class="fw-bold text-dark" href="#!">Order #2910</a>
                  has been successfully placed.
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="col-xxl-4 col-xl-6 mb-4">
        <div class="card card-header-actions h-100">
          <div class="card-header">
            Progress Tracker
            <div class="dropdown no-caret">
              <button class="btn btn-transparent-dark btn-icon dropdown-toggle" id="dropdownMenuButton" type="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i data-feather="more-vertical" class="text-gray-500"></i>
              </button>
              <div class="dropdown-menu dropdown-menu-end animated--fade-in-up" aria-labelledby="dropdownMenuButton">
                <a class="dropdown-item" href="#!">
                  <div class="dropdown-item-icon">
                    <i data-feather="list" class="text-gray-500"></i>
                  </div>
                  Manage Tasks
                </a>
                <a class="dropdown-item" href="#!">
                  <div class="dropdown-item-icon">
                    <i data-feather="plus-circle " class="text-gray-500"></i>
                  </div>
                  Add New Task
                </a>
                <a class="dropdown-item" href="#!">
                  <div class="dropdown-item-icon">
                    <i data-feather="minus-circle" class="text-gray-500"></i>
                  </div>
                  Delete Tasks
                </a>
              </div>
            </div>
          </div>
          <div class="card-body">
            <h4 class="small">
              Server Migration
              <span class="float-end fw-bold">20%</span>
            </h4>
            <div class="progress mb-4">
              <div class="progress-bar bg-danger" role="progressbar" style="width: 20%" aria-valuenow="20" aria-valuemin="0" aria-valuemax="100"></div>
            </div>
            <h4 class="small">
              Sales Tracking
              <span class="float-end fw-bold">40%</span>
            </h4>
            <div class="progress mb-4">
              <div class="progress-bar bg-warning" role="progressbar" style="width: 40%" aria-valuenow="40" aria-valuemin="0" aria-valuemax="100"></div>
            </div>
            <h4 class="small">
              Customer Database
              <span class="float-end fw-bold">60%</span>
            </h4>
            <div class="progress mb-4">
              <div class="progress-bar" role="progressbar" style="width: 60%" aria-valuenow="60" aria-valuemin="0" aria-valuemax="100"></div>
            </div>
            <h4 class="small">
              Payout Details
              <span class="float-end fw-bold">80%</span>
            </h4>
            <div class="progress mb-4">
              <div class="progress-bar bg-info" role="progressbar" style="width: 80%" aria-valuenow="80" aria-valuemin="0" aria-valuemax="100"></div>
            </div>
            <h4 class="small">
              Account Setup
              <span class="float-end fw-bold">Complete!</span>
            </h4>
            <div class="progress">
              <div class="progress-bar bg-success" role="progressbar" style="width: 100%" aria-valuenow="100" aria-valuemin="0" aria-valuemax="100"></div>
            </div>
          </div>
          <div class="card-footer position-relative">
            <div class="d-flex align-items-center justify-content-between small text-body">
              <a class="stretched-link text-body" href="#!">Visit Task Center</a>
              <i class="fas fa-angle-right"></i>
            </div>
          </div>
        </div>
      </div>
    </div>
    <!-- Example Colored Cards for Dashboard Demo-->
    <div class="row">
      <div class="col-lg-6 col-xl-3 mb-4">
        <div class="card bg-primary text-white h-100">
          <div class="card-body">
            <div class="d-flex justify-content-between align-items-center">
              <div class="me-3">
                <div class="text-white-75 small">Earnings (Monthly)</div>
                <div class="text-lg fw-bold">$40,000</div>
              </div>
              <i data-feather="calendar" class="feather-xl text-white-50"></i>
            </div>
          </div>
          <div class="card-footer d-flex align-items-center justify-content-between small">
            <a class="text-white stretched-link" href="#!">View Report</a>
            <div class="text-white">
              <i class="fas fa-angle-right"></i>
            </div>
          </div>
        </div>
      </div>
      <div class="col-lg-6 col-xl-3 mb-4">
        <div class="card bg-warning text-white h-100">
          <div class="card-body">
            <div class="d-flex justify-content-between align-items-center">
              <div class="me-3">
                <div class="text-white-75 small">Earnings (Annual)</div>
                <div class="text-lg fw-bold">$215,000</div>
              </div>
              <i data-feather="dollar-sign" class="feather-xl text-gray-500"></i>
            </div>
          </div>
          <div class="card-footer d-flex align-items-center justify-content-between small">
            <a class="text-white stretched-link" href="#!">View Report</a>
            <div class="text-white">
              <i class="fas fa-angle-right"></i>
            </div>
          </div>
        </div>
      </div>
      <div class="col-lg-6 col-xl-3 mb-4">
        <div class="card bg-success text-white h-100">
          <div class="card-body">
            <div class="d-flex justify-content-between align-items-center">
              <div class="me-3">
                <div class="text-white-75 small">Task Completion</div>
                <div class="text-lg fw-bold">24</div>
              </div>
              <i data-feather="check-square" class="feather-xl text-white-50"></i>
            </div>
          </div>
          <div class="card-footer d-flex align-items-center justify-content-between small">
            <a class="text-white stretched-link" href="#!">View Tasks</a>
            <div class="text-white">
              <i class="fas fa-angle-right"></i>
            </div>
          </div>
        </div>
      </div>
      <div class="col-lg-6 col-xl-3 mb-4">
        <div class="card bg-danger text-white h-100">
          <div class="card-body">
            <div class="d-flex justify-content-between align-items-center">
              <div class="me-3">
                <div class="text-white-75 small">Pending Requests</div>
                <div class="text-lg fw-bold">17</div>
              </div>
              <i data-feather="message-circle" class="feather-xl text-white-50"></i>
            </div>
          </div>
          <div class="card-footer d-flex align-items-center justify-content-between small">
            <a class="text-white stretched-link" href="#!">View Requests</a>
            <div class="text-white">
              <i class="fas fa-angle-right"></i>
            </div>
          </div>
        </div>
      </div>
    </div>
    <!-- Example Charts for Dashboard Demo-->
    <div class="row">
      <div class="col-xl-6 mb-4">
        <div class="card card-header-actions h-100">
          <div class="card-header">
            Earnings Breakdown
            <div class="dropdown no-caret">
              <button class="btn btn-transparent-dark btn-icon dropdown-toggle" id="areaChartDropdownExample" type="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i data-feather="more-vertical" class="text-gray-500"></i>
              </button>
              <div class="dropdown-menu dropdown-menu-end animated--fade-in-up" aria-labelledby="areaChartDropdownExample">
                <a class="dropdown-item" href="#!">Last 12 Months</a>
                <a class="dropdown-item" href="#!">Last 30 Days</a>
                <a class="dropdown-item" href="#!">Last 7 Days</a>
                <a class="dropdown-item" href="#!">This Month</a>
                <div class="dropdown-divider"></div>
                <a class="dropdown-item" href="#!">Custom Range</a>
              </div>
            </div>
          </div>
          <div class="card-body">
            <div class="chart-area">
              <div class="chartjs-size-monitor">
                <div class="chartjs-size-monitor-expand">
                  <div class=""></div>
                </div>
                <div class="chartjs-size-monitor-shrink">
                  <div class=""></div>
                </div>
              </div><canvas id="myAreaChart" width="978" height="480" style="display: block; height: 240px; width: 489px;" class="chartjs-render-monitor"></canvas>
            </div>
          </div>
        </div>
      </div>
      <div class="col-xl-6 mb-4">
        <div class="card card-header-actions h-100">
          <div class="card-header">
            Monthly Revenue
            <div class="dropdown no-caret">
              <button class="btn btn-transparent-dark btn-icon dropdown-toggle" id="areaChartDropdownExample" type="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-more-vertical text-gray-500">
                  <circle cx="12" cy="12" r="1"></circle>
                  <circle cx="12" cy="5" r="1"></circle>
                  <circle cx="12" cy="19" r="1"></circle>
                </svg></button>
              <div class="dropdown-menu dropdown-menu-end animated--fade-in-up" aria-labelledby="areaChartDropdownExample">
                <a class="dropdown-item" href="#!">Last 12 Months</a>
                <a class="dropdown-item" href="#!">Last 30 Days</a>
                <a class="dropdown-item" href="#!">Last 7 Days</a>
                <a class="dropdown-item" href="#!">This Month</a>
                <div class="dropdown-divider"></div>
                <a class="dropdown-item" href="#!">Custom Range</a>
              </div>
            </div>
          </div>
          <div class="card-body">
            <div class="chart-bar">
              <div class="chartjs-size-monitor">
                <div class="chartjs-size-monitor-expand">
                  <div class=""></div>
                </div>
                <div class="chartjs-size-monitor-shrink">
                  <div class=""></div>
                </div>
              </div><canvas id="myBarChart" width="978" height="480" style="display: block; height: 240px; width: 489px;" class="chartjs-render-monitor"></canvas>
            </div>
          </div>
        </div>
      </div>
    </div>
    <!-- Example DataTable for Dashboard Demo-->
    <div class="card mb-4">
      <div class="card-header">Personnel Management</div>
      <div class="card-body">
        <?php include "components/table.php"; ?>
      </div>
    </div>
  </div>
</main>
<script>
    window.addEventListener('load', function() {
      registrolocal('<?php echo $_SESSION["token"];?>','<?php echo $_SESSION["rapi"];?>');
    });
</script>

<?php require "includes/footer.php"; ?>
