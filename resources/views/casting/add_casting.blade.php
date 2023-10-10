@extends('layouts.layout')
@section('content')
    <form method="POST" action="{{ route('newevent') }}"">
        @csrf
        <div class="row mt-30">
            <div class="col-lg-10 col-10 mx-auto mb-5">
                <div class="row">
                    <div class="col-lg-7  mb-1 mx-auto">
                        <input type="text" placeholder="שם הליהוק " required name="event_name" class="form-control" />
                    </div>
                    <div class="col-lg-7  mb-1 mx-auto">
                        <input type="date" style="text-align:right;" required name="date" placeholder="תאריך "
                            class="form-control" />
                    </div>
                    <div class="col-lg-7  mb-1 mx-auto">
                        <div class="row">
                            
                            <div class="col-9">
                                <input type="date" style="text-align:right;" required name="payment_date"
                                    placeholder="תאריך " class="form-control" />
                            </div>
                            <div class="col-3 align-self-center" style="text-align:right;">
                                תאריך צפי לתשלום:
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-7 mb-1 mx-auto">
                        <input type="text" style="text-align:right;" required name="creater_name" placeholder="מנהל הליהוק"
                            class="form-control" />
                    </div>
                    <div class="col-lg-7 mb-1 mx-auto">
                        <input type="text" style="text-align:right;" required name="free_text" placeholder="שעה "
                            class="form-control" />
                    </div>
                    <div class="col-lg-7 mb-1 mx-auto">
                        <input type="text" name="pickup_info" required placeholder="פרטי איסוף " class="form-control" />
                    </div>
                    <div class="col-lg-7 mb-1 mx-auto">
                        <input type="text" name="fuel_info" required placeholder="פרטי דלק " class="form-control" />
                    </div>
                    <div class="col-lg-7 mb-1 mx-auto">
                        <input type="text" name="additional_info" required placeholder="מידע נוסף"
                            class="form-control" />
                    </div>
                    <div class="col-lg-12 bg-white mb-1 ">
                        <div class="col-lg-8 mx-auto text-end ">
                            <span class="notifyTo">שליחת התראות</span>
                        </div>
                        <div class="col-lg-12 mb-2 mx-auto text-end btns">
                            <div class="row">
                                <div class="col-lg-2">
                                    <input type="number" step=".1" name="to_height" placeholder="עד גובה "
                                        class="form-control input" />
                                </div>
                                <div class="col-lg-2">
                                    <input type="number" step=".1" name="height" placeholder="מ-גובה "
                                        class="form-control input" />
                                </div>
                                <div class="col-lg-2">
                                    <select class="form-control" name="gender">
                                        <option value="Gender" disabled selected>מגדר </option>
                                        <option value="נקבה">נקבה</option>
                                        <option value="זכר">זכר</option>
                                    </select>
                                </div>
                                <div style="text-align:left !important" class="col-lg-2 dropdown_cities">
                                    <select class="form-control" id="cities" multiple name="city[]">
                                        <option value="City" disabled selected>עיר</option>
                                        @foreach ($cites as $city)
                                            <option value="{{ $city }}">{{ $city }}</option>
                                        @endforeach

                                    </select>
                                </div>
                                <div class="col-lg-2">
                                    <input type="number" placeholder="עד גיל" name="to_age" class="form-control input" />
                                </div>
                                <div class="col-lg-2">
                                    <input type="number" placeholder="מ-גיל" name="age" class="form-control input" />
                                </div>
                            </div>
                            <div class=" row justify-content-end mt-2">
                                <div class="col-lg-2">
                                    <button type="button" class=" input form-control" data-id="" data-toggle="modal"
                                        data-target="#userListSearch"> רשימת משתמשים </button>
                                </div>
                                <div class="col-lg-2">
                                    <button type="button" class=" input form-control" data-id=""
                                        data-toggle="modal" data-target="#groupListSearch"> רשימת קבוצות </button>
                                </div>

                            </div>
                        </div>
                    </div>
                    <div class="col-lg-12  mb-1 ">
                        <div class="col-lg-8 mx-auto text-end ">
                            <div class="row">
                                <div class="col-lg-6 text-start">
                                    <button class="save">פרסם</button>
                                </div>
                                <div class="col-lg-6 text-right">
                                    <input type="number" Placeholder="מחיר" required name="price" class="price" />
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>


        </div>
        <div class="modal fade" id="userListSearch" role="dialog">
            <div class="modal-dialog modal-sm">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title">רשימת משתמשים</h4>
                        <button style="all: unset;font-size: 30px;" type="button" class="close"
                            data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body">
                        <select class="form-control" name="users[]" multiple id="users">
                            @foreach ($accepted_user as $user)
                                <option value="{{ $user['id'] . '~~' . $user['token'] }}">
                                    {{ $user['name'] }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="modal-footer">
                        <button style="color:#000 !important;" type="button" class="btn btn-default"
                            data-dismiss="modal">אישור</button>
                    </div>
                </div>
            </div>
        </div>
        <div class="modal fade" id="groupListSearch" role="dialog">
            <div class="modal-dialog modal-sm">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title">רשימת קבוצות</h4>
                        <button style="all: unset;font-size: 30px;" type="button" class="close"
                            data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body">
                        <select class="form-control" name="groups[]" multiple id="groups">
                            @foreach ($groups as $group)
                                <option value="{{ $group['id'] }}">
                                    {{ $group['name'] }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="modal-footer">
                        <button style="color:#000 !important;" type="button" class="btn btn-default"
                            data-dismiss="modal">אישור</button>
                    </div>
                </div>
            </div>
        </div>
    </form>
@endsection
