<div class="col-lg-7 col-10 text-center mx-auto mt-3 mb-3" id="">
    <select class="form-control filter" name="filter">
        <option value="1">All Users</option>
        <option value="2">Paid Users</option>
        <option value="3">Unpaid Users</option>
    </select>
</div>
<div class="col-lg-7 col-10 text-center mx-auto mt-3 mb-3" id="">
    <button type="button" onclick="applySearch('accepted',0)" class="dark_background"
        style="color:#fff !important; padding: 5px 20px;"><i style="font-size: 18px;" class="fa fa-search"></i></button>
        <i class="fa fa-close" onclick="applySearch('accepted',1)" style="position: absolute;margin-top:11px;margin-left:10px;cursor: pointer;"></i>
    <input type="text" class="" placeholder="search" name="search_all" id="search_accepted">
</div>
<div class="col-lg-7 col-10 text-center mx-auto mt-3 mb-3" id=""> <a class="filter_url"
        href="public/joined_user_pdf"> <i class="fa fa-file-pdf-o"></i></a> </div>
<div class="col-lg-7 col-10 filterUsers  mx-auto mb-3" id="">
    @foreach ($joined_user as $joined)
        <div class="card mb-4 mt-4">
            <div class="card-body">
                <div class="row mb-2 justify-content-end pt-2" style="width: 100%;margin: 0px;padding-bottom: 10px;">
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
