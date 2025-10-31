<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>{{ $content['ticket_subject'] ?? 'Ticket Reply' }}</title>
  <style>
    body {
      margin: 0;
      padding: 0;
      background: #ffffff;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      color: #333;
    }

    .email-wrapper {
      max-width: 640px;
      margin: 30px auto;
      background: #ffffff;
      border-radius: 10px;
      overflow: hidden;
      box-shadow: 0 3px 8px rgba(0, 0, 0, 0.05);
    }

    .email-header {
      background: linear-gradient(90deg, #0d6efd, #fd7e14);
      padding: 25px;
      text-align: center;
      color: #fff;
    }

    .email-header h1 {
      margin: 0;
      font-size: 24px;
      font-weight: 600;
    }

    .email-body {
      padding: 30px 25px;
    }

    .email-body h2 {
      font-size: 18px;
      margin-bottom: 15px;
      color: #333;
    }

    .email-body p {
      font-size: 15px;
      line-height: 1.6;
    }

    .email-body .message-box {
      background: #f2f4f8;
      padding: 15px;
      border-left: 4px solid #0d6efd;
      margin: 20px 0;
      border-radius: 4px;
    }

    .email-footer {
      background: #ffffff;
      padding: 20px;
      text-align: center;
      font-size: 13px;
      color: #777;
    }
  </style>
</head>
<body>
  <div class="email-wrapper">
    <!-- Header -->
    <div class="email-header">
      <h1>Ticket Reply</h1>
    </div>

    <!-- Body -->
    <div class="email-body">
      <h2>Hi,</h2>
      <p>Your ticket <strong>#{{ $content['ticket_id'] ?? 'N/A' }}</strong> has received a new reply from admin regarding:</p>
      <p><strong>Subject:</strong> {{ $content['ticket_subject'] ?? 'No subject' }}</p>

      <div class="message-box">
        <p><strong>Admin's Message:</strong></p>
        {!! $content['admin_message'] ?? '<p>No reply message found.</p>' !!}

      </div>

      <p>Please log in to your account to reply or view more details.</p>
    </div>

    <!-- Footer -->
    <div class="email-footer">
      &copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.
    </div>
  </div>
</body>
</html>
