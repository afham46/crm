

@extends('layouts.main')
@section('main-container')

<div class="page-wrapper">
    <div class="content container-fluid">

    <div class="crms-title row bg-white mb-4">
    <div class="col  p-0">
    <h3 class="page-title">
    <span class="page-title-icon bg-gradient-primary text-white me-2">
    <i class="fa fa-object-group" aria-hidden="true"></i>
    </span> Edit Leads </h3>
    </div>
    <div class="col p-0 text-end">
    <ul class="breadcrumb bg-white float-end m-0 ps-0 pe-0">
    <li class="breadcrumb-item"><a href="{{url('/leads')}}">View Leads</a></li>
    <li class="breadcrumb-item active">Edit Leads</li>
    </ul>
    </div>
    </div>

    <div class="row">
    <div class="col-lg-12">
    <div class="card">
    <div class="card-header">
    <h4 class="card-title mb-0">Edit Leads</h4>
    </div>
    <div class="card-body">
        <form method="POST" {{ route('leads.update', ['id' => $lead->id]) }}>
            @csrf
        <h4>Lead Information</h4>
        <div class="form-group row">
        <div class="col-sm-6">
        <input class="form-control" type="text" placeholder="Full Name" name="name" value="{{$lead->name }}">
        </div>

            <div class="col-sm-6">
                <select class="form-control" name="lead_status">
                    <option disabled>Select Lead Status</option>
                    <option value="Open - Contacted"
                        {{ $lead->lead_status === 'Open - Contacted' ? 'selected' : '' }}>Open - Contacted
                    </option>
                    <option value="Open - Not Contacted"
                        {{ $lead->lead_status === 'Open - Not Contacted' ? 'selected' : '' }}>Open - Not
                        Contacted</option>
                </select>
                </div>


        </div>
        <h4>Additional Information</h4>
        <div class="form-group row">
        <div class="col-sm-6">
        <input type="text" class="form-control" name="email" placeholder="Email" value="{{$lead->email }}">
        </div>
        <div class="col-sm-6">
            <input type="text" class="form-control" name="phone_number" placeholder="Phone" value="{{$lead->phone_number }}">
            </div>
        </div>
        <div class="form-group row">
        <div class="col-sm-6">
        <input type="text" class="form-control" placeholder="City" name="city" value="{{$lead->city }}">
        </div>
        <div class="col-sm-6">
            <input type="text" class="form-control" placeholder="Country" name="country" value="{{$lead->country }}">
        </div>

        </div>

        <h4>Description Information</h4>
        <div class="form-group row">
        <div class="col-sm-6">
        <textarea class="form-control" rows="3" name="description" id="description" placeholder="Description">{{$lead->description }}</textarea>
        </div>
  
        <div class="col-sm-6">
            <select class="form-control" name="user_id">
                <option  disabled>Assign user</option>
                @foreach ($users as $user)
                    <option value="{{ $user->id }}"
                        {{ $lead->user_id == $user->id ? 'selected' : '' }}>
                        {{ $user->name }}
                    </option>
                @endforeach
            </select>
        </div>
        </div>
        <div class="text-center py-3">
        <button type="submit" class="btn bg-gradient-primary text-white btn-rounded">Save</button>&nbsp;&nbsp;
        <button type="button" class="btn btn-secondary btn-rounded">Cancel</button>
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
