@extends('layouts.main')
@section('main-container')


<style>
    .chatbox-icons {
  padding: 0 10px 0 0;
  display: flex;
  position: relative;
}

.chatbox-icons .fa {
  background: rgb(138, 50, 219);
  padding: 3px 5px;
  margin: 0 0 0 3px;
  color: white;
  border-radius: 0 5px 0 5px;
  transition: 0.3s;
}

.chatbox-icons .fa:hover {
  border-radius: 5px 0 5px 0;
  background: rgb(138, 50, 219);
}

.chatbox-icons a, .chatbox-icons a:link, .chatbox-icons a:visited {
  color: white;
}
    .chatbox-holder {
      position: fixed;
      right: 0;
      bottom: 0;
      display: flex;
      align-items: flex-end;
      height: 0;
    }
    .chatbox {
      width: 400px;
      height: 400px;
      margin: 0 20px 0 0;
      position: relative;
      box-shadow: 0 0 5px 0 rgba(0, 0, 0, .2);
      display: flex;
      flex-flow: column;
      border-radius: 10px 10px 0 0;
      background: white;
      bottom: 0;
      transition: .1s ease-out;
    }
    .chatbox-top {
      position: relative;
      display: flex;
      padding: 10px 0;
      border-radius: 10px 10px 0 0;
      background: rgba(0, 0, 0, .05);
    }
    .chat-partner-name, .chat-group-name {
      flex: 1;
      padding: 0 0 0 95px;
      font-size: 15px;
      font-weight: bold;
      color: #30649c;
      text-shadow: 1px 1px 0 white;
      transition: .1s ease-out;
    }
    .chat-messages {
      border-top: 1px solid rgba(0, 0, 0, .05);
      padding: 10px;
      overflow: auto;
      display: flex;
      flex-flow: row wrap;
      align-content: flex-start;
      flex: 1;
    }
    .message-box-holder {
      width: 100%;
      margin: 0 0 15px;
      display: flex;
      flex-flow: column;
      align-items: flex-end;
    }
