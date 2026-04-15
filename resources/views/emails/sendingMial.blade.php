<!DOCTYPE html>
<html>
<head>
    <title>Conference Room booking notification</title>
</head>
<body>
    <p>Hello {{ $booking->requester}},</p>

    <p style="background:rgb(160, 212, 183);padding:5px;margin-bottom:10px">@if ($booking->status=='pending')
        Thank you for your request! @endif Your request Status is <strong>{{ $booking->status }}</strong> for now.</p>

    @if ($booking->status=='pending')
        <hr>
        <p><strong>Please</strong> Wait for further notifications. Hope your request will be approved soon</p>
        <p><strong>Booking room No</strong> {{$booking->room->room_no}} at {{$booking->room->floor->floor_no}} & date for: {{date('F d, Y',strtotime($booking->booking_date))}} </p>
    @endif

    <br> <br>

    <p style="background:rgb(160, 212, 183);padding:5px;margin-bottom:10px">Best regards, <br>
    Conference booking team <br>
    palmal Group of Industries</p>
</body>
</html>
