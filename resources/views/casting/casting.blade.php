@extends('layouts.layout')
@section('content')
    <div id="casting">
        <div class="row mt-30">
            @foreach ($events as $event)
                <div class="col-lg-7 col-10  mx-auto mb-5">
                    <div class="card p-4">
                        <div class="card-body">
                            <div class="row " style="width: 100%;margin: 0px;">
                                <div class="col-lg-12 text-center">
                                    <h2><b>{{ $event['name'] }}</b> </h2>
                                </div>
                                <div class="col-lg-12 text-center">
                                    <?php date_default_timezone_set('Europe/Rome'); ?>
                                    <h3 style="color: #da6363; ">
                                        <b>{{ date('d.m.Y', strtotime('+1 hours', $event['date'])) }} </b>
                                    </h3>
                                </div>
                                <div class="col-lg-6 text-end mobileUserBtn">
                                    <form method="post" action="{{ route('users-event') }}">
                                        @csrf
                                        <input type="hidden" value="{{ $event['event_id'] }}" name="event_id" />
                                        <h3><b><button style="all: unset;" type="submit">בקשות משתמשים <i
                                                        class="fa fa-user" aria-hidden="true"></i></button>
                                            </b> </h3>
                                    </form>
                                </div>
                                <div class="col-lg-6 text-start mobileUserBtn">
                                    <form method="post" action="{{ route('edit-event') }}">
                                        @csrf
                                        <input type="hidden" value="{{ $event['event_id'] }}" name="event_id" />
                                        <h3><b><button style="all: unset;" type="submit">עריכה<i
                                                        class="fa fa-edit"></i></button> </b> </h3>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endsection
