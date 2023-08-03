<!DOCTYPE html>
<html lang="en">

<head>
    <title>EVENT</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
    <script src="https://kit.fontawesome.com/6acfe58f19.js" crossorigin="anonymous"></script>
</head>
<style>
    .save {
        padding: 6px 40px;
        font-size: 25px;
        color: #fff;
        background: #000;
    }

    .price {
        padding: 6px 20px;
        font-size: 25px;
        color: #000;
        background: #fff;
        width: 50%;
        border: 1px white solid;

    }

    select {
        background-color: #bbbaba !important;
    }

    .notifyTo {
        font-size: 25px;
        font-weight: 800;
        padding-right: 15px;
    }

    .user_detail {
        font-size: 20px;
        font-weight: 700;
    }

    .uer_title_btn {
        background-color: #fff;
        padding: 10px 50px;
        border-radius: 30px;
        border: none;
    }

    .checks {
        font-size: 45px;
        padding-left: 25px;
        display: flex;
        padding-right: 25px;
    }

    .nav-pills>li {
        float: none;
        display: inline-block !important;
    }

    .nav-pills>li.active>a,
    .nav-pills>li.active>a:focus,
    .nav-pills>li.active>a:hover {
        color: #fff;
        background-color: #DAA521 !important;
    }

    a {
        color: #000 !important;
        text-decoration: none;
        font-size: 18px;
        font-weight: 600;
    }

    .nav>li>a {
        position: relative;
        display: block;
        padding: 12px 50px !important;
    }

    .card {
        border: 1px solid #bbbaba;
        background-color: #bbbaba;
        border-radius: 20px;

    }

    .mt-30 {
        margin-top: 30px;
    }

    .card-body {
        padding: 0px;
    }

    .light_background {
        background-color: #bbbaba;
        border-radius: 12px;
        margin-right: 5px;
    }

    .nav-pills>li.active>a,
    .nav-pills>li.active>a:focus,
    .nav-pills>li.active>a:hover {
        color: #fff !important;
        background-color: #000 !important;
        border-radius: 12px;
    }

    .btn {
        color: #fff !important;
        font-size: 18px;
        font-weight: 600;
    }

    .cirlce {
        width: 100px;
        height: 100px;
        border: 3px #e8e8e8 solid;
        border-radius: 50%;
        overflow: hidden;
        margin-left: 15px;
        margin-right: 15px;
    }

    .loader {
        border: 16px solid #f3f3f3;
        border-radius: 50%;
        border-top: 16px solid #000;
        width: 120px;
        height: 120px;
        left: 45%;
        top: 40%;
        z-index: 1;
        position: fixed;
        -webkit-animation: spin 2s linear infinite;
        /* Safari */
        animation: spin 2s linear infinite;

    }

    /* Safari */
    @-webkit-keyframes spin {
        0% {
            -webkit-transform: rotate(0deg);
        }

        100% {
            -webkit-transform: rotate(360deg);
        }
    }

    @keyframes spin {
        0% {
            transform: rotate(0deg);
        }

        100% {
            transform: rotate(360deg);
        }
    }

    /* Position text in the middle of the page/image */
    .bg-text {
        background-color: rgb(0, 0, 0);
        /* Fallback color */
        background-color: rgba(0, 0, 0, 0.4);
        /* Black w/opacity/see-through */
        color: white;
        font-weight: bold;
        position: absolute;
        top: 50%;
        left: 50%;
        height: 100%;
        transform: translate(-50%, -50%);
        z-index: 2;
        width: 100%;
        padding: 20px;
        text-align: center;
        display: none;
    }

    /* webkit solution */
    ::-webkit-input-placeholder {
        text-align: right;
        color: #000 !important;
    }

    /* mozilla solution */
    input:-moz-placeholder {
        text-align: right;
        color: #000 !important;
    }

    .btns ::-webkit-input-placeholder {
        text-align: center !important;
        color: #000 !important;
    }

    input[type='text'] {
        text-align: right;
    }

    input[type='text']:focus {
        text-align: right;
    }

    .input {
        background-color: #bbbaba;
    }

    input::-webkit-outer-spin-button,
    input::-webkit-inner-spin-button {
        -webkit-appearance: none;
        margin: 0;
    }

    /* Firefox */
    input[type=number] {
        -moz-appearance: textfield;
    }

    @media screen and (max-width: 500px) {
        .nav>li>a {
            position: relative;
            display: block;
            padding: 12px 32px !important;
        }

        .nav>li {
            margin-bottom: 10px
        }

        .mobileUserView {
            text-align: end;
            margin-bottom: 20px;
        }

        .cirlce {
            display: inline-block;
        }

        .mobileUserDetail {
            padding-right: 30px;
        }

        .btns ::-webkit-input-placeholder {
            text-align: right !important;
            color: #000 !important;
        }

        select {
            text-align: right !important;
        }

        .mobileUserBtn {
            text-align: center !important;
        }
    }

    .fade:not(.show) {
        opacity: 1;
    }

    .modal {
        top: 40% !important;
    }

    .modal-header {
        padding: 2rem 1rem 1rem 1rem !important;

    }

    .modal-footer>btn {
        color: #000 !important;
    }

    .onLine {
        display: inline-flex;
    }

    .cursor-pointer {
        cursor: pointer;
    }

    .d-block {
        display: block;
    }

    .d-none {
        display: none;
    }
