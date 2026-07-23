
@extends('layouts.main')
@section('main-container')

    <div class="page-wrapper">
    <div class="content container-fluid">
    <div class="crms-title row bg-white mb-4">
    <div class="col">
    <h3 class="page-title">
    <span class="page-title-icon bg-gradient-primary text-white me-2">
    <i class="la la-table"></i>
    </span> <span>Dashboard</span></h3>
    </div>
    <div class="col text-end">
    <ul class="breadcrumb bg-white float-end m-0 ps-0 pe-0">
    <li class="breadcrumb-item"><a href="{{url('/index')}}">Dashboard</a></li>
    <li class="breadcrumb-item active">Dashboard</li>
    </ul>
    </div>
    </div>



    <div class="row graphs mb-4">
        <div class="col-md-12">
        <div class="card h-100">
        <div class="card-body">
        <h3 class="card-title">Order Reminder</h3>
    <table class="table table-striped table-nowrap custom-table mb-0 datatable">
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
                <th>Order Assign</th>
                <th>Remaining Time</th>
                <th>Order Deadline</th>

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
                    <a href="detail/{{ $order->id }}">{{ $order->order_number }}</a>
                </td>
                <td>{{ $order->status }}</td>
                <td>{{ $order->order_assign }}</td>
                <td id="remainingTime_{{ $order->id }}"></td>
                <td>{{ $order->deadline}}</td>
            </tr>
        @endforeach
        </tbody>
        </table>

        </div>
        </div>
        </div>
    </div>


<script>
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






    <div class="row graphs">
    <div class="col-md-6">
    <div class="card h-100">
    <div class="card-body">
    <h3 class="card-title">Leads by Country</h3>
    <canvas id="pie-chart" width="800" height="450"></canvas>
    <script>
        fetch('/leads-by-country')
            .then(response => response.json())
            .then(data => {
                var ctx = document.getElementById('pie-chart').getContext('2d');
                var myPieChart = new Chart(ctx, {
                    type: 'pie',
                    data: {
                        labels: data.labels,
                        datasets: [{
                            data: data.values,
                            backgroundColor: [
                                'rgba(255, 99, 132, 0.7)',
                                'rgba(54, 162, 235, 0.7)',
                                'rgba(255, 206, 86, 0.7)',
                            ],
                            borderWidth: 1
                        }]
                    }
                });
            })
            .catch(error => console.error('Error fetching lead data:', error));
    </script>
    </div>
    </div>
    </div>
    <div class="col-md-6">
    <div class="card h-100">
    <div class="card-body">
    <h3 class="card-title">Order Status Count</h3>
    <canvas id="bar-chart-status" width="800" height="450"></canvas>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            fetch('/order-status-count-data')
                .then(response => response.json())
                .then(data => {
                    var ctx = document.getElementById('bar-chart-status').getContext('2d');
                    var myBarChartStatus = new Chart(ctx, {
                        type: 'bar',
                        data: {
                            labels: data.labels,
                            datasets: [{
                                label: 'In Progress',
                                data: data.inProgress,
                                backgroundColor: 'rgba(54, 162, 235, 0.7)',
                                borderWidth: 1
                            }, {
                                label: 'Revision',
                                data: data.revision,
                                backgroundColor: 'rgba(255, 99, 132, 0.7)',
                                borderWidth: 1
                            }, {
                                label: 'Cancelled',
                                data: data.cancelled,
                                backgroundColor: 'rgba(255, 206, 86, 0.7)',
                                borderWidth: 1
                            }, {
                                label: 'Completed',
                                data: data.completed,
                                backgroundColor: 'rgba(153, 102, 255, 0.7)',
                                borderWidth: 1
                            }]
                        },
                        options: {
                            scales: {
                                y: {
                                    beginAtZero: true
                                }
                            }
                        }
                    });
                })
                .catch(error => console.error('Error fetching order status count data:', error));
        });
    </script>

    </div>
    </div>
    </div>
    </div>
    <div class="row graphs">
    <div class="col-md-6">
    <div class="card h-100">
    <div class="card-body">
    <h3 class="card-title">Yearly Projects</h3>
    <canvas id="bar-chart" width="800" height="550"></canvas>
    <script>
        fetch('/orders-by-year')
            .then(response => response.json())
            .then(data => {
                var ctx = document.getElementById('bar-chart').getContext('2d');
                var myBarChart = new Chart(ctx, {
                    type: 'bar',
                    data: {
                        labels: data.labels,
                        datasets: [{
                            label: 'Number of Projects',
                            data: data.values,
                            backgroundColor: 'rgba(54, 162, 235, 0.7)',
                            borderWidth: 1
                        }]
                    },
                    options: {
                        scales: {
                            y: {
                                beginAtZero: true
                            }
                        }
                    }
                });
            })
            .catch(error => console.error('Error fetching order data:', error));
    </script>
</div>

    </div>
    </div>
    <div class="col-md-6 mb-0">
    <div class="card h-100">
    <div class="card-body">
    <h3 class="card-title">Leads Assigned to Users</h3>
    <canvas id="bar-chart-leads" width="800" height="450"></canvas>
    <script>
        fetch('/leads-assigned-data')
            .then(response => response.json())
            .then(data => {
                var ctx = document.getElementById('bar-chart-leads').getContext('2d');
                var myBarChartLeads = new Chart(ctx, {
                    type: 'bar',
                    data: {
                        labels: data.userNames,
                        datasets: [{
                            label: 'Number of Leads Assigned',
                            data: data.leadsAssigned,
                            backgroundColor: [
                                'rgba(255, 99, 132, 0.7)',
                                'rgba(54, 162, 235, 0.7)',
                                'rgba(255, 206, 86, 0.7)',
                                'rgba(75, 192, 192, 0.7)',
                                'rgba(153, 102, 255, 0.7)',
                            ],
                            borderWidth: 1
                        }]
                    },
                    options: {
                        scales: {
                            y: {
                                beginAtZero: true
                            }
                        }
                    }
                });
            })
            .catch(error => console.error('Error fetching lead assignment data:', error));
    </script>
</div>
        </div>
        </div>
    </div>
    </div>
    </div>





    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="../assets/js/jquery-3.6.0.min.js"></script>
    <script src="../assets/js/bootstrap.bundle.min.js"></script>
    <script src="../assets/js/jquery.slimscroll.min.js"></script>
    <script src="../assets/js/morris.js"></script>
    <script src="../assets/plugins/raphael/raphael.min.js"></script>
    <script src="../assets/js/chart.js"></script>
    <script src="../assets/js/linebar.min.js"></script>
    <script src="../assets/js/apex.min.js"></script>
    <script src="../assets/js/theme-settings.js"></script>
    <script src="../assets/js/app.js"></script>
    </body>
    </html>
    @endsection
