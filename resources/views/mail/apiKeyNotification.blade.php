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
      <h2>{{ $content['site_name'] ?? 'Your Website' }} - API Key changed</h2>
    </div>
    <div class="content">
      <p>Hello <strong>{{ $content['username'] ?? 'User' }}</strong></p>
      <p>Your API key has been changed.</p>
      <p>If it was done by you, you may ignore this message. If not requested by you, change your account password and an API key immediately.</p>
      <p>Regards,<br>{{ $content['site_name'] ?? 'Team' }}</p>
    </div>
    <div class="footer">
      &copy; {{ date('Y') }} {{ $content['site_name'] ?? 'Team' }}. All rights reserved.
    </div>
  </div>
</body>
</html>
