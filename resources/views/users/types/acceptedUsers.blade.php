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
    <i class="fa fa-close" onclick="applySearch('accepted',1)"
        style="position: absolute;margin-top:11px;margin-left:10px;cursor: pointer;"></i>
    <input type="text" class="" placeholder="search" name="search_all" id="search_accepted">
</div>
<div id="bank-deatail" data-backdrop="static" data-keyboard="false" class="modal fade" tabindex="-1" role="dialog"
    aria-labelledby="custom-width-modalLabel" aria-hidden="true" style="top: 15% !important;">
    <div class="modal-dialog modal-dialog-centered" style="width:55%;">
        <div class="modal-content" style="overflow: hidden;">
            <div class="modal-header">
                <h4 class="modal-title" id="custom-width-modalLabel">Bank Info</h4>
                <button type="button" class="close" onclick="closeModal('bank-deatail')" data-dismiss="modal"
                    aria-hidden="true">
                </button>
            </div>
            <div class="modal-body" id="updateBody">
                <div class="content">
                    <div class="card card-custom">
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="d-flex text-modal">
                                    <span id="full_name"></span><span class="text-modal-head">: Full Name </span>
                                </div> <br>
                                <div class="d-flex text-modal">
                                    <span id="bank_name"></span><span class="text-modal-head">: Bank Name </span>
                                </div> <br>
                                <div class="d-flex text-modal">
                                    <span id="branch_name"></span><span class="text-modal-head">: Bran Name </span>
                                </div> <br>
                                <div class="d-flex text-modal">
                                    <span id="bank_account_number"></span><span class="text-modal-head">: Bank
                                        Account Number </span>
                                </div> <br>
                                <div class="d-flex text-modal">
                                    <span id="bank_account_status"></span><span class="text-modal-head">: Status
                                    </span>
                                </div> <br>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger" onclick="closeModal('bank-deatail')"
                    data-dismiss="modal">Close
                </button>
            </div>
        </div>
    </div>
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
                        {{-- <button type="button" class="collapsible">Open Collapsible</button> --}}
                        {{-- <div class="row">
                            <i class="fa fa-user"></i>
                        </div> --}}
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
                        </div><br>
                        <button type="button" class="collapsible mt-2"
                            onclick="fetchBankDetails('{{ $joined['id'] }}')">Show Bank
                            Details</button>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
</div>
<script>
    // var coll = document.getElementsByClassName("collapsible");
    // var i;

    // for (i = 0; i < coll.length; i++) {
    //     coll[i].addEventListener("click", function() {
    //         this.classList.toggle("active");
    //         var content = this.nextElementSibling;
    //         if (content.style.display === "block") {
    //             content.style.display = "none";
    //         } else {
    //             content.style.display = "block";
    //         }
    //     });
    // }

    function fetchBankDetails(id) {
        $('.bg-text').show();
        $.ajax({
            url: "fetch/bank/detail",
            data: {
                user_id: id
            },
            type: 'POST'
        }).done(function(data) {
            $('.bg-text').hide();
            if (data.success == true) {
                alert(data.message);
                console.log(data);
                console.log(data.data);
                console.log(data.data.name);
                $("#full_name").text(data.data.name)
                $("#bank_name").text(data.data.bank_name)
                $("#branch_name").text(data.data.branch_name + "(" + data.data.branch_code + ")")
                // $("#bank_branch_code").text(data.data.branch_code)
                $("#bank_account_number").text(data.data.account_number)
                $("#bank_account_status").text(data.data.emp_status == 0 ? "שכיר" : data.data.emp_status == 1 ?
                    " עוסק פטור" : "עוסק מורשה/ חברה בע״מ")
                $("#bank-deatail").toggle();
            } else {
                alert(data.message);
            }
        });
    }

    function closeModal(id) {
        $("#" + id).hide();
    }
</script>
