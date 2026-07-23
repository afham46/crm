@extends('layouts.main')
@section('main-container')





<div class="page-wrapper">
    <div class="content container-fluid">
    <div class="crms-title row bg-white mb-4">
    <div class="col  p-0">
    <h3 class="page-title">
    <span class="page-title-icon bg-gradient-primary text-white me-2">
    <i class="fa fa-object-group" aria-hidden="true"></i>
    </span>Client</h3>
    </div>
    <div class="col p-0 text-end">
    <ul class="breadcrumb bg-white float-end m-0 ps-0 pe-0">
    <li class="breadcrumb-item"><a href="{{route('clients.index')}}">View Clients</a></li>
    <li class="breadcrumb-item active">Client Detail</li>
    </ul>
    </div>
    </div>
    <div class="row">
    <div class="col-lg-12">
    <div class="card">
    <div class="card-header">
    <h4 class="card-title mb-0">Clients</h4>
    </div>
    <div class="card-body">
    <div class="row w-100">
    <div class="col-md-7 account d-flex">
    <div class="company_img">
    <img src="{{ asset('image/' . Auth::user()->profile_picture) }}" alt="User" class="user-image" class="img-fluid" />
    </div>
    <div>
    <p class="mb-0">Client Detail</p>
    <span class="modal-title">{{$client->client_name}}</span>
    </div>
    </div>
    </div>
    </div>
    <div class="card-body">
    <div class="tab-content pipeline-tabs border-0">
    <div role="tabpanel" class="tab-pane active p-0" id="not-contacted">
    <div class>
    <div class="task-infos">
    <div class="tab-content">
    <div class="tab-pane show active p-0" id="not-contact-task-details">
    <div class="crms-tasks">
    <div class="tasks__item crms-task-item active">
    <div class="fw-bold">Client Information</div>
    <table class="table">
    <tbody>
    <tr>
    <td>Client Id</td>
    <td>{{$client->id}}</td>
    </tr>
    <tr>
    <td>Client Name</td>
    <td>{{$client->client_name}}</td>
    </tr>
    <tr>
    <td>Website_Url</td>
    <td><a href="/cdn-cgi/l/email-protection" class="__cf_email__" data-cfemail="4021222300272d21292c6e232f2d">{{$client->website_url}}</a></td>
    </tr>
    <tr>
    <td>Created at</td>
    <td>{{$client->created_at}}</td>
    </tr>
    <tr>
    <td>Updated at</td>
    <td>{{$client->updated_at}}</td>
    </tr>

    </tbody>
    </table>
    </div>
    </div>
    </div>
    </div>
    </div>
    </div>
    </div>
    </div>







    <script src="../assets/js/bootstrap.bundle.min.js"></script>

    <script src="../assets/js/jquery.slimscroll.min.js"></script>

    <script src="../assets/js/select2.min.js"></script>

    <script src="../assets/js/jquery.dataTables.min.js"></script>
    <script src="../assets/js/dataTables.bootstrap4.min.js"></script>

    <script src="../assets/js/moment.min.js"></script>
    <script src="../assets/js/bootstrap-datetimepicker.min.js"></script>


    <script src="../assets/js/theme-settings.js"></script>

    <script src="../assets/js/app.js"></script>
    </body>
    </html>




@endsection
