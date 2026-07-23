<!-- resources/views/partials/orders.blade.php -->
<div class="row mt-3">
    <div class="col-md-12">
        <div class="card mb-0">
            <div class="card-body">
                <div class="table-responsive">
                    @if (auth()->user()->can('order-list'))
                        <table class="sortable table table-striped table-nowrap custom-table mb-0 datatable" id="myTable">
                            <thead>
                                <tr>
                                    <th class="checkBox">
                                        <label class="container-checkbox checkbox-label">
                                            <input type="checkbox" id="selectAll">
                                            <span class="checkmark"></span>
                                        </label>
                                    </th>
                                    <th>Order Number</th>
                                    <th>Order Status</th>
                                    <th>Lead Assign</th>
                                    <th>Order Assign</th>
                                    <th>Remaining Time</th>
                                    <th>Order Created</th>
                                    @if (auth()->user()->can('order-edit'))
                                        <th>Actions</th>
                                    @endif
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($orders as $order)
                                    <tr>
                                        <td class="checkBox">
                                            <label class="container-checkbox checkbox-label">
                                                <input type="checkbox" class="checkbox" value="{{ $order->id }}">
                                                <span class="checkmark"></span>
                                            </label>
                                        </td>
                                        <td>
                                            <a href="#"><span class="person-circle-a person-circle">A</span></a>
                                            <a href="detail/{{ $order->id }}">{{ $order->order_number }}</a>
                                        </td>
                                        <td>{{ $order->status }}</td>
                                        <td>{{ $order->user_responsible }}</td>
                                        <td>{{ $order->order_assign }}</td>
                                        <td id="remainingTime_{{ $order->id }}"></td>
                                        <td>{{ $order->created_at }}</td>
                                        @if (auth()->user()->can('order-edit'))
                                            <td>
                                                <a href="{{ route('orders.edit', $order) }}"><i class="fa fa-pencil"
                                                        style="font-size:14px"></i></a> |
                                                <a href="orders/{{ $order['id'] }}"><i class="fa fa-trash-o"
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

<script>
     $(document).ready(function () {
        var selectAllCheckbox = $('#selectAll');
        var checkboxes = $('.checkbox');
        selectAllCheckbox.click(function () {
            checkboxes.prop('checked', selectAllCheckbox.prop('checked'));
        });

        $('#myTable').DataTable();

        @foreach ($orders as $order)
        calculateRemainingTime('{{ $order->deadline }}', 'remainingTime_{{ $order->id }}');
        @endforeach
    });
     $(document).ready(function() {
    // Initialize DataTables only once
    if (!$.fn.DataTable.isDataTable('#myTable')) {
       $('#myTable').DataTable();
    }
});



    function calculateRemainingTime(deadline, elementId) {
        var now = new Date();
        var deadlineDate = new Date(deadline);
        var timeDifference = deadlineDate - now;

        var element = document.getElementById(elementId);

        if (element) {
            if (timeDifference <= 0) {
                element.innerText = 'Deadline passed';
                element.style.color = 'red';
                updateRemainingTimeInDatabase(elementId, 'Deadline passed', true);
            } else {
                var days = Math.floor(timeDifference / (1000 * 60 * 60 * 24));
                var hours = Math.floor((timeDifference % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                var minutes = Math.floor((timeDifference % (1000 * 60 * 60)) / (1000 * 60));
                var seconds = Math.floor((timeDifference % (1000 * 60)) / 1000);
                var remainingTime = days + ' days ' + hours + ' hours ' + minutes + ' minutes ';
                element.innerText = remainingTime;

                if (days <= 7) {
                    element.style.color = 'red';
                }

                updateRemainingTimeInDatabase(elementId, remainingTime, false);
            }
        } else {
            console.error('Element with ID ' + elementId + ' not found.');
        }
    }

    function updateRemainingTimeInDatabase(elementId, remainingTime, deadlinePassed) {
        var orderId = elementId.split('_')[1];
        fetch('/update-remaining-time/' + orderId, {
                method: 'PATCH',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({
                    remaining_time: remainingTime,
                    deadline_passed: deadlinePassed
                })
            })
            .then(response => response.json())
            .then(data => console.log(data))
            .catch(error => console.error('Error:', error));
    }

    @foreach ($orders as $order)
    calculateRemainingTime('{{ $order->deadline }}', 'remainingTime_{{ $order->id }}');
    @endforeach
</script>
