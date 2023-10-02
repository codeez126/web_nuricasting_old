@extends('layouts.layout')
@section('content')
    <form action="{{ url('home') }}" method="GET">
        <div class="col-lg-7 col-10 text-center mx-auto mt-3 mb-3" id="">
            <button type="submit" class="dark_background" style="color:#fff !important; padding: 5px 20px;"><i
                    style="font-size: 18px;" class="fa fa-search"></i></button>
            {{-- <button type="submit" style="border: none">
                <i class="fa fa-close" style="position: absolute;margin-top:-15px;margin-left:20px;cursor: pointer;"></i>
            </button> --}}
            <input type="text" class="" placeholder="search" name="search" id="search">
        </div>
    </form>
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
                                        <input type="hidden" name="user_id" id="user_id" value="{{ $user['id'] }}" />
                                        <button type="submit" style="all: unset">
                                            <i class="fa fa-times" style="color: #da6363; "aria-hidden="true"></i>
                                        </button>
                                    </form>
                                    &nbsp;
                                    <button onclick="acceptUser('{{ $user['id'] }}')" type="button" style="all: unset">
                                        <i class="fa fa-check" style="color: #2db12d;" aria-hidden="true"></i>
                                    </button>
                                </div>
                                <div>
                                    <button style="margin-top:20px" type="button" class="uer_title_btn addName"
                                        data-id="{{ $user['id'] }}"
                                        {{ isset($user['custom_name']) && $user['custom_name'] != '' ? '' : 'data-toggle=modal' }}
                                        data-target="#myModal">
                                        {{ isset($user['custom_name']) && $user['custom_name'] != '' ? $user['custom_name'] : 'Title' }}
                                    </button>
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
    </div>
@endsection
