<?php
use Illuminate\Http\Request;
$getQueryString = \Request::fullUrl();
$active_tab = request()->type;
?>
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
    <script src="/jquery.multiselect.js"></script>


</head>
<style>
    .date {
        background: #bbbaba;
        border: none;
        height: 24px;
        padding: 20px;
        border-radius: 14px;
    }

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

    .sub-nav>li.active>a,
    .sub-nav>li.active>a:focus,
    .sub-nav>li.active>a:hover {
        color: #fff;
        background-color: #548970 !important;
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
        background-color: #000;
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

    .rtl-label {
        direction: rtl;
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

    .delIcon {
        text-align: end;
    }

    .dark_background {
        background-color: #000;
        border-radius: 12px;
        margin-right: 5px;
    }

    .opt {
        background: #fff;
    }

    ul,
    li {
        margin: 0;
        padding: 0;
        list-style: none;
    }

    .ms-options-wrap>button:focus,
    .ms-options-wrap>button {
        width: 100%;
        border: none;
    }

    .ms-options-wrap>.ms-options>ul input[type="checkbox"] {
        margin-right: 5px;
    }

    .ms-selectall {
        margin-left: 15px;
    }

    .ms-search>input {
        width: 100%;
        text-align: center;
        margin-top: 5px;
        background: #f0f0f0;
        border: none;
    }

    .dropdown_cities>.ms-options-wrap>.ms-options>ul>li>label {
        padding-left: 0px !important;
    }

    .dropdown_cities>.ms-options-wrap>button {
        background-color: #bbbaba;
        padding: 0.375rem 0.75rem;
        border-radius: 0.25rem;
        border: 1px solid #ced4da;
    }

    .onLine {
        display: inline-flex;
    }
</style>

<body style="background-color: #e8e8e8;">

    <div class="bg-text">
        <div class="loader"></div>
    </div>

    <div>
        {{ $active_tab }}
        <div class="container" style="padding-top:40px ;">
            <ul class="nav nav-pills justify-content-center">
                <li class="light_background"><a data-toggle="pill" href="#menu4">קופונים</a></li>
                <li class="light_background"><a data-toggle="pill" href="#avability">זמינות</a></li>
                <li class="light_background"><a data-toggle="pill" href="#home">נתונים</a></li>
                <li class="light_background"><a data-toggle="pill" href="#menu1">הוסף ליהוק</a></li>
                <li class="{{ $active_tab == 'event' ? 'active' : '' }} light_background"><a data-toggle="pill"
                        href="#menu2">ליהוקים</a></li>
                <li class="{{ $active_tab == 'groups' ? 'active' : '' }} light_background"><a data-toggle="pill"
                        href="#menu5">Groups</a></li>
                <li class="{{ is_null($active_tab) ? 'active' : '' }} light_background"><a data-toggle="pill"
                        href="#menu3">אישור משתמשים</a></li>
            </ul>


            <div class="tab-content">
                <div id="home" class="tab-pane  ">
                    <div class="row mt-30">
                        <div class="col-lg-8 col-10  mx-auto mb-5" id="">
                            <ul class="nav sub-nav nav-pills justify-content-center">
                                <li class="active dark_background"><a style="color:#fff !important;" data-toggle="pill"
                                        href="#joined_users">משתמשים </a></li>
                                <li class=" dark_background"><a style="color:#fff !important;" data-toggle="pill"
                                        href="#payments">ממתין לתשלום</a></li>
                                <li class=" dark_background"><a style="color:#fff !important;" data-toggle="pill"
                                        href="#payed">שולם</a></li>
                            </ul>
                            <div class="tab-content">
                                <div id="joined_users" class="tab-pane active ">
                                    <div class="col-lg-7 col-10 text-center mx-auto mt-3 mb-3" id="">
                                        <select class="form-control filter" name="filter">
                                            <option value="1">All Users</option>
                                            <option value="2">Paid Users</option>
                                            <option value="3">Unpaid Users</option>
                                        </select>
                                    </div>
                                    <div class="col-lg-7 col-10 text-center mx-auto mt-3 mb-3" id=""> <a
                                            class="filter_url" href="public/joined_user_pdf"> <i
                                                class="fa fa-file-pdf-o"></i></a> </div>
                                    <div class="col-lg-7 col-10 filterUsers  mx-auto mb-3" id="">
                                        @foreach ($joined_user as $joined)
                                            <div class="card mb-4 mt-4">
                                                <div class="card-body">
                                                    <div class="row mb-2 justify-content-end pt-2"
                                                        style="width: 100%;margin: 0px;padding-bottom: 10px;">
                                                        <div class="col-lg-4 mobileUserView">
                                                            <div class="cirlce">
                                                                <img width="100%" src="{{ $joined['imageUrl'] }}" />
                                                            </div>
                                                            <div>
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-8 text-end mobileUserDetail">
                                                            <div class="user_detail onLine">
                                                                <div> {{ $joined['name'] }} </div> : <div> שם </div>
                                                            </div> <br>
                                                            <?php
                                                            $dob = date('Y-m-d', $joined['birth']);
                                                            $date = new DateTime($dob);
                                                            $now = new DateTime();
                                                            $interval = $now->diff($date);
                                                            $payment_type = explode('_', $joined['paymentType']);

                                                            ?>

                                                            <div class="user_detail onLine">
                                                                <div>{{ $dob }}- {{ $interval->y }} </div> :
                                                                <div> גיל </div>
                                                            </div> <br>
                                                            <div class="user_detail onLine">
                                                                <div>{{ $joined['city'] }} </div> : <div> עיר </div>
                                                            </div> <br>
                                                            <div class="user_detail onLine">
                                                                <div>{{ $joined['height'] }}</div> : <div> גובה </div>
                                                            </div> <br>
                                                            <div class="user_detail onLine">
                                                                <div>{{ $joined['gender'] }}</div> : <div> מגדר </div>
                                                            </div> <br>
                                                            <div class="user_detail onLine">
                                                                <div>{{ $joined['shirt'] }}</div> : <div> חולצה </div>
                                                            </div> <br>
                                                            <div class="user_detail onLine">
                                                                <div>{{ $joined['short'] }}</div> : <div> מכנס </div>
                                                            </div> <br>
                                                            <div class="user_detail onLine">
                                                                <div>{{ $joined['shose'] }}</div> : <div> נעליים </div>
                                                            </div> <br>
                                                            <div class="user_detail onLine">
                                                                <div>{{ $joined['custom_name'] }} </div> : <div> תיאור
                                                                    משתמש </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                                <div id="payments" class="tab-pane ">
                                    <div class="col-lg-7 col-10 text-center mx-auto mt-3 mb-3" id=""> <a
                                            href="public/payment_user_pdf"> <i class="fa fa-file-pdf-o"></i></a> </div>
                                    <div class="col-lg-7 col-10  mx-auto mb-3" id="-">
                                        @foreach ($payment_users as $payment_user)
                                            <div class="card mb-4 mt-4"
                                                id="payment-{{ $payment_user['event_id'] }}-{{ $payment_user['user_id'] }}">
                                                <div class="card-body">
                                                    <div class="row mb-2 justify-content-end pt-2"
                                                        style="width: 100%;margin: 0px;padding-bottom: 10px;">
                                                        <div class="col-lg-4 mobileUserView">
                                                            <div class="cirlce">
                                                                <img width="100%"
                                                                    src="{{ $payment_user['img'] }}" />
                                                            </div>
                                                            <div class="checks">

                                                                <button
                                                                    onclick="paidToUser('{{ $payment_user['event_id'] }}','{{ $payment_user['user_id'] }}')"
                                                                    type="button"
                                                                    style="all: unset;padding-left: 20%;">
                                                                    <i class="fa fa-check" style="color: #2db12d;"
                                                                        aria-hidden="true"></i>
                                                                </button>
                                                            </div>
                                                            <div class="checks">

                                                                <button
                                                                    onclick="askDocuments('{{ $payment_user['event_id'] }}','{{ $payment_user['user_id'] }}')"
                                                                    type="button"
                                                                    style="all: unset;padding-left: 20%;">
                                                                    <i class="fa fa-file" aria-hidden="true"></i>

                                                                </button>
                                                            </div>

                                                            <div>
                                                                <div style="padding-left: 30%;" class="user_detail">
                                                                    {{ $payment_user['price'] }}₪</div>
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-8 text-end mobileUserDetail">
                                                            <div class="user_detail onLine">
                                                                <div>{{ $payment_user['name'] }}</div> : <div> שם
                                                                </div>
                                                            </div> <br>
                                                            <div class="user_detail onLine">
                                                                <div>{{ $payment_user['dob'] }} -
                                                                    {{ $payment_user['years'] }} </div> : <div> גיל
                                                                </div>
                                                            </div> <br>
                                                            <div class="user_detail onLine">
                                                                <div>{{ $payment_user['city'] }}</div> : <div> עיר
                                                                </div>
                                                            </div> <br>
                                                            <div class="user_detail onLine">
                                                                <div>{{ $payment_user['height'] }} </div> : <div> גובה
                                                                </div>
                                                            </div> <br>
                                                            <div class="user_detail onLine">
                                                                <div>{{ $payment_user['gender'] }} </div> : <div> מגדר
                                                                </div>
                                                            </div> <br>
                                                            <div class="user_detail onLine">
                                                                <div>{{ $payment_user['short'] }} </div> : <div> מכנס
                                                                </div>
                                                            </div> <br>
                                                            <div class="user_detail onLine">
                                                                <div>{{ $payment_user['shirt'] }} </div> : <div> חולצה
                                                                </div>
                                                            </div> <br>
                                                            <div class="user_detail onLine">
                                                                <div>{{ $payment_user['shose'] }} </div> : <div> נעליים
                                                                </div>
                                                            </div> <br>
                                                            <div class="user_detail onLine">
                                                                <div>{{ $payment_user['custom_name'] }} </div> : <div>
                                                                    תיאור משתמש </div>
                                                            </div> <br>
                                                            <div class="user_detail onLine">
                                                                <div>{{ $payment_user['paymentType'] }} </div> : <div>
                                                                    תַשְׁלוּם </div>
                                                            </div> <br>
                                                            <div class="user_detail onLine">
                                                                <div>{{ $payment_user['event_name'] }} </div> : <div>
                                                                    שם אירוע </div>
                                                            </div> <br>
                                                            <div class="user_detail onLine">
                                                                <div>{{ $payment_user['event_date'] }} </div> : <div>
                                                                    תאריך אירוע </div>
                                                            </div>

                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                                <div id="payed" class="tab-pane ">
                                    <div class="col-lg-7 col-10 text-center mx-auto mt-3 mb-3" id=""> <a
                                            href="public/paid_user_pdf"> <i class="fa fa-file-pdf-o"></i></a> </div>
                                    <div class="col-lg-7 col-10  mx-auto mb-3" id="">
                                        @if (!empty($paid_users))
                                            @foreach ($paid_users as $paid_user)
                                                <div class="card mb-4 mt-4">
                                                    <div class="card-body">
                                                        <div class="row mb-2 justify-content-end pt-2"
                                                            style="width: 100%;margin: 0px;padding-bottom: 10px;">
                                                            <div class="col-lg-4 mobileUserView">
                                                                <div class="cirlce">
                                                                    <img width="100%"
                                                                        src="{{ $paid_user['img'] }}" />
                                                                </div>
                                                                <div>
                                                                </div>
                                                            </div>
                                                            <div class="col-lg-8 text-end mobileUserDetail">
                                                                <div class="user_detail onLine">
                                                                    <div> </div>{{ $paid_user['name'] }} : <div> שם
                                                                    </div>
                                                                </div> <br>
                                                                <div class="user_detail onLine">
                                                                    <div> </div>{{ $paid_user['dob'] }} -
                                                                    {{ $paid_user['years'] }} : <div> גיל </div>
                                                                </div> <br>
                                                                <div class="user_detail onLine">
                                                                    <div> </div>{{ $paid_user['city'] }} : <div> עיר
                                                                    </div>
                                                                </div> <br>
                                                                <div class="user_detail onLine">
                                                                    <div> </div>{{ $paid_user['height'] }} : <div> גובה
                                                                    </div>
                                                                </div> <br>
                                                                <div class="user_detail onLine">
                                                                    <div> </div>{{ $paid_user['gender'] }} :<div> מגדר
                                                                    </div>
                                                                </div> <br>
                                                                <div class="user_detail onLine">
                                                                    <div> </div>{{ $paid_user['shirt'] }} :<div> חולצה
                                                                    </div>
                                                                </div> <br>
                                                                <div class="user_detail  onLine">
                                                                    <div> </div>{{ $paid_user['short'] }} : <div> מכנס
                                                                    </div>
                                                                </div> <br>
                                                                <div class="user_detail onLine">
                                                                    <div> </div>{{ $paid_user['shose'] }} : <div>
                                                                        נעליים </div>
                                                                </div> <br>
                                                                <div class="user_detail onLine">
                                                                    <div> </div>{{ $paid_user['custom_name'] }} : <div>
                                                                        תיאור משתמש </div>
                                                                </div> <br>
                                                                <div class="user_detail onLine">
                                                                    <div> </div>{{ $paid_user['paymentType'] }} :<div>
                                                                        תַשְׁלוּם </div>
                                                                </div> <br>
                                                                <div class="user_detail onLine">
                                                                    <div> </div>{{ $paid_user['event_name'] }} : <div>
                                                                        שם אירוע </div>
                                                                </div> <br>
                                                                <div class="user_detail onLine">
                                                                    <div> </div>{{ $paid_user['event_date'] }} : <div>
                                                                        תאריך אירוע </div>
                                                                </div>

                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endforeach
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>

                <div id="avability" class="tab-pane  ">
                    <div class="row mt-30">
                        <div class="col-lg-7 col-10  mx-auto mb-5 text-center">
                            <input type="date" id="user-avaibility" class="date" value="<?php echo date('Y-m-d'); ?>"
                                name="user-avaibility">
                        </div>
                        <div class="col-lg-7 col-10  mx-auto mb-5 ">
                            <div class="userAvailableList">
                                @foreach ($users_available as $user_available)
                                    <div class="card mb-4 mt-4">
                                        <div class="card-body">
                                            <div class="row mb-2 justify-content-end pt-2"
                                                style="width: 100%;margin: 0px;padding-bottom: 10px;">
                                                <div class="col-lg-4 mobileUserView">
                                                    <div class="cirlce">
                                                        <img width="100%"
                                                            src="{{ $user_available['imageUrl'] }}" />
                                                    </div>
                                                    <div>
                                                    </div>
                                                </div>
                                                <div class="col-lg-8 text-end mobileUserDetail">
                                                    <div class="user_detail onLine">
                                                        <div> {{ $user_available['name'] }} </div> : <div> שם </div>
                                                    </div> <br>
                                                    <?php
                                                    $dob = date('Y-m-d', $user_available['birth']);

                                                    ?>
                                                    <div class="user_detail onLine">
                                                        <div>{{ $dob }}</div> : <div> גיל </div>
                                                    </div> <br>
                                                    <div class="user_detail onLine">
                                                        <div>{{ $user_available['city'] }}</div> : <div> עיר </div>
                                                    </div> <br>
                                                    <div class="user_detail onLine">
                                                        <div>{{ $user_available['height'] }}</div> : <div> גובה </div>
                                                    </div> <br>
                                                    <div class="user_detail onLine">
                                                        <div>{{ $user_available['gender'] }}</div> : <div> מגדר </div>
                                                    </div> <br>
                                                    <div class="user_detail onLine">
                                                        <div>{{ $user_available['shirt'] }}</div> : <div> חולצה </div>
                                                    </div> <br>
                                                    <div class="user_detail onLine">
                                                        <div>{{ $user_available['short'] }} </div> : <div> מכנס </div>
                                                    </div> <br>
                                                    <div class="user_detail onLine">
                                                        <div>{{ $user_available['shose'] }}</div> : <div> נעליים </div>
                                                    </div> <br>
                                                    <div class="user_detail onLine">
                                                        <div>{{ $user_available['custom_name'] }} </div> : <div> תיאור
                                                            משתמש </div>
                                                    </div> <br>
                                                    <div class="user_detail onLine">
                                                        <div>{{ $user_available['paymentType'] }} </div> : <div>
                                                            תַשְׁלוּם </div>
                                                    </div> <br>

                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
                <div id="menu4" class="tab-pane ">
                    <form method="POST" class="addCoupon">
                        @csrf
                        <div class="row mt-30">
                            <div class="col-lg-8 col-10 mx-auto mb-5">
                                <div class="row">
                                    <div class="col-lg-8  mb-1 mx-auto">
                                        <input type="text" required placeholder="שם הקופון" id="coupon_name"
                                            name="coupon_name" class="form-control" />
                                    </div>
                                    <div class="col-lg-8  mb-1 mx-auto">
                                        <select style="text-align: right;background:#fff !important" required
                                            placeholder="Coupon needed" id="coupon_type" name="coupon_type"
                                            class="form-control">
                                            <option class="opt" value="0"> חינם </option>
                                            <option class="opt" value="20">20%</option>
                                            <option class="opt" value="50">50%</option>
                                        </select>
                                    </div>
                                    <div class="col-lg-12  mb-1 ">
                                        <div class="col-lg-8 mx-auto text-end ">
                                            <div class="row">
                                                <div class="col-lg-12 mt-2 text-center">
                                                    <button type="submit" class="save">שמירה </button>
                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                    <div class="row">
                        <div class="col-lg-8 col-10 mx-auto mb-5">
                            <div class="row">
                                <div class="col-lg-8  mb-1 mx-auto">
                                    <table class="table">
                                        <tbody>
                                            @foreach ($coupons as $key => $coupon)
                                                <?php $coupon_id = $coupon['coupon_id']; ?>
                                                <tr id="coupon-{{ $coupon_id }}">
                                                    <td>{{ $coupon['name'] }}</td>
                                                    <td>{{ $coupon['coupon_type'] }}%</td>

                                                    <td class="delIcon"><button style="all:unset;"
                                                            onclick="deleteRow('<?php echo $coupon_id; ?>')"><i
                                                                class="fa fa-trash-o"></i></button> </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div id="menu1" class="tab-pane ">
                    <form method="POST" action="{{ route('newevent') }}"">
                        @csrf
                        <div class="row mt-30">
                            <div class="col-lg-10 col-10 mx-auto mb-5">
                                <div class="row">
                                    <div class="col-lg-7  mb-1 mx-auto">
                                        <input type="text" placeholder="שם הליהוק " required name="event_name"
                                            class="form-control" />
                                    </div>
                                    <div class="col-lg-7  mb-1 mx-auto">
                                        <input type="date" style="text-align:right;" required name="date"
                                            placeholder="תאריך " class="form-control" />
                                    </div>
                                    <div class="col-lg-7 mb-1 mx-auto">
                                        <input type="text" style="text-align:right;" required name="free_text"
                                            placeholder="שעה " class="form-control" />
                                    </div>
                                    <div class="col-lg-7 mb-1 mx-auto">
                                        <input type="text" name="pickup_info" required placeholder="פרטי איסוף "
                                            class="form-control" />
                                    </div>
                                    <div class="col-lg-7 mb-1 mx-auto">
                                        <input type="text" name="fuel_info" required placeholder="פרטי דלק "
                                            class="form-control" />
                                    </div>
                                    <div class="col-lg-7 mb-1 mx-auto">
                                        <input type="text" name="additional_info" required placeholder="מידע נוסף"
                                            class="form-control" />
                                    </div>
                                    <div class="col-lg-12 bg-white mb-1 ">
                                        <div class="col-lg-8 mx-auto text-end ">
                                            <span class="notifyTo">שליחת התראות</span>
                                        </div>
                                        <div class="col-lg-12 mb-2 mx-auto text-end btns">
                                            <div class="row">
                                                <div class="col-lg-2">
                                                    <input type="number" step=".1" name="to_height"
                                                        placeholder="עד גובה " class="form-control input" />
                                                </div>
                                                <div class="col-lg-2">
                                                    <input type="number" step=".1" name="height"
                                                        placeholder="מ-גובה " class="form-control input" />
                                                </div>
                                                <div class="col-lg-2">
                                                    <select class="form-control" name="gender">
                                                        <option value="Gender">מגדר </option>
                                                        <option value="Male">נקבה</option>
                                                        <option value="Female">זכר</option>
                                                    </select>
                                                </div>
                                                <div style="text-align:left !important"
                                                    class="col-lg-2 dropdown_cities">
                                                    <select class="form-control" id="dropdown" multiple
                                                        name="city[]">
                                                        <option value="City">עיר</option>
                                                        @foreach ($cites as $city)
                                                            <option>{{ $city }}</option>
                                                        @endforeach

                                                    </select>
                                                </div>
                                                <div class="col-lg-2">
                                                    <input type="number" placeholder="עד גיל" name="to_age"
                                                        class="form-control input" />
                                                </div>
                                                <div class="col-lg-2">
                                                    <input type="number" placeholder="מ-גיל" name="age"
                                                        class="form-control input" />
                                                </div>
                                            </div>
                                            <div class=" row justify-content-end mt-2">
                                                <div class="col-lg-2">
                                                    <button type="button" class=" input form-control" data-id=""
                                                        data-toggle="modal" data-target="#userListSearch"> התראה ליוזר
                                                        ספציפי</button>
                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-12  mb-1 ">
                                        <div class="col-lg-8 mx-auto text-end ">
                                            <div class="row">
                                                <div class="col-lg-6 text-start">
                                                    <button class="save">פרסם</button>
                                                </div>
                                                <div class="col-lg-6 text-right">
                                                    <input type="number" Placeholder="מחיר" required name="price"
                                                        class="price" />
                                                </div>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div>


                        </div>
                        <div class="modal fade" id="userListSearch" role="dialog">
                            <div class="modal-dialog modal-sm">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h4 class="modal-title">User List</h4>
                                        <button style="all: unset;font-size: 30px;" type="button" class="close"
                                            data-dismiss="modal">&times;</button>
                                    </div>
                                    <div class="modal-body">
                                        <select class="form-control" name="users[]" multiple id="cities">
                                            @foreach ($accepted_user as $accept_user)
                                                <option value="{{ $accept_user['token'] }}">
                                                    {{ $accept_user['name'] }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="modal-footer">
                                        <button style="color:#000 !important;" type="button" class="btn btn-default"
                                            data-dismiss="modal">Done</button>
                                    </div>
                                </div>
                            </div>
                    </form>
                </div>
                </form>
            </div>
            <div id="menu2" class="tab-pane {{ $active_tab == 'event' ? 'in active' : '' }} ">
                <div class="row mt-30">
                    @foreach ($events as $event)
                        <div class="col-lg-7 col-10  mx-auto mb-5">
                            <div class="card p-4">
                                <div class="card-body">
                                    <div class="row " style="width: 100%;margin: 0px;">
                                        <div class="col-lg-12 text-center">
                                            <h2><b>{{ $event['name'] }}</b> </h2>
                                        </div>
                                        <div class="col-lg-12 text-center">
                                            <?php date_default_timezone_set('Europe/Rome'); ?>
                                            <h3 style="color: #da6363; ">
                                                <b>{{ date('d.m.Y', strtotime('+1 hours', $event['date'])) }} </b>
                                            </h3>
                                        </div>
                                        <div class="col-lg-6 text-end mobileUserBtn">
                                            <form method="post" action="{{ route('users-event') }}">
                                                @csrf
                                                <input type="hidden" value="{{ $event['event_id'] }}"
                                                    name="event_id" />
                                                <h3><b><button style="all: unset;" type="submit">בקשות משתמשים <i
                                                                class="fa fa-user" aria-hidden="true"></i></button>
                                                    </b> </h3>
                                            </form>
                                        </div>
                                        <div class="col-lg-6 text-start mobileUserBtn">
                                            <form method="post" action="{{ route('edit-event') }}">
                                                @csrf
                                                <input type="hidden" value="{{ $event['event_id'] }}"
                                                    name="event_id" />
                                                <h3><b><button style="all: unset;" type="submit">עריכה<i
                                                                class="fa fa-edit"></i></button> </b> </h3>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
            <div id="menu3" class="tab-pane {{ is_null($active_tab) ? 'in active' : '' }}">
                <div class="row mt-30">
                    @foreach ($users as $user)
                        <div class="col-lg-7 col-10  mx-auto mb-3" id="user-{{ $user['id'] }}">
                            <div class="card">
                                <div class="card-body">
                                    <div class="row mb-2 justify-content-end pt-2"
                                        style="width: 100%;margin: 0px;padding-bottom: 10px;">
                                        <div class="col-lg-4 mobileUserView">
                                            <div class="cirlce">
                                                <img width="100%" src="{{ $user['imageUrl'] }}" />
                                            </div>
                                            <div style="display:none" class="checks">
                                                <form class="rejectUser">
                                                    @csrf
                                                    <input type="hidden" name="user_id" id="user_id"
                                                        value="{{ $user['id'] }}" />
                                                    <button type="submit" style="all: unset">
                                                        <i class="fa fa-times"
                                                            style="color: #da6363; "aria-hidden="true"></i>
                                                    </button>
                                                </form>
                                                &nbsp;
                                                <button onclick="acceptUser('{{ $user['id'] }}')" type="button"
                                                    style="all: unset">
                                                    <i class="fa fa-check" style="color: #2db12d;"
                                                        aria-hidden="true"></i>
                                                </button>
                                            </div>
                                            <div>

                                                <button style="margin-top:20px" type="button"
                                                    class="uer_title_btn addName" data-id="{{ $user['id'] }}"
                                                    {{ isset($user['custom_name']) && $user['custom_name'] != '' ?: 'data-toggle=modal' }}
                                                    data-target="#myModal">
                                                    {{ isset($user['custom_name']) ? $user['custom_name'] : 'Title' }}</button>
                                            </div>
                                        </div>
                                        <div class="col-lg-8 text-end mobileUserDetail">
                                            <div class="user_detail">{{ $user['name'] }} : שם </div>
                                            <?php
                                            $dob = date('Y-m-d', $user['birth']);
                                            $date = new DateTime($dob);
                                            $now = new DateTime();
                                            $interval = $now->diff($date);
                                            ?>
                                            <div class="user_detail">{{ $interval->y }} Years : גיל </div>
                                            <div class="user_detail">{{ $user['phone'] }} : טלפון </div>
                                            <div class="user_detail"> עיר : {{ $user['city'] }} </div>
                                            <div class="user_detail">{{ $user['height'] }} : גובה </div>
                                            <div class="user_detail">מגדר : {{ $user['gender'] }} </div>
                                            <div class="user_detail">{{ $user['shose'] }} : נעליים
                                            </div>
                                            <div class="user_detail">{{ $user['shirt'] }} : חולצה
                                            </div>
                                            <div class="user_detail">{{ $user['short'] }} : מכנס </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
            <div id="menu5" class="tab-pane  ">
                <div class="row mt-30">
                    <div class="col-lg-8 col-10  mx-auto mb-5" id="">
                        <ul class="nav sub-nav nav-pills justify-content-center">
                            <li class="active dark_background"><a style="color:#fff !important;" data-toggle="pill"
                                    href="#group_list">List </a></li>
                            <li class="dark_background"><a style="color:#fff !important;" data-toggle="pill"
                                    href="#group_create">Create</a></li>
                        </ul>
                        <div class="tab-content">
                            <div id="group_list" class="tab-pane active ">
                                {{-- <div class="col-lg-7 col-10 text-center mx-auto mt-3 mb-3" id="">
                                    <select class="form-control filter" name="filter">
                                        <option value="1">All Users</option>
                                        <option value="2">Paid Users</option>
                                        <option value="3">Unpaid Users</option>
                                    </select>
                                </div> --}}
                                {{-- <div class="col-lg-7 col-10 text-center mx-auto mt-3 mb-3" id=""> <a
                                        class="filter_url" href="public/joined_user_pdf"> <i
                                            class="fa fa-file-pdf-o"></i></a> </div> --}}
                                @include('groups.group_list')
                            </div>
                            <div id="group_create" class="tab-pane ">
                                @include('groups.create_group')
                            </div>
                        </div>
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

                        <h4 class="modal-title">תן כותרת למשתמש </h4>
                        <button style="all: unset;font-size: 30px;" type="button" class="close"
                            data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" name="uid" id="uid" value="" />
                        <input required type="text" name="u_name" id="u_name" class="form-control" />
                    </div>
                    <div class="modal-footer">
                        <button style="color:#000 !important;" type="submit" class="btn btn-default">אישור</button>
                        <button style="color:#000 !important;" type="button" class="btn btn-default"
                            data-dismiss="modal">ביטול</button>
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

        $(".rejectUser").on('submit', function(e) {
            $('.bg-text').show();
            e.preventDefault();
            var id = $('#user_id').val();

            $.ajax({
                url: "public/reject_user",
                data: {
                    id: id
                },
                type: 'POST'
            }).done(function(data) {
                $('.bg-text').hide();
                $("#user-" + id).hide();
                alert(data.msg);
            });
        });

        $(".createGroup").on('submit', function(e) {
            $('.bg-text').show();
            e.preventDefault();
            var id = $('#user_id').val();

            $.ajax({
                url: "/create/group",
                data: $(this).serialize(),
                type: 'POST'
            }).done(function(data) {
                $("#group_list").html("");
                $("#group_list").html(data.data);
                alert(data.message);
                $('.bg-text').hide();
            });
        });

        function deleteGroup(id){
            $('.bg-text').show();
            $.ajax({
                url: "/delete/group",
                data: {'group_id':id},
                type: 'POST'
            }).done(function(data) {
                $("#group_list").html("");
                $("#group_list").html(data.data);
                alert(data.message);
                $('.bg-text').hide();
            });
        }


        function acceptUser(id) {
            $('.bg-text').show();

            var data = $(".acceptUser").serialize();
            $.ajax({
                url: "public/accept_user",
                data: {
                    id: id
                },
                type: 'POST'
            }).done(function(data) {
                $('.bg-text').hide();
                if (data.error == '1') {

                } else {
                    $("#user-" + id).hide();
                }
                alert(data.msg);
            });
        }

        function paidToUser(event_id, user_id) {
            $('.bg-text').show();
            $.ajax({
                url: "public/paidToUser",
                data: {
                    event_id: event_id,
                    user_id: user_id
                },
                type: 'POST'
            }).done(function(data) {
                $('.bg-text').hide();
                $("#payment-" + event_id + '-' + user_id).hide();
                alert(data.msg);
            });
        }

        function askDocuments(event_id, user_id) {
            $('.bg-text').show();
            $.ajax({
                url: "public/askDocuments",
                data: {
                    event_id: event_id,
                    user_id: user_id
                },
                type: 'POST'
            }).done(function(data) {
                $('.bg-text').hide();
                //$("#payment-"+event_id+'-'+user_id).hide();
                alert(data.msg);
            });
        }

        $('.addName').on('click', function() {
            var id = $(this).attr('data-id');
            $("#uid").val(id);
        });
        $(".UserName").on('submit', function(e) {
            $('.bg-text').show();
            e.preventDefault();
            var id = $('#uid').val();
            var name = $('#u_name').val();
            $("#myModal").hide();
            $.ajax({
                url: "public/custom_username",
                data: {
                    id: id,
                    name: name
                },
                type: 'POST'
            }).done(function(data) {
                alert(data.msg);
                location.reload();
            });
        });

        $(".addCoupon").on('submit', function(e) {
            $('.bg-text').show();
            e.preventDefault();
            var name = $('#coupon_name').val();
            var coupon_type = $('#coupon_type').find(":selected").val();
            $.ajax({
                url: "public/newcoupon",
                data: {
                    name: name,
                    coupon_type: coupon_type
                },
                type: 'POST'
            }).done(function(data) {
                var abc = "'" + data.data.coupon_id + "'";

                $('.table tbody').append('<tr id="coupon-' + data.data.coupon_id + '" ><td>' + data.data
                    .name + '</td><td>' + data.data.coupon_type +
                    '%</td><td class="delIcon"><button style="all:unset;" onclick="deleteRow(' + abc +
                    ')"><i class="fa fa-trash-o"></i></button> </td></tr>')
                $('#coupon_name').val('');
                alert(data.data.msg);
                $('.bg-text').hide();

            });

        });
    </script>
    <script>
        function deleteRow(id) {
            $('.bg-text').show();
            $.ajax({
                url: "public/delete_coupon",
                data: {
                    id: id
                },
                type: 'POST'
            }).done(function(data) {
                $('.bg-text').hide();
                $("#coupon-" + id).hide();
                alert(data.msg);
            });
        }
    </script>
    <script>
        $("#user-avaibility").on("input", function() {
            var date = $(this).val();
            $('.bg-text').show();
            $.ajax({
                url: "public/get_user_available",
                data: {
                    date: date
                },
                type: 'POST'
            }).done(function(data) {
                $('.bg-text').hide();
                $('.userAvailableList').replaceWith(data.msg);

            });

        })
    </script>

    <script type="text/javascript">
        $('#dropdown').multiselect({
            columns: 1,
            placeholder: 'עיר',
            selectAll: false,
            search: true
        });
        $('#cities').multiselect({
            columns: 1,
            placeholder: 'בחר משתמש',
            selectAll: true,
            search: true
        });
    </script>
    <script>
        $('select.filter').change(function() {
            var id = $('select.filter').val();
            if (id == '1') {
                $(".filter_url").attr("href", "public/joined_user_pdf");
            } else if (id == '2') {
                $(".filter_url").attr("href", "public/joined_paid_user_pdf");
            } else if (id == '3') {
                $(".filter_url").attr("href", "public/joined_unpaid_user_pdf");
            }

            $('.bg-text').show();
            $.ajax({
                url: "public/get_filter_user",
                data: {
                    id: id
                },
                type: 'POST'
            }).done(function(data) {
                $('.bg-text').hide();

                $(".filterUsers").html(data.msg);
                // alert(data.msg);
            });

        });
    </script>
</body>

</html>
