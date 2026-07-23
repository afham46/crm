@extends('layouts.main')
@section('main-container')





    <div class="page-wrapper">
    <div class="content container-fluid">
    <div class="crms-title row bg-white mb-4">
    <div class="col  p-0">
    <h3 class="page-title">
    <span class="page-title-icon bg-gradient-primary text-white me-2">
    <i class="fa fa-object-group" aria-hidden="true"></i>
    </span>Users</h3>
    </div>
    <div class="col p-0 text-end">
    <ul class="breadcrumb bg-white float-end m-0 ps-0 pe-0">
    <li class="breadcrumb-item"><a href="{{route('users.index')}}">View Users</a></li>
    <li class="breadcrumb-item active">User Detail</li>
    </ul>
    </div>
    </div>
    <div class="row">
    <div class="col-lg-12">
    <div class="card">
    <div class="card-header">
    <h4 class="card-title mb-0">User</h4>
    </div>
    <div class="card-body">
    <div class="row w-100">
    <div class="col-md-7 account d-flex">
    <div class="company_img">
    <img src="{{ asset('image/' . $user->profile_picture) }}" alt="User" class="user-image" class="img-fluid" />
    </div>
    <div>
    <p class="mb-0">User Detail</p>
    <span class="modal-title">{{$user->name}}</span>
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
    <div class="fw-bold">Order Information</div>
    <table class="table">
    <tbody>
    <tr>
    <td>User Id</td>
    <td>{{$user->id}}</td>
    </tr>
    <tr>
    <td>User Name</td>
    <td>{{$user->name}}</td>
    </tr>
    <tr>
    <td>User Email</td>
    <td>{{$user->email}}</a></td>
    </tr>
    <tr>
    <td>User Status</td>
    <td>{{$user->status}}</a></td>
    </tr>
    <tr>
    <td>User Role</td>
    <td>{{$user->role ? $user->role->name : 'No Role' }}</td>
    </tr>
    @if (auth()->user()->can('user-edit'))
    <tr>
    <td>Permissions</td>
    <td>@foreach ($user->role->permissions as $permission)
        <button class="btn btn-secondary m-2">
            {{ $permission->name }}
            <a class="text-white" href="{{ route('delete.permission', ['userId' => $user->id, 'permissionId' => $permission->id]) }}"
               onclick="event.preventDefault(); document.getElementById('delete-form-{{ $permission->id }}').submit();"
            >
                <i class="fa fa-times" style="color: rgb(0, 0, 0); padding-left:15px"></i>
            </a>
            <form id="delete-form-{{ $permission->id }}" action="{{ route('delete.permission', ['userId' => $user->id, 'permissionId' => $permission->id]) }}" method="POST" style="display: none;">
                @csrf
                @method('DELETE')
            </form>
        </button>

    @endforeach</td>
    </tr>
@endif
    <tr>
    <td>Created at</td>
    <td>{{$user->created_at}}</td>
    </tr>
    <tr>
    <td>Updated at</td>
    <td>{{$user->updated_at}}</td>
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
