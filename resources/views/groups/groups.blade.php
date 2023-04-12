@extends('layouts.layout')
@section('content')
    <div class="row mt-30">
        <div class="col-lg-8 col-10  mx-auto mb-5" id="">
            <ul class="nav sub-nav nav-pills justify-content-center">
                <li class="active dark_background"><a style="color:#fff !important;" data-toggle="pill" href="#group_list">List
                    </a></li>
                <li class="dark_background"><a style="color:#fff !important;" data-toggle="pill"
                        href="#group_create">יצירת קבוצה</a></li>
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
        <div class="modal fade" id="group-view-modal" role="dialog">
            <div class="modal-dialog modal-sm">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title">רשימת משתמשים</h4>
                        <button style="all: unset;font-size: 30px;cursor: pointer;" type="button" class="close"
                            onclick="closeModel('group-view-modal')">&times;</button>
                    </div>
                    <div id="user_list" class="modal-body">

                    </div>
                    <div class="modal-footer">
                        <button style="color:#000 !important;" type="button" class="btn btn-default"
                        onclick="closeModel('group-view-modal')">אישור</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
<script>
    function openGroupView(group) {
        $('.bg-text').show();
        $.ajax({
            url: "/groups/users",
            data: {
                'group': group
            },
            type: 'POST'
        }).done(function(data) {
            if (data.success == true) {
                $("#group-view-modal").modal('toggle');
                $("#user_list").html("");
                $("#user_list").html(data.data);
            } else {
                alert(data.message);
            }
            $('.bg-text').hide();
        });
    }

    function deleteGroupUser(userId, group) {
        $('.bg-text').show();
        $.ajax({
            url: "/delete/groups/users",
            data: {
                'group': group,
                'userId': userId
            },
            type: 'POST'
        }).done(function(data) {
            if (data.success == true && data.type == 'delete') {
                $("#group_list").html("");
                $("#group_list").html(data.data);
                $("#group-view-modal").modal('hide');
            } else if (data.success == true) {
                $("#user_list").html("");
                $("#user_list").html(data.data);
            }
            $('.bg-text').hide();
            alert(data.message);

        });
    }
</script>
