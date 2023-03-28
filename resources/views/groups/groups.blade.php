@extends('layouts.layout')
@section('content')
    <div class="row mt-30">
        <div class="col-lg-8 col-10  mx-auto mb-5" id="">
            <ul class="nav sub-nav nav-pills justify-content-center">
                <li class="active dark_background"><a style="color:#fff !important;" data-toggle="pill" href="#group_list">List
                    </a></li>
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
@endsection
