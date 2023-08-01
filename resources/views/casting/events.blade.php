@if (sizeOf($events) > 0)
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
                        <div class="col-lg-4 text-center mobileUserBtn cursor-pointer">
                            <a class="nav-link" href="{{ route('users-event', $event['event_id']) }}">בקשות
                                משתמשים<i class="fa fa-user" style="margin-left: 10px;" aria-hidden="true"></i></a>
                        </div>
                        <div class="col-lg-4 text-center mobileUserBtn cursor-pointer">
                            <a class="nav-link" href="{{ route('edit-event', $event['event_id']) }}">עריכה<i
                                    class="fa fa-edit" style="margin-left: 10px;" aria-hidden="true"></i></a>
                        </div>
                        <div class="col-lg-4 text-center mobileUserBtn" style="align-self: center;font-weight:700;">
                            {{ $event['status'] == 'active' ? 'פעיל' : ($event['status'] == 'complete' ? 'הסתיים' : 'מוקפא') }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
@else
    <div class="col-lg-7 col-10  mx-auto mb-5">
        <div class="card p-4">
            <div class="card-body">
                <div class="row " style="width: 100%;margin: 0px;">
                    <div class="col-lg-12 text-center">
                        <h2><b>No Event Found</b> </h2>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endif