</style>

<body style="background-color: #e8e8e8;">

    <div class="bg-text">
        <div class="loader"></div>
    </div>
    <div>
        <div class="container" style="padding-top:40px ;">
            <div class="tab-content">
                <div id="menu3" class="tab-pane in active">
                    <div class="row mt-30">

                        <div class="col-lg-9 mx-auto">
                            <div class="row">
                                <div class="col-lg-2">
                                    <a href="{{ route('casting', ['type' => 'event']) }}"> <i
                                            style="font-size: 25px;font-weight: 800;" class="fa fa-arrow-left"
                                            aria-hidden="true"></i></a>
                                </div>
                                <div style="font-size: 30px;font-weight: 800;" class="col-lg-8 text-center">
                                    {{ $event->data()['name'] }}</div>
                            </div>
                        </div>
                        <div class="col-lg-9 mx-auto">
                            <div class="row mb-3">
                                <div class="col-lg-12 text-center">

                                    <span
                                        style="color: #da6363;font-size: 25px;">{{ date('d.m.Y', strtotime('+1 hours', $event->data()['date'])) }}</span>
                                </div>
                                <div class="col-lg-12 text-center">

                                    <span style="color: #da6363;font-size: 25px;"><a
                                            href="/public/user_event_requests_pdf?event={{ $event->data()['event_id'] }}">
                                            <i class="fa fa-file-pdf-o"></i></a></span>
                                    @if ($approved > 0)
                                        <span style="color: #da6363;font-size: 25px; margin-left:25px;"><a
                                                href="/public/user_event_requests_images?event={{ $event->data()['event_id'] }}">
                                                <i class="fa fa-file-image-o"></i></a></span>
                                    @else
                                        <span style="color: #da6363;font-size: 16px; margin-left:25px;">No Approved
                                            User</span>
                                    @endif
                                    <span
                                        style="color: #da6363;font-size: 25px; margin-left:25px;">
                                        <button style="background: transparent;border: none;" onclick="sendNotify('{{ $event->data()['event_id'] }}')"><i
                                                class="fa fa-bell"></i></button>
                                    </span>
                                </div>
                            </div>
                        </div>
                        @foreach ($users as $user)
                            <div class="col-lg-7 col-10  mx-auto mb-3" id="user-">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="row mb-2 justify-content-end pt-2"
                                            style="width: 100%;margin: 0px;padding-bottom: 10px;">
                                            <div class="col-lg-4 mobileUserView">
                                                <div class="cirlce">
                                                    <img width="100%" src="{{ $user['imageUrl'] }}" />
                                                </div>
                                                <div class="checks" id="checkid-{{ $user['id'] }}">
                                                    @if ($user['event_status'] == 'approved' || empty($user['event_status']))
                                                        <button style="cursor: pointer; background: none; border: none;"
                                                            onclick="rejectUserForEvent('{{ $user['id'] }}','{{ $event->data()['event_id'] }}')"
                                                            type="button" style="all: unset">
                                                            <i class="fa fa-times" style="color: #da6363;"
                                                                aria-hidden="true"></i>
                                                        </button>
                                                        <div style="    align-self: center;
                                                        font-size: 25px;
                                                        margin-left: 20px;"
                                                            class="{{ $user['event_status'] == 'approved' ? 'd-block' : 'd-none' }}">
                                                            אושר</div>
                                                    @endif
                                                    @if ($user['event_status'] == 'rejected' || empty($user['event_status']))
                                                        <div style="    align-self: center;
                                                        font-size: 25px;
                                                        margin-right: 20px;"
                                                            class="{{ $user['event_status'] == 'rejected' ? 'd-block' : 'd-none' }}">
                                                            נדחה</div>
                                                        <button style="cursor: pointer; background: none; border: none;"
                                                            onclick="acceptUserForEvent('{{ $user['id'] }}','{{ $event->data()['event_id'] }}')"
                                                            type="button" style="all: unset">
                                                            <i class="fa fa-check" style="color: #2db12d;"
                                                                aria-hidden="true"></i>
                                                        </button>
                                                    @endif

                                                    &nbsp;

                                                </div>
                                                <div>

                                                    <span style="margin-top: 10px;" type="button"
                                                        class="uer_title_btn ">
                                                        @if (!empty($user['custom_name']))
                                                            {{ $user['custom_name'] }}
                                                        @else
                                                            Not Set
                                                        @endif
                                                    </span>

                                                </div>
                                            </div>
                                            <div class="col-lg-8 text-end mobileUserDetail">
                                                <div class="user_detail onLine">
                                                    <div>{{ $user['name'] }}</div> : <div> שם </div>
                                                </div> <br>
                                                <?php
                                                $dob = date('Y-m-d', $user['birth']);
                                                $date = new DateTime($dob);
                                                $now = new DateTime();
                                                $interval = $now->diff($date);
                                                ?>
                                                <div class="user_detail onLine">
                                                    <div>{{ $interval->y }} </div> : <div> גיל </div>
                                                </div> <br>
                                                <div class="user_detail onLine">
                                                    <div>{{ $user['phone'] }}</div> : <div> מספר </div>
                                                </div> <br>
                                                <div class="user_detail onLine">
                                                    <div>{{ $user['city'] }}</div> : <div> עיר </div>
                                                </div> <br>
                                                <div class="user_detail onLine">
                                                    <div>{{ $user['height'] }}</div> : <div> גובה </div>
                                                </div> <br>
                                                <div class="user_detail onLine">
                                                    <div>{{ $user['gender'] }}</div> : <div> מגדר </div>
                                                </div> <br>
                                                <div class="user_detail onLine">
                                                    <div>{{ $user['shirt'] }}</div> : <div> חולצה </div>
                                                </div> <br>
                                                <div class="user_detail onLine">
                                                    <div>{{ $user['short'] }}</div> : <div> מכנס </div>
                                                </div> <br>
                                                <div class="user_detail onLine">
                                                    <div>{{ $user['shose'] }}</div> : <div> נעליים </div>
                                                </div> <br>
                                                <div class="user_detail">
                                                    @if (!empty($user['event_status']))
                                                        אושר
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

            </div>
        </div>
    </div>
    <!-- Modal -->

    <div class="modal fade" id="myModal" role="dialog">
        <form class="UserName" method="post" action="">
            <div class="modal-dialog modal-sm">
                <div class="modal-content">
                    <div class="modal-header">

                        <h4 class="modal-title">Assign User Name</h4>
                        <button style="all: unset;font-size: 30px;" type="button" class="close"
                            data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" name="uid" id="uid" value="" />
                        <input required type="text" name="u_name" id="u_name" class="form-control" />
                    </div>
                    <div class="modal-footer">
                        <button style="color:#000 !important;" type="submit" class="btn btn-default">Submit</button>
                        <button style="color:#000 !important;" type="button" class="btn btn-default"
                            data-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <script>
        $(document).ready(function() {
            $.ajaxSetup({
                headers: {
                    'x-csrf-token': $('meta[name="csrf-token"]').attr('content')
                }
            });
        });

        function acceptUserForEvent(id, event_id) {
            $('.bg-text').show();
            $.ajax({
                url: "{{ route('accept-user') }}",
                data: {
                    id: id,
                    event_id: event_id
                },
                type: 'POST'
            }).done(function(data) {
                $('.bg-text').hide();
                alert(data.msg);
                window.location.reload();
            });
        }

        function rejectUserForEvent(id, event_id) {
            $('.bg-text').show();
            $.ajax({
                url: "{{ route('reject-user') }}",
                data: {
                    id: id,
                    event_id: event_id
                },
                type: 'POST'
            }).done(function(data) {
                $('.bg-text').hide();
                alert(data.msg);
                window.location.reload();
            });
        }

        function sendNotify(event_id) {
            $('.bg-text').show();
            $.ajax({
                url: "{{ route('eventnotify') }}",
                data: {
                    event: event_id
                },
                type: 'GET'
            }).done(function(data) {
                $('.bg-text').hide();
                alert(data.msg);
                window.location.reload();
            });
        }
    </script>

</body>

</html>