.message-reciever{
    font-size: 12px;
      margin: 0 0 15px;
      color: #30649c;
      align-self: flex-end;
}
.message-reciever a, .message-reciever a:link, .message-reciever a:visited, .chat-partner-name a, .chat-partner-name a:link, .chat-partner-name a:visited {
      color: #30649c;
      text-decoration: none;
    }
    .message-sender {
      font-size: 12px;
      margin: 0 0 15px;
      color: #30649c;
      align-self: flex-start;
    }
    .message-sender a, .message-sender a:link, .message-sender a:visited, .chat-partner-name a, .chat-partner-name a:link, .chat-partner-name a:visited {
      color: #30649c;
      text-decoration: none;
    }
    .message-box {
      padding: 6px 10px;
      border-radius: 6px 0 6px 0;
      position: relative;
      background: rgba(100, 170, 0, .1);
      border: 2px solid rgba(100, 170, 0, .1);
      color: #6c6c6c;
      font-size: 12px;
    }
    .message-box:after {
      content: "";
      position: absolute;
      border: 10px solid transparent;
      border-top: 10px solid rgba(100, 170, 0, .2);
      border-right: none;
      bottom: -22px;
      right: 10px;
    }
    .message-partner {
      background: rgba(0, 114, 135, .1);
      border: 2px solid rgba(0, 114, 135, .1);
      align-self: flex-start;
    }
    .message-partner:after {
      right: auto;
      bottom: auto;
      top: -22px;
      left: 9px;
      border: 10px solid transparent;
      border-bottom: 10px solid rgba(0, 114, 135, .2);
      border-left: none;
    }
    .chat-input-holder {
      display: flex;
      border-top: 1px solid rgba(0, 0, 0, .1);
    }
    .chat-input {
      resize: none;
      padding: 5px 10px;
      height: 40px;
      font-family: 'Lato', sans-serif;
      font-size: 14px;
      color: #999999;
      flex: 1;
      border: none;
      background: rgba(0, 0, 0, .05);
      border-bottom: 1px solid rgba(0, 0, 0, .05);
    }
    .chat-input:focus, .message-send:focus {
      outline: none;
    }
    .message-send::-moz-focus-inner {
        border:0;
        padding:0;
    }
    .message-send {
      background: -moz-linear-gradient(180deg, #00d8ff, #00b5d6);
      background: -webkit-linear-gradient(180deg, #00d8ff, #00b5d6);
      background: -o-linear-gradient(180deg, #00d8ff, #00b5d6);
      background: -ms-linear-gradient(180deg, #00d8ff, #00b5d6);
      background: linear-gradient(180deg, #00d8ff, #00b5d6);
      color: white;
      font-size: 12px;
      padding: 0 15px;
      border: none;
      text-shadow: 1px 1px 0 rgba(0, 0, 0, 0.3);
    }
    .custom-file-upload {

    display: inline-block;
    padding: 6px 10px;
    color: #000000;
    font-size: 20px;
    }
    .file-names-container {
    margin-top: 10px;
}

.file-name {
    display: inline-block;
    padding: 15px;
    margin-bottom: 5px;
    margin-left: 10px;
    background-color: #f0f0f0;
    border: 1px solid #ccc;
    border-radius: 5px;
    font-size: 14px;
}

        </style>


<div class="page-wrapper">
    <div class="content container-fluid">
    <div class="crms-title row bg-white mb-4">
    <div class="col  p-0">
    <h3 class="page-title">
    <span class="page-title-icon bg-gradient-primary text-white me-2">
    <i class="fa fa-object-group" aria-hidden="true"></i>
    </span>Orders</h3>
    </div>
    <div class="col p-0 text-end">
    <ul class="breadcrumb bg-white float-end m-0 ps-0 pe-0">
    <li class="breadcrumb-item"><a href="{{route('orders.index')}}">View Orders</a></li>
    <li class="breadcrumb-item active">Orders Detail</li>
    </ul>
    </div>
    </div>
    <div class="row">
    <div class="col-lg-12">
    <div class="card">
    <div class="card-header">
    <h4 class="card-title mb-0">Order</h4>
    </div>
    <div class="card-body">
    <div class="row w-100">
    <div class="col-md-7 account d-flex">
    <div class="company_img">
    <img src="{{ asset('image/' . Auth::user()->profile_picture) }}" alt="User" class="user-image" class="img-fluid" />
    </div>
    <div>
    <p class="mb-0">Order Detail</p>
    <span class="modal-title">{{$order->order_number}}</span>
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
    <td>Order Id</td>
    <td>{{$order->id}}</td>
    </tr>
    <tr>
    <td>Name</td>
    <td>{{$order->name}}</td>
    </tr>
    <tr>
    <td>Email</td>
    <td>{{$order->email}}</td>
    </tr>
    <tr>
    <td>Phone Number</td>
    <td>{{$order->phone_number}}</td>
    </tr>
    <tr>
    <td>Order Number</td>
    <td>{{$order->order_number}}</td>
    </tr>
    <tr>
    <td>Word Count</td>
    <td>{{$order->word_count}}</td>
    </tr>
    <tr>
    <td>Deadline</td>
    <td>{{$order->deadline}}</td>
    </tr>
    <tr>
    <td>Status</td>
    <td>{{$order->status}}</td>
    </tr>
    <tr>
    <td>Status Update</td>
    <td>
    <form method="post" action="{{ route('orders.updateStatus', $order->id) }}">
        @csrf
        @method('patch')
        <input type="hidden" name="status" id="statusInput" value="">
        <button type="button" class="btn btn-primary" onclick="updateStatus('In Progress')">In Progress</button>
        <button type="button" class="btn btn-danger" onclick="updateStatus('Revision')">Revision</button>
        <button type="button" class="btn btn-success" onclick="updateStatus('Completed')">Completed</button>
        <button type="button" class="btn btn-warning" onclick="updateStatus('Cancelled')">Cancelled</button>
        <button type="submit" style="display: none;" id="submitStatusButton"></button>
    </form>
    </td>
    </tr>
    <tr>
    <td>Lead Assign</td>
    <td>{{$order->user_responsible}}</a></td>
    </tr>
    <tr>
    <td>Order Assign</td>
    <td>{{$order->order_assign}}</a></td>
    </tr>
    <tr>
    <td>Description</td>
    <td>{{$order->description}}</a></td>
    </tr>
    <tr>
    <td>Total Amount</td>
    <td>{{$order->total_amount}}</a></td>
    </tr>
    <tr>
    <td>Amount Paid</td>
    <td>{{$order->amount_paid}}</a></td>
    </tr>
    <tr>
    <td>Remaining Amount</td>
    <td>{{$order->remaining_amount}}</a></td>
    </tr>
    <tr>
    <td>File</td>
    <td><a href="{{ route('download-files', ['projectId' => $order->id]) }}">Download Files</a>
    </tr>
    <tr>
    <td>Created at</td>
    <td>{{$order->created_at}}</td>
    </tr>
    <tr>
    <td>Updated at</td>
    <td>{{$order->updated_at}}</td>
    </tr>
    <tr>
    <td>Comments</td>
    <td><button id="show" class="btn btn-gradient-primary text-white">Comment</button></td>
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



    <div class="chatbox-holder">
        <div class="chatbox">
            <div class="chatbox-top">
                <div class="chat-group-name">
                    <span class="status away"></span>
                    {{ auth()->user()->name }}
                </div>
                <div class="chatbox-icons">
                    <button class="border border-0" id="toggle-minimize"><i class="fa fa-minus"></i></button>
                </div>
            </div>
            <div class="chat-messages">
                <div class="message-box-holder">
                    <div class="message-sender">
                        <a href="#">{{ auth()->user()->name }}</a>
                    </div>
                    <div class="message-box message-partner">
                        {{$order->comments}}
                    </div>
                </div>
                @foreach($comments as $comment)
                <div class="message-box-holder">
                    <div class="message-box">
                        <p>{{ $comment->content }}</p>
                    @if ($comment->attachment)

                    <a href="{{ route('download-attachments', ['attachmentId' => $comment->id]) }}">Download Files</a>
                    @endif

                    </div>
                    <div class="message-reciever mt-3">
                        <a href="#">{{ $comment->user->name }}</a>
                    </div>
                </div>
            @endforeach
            </div>
            <div id="file-names" class="file-names-container"></div>
            <form method="post"  action="{{ route('comments.store', ['order' => $order->id]) }}" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="user_id" value="{{ auth()->user()->id }}">
                <input type="hidden" name="order_id" value="{{ $order->id }}">
                <div class="chat-input-holder">
                    <div id="file-names"></div>
                    <label class="custom-file-upload">
                        <input type="file" name="attachment[]" id="attachment" accept=".jpeg, .jpg, .png, .docx, .pdf, .rar, .zip, .webp" multiple style="display:none;">
                        <i class="fa fa-paperclip"></i>
                    </label>
                    <textarea class="chat-input" name="content"></textarea>
                    <button type="submit" class="message-send"><i class="fa fa-paper-plane" style="font-size:20px"></i></button>
                </div>
            </form>

        </div>
    </div>

    <script>
        document.getElementById('attachment').addEventListener('change', function (e) {
            var fileInput = e.target;
            var fileNamesDisplay = document.getElementById('file-names');

            // Clear previous names
            fileNamesDisplay.innerHTML = '';

            // Display the names of selected files
            for (var i = 0; i < fileInput.files.length; i++) {
                fileNamesDisplay.innerHTML += '<span class="file-name">' + fileInput.files[i].name + '</span><br>';
            }
        });
        </script>


<script>
    $(document).ready(function(){
      $("#toggle-minimize").click(function(){
        $(".chatbox-holder").hide();
      });
      $("#show").click(function(){
        $(".chatbox-holder").toggle();
      });
    });
    </script>

<script>
    function updateStatus(status) {
        document.getElementById('statusInput').value = status;
        document.getElementById('submitStatusButton').click();
    }
</script>



    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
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
