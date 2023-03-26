<div class="col-lg-7 col-10 filterUsers  mx-auto mb-3" id="">
    @foreach ($groups as $group)
        <div class="card mb-4 mt-4">
            <div class="card-body">
                <div class="row mb-2 justify-content-end pt-2"
                    style="width: 100%;margin: 0px;padding-bottom: 10px;">
                    <div class="col-lg-4 mobileUserView" style="align-self: center;">
                        <div>
                            <button type="button" onclick="deleteGroup('{{$group['id']}}')" data-id="{{ $group['id'] }}">
                                <i class="fa fa-trash" style="color: #da6363"></i>
                            </button>
                            {{-- <form class="deleteGroup" style="cursor: pointer;">
                                @csrf
                                <input type="hidden" name="group_id" id="group_id"
                                    value="{{ $group['id'] }}" />

                            </form> --}}
                        </div>
                    </div>
                    <div class="col-lg-8 text-end mobileUserDetail">
                        <div class="user_detail onLine">
                            <div> {{ $group['name'] }} </div>
                        </div> <br>
                        <div class="user_detail onLine">
                            <div>{{ sizeOf($group['users']) }} </div>
                        </div> <br>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
</div>
