@extends('layouts.main')
@section('main-container')
<style>
    .field-icon {
  float: right;
  margin-left: -25px;
  margin-top: -25px;
  position: relative;
  z-index: 2;
}
</style>
    <div class="page-wrapper">
        <div class="content container-fluid">
        <div class="crms-title row bg-white mb-4">
        <div class="col  p-0">
        <h3 class="page-title">
        <span class="page-title-icon bg-gradient-primary text-white me-2">
        <i class="fa fa-object-group" aria-hidden="true"></i>
        </span> Add Clients </h3>
        </div>
        <div class="col p-0 text-end">
        <ul class="breadcrumb bg-white float-end m-0 ps-0 pe-0">
        <li class="breadcrumb-item"><a href="{{route('clients.index')}}">View Clients</a></li>
        <li class="breadcrumb-item active">Add Clients</li>
        </ul>
        </div>
        </div>
        <div class="row">
        <div class="col-lg-12">
        <div class="card">
        <div class="card-header">
        <h4 class="card-title mb-0">Add Clients</h4>
        </div>
        <div class="card-body">
            <form method="POST">
                @csrf
        <h4>Add User</h4>
        <div class="form-group row">
        <div class="col-md-6">
        <label class="col-form-label">User Name <span class="text-danger">*</span></label>
        <input type="text" class="form-control" name="name">
        </div>
        <div class="col-md-6">
        <label class="col-form-label">User Email <span class="text-danger">*</span></label>
        <input type="email" class="form-control" name="email">
        </div>

        </div>
        <h4>Additional Information</h4>
        <div class="form-group row">
            <div class="col-sm-6">
                <label class="col-form-label">Password</label>
                <input id="password-field" type="password" class="form-control" name="password" >
              <span toggle="#password-field" class="fa fa-fw fa-eye field-icon toggle-password"></span>
                </div>
        <div class="col-sm-6">
        <label class="col-form-label">Role</label>
        <select class="form-control" name="role">
            <option value="">Select a User</option>
            @foreach ($roles as $role)
                <option value="{{ $role->id }}">{{ $role->name }}</option>
            @endforeach
        </select>
        </div>

        </div>
        <div class="text-center py-3">
        <button type="submit" class="border-0 btn btn-primary btn-gradient-primary btn-rounded">Add User</button>&nbsp;&nbsp;
        <button type="cancel" class="btn btn-secondary btn-rounded">Cancel</button>
        </div>
        </form>



<script>
    $(".toggle-password").click(function() {

$(this).toggleClass("fa-eye fa-eye-slash");
var input = $($(this).attr("toggle"));
if (input.attr("type") == "password") {
  input.attr("type", "text");
} else {
  input.attr("type", "password");
}
});
</script>



        </div>
        </div>
        </div>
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
