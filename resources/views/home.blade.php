@extends('layouts.layout')
@section('content')
    <div id="casting">
        @include('users.users')
    </div>
@endsection
<script>
    function getCasting() {
        $('.bg-text').show();
        $.ajax({
            url: "/home/ajax",
            type: 'GET'
        }).done(function(data) {
            if (data.success) {
                $("#casting").html("");
                $("#casting").html(data.data);
            }
            else{
                alert(data.message);
            }
            $('.bg-text').hide();
        });
    }
</script>
