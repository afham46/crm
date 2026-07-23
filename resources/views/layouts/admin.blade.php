<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">
<meta name="description" content="CRMS - Bootstrap Admin Template">
<meta name="keywords" content="admin, estimates, bootstrap, business, corporate, creative, management, minimal, modern, accounts, invoice, html5, responsive, CRM, Projects">
<meta name="author" content="Dreamguys - Bootstrap Admin Template">
<meta name="robots" content="noindex, nofollow">
<title>{{ isset($pageTitle) ? $pageTitle : 'Index' }} - CRM</title>
<link rel="shortcut icon" type="image/x-icon" href="../../assets/img/favicon.png">
<link rel="stylesheet" href="../../assets/css/bootstrap.min.css">
<link rel="stylesheet" href="../../assets/css/font-awesome.min.css">
<link rel="stylesheet" href="../../assets/css/feather.css">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@200;300;400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="../../assets/css/line-awesome.min.css">
<link rel="stylesheet" href="../../assets/css/select2.min.css">
<link rel="stylesheet" href="../../assets/css/bootstrap-datetimepicker.min.css">
<link rel="stylesheet" href="../../assets/css/dataTables.bootstrap4.min.css">
<link rel="stylesheet" href="../../assets/css/theme-settings.css">
<link rel="stylesheet" href="../../assets/css/style.css" class="themecls">
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">
<script type="text/javascript" charset="utf8" src="https://code.jquery.com/jquery-3.7.0.js"></script>
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/list.js/2.3.1/list.min.js"></script>
<meta name="csrf-token" content="{{ csrf_token() }}">
<script src="https://cdn.jsdelivr.net/npm/countup.js@1.9.3"></script>






<script>
    document.addEventListener('DOMContentLoaded', function () {
        @if(session('error'))
            alert("{{ session('error') }}");
        @endif
    });
</script>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        @if(session('success'))
            alert("{{ session('success') }}");
        @endif
    });
</script>



</head>
<body id="skin-color" class="inter">
<div class="main-wrapper">
<div class="header" id="heading">
<div class="header-left">
<a href="" class="logo">
<img src="../../assets/img/logo.png" alt="Logo" class="sidebar-logo">
<img src="../../assets/img/s-logo.png" alt="Logo" class="mini-sidebar-logo">
</a>

</div>
<a id="toggle_btn" href="javascript:void(0);">
<span class="bar-icon">
<span></span>
<span></span>
<span></span>
</span>
</a>




<a id="mobile_btn" class="mobile_btn" href="#sidebar"><i class="fa fa-bars"></i></a>
<ul class="nav user-menu">
<li class="nav-item">
</li>




<li class="nav-item dropdown">
    <a href="#" class="dropdown-toggle nav-link" data-bs-toggle="dropdown">
        <i class="fa fa-bell-o"></i> <span class="badge rounded-pill" id="notification-count">0</span>
    </a>
    <div class="dropdown-menu notifications">
        <div class="topnav-dropdown-header">
            <span class="notification-title">Notifications</span>
            <a href="javascript:void(0)" class="clear-noti"> Mark as read </a>
        </div>
        <div class="noti-content mt-3" id="notificationFrame">
            <ul class="notification-list" id="notification-list">
                <iframe id="notificationFrame" src="{{ route('notification') }}" width="340" height="400" frameborder="0"></iframe>
            </ul>
        </div>
        <div class="topnav-dropdown-footer">
            <a href="#">View all Notifications</a>
        </div>
    </div>
</li>

