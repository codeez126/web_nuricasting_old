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

    body {
        font: normal 14px Noto;
        direction: rtl;
    }
</style>

<body>

    <div class="container">
        <h2 style="text-align:center">{{$event['name']}}</h2>
        <table style="width:100%;border-spacing: 0px;" class="table">
            <thead style="background:#000;color:#fff;">
                <tr>
                    <th style="width:15%;text-align:right;padding-left: 10px;background:#000;color:white;">שם מלא</th>
                    <th style="width:10%;text-align:right;padding-left: 10px;background:#000;color:white;">מגדר</th>
                    <th style="width:5%;text-align:right;padding-left: 10px;background:#000;color:white;">מידת חולצה</th>
                    <th style="width:6%;text-align:right;padding-left: 10px;background:#000;color:white;">מידת מכנסיים
                    </th>
                    <th style="width:6%;text-align:right;padding-left: 10px;background:#000;color:white;">מידת נעליים
                    </th>                  
                    <th style="width:10%;text-align:right;padding-left: 10px;background:#000;color:white;">גובה</th>
                    <th style="width:10%;text-align:right;padding-left: 10px;background:#000;color:white;">תמונה</th>
                    {{-- <th style="width:15%;text-align:left;padding-left: 10px;background:#000;color:white;">DOB</th>
        <th style="width:10%;text-align:left;padding-left: 10px;background:#000;color:white;">City</th> --}}
                    {{-- <th style="width:13%;text-align:left;padding-left: 10px;background:#000;color:white;">Title</th>
        <th style="width:10%;text-align:left;padding-left: 10px;background:#000;color:white;">Price</th> --}}

                </tr>
            </thead>
            <tbody>
                @foreach ($usersFromEvent as $userFromEvent)
                    <?php
                    $dob = date('Y-m-d', $userFromEvent['birth']);
                    
                    ?>
                    <tr style="height:30px;">
                        <td style="padding-left: 10px;text-align:right;">{{ $userFromEvent['name'] }}</td>
                        <td style="padding-left: 10px;text-align:right;">{{ $userFromEvent['gender'] }}</td>
                        <td style="padding-left: 10px;text-align:right;">{{ $userFromEvent['shirt'] }}</td>
                        <td style="padding-left: 10px;text-align:right;">{{ $userFromEvent['short'] }}</td>
                        <td style="padding-left: 10px;text-align:right;">{{ $userFromEvent['shose'] }}</td>
                        <td style="padding-left: 10px;text-align:right;">{{ $userFromEvent['height'] }}</td>
                        <td style="padding-left: 10px;text-align:right;"><img width="100" src="{{ $userFromEvent['imageUrl'] }}"></td>
                        {{-- <td style="padding-left: 10px;">{{ $dob }}</td>
                        <td style="padding-left: 10px;">{{ $userFromEvent['city'] }}</td>
                        <td style="padding-left: 10px;">{{ $userFromEvent['custom_name'] }}</td>
                        <td style="padding-left: 10px;">
                            {{ isset($userFromEvent['price']) ? $userFromEvent['price'] : 0 }}</td> --}}
                    </tr>
                @endforeach


            </tbody>
        </table>
    </div>

</body>

</html>
