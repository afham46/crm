@extends('layouts.main')
@section('main-container')
<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
<style>
    .pagination {
  text-align: center;
  margin-top: -50px;
  justify-content: flex-end;
}

.pagination button {
  padding: 12px 17px;
  margin: 0;
  cursor: pointer;
  outline: 1px solid #494a4f;
  border-radius: 1px;
  border: none;
}

.hidden {
  clip: rect(0 0 0 0);
  clip-path: inset(50%);
  height: 1px;
  overflow: hidden;
  position: absolute;
  white-space: nowrap;
  width: 1px;
}

.pagination button.active {
  background-color: #fe9e00;
  color: black;
}
.page-title-box{
    display: flex !important;
    justify-content: flex-end !important;
}
</style>


<div class="page-wrapper">
<div class="content container-fluid">
<div class="crms-title row bg-white">
    <div class="col">
        <h3 class="page-title m-0">
            <span class="page-title-icon bg-gradient-primary text-white me-2">
                <i class="feather-user"></i>
            </span> {{ isset($pageTitle) ? $pageTitle : 'Dashboard' }}
        </h3>
    </div>
    <div class="col text-end">
        <ul class="breadcrumb bg-white float-end m-0 ps-0 pe-0">
            <li class="breadcrumb-item"><a href="{{url('/index')}}">Dashboard</a></li>
            <li class="breadcrumb-item active">{{ isset($pageTitle) ? $pageTitle : 'Dashboard' }}</li>
        </ul>
    </div>
</div>



<div class="page-header pt-3 mb-0">
    <div class="row">
        <div class="col">
        </div>
        <div class="col text-end">
            <ul class="list-inline-item ps-0">
                <li class="dropdown list-inline-item add-lists">
                    <a class="dropdown-toggle recently-viewed pe-2" href="#" role="button"
                        data-bs-toggle="dropdown" aria-expanded="false">
                    </a>
                </li>
                @if(auth()->user()->can('lead-create'))
                <li class="list-inline-item">
                    <a href="{{url('file-import-export')}}" class="add btn btn-gradient-primary font-weight-bold text-white todo-list-add-btn btn-rounded">Import Lead</a>
                </li>
                @endif
                <li class="dropdown list-inline-item add-lists">
                    <a class="dropdown-toggle recently-viewed pe-2" href="#" role="button"
                        data-bs-toggle="dropdown" aria-expanded="false">
                    </a>
                    @if(auth()->user()->can('lead-create'))
                <li class="list-inline-item">
                    <a href="{{route('leads.create')}}" class="add btn btn-gradient-primary font-weight-bold text-white todo-list-add-btn btn-rounded">New Lead</a>
                </li>
                @endif
                </li>

            </ul>
        </div>
    </div>
</div>
<div class="container d-flex justify-content-between">
    <div class="page-title-box">
        <div class="top-nav-search">
            <a href="javascript:void(0);" class="responsive-search">
            <i class="fa fa-search"></i>
            </a>
        <form id="searchForm" method="GET">
        <input class="form-control" type="text" id="searchInput" placeholder="Search here">
        <button class="btn" type="submit"><i class="fa fa-search"></i></button>
        </form>
        </div>
        </div>
    @if(auth()->user()->can('lead-create'))
<div class="col-sm-3 mb-5">
    <form action="{{ route('leads.assign') }}" method="post" onsubmit="prepareLeadIds()">
        @csrf
        <select class="form-control" name="user_id">
            <option value="" selected disabled>Select User</option>
            @foreach ($users as $user)
                <option value="{{ $user->id }}">{{ $user->name }}</option>
            @endforeach
        </select>
</div>
@endif
</div>