<script>
    // Function to update the notification count
    function updateNotificationCount(count) {
        document.getElementById('notification-count').innerText = count;
    }

    // Function to fetch the notification count via AJAX
    async function fetchNotificationCount() {
        try {
            const response = await fetch('{{ route("notification.count") }}');
            const data = await response.json();
            updateNotificationCount(data.count);
        } catch (error) {
            console.error('Error fetching notification count:', error);
        }
    }

    // Function to mark notifications as read
    async function markNotificationsAsRead() {
        try {
            await fetch('{{ route("notification.mark-as-read") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.head.querySelector('meta[name="csrf-token"]').content,
                },
            });

            // Explicitly clear the session storage for notification count after marking notifications as read
            sessionStorage.removeItem('notification_count');
            updateNotificationCount(0);
        } catch (error) {
            console.error('Error marking notifications as read:', error);
        }
    }

    // Fetch the initial notification count when the page loads
    document.addEventListener('DOMContentLoaded', function () {
        // Check if the notification count is stored in session storage
        const storedCount = sessionStorage.getItem('notification_count');
        if (storedCount !== null) {
            updateNotificationCount(storedCount);
        } else {
            // Fetch the notification count if not stored
            fetchNotificationCount();
        }
    });

    // Auto-reload the iframe every 60 seconds (adjust the interval as needed)
    setInterval(function () {
        document.getElementById('notificationFrame').src = document.getElementById('notificationFrame').src;
        fetchNotificationCount(); // Update the notification count when reloading the iframe
    }, 60000);

    // Handle "Mark as read" button click
    document.querySelector('.clear-noti').addEventListener('click', function () {
        markNotificationsAsRead();
    });
</script>





<script>
    // Auto-reload the iframe every 60 seconds (adjust the interval as needed)
    setInterval(function () {
        document.getElementById('notificationFrame').src = document.getElementById('notificationFrame').src;
    }, 60000);
</script>









<li class="nav-item dropdown">
    <a href="#" class="dropdown-toggle nav-link" data-bs-toggle="dropdown">
    <i class="fa fa-plus"></i>
   </a>
    <div class="dropdown-menu notifications">
    <div class="noti-content">
        <table class="table table-nowrap custom-table mt-3 datatable">
            <tr>
            <td >
                @if(auth()->user()->can('lead-list'))
                <li class="nav-item ms-4">
                    <a href="{{ url('/leads') }}" >
                        <i class="feather-filter" style="font-size: 38px; color:rgb(59, 57, 57)" ></i>
                        <span style="font-size: 18px; color:rgb(59, 57, 57)">Leads</span>
                    </a>
                </li>
            @endif
        </td>

            <td>
                @if(auth()->user()->can('order-list'))
                <li class="nav-item">
                    <a href="{{ url('/orders') }}">
                        <i class="feather-grid" style="font-size: 38px; color:rgb(59, 57, 57)"></i>
                        <span style="font-size: 18px; color:rgb(59, 57, 57)">Orders</span>
                    </a>
                </li>
            @endif
            </td>
            </tr>
            <tr>
            <td>
                @if(auth()->user()->can('client-list'))
                    <li class="nav-item ms-4">
                    <a href="{{url('/clients')}}"><i class="feather-smartphone" style="font-size: 38px; color:rgb(59, 57, 57)"></i>
                        <span style="font-size: 18px; color:rgb(59, 57, 57)">Clients</span></a>
                    </li>
                    @endif
            </td>
            <td>
                @if(auth()->user()->can('user-list'))
                    <li class="nav-item">
                    <a href="{{url('/register')}}"><i class="feather-user" style="font-size: 38px; color:rgb(59, 57, 57)"></i>
                        <span style="font-size: 18px; color:rgb(59, 57, 57)">Users</span></a>
                    </li>
                    @endif
            </td>
            </tr>
            <tr>
            <td>
                @if(auth()->user()->can('role-list'))
                    <li class="nav-item ms-4">
                    <a href="{{url('/roles')}}"><i class="feather-check-square" style="font-size: 38px; color:rgb(59, 57, 57)"></i>
                        <span style="font-size: 18px; color:rgb(59, 57, 57)">Roles</span></a>
                    </li>
                    @endif
            </td>
            <td>
                <li class="nav-item">
                    <a href="#"><i class="feather-settings" style="font-size: 38px; color:rgb(59, 57, 57)"></i>
                        <span style="font-size: 18px; color:rgb(59, 57, 57)">Settings</span></a>
                    </li>
            </td>
            </tr>
            </table>
    </div>
    </div>
    </li>




<li class="nav-item dropdown has-arrow main-drop">
<a href="#" class="dropdown-toggle nav-link" data-bs-toggle="dropdown">
@if(Auth::user()->profile_picture)
<span class="user-img"><img src="{{ asset('image/' . Auth::user()->profile_picture) }}" alt="Profile Picture"></span>
@endif


