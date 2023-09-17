@extends('layouts.layout')
@section('content')
    <div class="row mt-30">
        <div class="col-lg-8 col-10  mx-auto mb-5" id="">
            <ul class="nav sub-nav nav-pills justify-content-center">
                <li class="active dark_background"><a style="color:#fff !important;" data-toggle="pill"
                        href="#joined_users">משתמשים </a></li>
                <li class=" dark_background"><a style="color:#fff !important;" data-toggle="pill" href="#payments">ממתין
                        לתשלום</a></li>
                <li class=" dark_background"><a style="color:#fff !important;" data-toggle="pill" href="#payed">שולם</a>
                </li>
            </ul>
            <div class="tab-content">
                <div id="joined_users" class="tab-pane active ">
                    @include('users.types.acceptedUsers')
                </div>
                <div id="payments" class="tab-pane ">
                    @include('users.types.pendingUsers')
                </div>
                <div id="payed" class="tab-pane ">
                    @include('users.types.paidUsers')
                </div>
            </div>
        </div>

    </div>
@endsection
