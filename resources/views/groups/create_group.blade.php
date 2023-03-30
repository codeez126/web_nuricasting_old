<form class="createGroup">
    @csrf
    <div class="row mt-30">
        <div class="col-lg-10 col-10 mx-auto mb-5">
            <div class="row">
                <div class="col-lg-10 mb-1 mx-auto">
                    <input type="text" placeholder="Enter Group Name" required dir="rtl"
                        name="group_name" class="form-control" />
                </div>
            </div>
            <div class="row">
                <div class="col-lg-10 mb-1 mx-auto">
                    @foreach ($users as $user)
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox"
                            value="{{$user['id']}}" name="users[]">
                        <label class="form-check-label" for="flexCheckDefault">
                            {{$user['name']}}
                        </label>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
    <div class="mx-auto text-center">
        <button style="color:#ebe3e3 !important;" type="submit" class="btn btn-default dark_background">Done</button>
    </div>
</form>
