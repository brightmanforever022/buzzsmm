<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8" />
  <style>
    body { font-family: 'Segoe UI', Tahoma, sans-serif; background: #f7f7f7; color: #333; padding: 20px; }
    .card { background: #fff; padding: 20px; border-radius: 10px; max-width: 600px; margin: auto; }
    .header { background: linear-gradient(90deg, #0d6efd, #fd7e14); color: #fff; padding: 15px; text-align: center; border-radius: 10px 10px 0 0; }
    .content { padding: 20px; }
    .footer { font-size: 12px; color: #888; text-align: center; margin-top: 20px; }
  </style>
</head>
<body>
  <div class="card">
    <div class="header">
      <h2>Password Reset</h2>
    </div>
    <div class="content">
      <p>Hello <strong>{{ $content['username'] ?? 'User' }}</strong>,</p>
      <p>Your password has been reset. Here is your new password:</p>
      <p><strong style="font-size: 18px;">{{ $content['message'] ?? '[password]' }}</strong></p>
      <p>Please log in and change it as soon as possible for your security.</p>
      <p>Regards,<br>{{ $content['site_name'] ?? 'Team' }}</p>
    </div>
    <div class="footer">
      &copy; {{ date('Y') }} {{ $content['site_name'] ?? '' }}. All rights reserved.
    </div>
  </div>
</body>
</html>
