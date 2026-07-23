@extends('layouts.main')
@section('main-container')
    <div class="page-wrapper">
        <div class="content container-fluid">
        <div class="crms-title row bg-white mb-4">
        <div class="col  p-0">
        <h3 class="page-title">
        <span class="page-title-icon bg-gradient-primary text-white me-2">
        <i class="fa fa-object-group" aria-hidden="true"></i>
        </span> Profile Edit </h3>
        </div>
        <div class="col p-0 text-end">
        <ul class="breadcrumb bg-white float-end m-0 ps-0 pe-0">
        <li class="breadcrumb-item"><a href="{{route('layouts.admin')}}">Dashboard</a></li>
        <li class="breadcrumb-item active">Profile Edit</li>
        </ul>
        </div>
        </div>
        <div class="row">
        <div class="col-lg-12">
        <div class="card">
        <div class="card-header">
        <h4 class="card-title mb-0">Profile Edit</h4>
        </div>
        <div class="card-body">
            <form method="post"  enctype="multipart/form-data">
                @csrf

                @if(Auth::user()->profile_picture)
                <div class="col-lg-12 col-md-12">
                <div class="form-group">
                    <img  src="{{ asset('image/' . Auth::user()->profile_picture) }}" height="100px" width="100px" alt="Current Profile Picture">

                </div>
                </div>
            @endif
                <div class="card">
                    <div class="card-body">
                    <div class="bank-inner-details">
                    <div class="row">
                    <div class="col-lg-12 col-md-12">
                    <div class="form-group">
                <label for="name">Name:</label>
                <input type="text" id="name" name="name" class="form-control" value="{{ $user->name }}" required readonly>
            </div>
        </div>


        <div class="col-lg-12 col-md-12">
        <div class="form-group">
        <label for="email">Email:</label>
        <input type="email" id="email" name="email" class="form-control" value="{{ $user->email }}" required readonly>
        </div>
        </div>


    <div class="col-lg-12 col-md-12">
        <div class="form-group">
        <label for="profile_picture">Profile Picture:</label>
        <input type="file" class="form-control" name="profile_picture">
        </div>
        </div>

                <div class=" blog-categories-btn pt-0">
                    <div class="bank-details-btn ">
                    <button type="submit" class="btn btn-primary me-2">Update Profile</button>
                    </div>
                    </div>
            </form>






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
