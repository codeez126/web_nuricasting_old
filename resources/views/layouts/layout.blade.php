<?php
$active_tab = \Request::path();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <title>EVENT</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Laravel') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
    <script src="https://kit.fontawesome.com/6acfe58f19.js" crossorigin="anonymous"></script>
    <script src="/jquery.multiselect.js"></script>
    <html xmlns="http://www.w3.org/1999/xhtml" dir="ltr">
</head>
@include('layouts.css')

<body style="background-color: #e8e8e8;">

    <div class="bg-text">
        <div class="loader"></div>
    </div>
    <nav class="navbar navbar-expand-lg navbar-light mt-3">
        <!-- Navbar content -->
        {{-- Casting --}}
        {{-- <a class="navbar-brand" href="#">ליהוקים</a> --}}
        <button class="navbar-toggler mb-2" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavDropdown"
            aria-controls="navbarNavDropdown" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse justify-content-center" id="navbarNavDropdown">
            <ul class="navbar-nav">
                {{-- Users Data --}}
                <li class="nav-item light_background px-3 py-2 mx-2 mb-2 {{ $active_tab == 'data' ? 'active' : '' }}"
                    style="cursor: pointer;">
                    <a class="nav-link" href="{{ route('data') }}">נתונים</a>
                </li>
                {{-- Groups --}}
                <li class="nav-item light_background px-3 py-2 mx-2 mb-2 {{ $active_tab == 'groups' ? 'active' : '' }}"
                    style="cursor: pointer;">
                    <a class="nav-link" href="{{ route('groups') }}">התראה לקבוצה</a>
                </li>
                {{-- Coupon --}}
                <li class="nav-item light_background px-3 py-2 mx-2 mb-2 {{ $active_tab == 'coupons' ? 'active' : '' }}"
                    style="cursor: pointer;">
                    <a class="nav-link" href="{{ route('coupons') }}">קופונים</a>
                </li>
                {{-- User availability --}}
                <li class="nav-item light_background px-3 py-2 mx-2 mb-2 {{ $active_tab == 'availability' ? 'active' : '' }}"
                    style="cursor: pointer;">
                    <a class="nav-link" href="{{ route('user.available') }}">זמינות</a>
                </li>
                {{-- Casting --}}
                <li class="nav-item light_background px-3 py-2 mx-2 mb-2 {{ $active_tab == 'casting' ? 'active' : '' }}"
                    style="cursor: pointer;">
                    <a class="nav-link" href="{{ route('casting') }}">ליהוקים</a>
                </li>
                {{-- Add Casting --}}
                <li class="nav-item light_background px-3 py-2 mx-2 mb-2 {{ $active_tab == 'add/casting' ? 'active' : '' }}"
                    style="cursor: pointer;">
                    <a class="nav-link" href="{{ route('add.casting') }}">הוסף ליהוק</a>
                </li>
                {{-- User Authorization --}}
                <li class="nav-item light_background px-3 py-2 mx-2 mb-2 {{ $active_tab == 'home' ? 'active' : '' }}"
                    style="cursor: pointer;">
                    <a class="nav-link" href="{{ route('home') }}">אישור משתמשים</a>
                </li>
            </ul>
        </div>
    </nav>
    <div>
        @yield('content')
    </div>
    <script>
        $(document).ready(function() {
            $.ajaxSetup({
                headers: {
                    'x-csrf-token': $('meta[name="csrf-token"]').attr('content')
                }
            });
        });

        $(".rejectUser").on('submit', function(e) {
            $('.bg-text').show();
            e.preventDefault();
            var id = $('#user_id').val();

            $.ajax({
                url: "public/reject_user",
                data: {
                    id: id
                },
                type: 'POST'
            }).done(function(data) {
                $('.bg-text').hide();
                $("#user-" + id).hide();
                alert(data.msg);
            });
        });

        $(".createGroup").on('submit', function(e) {
            $('.bg-text').show();
            e.preventDefault();
            var id = $('#user_id').val();

            $.ajax({
                url: "/create/group",
                data: $(this).serialize(),
                type: 'POST'
            }).done(function(data) {
                $("#group_list").html("");
                $("#group_list").html(data.data);
                alert(data.message);
                $('.bg-text').hide();
            });
        });

        function deleteGroup(id) {
            $('.bg-text').show();
            $.ajax({
                url: "/delete/group",
                data: {
                    'group_id': id
                },
                type: 'POST'
            }).done(function(data) {
                $("#group_list").html("");
                $("#group_list").html(data.data);
                alert(data.message);
                $('.bg-text').hide();
            });
        }


        function acceptUser(id) {
            $('.bg-text').show();

            var data = $(".acceptUser").serialize();
            $.ajax({
                url: "public/accept_user",
                data: {
                    id: id
                },
                type: 'POST'
            }).done(function(data) {
                $('.bg-text').hide();
                if (data.error == '1') {

                } else {
                    $("#user-" + id).hide();
                }
                alert(data.msg);
            });
        }

        function paidToUser(event_id, user_id) {
            $('.bg-text').show();
            $.ajax({
                url: "public/paidToUser",
                data: {
                    event_id: event_id,
                    user_id: user_id
                },
                type: 'POST'
            }).done(function(data) {
                $('.bg-text').hide();
                $("#payment-" + event_id + '-' + user_id).hide();
                alert(data.msg);
            });
        }

        function askDocuments(event_id, user_id) {
            $('.bg-text').show();
            $.ajax({
                url: "public/askDocuments",
                data: {
                    event_id: event_id,
                    user_id: user_id
                },
                type: 'POST'
            }).done(function(data) {
                $('.bg-text').hide();
                //$("#payment-"+event_id+'-'+user_id).hide();
                alert(data.msg);
            });
        }

        function closeModel(id) {
            $("#" + id).modal('hide');
        }

        $('.addName').on('click', function() {
            var id = $(this).attr('data-id');
            $("#uid").val(id);
        });
        $(".UserName").on('submit', function(e) {
            $('.bg-text').show();
            e.preventDefault();
            var id = $('#uid').val();
            var name = $('#u_name').val();
            $("#myModal").hide();
            $.ajax({
                url: "public/custom_username",
                data: {
                    id: id,
                    name: name
                },
                type: 'POST'
            }).done(function(data) {
                alert(data.msg);
                location.reload();
            });
        });

        $(".addCoupon").on('submit', function(e) {
            $('.bg-text').show();
            e.preventDefault();
            var name = $('#coupon_name').val();
            var coupon_type = $('#coupon_type').find(":selected").val();
            $.ajax({
                url: "public/newcoupon",
                data: {
                    name: name,
                    coupon_type: coupon_type
                },
                type: 'POST'
            }).done(function(data) {
                var abc = "'" + data.data.coupon_id + "'";

                $('.table tbody').append('<tr id="coupon-' + data.data.coupon_id + '" ><td>' + data.data
                    .name + '</td><td>' + data.data.coupon_type +
                    '%</td><td class="delIcon"><button style="all:unset;" onclick="deleteRow(' + abc +
                    ')"><i class="fa fa-trash-o"></i></button> </td></tr>')
                $('#coupon_name').val('');
                alert(data.data.msg);
                $('.bg-text').hide();

            });

        });
    </script>
    <script>
        function deleteRow(id) {
            $('.bg-text').show();
            $.ajax({
                url: "public/delete_coupon",
                data: {
                    id: id
                },
                type: 'POST'
            }).done(function(data) {
                $('.bg-text').hide();
                $("#coupon-" + id).hide();
                alert(data.msg);
            });
        }

        function applySearch(type) {
            var search = "";
            if (type == 'accepted') {
                console.log("accepted got", $("#search_accepted").val());
                search = $("#search_accepted").val();
            } else if (type == 'paid') {
                console.log("paid got", $("#search_paid").val());
                search = $("#search_paid").val();
            } else {
                console.log("pending got", $("#search_pending").val());
                search = $("#search_pending").val();
            }
            console.log(search, ' search')
            if (search == '') {
                alert("Enter some text to search!");
                return false;
            }
            $('.bg-text').show();
            $.ajax({
                url: "data/search",
                data: {
                    type: type,
                    search: search
                },
                type: 'POST'
            }).done(function(data) {
                $('.bg-text').hide();
                if (data.success == true) {
                    if (type == 'accepted') {
                        $("#joined_users").html("");
                        $("#joined_users").html(data.data);
                    } else if (type == 'paid') {
                        $("#payed").html("");
                        $("#payed").html(data.data);
                    } else {
                        $("#payments").html("");
                        $("#payments").html(data.data);
                    }
                } else {
                    alert(data.message);
                }

            });
        }
    </script>
    <script>
        $("#user-avaibility").on("input", function() {
            var date = $(this).val();
            $('.bg-text').show();
            $.ajax({
                url: "public/get_user_available",
                data: {
                    date: date
                },
                type: 'POST'
            }).done(function(data) {
                $('.bg-text').hide();
                $('.userAvailableList').replaceWith(data.msg);

            });

        })
    </script>

    <script type="text/javascript">
        $('#dropdown').multiselect({
            columns: 1,
            placeholder: 'עיר',
            selectAll: false,
            search: true
        });
        $('#cities').multiselect({
            columns: 1,
            placeholder: 'עיר',
            selectAll: true,
            search: true
        });
        $('#users').multiselect({
            columns: 1,
            placeholder: 'בחר משתמש',
            selectAll: true,
            search: true
        });
        $('#groups').multiselect({
            columns: 1,
            placeholder: 'בחר משתמש',
            selectAll: true,
            search: true
        });
    </script>
    <script>
        $('select.filter').change(function() {
            var id = $('select.filter').val();
            if (id == '1') {
                $(".filter_url").attr("href", "public/joined_user_pdf");
            } else if (id == '2') {
                $(".filter_url").attr("href", "public/joined_paid_user_pdf");
            } else if (id == '3') {
                $(".filter_url").attr("href", "public/joined_unpaid_user_pdf");
            }

            $('.bg-text').show();
            $.ajax({
                url: "public/get_filter_user",
                data: {
                    id: id
                },
                type: 'POST'
            }).done(function(data) {
                $('.bg-text').hide();

                $(".filterUsers").html(data.msg);
                // alert(data.msg);
            });

        });
    </script>
</body>

</html>
