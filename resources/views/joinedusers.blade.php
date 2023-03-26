<!DOCTYPE html>
<html lang="en">
<head>
  <title>Joined User</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
 <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>

</head>
<style>
@font-face {
    font-family: "Noto";
    src: url('noto.ttf');
    
}
body {
font:normal 14px Noto;
dir:rtl;
}
</style>
<body>

<div class="container">
  <h2 style="text-align:center">Users</h2>         
  <table  style="width:100%;border-spacing: 0px;" class="table">
    <thead style="background:#000;color:#fff;height: 30px;">
      <tr>
        <th style="padding-left: 10px;width:15%;text-align:left;background:#000;color:white " >Name</th>
        <th style="width:15%;text-align:left;padding-left: 10px;background:#000;color:white">DOB</th> 
        <th style="width:10%;text-align:left;padding-left: 10px;background:#000;color:white">City</th>
        <th style="width:10%;text-align:left;padding-left: 10px;background:#000;color:white">Height</th>
        <th style="width:10%;text-align:left;padding-left: 10px;background:#000;color:white">Gender</th>
        <th style="width:5%;text-align:left;padding-left: 10px;background:#000;color:white">Shirt</th>
        <th style="width:5%;text-align:left;padding-left: 10px;background:#000;color:white">Short</th>
        <th style="width:5%;text-align:left;padding-left: 10px;background:#000;color:white">Shoes</th>
        <th style="width:13%;text-align:left;padding-left: 10px;background:#000;color:white">Title</th>
        <th style="width:10%;text-align:left;padding-left: 10px;background:#000;color:white">Coupon </th>
        <th style="width:10%;text-align:left;padding-left: 10px;background:#000;color:white">Image </th>
      </tr>
    </thead>
    <tbody>
        @foreach($joined_user as $joined_user)
       <!--foreach($data['joined_user'] as $joined_user)-->
     <tr style="height:30px;">
        <td class="hebrew"  style="padding-left: 10px;">{{$joined_user['name']}}</td>
        <?php
            $dob =  date('d-m-Y',$joined_user['birth']);
            $date = new DateTime($dob);
            $now = new DateTime();
            $interval = $now->diff($date);
            $payment_type = explode("_",$joined_user['paymentType']);
            $payment = (isset($payment_type[1]))? $payment_type[1] : '';
        ?>
        <td style="padding-left: 10px;">{{$dob }}</td>
        <td style="padding-left: 10px;">{{$joined_user['city']}}</td>
        <td style="padding-left: 10px;">{{$joined_user['height']}}</td>
        <td style="padding-left: 10px;">{{$joined_user['gender']}}</td>
        <td style="padding-left: 10px;">{{$joined_user['shirt']}}</td>
        <td style="padding-left: 10px;">{{$joined_user['short']}}</td>
        <td style="padding-left: 10px;">{{$joined_user['shose']}}</td>
        <td style="padding-left: 10px;">{{$joined_user['custom_name']}}</td>
        <td style="padding-left: 10px;">{{$payment }}</td>
         <td style="padding-left: 10px;" target="__blank"><a href="{{ $joined_user['imageUrl'] }}">View</a> </td>
        
    </tr>
    @endforeach

        
    </tbody>
  </table>
</div>

</body>
</html>
