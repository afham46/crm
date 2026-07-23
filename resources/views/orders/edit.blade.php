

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
    <li class="breadcrumb-item"><a href="{{route('leads.index')}}">View Leads</a></li>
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
        <form  method="POST" {{ route('orders.update', ['id' => $order->id]) }} enctype="multipart/form-data">
            @csrf
            <h4>Order Details</h4>

            <div class="form-group row">
            <div class="col-md-6">
            <label class="col-form-label">Full Name <span class="text-danger">*</span></label>
            <input class="form-control" type="text" name="name" value="{{ $order->name }}" readonly>
            </div>
            <div class="col-md-6">
            <label class="col-form-label">Email <span class="text-danger">*</span></label>
            <input class="form-control" type="email" name="email" value="{{ $order->email }}" readonly>
            </div>
            <div class="col-md-6">
            <label class="col-form-label">Phone Number <span class="text-danger">*</span></label>
            <input class="form-control" type="number" name="phone_number" value="{{ $order->phone_number }}" readonly>
            </div>
            <div class="col-md-6">
            <label class="col-form-label">Order Number <span class="text-danger">*</span></label>
            <input class="form-control" type="text" name="or_num" value="{{ $order->order_number }}">
            </div>
            <div class="col-md-6">
            <label class="col-form-label">Word Count <span class="text-danger">*</span></label>
            <input class="form-control" type="text" name="word_count" value="{{ $order->word_count }}">
            </div>
            <div class="col-md-6">
            <label class="col-form-label">Deadline <span class="text-danger">*</span></label>
            <input class="form-control" type="date" name="deadline" value="{{ $order->deadline }}">
            </div>
            <div class="col-sm-12">
                <label class="col-form-label">Comment</label>
                <textarea class="form-control" name="comments" rows="3" id="description" placeholder="Comment">{{ $order->comments }}</textarea>
                </div>
            </div>
            <div class="form-group row">
            <div class="col-md-6">
            <label class="col-form-label">Status</label>
            <select class="form-control" name="status">
                <option value="In progress" {{ $order->status == 'In progress' ? 'selected' : '' }}>In progress</option>
                <option value="Revision" {{ $order->status == 'Revision' ? 'selected' : '' }}>Revision</option>
                <option value="Completed" {{ $order->status == 'Completed' ? 'selected' : '' }}>Completed</option>
                <option value="Cancelled" {{ $order->status == 'Cancelled' ? 'selected' : '' }}>Cancelled</option>
            </select>


            </div>
            <div class="col-md-6">
            <label class="col-form-label">Lead Assign</label>
            <input class="form-control" type="text" name="user" value="{{ $order->user_responsible }}" readonly>
            </div>

            <div class="col-md-6 mt-3">
                <label class="col-form-label">Order Assign</label>
                <select class="form-control" name="order_assign">
                    <option selected disabled>Select User</option>
                    @isset($users)
                    @foreach ($users as $user)
                    <option value="{{ $user->name }}">{{ $user->name }}</option>
                @endforeach
                @endisset
                    </select>
                </div>


            </div>
            <div class="form-group row">
            <div class="col-sm-12">
            <label class="col-form-label">Description </label>
            <textarea class="form-control" name="description" rows="3" id="description" placeholder="Description">{{ $order->description }}</textarea>
            </div>
            </div>
            <div class="form-group row">
            <div class="col-sm-6">
            <label class="col-form-label">File Upload </label>
            <input type="file" class="form-control" name="files[]" accept=".jpeg, .jpg, .png, .docx, .pdf, .rar, .zip" multiple>
            </div>
            <div class="col-sm-6">
            <label class="col-form-label">Total Amount </label>
            <input type="text" class="form-control" name="amount" value="{{ $order->total_amount }}" id="totalAmount" oninput="calculateRemainingAmount()">
            </div>
            <div class="col-sm-6">
            <label class="col-form-label">Amount Paid </label>
            <input type="text" class="form-control" name="paid" value="{{ $order->amount_paid }}" id="amountPaid" oninput="calculateRemainingAmount()">
            </div>
            <div class="col-sm-6">
            <label class="col-form-label">Remaining Amount </label>
            <input type="text" class="form-control" name="remaining" value="{{ $order->remaining_amount }}" id="remainingAmount" readonly>
            </div>
            </div>
            <div class="text-center py-3">
            <button type="submit" class="border-0 btn btn-primary btn-gradient-primary btn-rounded">Save</button>&nbsp;&nbsp;
            <button type="cancel" class="btn btn-secondary btn-rounded">Cancel</button>
            </div>
            </form>

    </div>
    </div>

    </div>
    </div>
    </div>
    </div>
    <script>
        function calculateRemainingAmount() {
            // Get total amount and amount paid from input fields
            var totalAmount = parseFloat(document.getElementById('totalAmount').value) || 0;
            var amountPaid = parseFloat(document.getElementById('amountPaid').value) || 0;

            // Calculate remaining amount
            var remainingAmount = totalAmount - amountPaid;

            // Update the remaining amount field
            document.getElementById('remainingAmount').value = remainingAmount.toFixed(2);
        }
    </script>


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
