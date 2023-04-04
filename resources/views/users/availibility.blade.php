@extends('layouts.layout')
@section('content')
<div class="row mt-30">
    <div class="col-lg-7 col-10  mx-auto mb-5 text-center">
        <input type="date" id="user-avaibility" class="date" value="<?php echo date('Y-m-d'); ?>" name="user-avaibility">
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
                                    <img width="100%" src="{{ $user_available['imageUrl'] }}" />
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
                                <div class="user_detail onLine">
                                    <div>{{ $user_available['phone'] }} </div> : <div>
                                        טלפון </div>
                                </div> <br>

                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
