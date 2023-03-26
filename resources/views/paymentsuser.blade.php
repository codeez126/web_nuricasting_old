<!DOCTYPE html>
<html lang="en">
<head>
  <title>Payment Users</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
 
</head>
<body>

<div class="container">
  <h2 style="text-align:center">Payment Users</h2>         
  <table  style="width:100%;border-spacing: 0px;" class="table">
    <thead style="background:#000;color:#fff;height: 30px;">
      <tr>
        <th style="width:15%;text-align:left;padding-left: 10px;background:#000;color:white;">Name</th>
        <th style="width:15%;text-align:left;padding-left: 10px;background:#000;color:white;">Event Name</th>
        <th style="width:15%;text-align:left;padding-left: 10px;background:#000;color:white;">DOB</th>
        <th style="width:10%;text-align:left;padding-left: 10px;background:#000;color:white;">City</th>
        <th style="width:10%;text-align:left;padding-left: 10px;background:#000;color:white;">Height</th>
        <th style="width:10%;text-align:left;padding-left: 10px;background:#000;color:white;">Gender</th>
        <th style="width:5%;text-align:left;padding-left: 10px;background:#000;color:white;">Shirt</th>
        <th style="width:5%;text-align:left;padding-left: 10px;background:#000;color:white;">Short</th>
        <th style="width:5%;text-align:left;padding-left: 10px;background:#000;color:white;">Shoes</th>
        <th style="width:15%;text-align:left;padding-left: 10px;background:#000;color:white;">Title</th>
        <th style="width:10%;text-align:left;padding-left: 10px;background:#000;color:white;">Price</th>
        <th style="width:10%;text-align:left;padding-left: 10px;background:#000;color:white;">Coupon</th>
        <th style="width:10%;text-align:left;padding-left: 10px;background:#000;color:white;">Image</th>
        
      </tr>
    </thead>
    <tbody>
        @foreach($payment_users as $payment_user)
     <tr style="height:30px;">
        <td style="padding-left: 10px;">{{$payment_user['name']}}</td>
        <td style="padding-left: 10px;">{{$payment_user['event_name']}}</td>
        <td style="padding-left: 10px;">{{$payment_user['dob'] }}</td>
        <td style="padding-left: 10px;">{{$payment_user['city']}}</td>
        <td style="padding-left: 10px;">{{$payment_user['height']}}</td>
        <td style="padding-left: 10px;">{{$payment_user['gender']}}</td>
        <td style="padding-left: 10px;">{{$payment_user['shirt']}}</td>
        <td style="padding-left: 10px;">{{$payment_user['short']}}</td>
        <td style="padding-left: 10px;">{{$payment_user['shose']}}</td>
        <td style="padding-left: 10px;">{{$payment_user['custom_name']}}</td>
        <td style="padding-left: 10px;">{{$payment_user['price']}}</td>
        <td style="padding-left: 10px;">{{$payment_user['payment_type']}}</td>
        <td style="padding-left: 10px;"><a href="{{$payment_user['img']}}" target="blank"> View</a></td>
    </tr>
    @endforeach

        
    </tbody>
  </table>
</div>

</body>
</html>
