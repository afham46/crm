

@extends('layouts.main')



 <div class="page-wrapper">
    <div class="content container-fluid">
    <div class="row">
    <div class="col-lg-12">
    <div class="row w-100">
    <div class="col-md-7 account d-flex">
    <div class="company_img">
    <img src="{{ asset('image/' . Auth::user()->profile_picture) }}" alt="User" class="user-image" class="img-fluid" />
    </div>
    <div>
    <span class="modal-title">{{$lead->name}}</span>
    <p>{{ $lead->email }}</p>
    </div>
    </div>
    </div>
    </div>
    <div class="task-infos">
    <div class="tab-content">
    <div class="tab-pane show active p-0" id="not-contact-task-details">
    <div class="crms-tasks">
    <div class="tasks__item crms-task-item active">
    <div class="fw-bold">Lead Information</div>
    <table class="table">
    <tbody>
    <tr>
    <td>Lead Id</td>
    <td>{{$lead->id}}</td>
    </tr>
    <tr>
    <td>Lead Name</td>
    <td>{{$lead->name}}</td>
    </tr>

    <tr>
    <td>Lead Status</td>
    <td>{{$lead->lead_status}}</td>
    </tr>

    <tr>
    <td>Email</td>
    <td>{{$lead->email}}</td>
    </tr>
    <tr>
    <td>Phone Number</td>
    <td>{{$lead->phone_number}}</a></td>
    </tr>
    <tr>
    <td>City</td>
    <td>{{$lead->city}}</a></td>
    </tr>
    <tr>
    <td>Country</td>
    <td>{{$lead->country}}</a></td>
    </tr>
    <tr>
    <td>Description</td>
    <td>{{$lead->description}}</a></td>
    </tr>
    <tr>
    <td>User Assigned</td>
    <td>{{$lead->users ? $lead->users->name : 'No User'}}</a></td>
    </tr>
    <tr>
    <td>Created at</td>
    <td>{{$lead->created_at}}</td>
    </tr>
    <tr>
    <td>Updated at</td>
    <td>{{$lead->updated_at}}</td>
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