<div class="row">
    <div class="col-md-12">
        <div class="card mb-0">
            <div class="card-body">
                <div class="table-responsive">

                    @if(auth()->user()->can('lead-list'))
                    <article class="content">
                    <table class="table table-striped table-nowrap custom-table mb-0" id="myTable">
                        <thead>
                            <tr>
                                <th class="checkBox">
                                    <label class="container-checkbox checkbox-label">
                                        <input type="checkbox" id="selectAll">
                                        <span class="checkmark"></span>
                                    </label>
                               </th>
                               <th onclick="sortTable(1)">Full Name <i class="fa fa-sort"></i></th>

            <th onclick="sortTable(4)">Message <i class="fa fa-sort"></i></th>
            <th onclick="sortTable(5)">Lead Assign <i class="fa fa-sort"></i></th>
            <th onclick="sortTable(6)">Lead Created <i class="fa fa-sort"></i></th>
                                @if(auth()->user()->can('lead-edit'))
                                    <th>Actions</th>
                                @endif
                                @if(auth()->user()->can('lead-edit'))
                                    <th>Make Order</th>
                                @endif
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($leads as $lead)

                                    <tr>
                                        <td>
                                            <label class="container-checkbox checkbox-label">
                                                <input type="checkbox" class="checkbox" name="lead_ids[]" value="{{ $lead->id }}">
                                                <span class="checkmark"></span>
                                            </label>
                                        </td>

                                        <td><a href="" data-bs-toggle="offcanvas" data-bs-target="#offcanvasRight" aria-controls="offcanvasRight" class="text-dark">{{ $lead->name }}</a></td>

                                         <td><form action="{{ route('store.status') }}" method="POST">
                                            @csrf
                                            <select name="description" id="description" class="form-control">
                                            <option value="" disabled selected>Select Option</option>
                                            <option value="">Call Back</option>
                                            <option value="">Associate</option>
                                            <option value="">Successful Sale</option>
                                            <option value="">Follow up</option>
                                            <option value="">Satisfied</option>
                                            <option value="">Dissatisfied</option>
                                            <option value="">Refunded</option>
                                            <option value="">Referral</option>
                                            <option value="">Finished with studies</option>
                                            <option value="">Not Interested</option>
                                            <option value="">Invalid Number</option>
                                        </select>
                                        </form></td>
                                        <td>{{ $lead->users ? $lead->users->name : 'No User' }}</td>
                                        <td>{{ $lead->created_at }}</td>
                                        @if(auth()->user()->can('lead-edit'))
                                            <td>
                                                <a href="update/{{ $lead->id }}"><i class="fa fa-pencil" style="font-size:14px"></i></a> |
                                                <a href="delete/{{ $lead->id }}"><i class="fa fa-trash-o" style="font-size:14px"></i></a>
                                            </td>
                                        @endif
                                        @if(auth()->user()->can('lead-edit'))
                                            <td>
                                                <a href="{{ route('orders.create', ['lead_id' => $lead->id]) }}" style="color:white" class="btn-gradient-primary btn-rounded">Order</a>
                                            </td>
                                        @endif
                                    </tr>

                            @endforeach
                        </tbody>
                    </table>  </article>
                    @endif

                </div>
            </div>
        </div>
    </div>
</div>


@if(auth()->user()->can('lead-create'))
<button  type="submit" name="submit_button" class="mt-5 add btn btn-gradient-primary font-weight-bold text-white todo-list-add-btn btn-rounded">Assign Leads</button>
</form>
@endif



<div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasRight" aria-labelledby="offcanvasRightLabel">
    <div class="offcanvas-header">
      <h5 id="offcanvasRightLabel">{{ $lead->name }}</h5>
      <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body">
        <iframe id="notificationFrame" src="showed/{{ $lead->id }}" width="360" height="900" frameborder="0"></iframe>

    </div>
  </div>
  <script>
    // Auto-reload the iframe every 60 seconds (adjust the interval as needed)
    setInterval(function () {
        document.getElementById('notificationFrame').src = document.getElementById('notificationFrame').src;
    }, 60000);
</script>



<script>
    document.getElementById('description').addEventListener('change', function() {
        var selectedOption = this.value;
        axios.post('/store/status', {
            status: selectedOption
        })
        .then(function (response) {
            console.log(response);
        })
        .catch(function (error) {
            console.log(error);
        });
    });
</script>





<script>
    function sortTable(columnIndex) {
        var table, rows, switching, i, x, y, shouldSwitch;
        table = document.getElementById("myTable");
        switching = true;

        while (switching) {
            switching = false;
            rows = table.rows;

            for (i = 1; i < rows.length - 1; i++) {
                shouldSwitch = false;
                x = rows[i].getElementsByTagName("td")[columnIndex];
                y = rows[i + 1].getElementsByTagName("td")[columnIndex];

                if (x.innerHTML.toLowerCase() > y.innerHTML.toLowerCase()) {
                    shouldSwitch = true;
                    break;
                }
            }

            if (shouldSwitch) {
                rows[i].parentNode.insertBefore(rows[i + 1], rows[i]);
                switching = true;
            }
        }
    }
</script>



<script>
    function prepareLeadIds() {
        const checkboxes = document.querySelectorAll('.checkbox');
        const selectedLeadIds = [];

        checkboxes.forEach(checkbox => {
            if (checkbox.checked) {
                selectedLeadIds.push(checkbox.value);
            }
        });

        document.getElementById('selected-lead-ids').value = selectedLeadIds.join(',');
    }

    $(document).ready(function() {
        var selectAllCheckbox = $('#selectAll');
        var checkboxes = $('.checkbox');
        selectAllCheckbox.click(function() {
            checkboxes.prop('checked', selectAllCheckbox.prop('checked'));
        });
    });



</script>



