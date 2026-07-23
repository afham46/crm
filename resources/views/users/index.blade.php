@extends('layouts.main')
@section('main-container')
    <div class="page-wrapper">

        <div class="content container-fluid">
            <div class="crms-title row bg-white">
                <div class="col">
                    <h3 class="page-title m-0">
                        <span class="page-title-icon bg-gradient-primary text-white me-2">
                            <i class="feather-radio"></i>
                        </span> {{ isset($pageTitle) ? $pageTitle : 'Dashboard' }}
                    </h3>
                </div>
                <div class="col text-end">
                    <ul class="breadcrumb bg-white float-end m-0 ps-0 pe-0">
                        <li class="breadcrumb-item"><a href="{{ url('/index') }}">Dashboard</a></li>
                        <li class="breadcrumb-item active">{{ isset($pageTitle) ? $pageTitle : 'Dashboard' }}</li>
                    </ul>
                </div>
            </div>

            <div class="page-header pt-3 mb-0 ">
                <div class="row">

                    <div class="col text-end">
                        <ul class="list-inline-item ps-0">
                            <li class="nav-item dropdown list-inline-item add-lists">
                                <a class="nav-link dropdown-toggle" id="profileDropdown" href="#"
                                    data-bs-toggle="dropdown" aria-expanded="false">

                                </a>

                            </li>
                            @if (auth()->user()->can('user-create'))
                                <li class="list-inline-item">
                                    <a href="{{ url('getform') }}"
                                        class="add btn btn-gradient-primary font-weight-bold text-white todo-list-add-btn btn-rounded">Add
                                        User</a>
                                </li>
                            @endif
                        </ul>
                    </div>
                </div>
            </div>


            <div class="row">
                <div class="col-md-12">
                    <div class="card mb-0">
                        <div class="card-body">
                            <div class="table-responsive">
                                @if (auth()->user()->can('user-list'))
                                    <table class="table table-striped table-nowrap custom-table mb-0 datatable" id="myTable">
                                        <thead>
                                            <tr>
                                                <th class="checkBox">
                                                    <label class="container-checkbox">
                                                        <input type="checkbox" id="selectAll">
                                                        <span class="checkmark"></span>
                                                    </label>
                                                </th>
                                                <th>User Name</th>
                                                <th>User Email</th>
                                                <th>User Created</th>
                                                <th>Role</th>
                                                <th>Status</th>
                                                @if (auth()->user()->can('user-edit'))
                                                    <th>Actions</th>
                                                @endif
                                            </tr>
                                        </thead>
                                        <tbody>


                                            @foreach ($users as $user)
                                                <tr>
                                                    <td class="checkBox">
                                                        <label class="container-checkbox">
                                                            <input type="checkbox" class="checkbox" name="selected_leads[]"
                                                                value="{{ $user->id }}">
                                                            <span class="checkmark"></span>
                                                        </label>
                                                    </td>
                                                    <td>
                                                        <a href="#"><span
                                                                class="person-circle-a person-circle">A</span></a>
                                                        <a href="view/{{ $user->id }}">{{ $user->name }}</a>
                                                    </td>
                                                    <td><a href="/cdn-cgi/l/email-protection" class="__cf_email__"
                                                            data-cfemail="48292a2b082f25292124662b2725">{{ $user->email }}</a>
                                                    </td>
                                                    <td>{{ $user->created_at }}</td>
                                                    <td>{{ $user->role ? $user->role->name : 'No Role' }}</td>
                                                    @if (auth()->user()->can('user-edit'))
                                                        <td>
                                                            @if ($user->status)
                                                                <a href="{{ url('/deactivate-user', $user->id) }}"
                                                                    class="btn-gradient-primary text-white btn-sm">Deactive</a>
                                                            @else
                                                                <a href="{{ url('/activate-user', $user->id) }}"
                                                                    class="btn-gradient-primary text-white btn-sm">Active</a>

                                                        </td>
                                                    @endif
                                                    <td>
                                                        <a href="{{ route('users.edit', $user) }}"><i class="fa fa-pencil"
                                                                style="font-size:14px"></i></a>
                                                        |
                                                        <a href="register/{{ $user->id }}"><i class="fa fa-trash-o"
                                                                style="font-size:14px"></i></a>
                                                    </td>
                                            @endif

                                            </tr>
                                @endforeach
                                </tbody>
                                </table>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>

    </div>

    </div>


    <script>
        $(document).ready(function() {
            var selectAllCheckbox = $('#selectAll');
            var checkboxes = $('.checkbox');
            selectAllCheckbox.click(function() {
                checkboxes.prop('checked', selectAllCheckbox.prop('checked'));
            });
        });
    </script>


<script>
     $(document).ready(function() {
    // Initialize DataTables only once
    if (!$.fn.DataTable.isDataTable('#myTable')) {
       $('#myTable').DataTable();
    }
});
</script>



    <script src="assets/js/jquery-3.6.0.min.js"></script>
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
