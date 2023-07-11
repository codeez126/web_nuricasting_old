@extends('layouts.layout')
@section('content')
    <div id="casting">
        <div class="row text-center" style="width: 100%;margin: 0px;">
            <div class="col-lg-6 col-10  mx-auto">
                <select dir="rtl" id="castingFilter" style="padding: 6px 0px !important;" onchange="filter_casting()" name="status" class="price">
                    <option value="" disabled selected>בחר סטטוס</option>
                    <option value="active">פעיל </option>
                    <option value="complete">הסתיים</option>
                    <option value="hold">הקפאה</option>
                </select>
            </div>
        </div>
        <div class="row mt-30" id="casting-list">
            @include('casting.events')
        </div>
    </div>
    <script>
        $(document).ready(function() {
            $.ajaxSetup({
                headers: {
                    'x-csrf-token': $('meta[name="csrf-token"]').attr('content')
                }
            });
        });

        function filter_casting(id, event_id) {
            $('.bg-text').show();
            var e = document.getElementById("castingFilter");
            var value = e.value;
            var text = e.options[e.selectedIndex].text;
            $.ajax({
                url: "{{ route('castingFilter') }}",
                data: {
                    status: value
                },
                type: 'get'
            }).done(function(data) {
                $('.bg-text').hide();
                document.getElementById("casting-list").innerHTML = ""
                document.getElementById("casting-list").innerHTML = data.data;
            });
        }
    </script>
@endsection