<script>
    $(document).ready(function () {
        $('#searchForm').on('submit', function (e) {
            e.preventDefault();
            searchLeads($('#searchInput').val());
        });

        $('#searchInput').on('input', function () {
            searchLeads($(this).val());
        });

        function searchLeads(query) {
            $.ajax({
                url: "{{ route('search') }}",
                method: "GET",
                data: { query: query },
                dataType: "json",
                success: function (data) {
                    displaySearchResults(data);
                }
            });
        }

        function displaySearchResults(leads) {
            var resultsContainer = $('#myTable');
            resultsContainer.empty();
            var tableHead =
            '<table class="table table-striped table-nowrap custom-table mb-0 datatable">'+
                '<thead>' +
                    '<tr>' +
                        '<th class="checkBox">' +
                            '<label class="container-checkbox checkbox-label">' +
                                '<input type="checkbox" id="selectAll">' +
                                '<span class="checkmark"></span>' +
                            '</label>' +
                        '</th>' +
                        '<th>Full Name</th>' +
                        '<th>Email Address</th>' +
                        '<th>Phone</th>' +
                        '<th>Website Url</th>' +
                        '<th>Lead Assign</th>' +
                        '<th>Lead Created</th>' +
                        '<th>Actions</th>' +
                        '<th>Make Order</th>' +
                    '</tr>' +
                '</thead>';

            resultsContainer.html(tableHead);
            if (leads.length > 0) {
                $.each(leads, function (index, lead) {
                    resultsContainer.append(
                        '<tbody>'+
                        '<tr class="custom-list-item" >' +
                        '<td class="checkBox">' +
                        '<label class="container-checkbox checkbox-label">' +
                        '<input type="checkbox" class="checkbox" name="lead_ids[]" value="' + lead.id + '">' +
                        '<span class="checkmark"></span>' +
                        '</label>' +
                        '</td>' +
                        '<td class="custom-edit"><a href="showed/' + lead.id + '" class="text-dark">' + lead.name + '</a></td>' +
                        '<td class="custom-edit-email"><a href="/cdn-cgi/l/email-protection" class="__cf_email__" data-cfemail="48292a2b082f25292124662b2725">' + lead.email + '</a></td>' +
                        '<td class="custom-edit-phone">' + lead.phone_number + '</span>' +
                        '<td class="custom-edit-website">' + (lead.clients ? lead.clients.website_url : 'No Website') + '</td>' +
                        '<td class="custom-edit-asign">' + (lead.users ? lead.users.name : 'No User') + '</td>' +
                        '<td class="custom-edit-created">' + lead.created_at + '</td>' +
                        '<td class="custom-edit-action">' +
                        '<a href="update/' + lead.id + '"><i class="fa fa-pencil" style="font-size:14px"></i></a>' +
                        '|' +
                        '<a href="delete/' + lead.id + '"><i class="fa fa-trash-o" style="font-size:14px"></i></a>' +
                        '</td>' +
                        '<td>'+
                            '<a href="{{ route('orders.create', ['lead_id' => ' + lead.id + ']) }}" style="color:white" class="btn-gradient-primary btn-rounded">Order</a>' +

                                            '</td>'+'</tbody>'+
                        '</tr>'
                    );
                });
            } else {
                resultsContainer.append('<tr><td colspan="8">No results found.</td></tr>');
            }
        }
    });




</script>



<script>
    document.addEventListener('DOMContentLoaded', function () {
      const content = document.querySelector('.content');
      const itemsPerPage = 100; // Adjust the number of items per page as needed
      let currentPage = 0;
      const items = Array.from(content.getElementsByTagName('tr')).slice(1);

      function showPage(page) {
        const startIndex = page * itemsPerPage;
        const endIndex = startIndex + itemsPerPage;
        items.forEach((item, index) => {
          item.classList.toggle('hidden', index < startIndex || index >= endIndex);
        });
        updateActiveButtonStates();
      }

      function createPageButtons() {
        const totalPages = Math.ceil(items.length / itemsPerPage);
        const paginationContainer = document.createElement('div');
        paginationContainer.classList.add('pagination');

        // Add previous button
        const prevButton = document.createElement('button');
        prevButton.textContent = 'Previous';
        prevButton.addEventListener('click', () => {
          if (currentPage > 0) {
            currentPage--;
            showPage(currentPage);
          }
        });
        paginationContainer.appendChild(prevButton);

        // Add page buttons
        for (let i = 0; i < totalPages; i++) {
          const pageButton = document.createElement('button');
          pageButton.textContent = i + 1;
          pageButton.addEventListener('click', () => {
            currentPage = i;
            showPage(currentPage);
          });

          paginationContainer.appendChild(pageButton);
        }

        // Add next button
        const nextButton = document.createElement('button');
        nextButton.textContent = 'Next';
        nextButton.addEventListener('click', () => {
          if (currentPage < totalPages - 1) {
            currentPage++;
            showPage(currentPage);
          }
        });
        paginationContainer.appendChild(nextButton);

        content.appendChild(paginationContainer);
        showPage(currentPage);
        updateActiveButtonStates();
      }

      function updateActiveButtonStates() {
        const pageButtons = document.querySelectorAll('.pagination button');
        pageButtons.forEach((button, index) => {
          if (index === currentPage + 1) {
            button.classList.add('active');
          } else {
            button.classList.remove('active');
          }
        });
      }

      createPageButtons(); // Call this function to create the page buttons initially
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
