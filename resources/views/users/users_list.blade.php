@extends('layouts.layout')
@section('content')
<div class="row mt-30">
    <div class="col-lg-8 col-10  mx-auto mb-5" id="">
        <ul class="nav sub-nav nav-pills justify-content-center">
            <li class="active dark_background"><a style="color:#fff !important;" data-toggle="pill"
                    href="#joined_users">משתמשים </a></li>
            <li class=" dark_background"><a style="color:#fff !important;" data-toggle="pill" href="#payments">ממתין
                    לתשלום</a></li>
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
                <div class="col-lg-7 col-10 text-center mx-auto mt-3 mb-3" id=""> <a class="filter_url"
                        href="public/joined_user_pdf"> <i class="fa fa-file-pdf-o"></i></a> </div>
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
                                            <div>{{ $joined['phone'] }}</div> : <div> טלפון </div>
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
                                            <img width="100%" src="{{ $payment_user['img'] }}" />
                                        </div>
                                        <div class="checks">

                                            <button
                                                onclick="paidToUser('{{ $payment_user['event_id'] }}','{{ $payment_user['user_id'] }}')"
                                                type="button" style="all: unset;padding-left: 20%;">
                                                <i class="fa fa-check" style="color: #2db12d;"
                                                    aria-hidden="true"></i>
                                            </button>
                                        </div>
                                        <div class="checks">

                                            <button
                                                onclick="askDocuments('{{ $payment_user['event_id'] }}','{{ $payment_user['user_id'] }}')"
                                                type="button" style="all: unset;padding-left: 20%;">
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
                                            <div>{{ $payment_user['phone'] }}</div> : <div> טלפון </div>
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
                                                <img width="100%" src="{{ $paid_user['img'] }}" />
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
                                                <div>{{ $paid_user['phone'] }}</div> : <div> טלפון </div>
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
@endsection
