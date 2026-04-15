<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <meta name="x-apple-disable-message-reformatting">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Showroom Booking Notification</title>
</head>
<body style="margin:0; padding:0; background-color:#f4f4f4; font-family:Arial, Helvetica, sans-serif;">

  <table role="presentation" cellpadding="0" cellspacing="0" border="0" width="100%" style="background-color:#f4f4f4;">
    <tr>
      <td align="center" style="padding:0;">

        <!-- Main wrapper table (now full-width) -->
        <table role="presentation" cellpadding="0" cellspacing="0" border="0" width="100%" style="background-color:#ffffff; border-collapse:collapse;border: 2px solid #757761;">

          <!-- Header -->
          <tr>
            <td style="background-color:#757761; padding:25px; text-align:center;">
              <h1 style="margin:0; font-size:26px; color:#ffffff;">Showroom Booking Notification</h1>
            </td>
          </tr>

          <!-- Body content -->
          <tr>
            <td style="padding:40px 60px;">

              <p style="margin:0 0 20px 0; font-size:17px; color:#333333;">
                Dear Sirs/Madams,
              </p>

              <p style="margin:0 0 20px 0; font-size:16px; color:#333333;">
                You have received a new showroom booking request at
                <strong>{{ date('d/m/Y h:ia', strtotime($showroom_booking->created_at)) }}</strong>.
              </p>
              &nbsp;
              <!-- Calendar notice box -->
              <table role="presentation" width="100%" cellpadding="0" cellspacing="0">
                <tr>
                  <td style="background-color:#44CF6C; padding:20px; font-size:25px; color:black; border-radius:6px; text-align:center;">
                    Please double-click the attached file to update your calendar.
                  </td>
                </tr>
              </table>
              &nbsp;

              <!-- Booking info box -->
              <table role="presentation" width="100%" cellpadding="0" cellspacing="0">
                <tr>
                  <td style="background-color:#A9FDAC; padding:20px; font-size:15px; color:#333333; border-radius:6px;">
                    <strong>Booking requested By--<br>
                    <strong>Employee ID:</strong> {{ $showroom_booking->empId }}<br>
                    <strong>Contact No:</strong> {{ $showroom_booking->phone }}<br>
                    <strong>Email:</strong> {{ $showroom_booking->email }}
                  </td>
                </tr>
              </table>

              &nbsp;
              <!-- Visiting info box -->
              <table role="presentation" width="100%" cellpadding="0" cellspacing="0">
                <tr>
                  <td style="background-color:#EAB464; padding:20px; font-size:15px; color:#333333; border-radius:6px;">
                    <strong>Visiting Date:</strong> {{ date('d M, Y', strtotime($showroom_booking->visit_date)) }}
                  </td>
                </tr>
              </table>
              &nbsp;

              <!-- Other info -->
              <table role="presentation" width="100%" cellpadding="0" cellspacing="0" >
                <tr>
                  <td style="font-size:15px; color:#333333; line-height:1.7;">
                    <strong>Buyer:</strong> {{ $showroom_booking->buyer->name }} <br>
                    <strong>Contact Person:</strong> {{ $showroom_booking->contact_person }} <br>
                    <strong>Booked By:</strong> {{ $showroom_booking->booked_by }} <br>
                    <strong>Categories:</strong> {{ $showroom_booking->categories->pluck('name')->implode(', ') }} <br>
                    <strong>Request Type:</strong> {{ $showroom_booking->request_types->pluck('name')->implode(', ') }} <br>
                    <strong>Setup Needed:</strong> {{ $showroom_booking->space_setups->pluck('name')->implode(', ') }} <br>
                    <strong>Hospitalities:</strong> {{ $showroom_booking->hospitalities->pluck('name')->implode(', ') }} <br>
                    <strong>Preferred Studio:</strong> {{ $showroom_booking->preferred_studio }} <br>
                    <strong>Location:</strong> {{ $showroom_booking->location }}
                  </td>
                </tr>
              </table>

               &nbsp; &nbsp;
              <!-- Footer -->
              <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="margin-top:30px;">
                <tr>
                  <td style="background-color:#d8e9b2; padding:20px; border-radius:6px; text-align:left;">
                    <p style="margin:0; font-size:14px; color:#333333;">
                      <strong>Best regards,</strong><br>
                      <span style="color:#007b5e;">Showroom Booking Team</span><br>
                      <small style="color:#555555;">Palmal Group of Industries</small>
                    </p>
                  </td>
                </tr>
              </table>

            </td>
          </tr>

          <!-- Bottom bar -->
          <tr>
            <td style="background-color:#757761; padding:15px; text-align:center; color:#ffffff; font-size:12px;">
              &copy; {{ date('Y') }} Palmal Group of Industries. All rights reserved.
            </td>
          </tr>
        </table>

      </td>
    </tr>
  </table>
</body>
</html>
