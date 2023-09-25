<div class="col-lg-7 col-10 text-center mx-auto mt-3 mb-3" id="">
    <button type="button" onclick="applySearch('pending',0)" class="dark_background"
        style="color:#fff !important; padding: 5px 20px;"><i style="font-size: 18px;"
            class="fa fa-search"></i></button>
            <i class="fa fa-close" onclick="applySearch('pending',1)" style="position: absolute;margin-top:11px;margin-left:10px;cursor: pointer;"></i>
    <input type="text" class="" placeholder="search" name="search_pending" id="search_pending">
</div>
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
                                <i class="fa fa-check" style="color: #2db12d;" aria-hidden="true"></i>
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