<div class="col-lg-7 col-10 text-center mx-auto mt-3 mb-3" id="">
    <button type="button" onclick="applySearch('paid',0)" class="dark_background"
        style="color:#fff !important; padding: 5px 20px;"><i style="font-size: 18px;" class="fa fa-search"></i></button>
        <i class="fa fa-close" onclick="applySearch('paid',1)" style="position: absolute;margin-top:11px;margin-left:10px;cursor: pointer;"></i>
    <input type="text" class="" placeholder="search" name="search_paid" id="search_paid">
</div>
<div class="col-lg-7 col-10 text-center mx-auto mt-3 mb-3" id=""> <a href="public/paid_user_pdf"> <i
            class="fa fa-file-pdf-o"></i></a> </div>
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