<span>{{ Auth::user()->name }}</span>
</a>
<div class="dropdown-menu">
<a class="dropdown-item" href="{{ route('profile.edit') }}">My Profile</a>
<a href="#" class="dropdown-item" id="logout-link">Logout</a>
<form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
    @csrf
    @method('POST')
</form>
<script>
    document.getElementById('logout-link').addEventListener('click', function (e) {
        e.preventDefault();
        document.getElementById('logout-form').submit();
    });
</script>
</div>
</li>
</ul>
<div class="dropdown mobile-user-menu">
<a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false"><i class="fa fa-ellipsis-v"></i></a>
<div class="dropdown-menu dropdown-menu-right">
<a class="dropdown-item" href="{{ route('profile.edit') }}">My Profile</a>
<a href="#" class="dropdown-item" id="logout-link">Logout</a>
<form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
    @csrf
    @method('POST')
</form>
<script>
    document.getElementById('logout-link').addEventListener('click', function (e) {
        e.preventDefault();
        document.getElementById('logout-form').submit();
    });
</script>
</div>
</div>
</div>
<div class="sidebar" id="sidebar">
<div class="sidebar-inner slimscroll">
<form action="" class="mobile-view">
<input class="form-control" type="text" placeholder="Search here">
<button class="btn" type="button"><i class="fa fa-search"></i></button>
</form>
<div id="sidebar-menu" class="sidebar-menu">
<ul class="navbar-nav">
<li class="nav-item nav-profile">
<a href="{{ route('profile.edit') }}" class="nav-link">
<div class="nav-profile-image">
    @if(Auth::user()->profile_picture)
<img src="{{ asset('image/' . Auth::user()->profile_picture) }}" alt="profile">
@endif
</div>
<div class="nav-profile-text d-flex flex-column">
<span class="font-weight-bold mb-2">{{ Auth::user()->name }}</span>
@if (Auth::user()->role)
<span class="text-white text-small">{{ Auth::user()->role->name }}</span>
@else
<span class="text-white text-small">No Role</span>
@endif
</div>
<i class="mdi mdi-bookmark-check text-success nav-profile-badge"></i>
</a>
</li>
<li class="nav-item">
<a href="{{url('/index')}}"><i class="feather-home"></i> <span> Dashboard</span></a>
</li>
@if(auth()->user()->can('lead-list'))
    <li class="nav-item">
        <a href="{{ url('/leads') }}">
            <i class="feather-filter"></i> <span>Leads</span>
        </a>
    </li>
@endif
@can('lead-list')
    @unless(auth()->user()->hasRole('Admin'))
        <li class="nav-item">
            <a href="{{ url('/assign-leads') }}">
                <i class="feather-check"></i> <span>Assign Leads</span>
            </a>
        </li>
    @endunless
@endcan

@if(auth()->user()->can('order-list'))
    <li class="nav-item">
        <a href="{{ url('/orders') }}">
            <i class="feather-grid"></i> <span>Orders</span>
        </a>
    </li>
@endif
@if(auth()->user()->can('client-list'))
<li class="nav-item">
<a href="{{url('/clients')}}"><i class="feather-smartphone"></i> <span>Clients</span></a>
</li>
@endif
@if(auth()->user()->can('user-list'))
<li class="nav-item">
<a href="{{url('/register')}}"><i class="feather-user"></i> <span>Users</span></a>
</li>
@endif
@if(auth()->user()->can('role-list'))
<li class="nav-item">
<a href="{{url('/roles')}}"><i class="feather-check-square"></i> <span>Roles</span></a>
</li>
@endif
<li class="nav-item">
<a href="#"><i class="feather-settings"></i> <span>Settings</span></a>
</li>

</ul>


</div>
</div>
</div>


<script>
    $(document).ready(function() {
        var currentUrl = window.location.href;


        $('ul.navbar-nav li.nav-item a').each(function() {
            var linkUrl = $(this).attr('href');


            if (currentUrl.indexOf(linkUrl) !== -1) {
                $(this).closest('li').addClass('active');
            }
        });
    });
    </script>






