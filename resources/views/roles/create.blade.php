@extends('layouts.main')
@section('main-container')




    <div class="page-wrapper">
        <div class="content container-fluid">
        <div class="crms-title row bg-white mb-4">
        <div class="col  p-0">
        <h3 class="page-title">
        <span class="page-title-icon bg-gradient-primary text-white me-2">
        <i class="fa fa-object-group" aria-hidden="true"></i>
        </span> Add Roles </h3>
        </div>
        <div class="col p-0 text-end">
        <ul class="breadcrumb bg-white float-end m-0 ps-0 pe-0">
        <li class="breadcrumb-item"><a href="{{route('roles.index')}}">View Roles</a></li>
        <li class="breadcrumb-item active">Add Roles</li>
        </ul>
        </div>
        </div>
        <div class="row">
        <div class="col-lg-12">
        <div class="card">
        <div class="card-header">
        <h4 class="card-title mb-0">Add Roles</h4>
        </div>
        <div class="card-body">
            <form action="{{ route('roles.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="name" class="form-label">Role Name</label>
                    <input type="text" class="form-control" id="name" name="name" required>
                </div>
                <div class="mb-3">
                    <label for="permissions" class="form-label">Permissions</label>
                    <select multiple class="form-select" id="permissions" name="permissions[]" required>
                        @foreach($permissions as $permission)
                            <option value="{{ $permission->id }}">{{ $permission->name }}</option>
                        @endforeach
                    </select>
                </div>

                <button type="submit" class="btn btn-primary">Create Role</button>
            </form>
        </div>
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
