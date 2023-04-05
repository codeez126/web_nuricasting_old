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

    <style>
        .save {
            padding: 6px 40px;
            font-size: 25px;
            color: #fff;
            background: #000;
        }

        .price {
            padding: 6px 40px;
            font-size: 25px;
            color: #000;
            background: #fff;
            border: 1px white solid;
            width: 60%;
            text-align: center;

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
        }

        .checks {
            font-size: 45px;
            padding-left: 25px;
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

        .numberCircle {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            border: 4px solid #DAA521;
            float: right;
            transform: translateY(-50%);
            overflow: hidden;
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

        .btn-view {
            background-color: #DAA521;
            color: #fff;
        }

        .text-color {
            color: #484545;
            font-size: 1.25rem;
            font-weight: 500;
            line-height: 1.2;
        }

        .text-color_2 {
            color: #484545;
            font-size: 1.35rem;
            font-weight: 500;
            line-height: 1.2;
            margin-top: 0.5rem;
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

        .confirmDriver {
            width: 160px;
            height: 45px;
            border: 4px solid #DAA521;
            transform: translateY(-50%);
            overflow: hidden;
            position: absolute;
            background: #DAA521;
            border-radius: 10px;
            left: -5%;
            text-align: center;
        }

        .btn {
            color: #fff !important;
            font-size: 18px;
            font-weight: 600;
        }

        .priceTag {
            background: #fff;
            padding: 8px 20px 8px 20px;
        }



        .subway-item,
        .subway-item2,
        .subway-item3 {
            margin-top: 10px;
            padding-bottom: 10px;
        }

        .border_bottom {
            border-bottom: 2px #c5bcbc solid;
            margin-right: 30px;
        }

        .clock {
            float: right;
            margin: 2px 0px 0px 10px;
            color: #000;
        }

        .sendBtn {
            background: #DAA521;
            padding: 10px 20px;
            border-radius: 25px;
            text-align: center;
            font-size: 20px;
        }

        .sendBtn2 {
            background: #DAA521;
            padding: 10px 27px;
            border-radius: 25px;
            text-align: center;
            font-size: 20px;
        }

        @media screen and (max-width: 500px) {
            .nav>li>a {
                position: relative;
                display: block;
                padding: 12px 32px !important;
            }

            .price {
                width: 100%;
                margin-bottom: 10px;
            }

        }

        @media screen and (max-width: 992px) {
            .price {
                width: 100%;
                margin-bottom: 10px;
            }
        }

        .phoneIcon {
            padding: 10px 0px 10px 25px;
            font-size: 40px;
            color: #fff;
        }

        .priceIcon {
            font-size: 40px;
            font-weight: 600;
            padding-top: 10px;
        }

        .nameIcon {
            padding: 10px 25px 5px 0px;
            font-size: 30px;
            color: #fff;
        }

        .timeIcon {
            padding: 0px 25px 10px 0px;
            font-size: 20px;
            color: #fff;
        }

        .cirlce {
            width: 100px;
            height: 100px;
            border: 3px #e8e8e8 solid;
            border-radius: 50%;
            overflow: hidden;
            margin-left: 15px;
        }

        .CircleIcon {
            display: grid;
            justify-content: center;
            text-align: center;
        }

        .moreInfo {
            margin-top: 23px;
            background: rgba(218, 165, 33, 0.3);
            margin-bottom: 15px;
            text-align: end;
            border: 6px rgba(218, 165, 33, 0.3) solid;
            padding-right: 20px;
            border-radius: 50px;
            padding-top: 0px;
        }

        .loader {
            width: 100px;
            height: 100px;
            border: 5px solid #FFF;
            border-bottom-color: #e7a318;
            border-radius: 50%;
            display: inline-block;
            box-sizing: border-box;
            animation: rotation 1s linear infinite;
            position: absolute;
            top: 50%;
            left: 45%;
        }

        @keyframes rotation {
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
            height: 200%;
            transform: translate(-50%, -50%);
            z-index: 2;
            width: 200%;
            padding: 20px;
            text-align: center;
            display: none;
        }

        /* webkit solution */
        ::-webkit-input-placeholder {
            text-align: right;
            color: #000 !important;
            font-weight: 700;
        }

        /* mozilla solution */
        input:-moz-placeholder {
            text-align: right;
            color: #000 !important;
            font-weight: 700;
        }

        .btns ::-webkit-input-placeholder {
            text-align: center !important;
            color: #000 !important;
            font-weight: 700;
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

        select {
            -webkit-appearance: none;
            -moz-appearance: none;
            text-indent: 1px;
            text-overflow: '';
        }

        input[type="time"]::-webkit-calendar-picker-indicator {
            background: none;
            display: none;
        }

        select {
            background-color: #fff !important;
        }
    </style>

</head>

<body style="background-color: #e8e8e8;">
    <div class="container" style="padding-top:40px ;">
        <div id="menu1" class="tab-pane ">
            <div class="row mt-30">
                <div class="col-lg-9 mx-auto">
                    <div class="row">
                        <div class="col-lg-2">

                            <a href="{{ route('casting', ['type' => 'event']) }}"> <i
                                    style="font-size: 25px;font-weight: 800;" class="fa fa-arrow-left"
                                    aria-hidden="true"></i></a>
                        </div>
                        <div style="font-size: 30px;font-weight: 800;" class="col-lg-8 text-center">
                            {{ $event_detail->data()['name'] }}</div>
                    </div>
                </div>

                <form method="post" action="{{ route('update-event') }}">
                    @csrf
                    <input type="hidden" name="event_id" value="{{ $event_detail->data()['event_id'] }}" />
                    <div class="col-lg-8 col-10 mx-auto mb-5">
                        <div class="row">
                            <div class="col-lg-8 mb-1 mx-auto">
                                <input type="text" name="name" style="text-align: end; " required
                                    value="{{ $event_detail->data()['name'] }}" placeholder="שם הליהוק "
                                    class="form-control" />
                            </div>
                            <div class="col-lg-8 mb-1 mx-auto">
                                <input type="date" name="date" style="text-align: end;" required
                                    value="{{ date('Y-m-d', strtotime('+1 hours', $event_detail->data()['date'])) }}"
                                    placeholder="תאריך" class="form-control" />
                            </div>
                            <div class="col-lg-8 mb-1 mx-auto">
                                <input type="text" name="free_text" style="text-align: end;" required
                                    value="{{ $event_detail->data()['free_text'] }}" placeholder="שעה"
                                    class="form-control" />
                            </div>
                            <div class="col-lg-8 mb-1 mx-auto">
                                <input type="text" name="pickup_info" placeholder="פרטי איסוף " required
                                    value="{{ $event_detail->data()['pickup_info'] }}" class="form-control" />
                            </div>
                            <div class="col-lg-8 mb-1 mx-auto">
                                <input type="text" name="fuel_info" placeholder="פרטי דלק" required
                                    value="{{ $event_detail->data()['fuel_info'] }}" class="form-control" />
                            </div>
                            <div class="col-lg-8 mb-1 mx-auto">
                                <input type="text" name="additional_info" placeholder="מידע נוסף" required
                                    value="{{ $event_detail->data()['additional_info'] }}" class="form-control" />
                            </div>

                            <div class="col-lg-12  mb-1 ">
                                <div class="col-lg-8 mx-auto text-end ">
                                    <div class="row" style="padding: 5px;">
                                        <div class="col-lg-6 text-start">
                                            <select style="padding: 6px 0px !important; " name="status" class="price">
                                                <option
                                                    {{ $event_detail->data()['status'] == 'active' ? 'selected' : '' }}
                                                    value="active">פעיל </option>
                                                <option
                                                    {{ $event_detail->data()['status'] == 'complete' ? 'selected' : '' }}
                                                    value="complete">הסתיים </option>
                                                <option
                                                    {{ $event_detail->data()['status'] == 'hold' ? 'selected' : '' }}
                                                    value="hold">הקפאה</option>
                                            </select>
                                        </div>
                                        <div class="col-lg-6 text-right">
                                            <input type="number" name="price"
                                                value="{{ $event_detail->data()['price'] }}" required class="price">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-12  mb-1 ">
                                <div class="col-lg-8 mx-auto text-end ">
                                    <div class="row">
                                        <div class="col-lg-12 pt-3 text-center">
                                            <button class="save">שמירה</button>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>

            </div>
        </div>
    </div>
</body>

</html>
