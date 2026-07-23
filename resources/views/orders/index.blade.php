@extends('layouts.main')
@section('main-container')




    <style>
        .counter-section i {
            display: block;
            margin: 0 0 10px
        }

        .counter-section span.counter {
            font-size: 40px;
            color: #000;
            line-height: 60px;
            display: block;
            font-family: "Oswald", sans-serif;
            letter-spacing: 2px
        }

        .counter-title {
            font-size: 12px;
            letter-spacing: 2px;
            text-transform: uppercase
        }

        .counter-icon {
            top: 25px;
            position: relative
        }

        .counter-style2 .counter-title {
            letter-spacing: 0.55px;
            float: left;
        }

        .counter-style2 span.counter {
            letter-spacing: 0.55px;
            float: left;
            margin-right: 10px;
        }

        .counter-style2 i {
            float: right;
            line-height: 26px;
            margin: 0 10px 0 0
        }

        .counter-subheadline span {
            float: right;
        }

        .medium-icon {
            font-size: 40px !important;
            margin-bottom: 15px !important;
        }

        .container {
            margin-top: 50px;
        }
    </style>





    <div class="page-wrapper">

        <div class="content container-fluid">
            <div class="crms-title row bg-white">
                <div class="col  p-0">
                    <h3 class="page-title m-0">
                        <span class="page-title-icon bg-gradient-primary text-white me-2">
                            <i class="feather-grid"></i>
                        </span> {{ isset($pageTitle) ? $pageTitle : 'Dashboard' }}
                    </h3>
                </div>
                <div class="col p-0 text-end">
                    <ul class="breadcrumb bg-white float-end m-0 ps-0 pe-0">
                        <li class="breadcrumb-item"><a href="{{ url('/index') }}">Dashboard</a></li>
                        <li class="breadcrumb-item active">{{ isset($pageTitle) ? $pageTitle : 'Dashboard' }}</li>
                    </ul>
                </div>
            </div>




            <section>
                <ul class="container nav nav-tabs" id="myTab" role="tablist">
                    <!-- counter -->
                    <li class="nav-item col-md-3 col-sm-6 bottom-margin text-center counter-section" role="presentation">
                        <button class="nav-link active" id="inProgressTab" data-bs-toggle="tab" data-bs-target="#inProgressTabPane" type="button" role="tab" aria-controls="inProgressTabPane" aria-selected="true">
                            <i class="fa fa-spinner medium-icon text-primary"></i>
                            <span id="inProgressCounter" class="timer counter alt-font appear">{{ $ordersInProgress->count() }}</span>
                            <p class="counter-title text-primary fw-bold">In Progress</p>
                        </button>
                    </li>
                    <!-- end counter -->
                    <!-- counter -->
                    <li class="nav-item col-md-3 col-sm-6 bottom-margin text-center counter-section" role="presentation">
                        <button class="nav-link" id="revisionTab" data-bs-toggle="tab" data-bs-target="#revisionTabPane" type="button" role="tab" aria-controls="revisionTabPane" aria-selected="false">
                            <i class="fa fa-history medium-icon text-warning"></i>
                            <span id="revisionCounter" class="timer counter alt-font appear">{{ $ordersRevision->count() }}</span>
                            <p class="counter-title text-warning fw-bold">Revision</p>
                        </button>
                    </li>
                    <!-- end counter -->
                    <!-- counter -->
                    <li class="nav-item col-md-3 col-sm-6 bottom-margin-small text-center counter-section" role="presentation">
                        <button class="nav-link" id="completedTab" data-bs-toggle="tab" data-bs-target="#completedTabPane" type="button" role="tab" aria-controls="completedTabPane" aria-selected="false">
                            <i class="fa fa-check medium-icon text-success"></i>
                            <span id="completedCounter" class="timer counter alt-font appear">{{ $ordersCompleted->count() }}</span>
                            <p class="counter-title text-success fw-bold">Completed</p>
                        </button>
                    </li>
                    <!-- end counter -->
                    <!-- counter -->
                    <li class="nav-item col-md-3 col-sm-6 text-center counter-section">
                        <button class="nav-link" id="cancelledTab" data-bs-toggle="tab" data-bs-target="#cancelledTabPane" type="button" role="tab" aria-controls="cancelledTabPane" aria-selected="false">
                            <i class="fa fa-times medium-icon text-danger"></i>
                            <span id="cancelledCounter" class="timer counter alt-font appear">{{ $ordersCancelled->count() }}</span>
                            <p class="counter-title text-danger fw-bold">Cancelled</p>
                        </button>
                    </li>
                    <!-- end counter -->
                </ul>

                <div class="tab-content" id="myTabContent">
                    <div class="tab-pane fade show active" id="inProgressTabPane" >

                        @include('orders.table', ['orders' => $ordersInProgress])
                    </div>
                    <div class="tab-pane fade" id="revisionTabPane" >

                        @include('orders.table', ['orders' => $ordersRevision])

                    </div>
                    <div class="tab-pane fade" id="completedTabPane" >

                        @include('orders.table', ['orders' => $ordersCompleted])

                    </div>
                    <div class="tab-pane fade" id="cancelledTabPane" >

                        @include('orders.table', ['orders' => $ordersCancelled])

                    </div>
                </div>
            </section>

        </div>
    </div>
    </div>








    <script src="assets/js/bootstrap.bundle.min.js"></script>

    <script src="assets/js/jquery.slimscroll.min.js"></script>

    <script src="assets/js/select2.min.js"></script>

    <script src="assets/js/jquery.dataTables.min.js"></script>
    <script src="assets/js/dataTables.bootstrap4.min.js"></script>

    <script src="assets/js/moment.min.js"></script>
    <script src="assets/js/bootstrap-datetimepicker.min.js"></script>


    <script src="assets/js/theme-settings.js"></script>

    <script src="assets/js/app.js"></script>
    </body>

    </html>
@endsection
