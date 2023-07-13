<!DOCTYPE html>
<html lang="en">
<head>
  <title> Users Request</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
 
</head>
<style>
    @font-face {
  font-family: 'Firefly';
  font-style: normal;
  font-weight: normal;
  src: url(/Firefly.ttf) format('truetype');
}
</style>
<body>

<div class="container">
  <h2 style="text-align:center">Paid Users</h2>         
  <table  style="width:100%;border-spacing: 0px;" class="table">
    <thead style="background:#000;color:#fff;">
      <tr>
        <th style="width:15%;text-align:left;padding-left: 10px;background:#000;color:white;">Name</th>
        <th style="width:15%;text-align:left;padding-left: 10px;background:#000;color:white;">DOB</th>
        <th style="width:10%;text-align:left;padding-left: 10px;background:#000;color:white;">City</th>
        <th style="width:10%;text-align:left;padding-left: 10px;background:#000;color:white;">Height</th>
        <th style="width:10%;text-align:left;padding-left: 10px;background:#000;color:white;">Gender</th>
        <th style="width:5%;text-align:left;padding-left: 10px;background:#000;color:white;">Shirt</th>
        <th style="width:6%;text-align:left;padding-left: 10px;background:#000;color:white;">Short</th>
        <th style="width:6%;text-align:left;padding-left: 10px;background:#000;color:white;">Shoes</th>
        <th style="width:13%;text-align:left;padding-left: 10px;background:#000;color:white;">Title</th>
        <th style="width:10%;text-align:left;padding-left: 10px;background:#000;color:white;">Price</th>
         <th style="width:10%;text-align:left;padding-left: 10px;background:#000;color:white;">Image</th>
      </tr>
    </thead>
    <tbody>
        @foreach($usersFromEvent as $userFromEvent)
        <?php
            $dob =  date('Y-m-d',$userFromEvent['birth']);
    
        ?>
     <tr style="height:30px;">
        <td style="padding-left: 10px;">{{$userFromEvent['name']}}</td>
        <td style="padding-left: 10px;">{{$dob }}</td>
        <td style="padding-left: 10px;">{{$userFromEvent['city']}}</td>
        <td style="padding-left: 10px;">{{$userFromEvent['height']}}</td>
        <td style="padding-left: 10px;">{{$userFromEvent['gender']}}</td>
        <td style="padding-left: 10px;">{{$userFromEvent['shirt']}}</td>
        <td style="padding-left: 10px;">{{$userFromEvent['short']}}</td>
        <td style="padding-left: 10px;">{{$userFromEvent['shose']}}</td>
        <td style="padding-left: 10px;">{{$userFromEvent['custom_name']}}</td>
        <td style="padding-left: 10px;">{{isset($userFromEvent['price'])?$userFromEvent['price']:0}}</td>
        <td style="padding-left: 10px;"><img width="100" src="{{$userFromEvent['imageUrl']}}"></td>
        
    </tr>
    @endforeach

        
    </tbody>
  </table>
</div>

</body>
</html>
