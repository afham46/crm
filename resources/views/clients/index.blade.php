@extends('layouts.main')
@section('main-container')
<div class="page-wrapper">
<div class="content container-fluid">
<div class="crms-title row bg-white">
<div class="col  p-0">
<h3 class="page-title m-0">
<span class="page-title-icon bg-gradient-primary text-white me-2">
<i class="feather-grid"></i>
</span> {{ isset($pageTitle) ? $pageTitle : 'Dashboard' }} </h3>
</div>
<div class="col p-0 text-end">
<ul class="breadcrumb bg-white float-end m-0 ps-0 pe-0">
<li class="breadcrumb-item"><a href="{{url('/index')}}">Dashboard</a></li>
<li class="breadcrumb-item active">{{ isset($pageTitle) ? $pageTitle : 'Dashboard' }}</li>
</ul>
</div>
</div>
<div class="page-header pt-3 mb-0 ">
<div class="row">
<div class="col text-end">
<ul class="list-inline-item ps-0">
    @if(auth()->user()->can('client-create'))
<li class="list-inline-item">
<a href="{{url('store')}}" class="add btn btn-gradient-primary font-weight-bold text-white todo-list-add-btn btn-rounded">New Clients</a>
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
    @if(auth()->user()->can('client-list'))
<table class="table table-striped table-nowrap custom-table mb-0 datatable" id="myTable">
<thead>
<tr>
<th class="checkBox">
<label class="container-checkbox">
<input type="checkbox">
<span class="checkmark"></span>
</label>
</th>
<th>Client Name</th>
<th>Website Url</th>
<th>Client Created</th>
@if(auth()->user()->can('client-edit'))
<th>Actions</th>
@endif
</tr>
</thead>
<tbody>
    @foreach ($clients as $client)
<tr>
<td class="checkBox">
<label class="container-checkbox">
<input type="checkbox">
<span class="checkmark"></span>
</label>
</td>
<td>
<a href="#"><span class="person-circle-a person-circle">A</span></a>
<a href="show/{{$client['id']}}">{{ $client->client_name }} </a>
</td>
<td>{{ $client->website_url }}</td>
<td>{{ $client->created_at }} </td>
@if(auth()->user()->can('client-edit'))
<td>
<a href="/edited/{{$client['id']}}"><i class="fa fa-pencil" style="font-size:14px"></i></a>
|
<a href="clients/{{$client['id']}}"><i class="fa fa-trash-o" style="font-size:14px"></i></a></td>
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
   // Initialize DataTables only once
   if (!$.fn.DataTable.isDataTable('#myTable')) {
      $('#myTable').DataTable();
   }
});
</script>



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
