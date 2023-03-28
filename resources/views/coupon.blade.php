@extends('layouts.layout')
@section('content')
<div id="menu4" class="tab-pane ">
    <form method="POST" class="addCoupon">
        @csrf
        <div class="row mt-30">
            <div class="col-lg-8 col-10 mx-auto mb-5">
                <div class="row">
                    <div class="col-lg-8  mb-1 mx-auto">
                        <input type="text" required placeholder="שם הקופון" id="coupon_name" name="coupon_name"
                            class="form-control" />
                    </div>
                    <div class="col-lg-8  mb-1 mx-auto">
                        <select style="text-align: right;background:#fff !important" required
                            placeholder="Coupon needed" id="coupon_type" name="coupon_type" class="form-control">
                            <option class="opt" value="0"> חינם </option>
                            <option class="opt" value="20">20%</option>
                            <option class="opt" value="50">50%</option>
                        </select>
                    </div>
                    <div class="col-lg-12  mb-1 ">
                        <div class="col-lg-8 mx-auto text-end ">
                            <div class="row">
                                <div class="col-lg-12 mt-2 text-center">
                                    <button type="submit" class="save">שמירה </button>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
    <div class="row">
        <div class="col-lg-8 col-10 mx-auto mb-5">
            <div class="row">
                <div class="col-lg-8  mb-1 mx-auto">
                    <table class="table">
                        <tbody>
                            @foreach ($coupons as $key => $coupon)
                                <?php $coupon_id = $coupon['coupon_id']; ?>
                                <tr id="coupon-{{ $coupon_id }}">
                                    <td>{{ $coupon['name'] }}</td>
                                    <td>{{ $coupon['coupon_type'] }}%</td>

                                    <td class="delIcon"><button style="all:unset;"
                                            onclick="deleteRow('<?php echo $coupon_id; ?>')"><i
                                                class="fa fa-trash-o"></i></button> </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
