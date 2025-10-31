<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>{{ $content['site_name'] ?? 'New Ticket Created' }}</title>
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
      letter-spacing: 0.5px;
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

    .email-table {
      margin-top: 20px;
      width: 100%;
      border-collapse: collapse;
    }

    .email-table th, .email-table td {
      text-align: left;
      padding: 12px;
      border-bottom: 1px solid #eaeaea;
      font-size: 14px;
    }

    .email-table th {
      background: #f2f4f8;
      color: #555;
    }

    .email-footer {
      background: #f8f8f8;
      padding: 20px;
      text-align: center;
      font-size: 13px;
      color: #777;
    }

    .btn {
      margin-top: 25px;
      display: inline-block;
      background-color: #0d6efd;
      color: #fff;
      padding: 10px 20px;
      border-radius: 6px;
      text-decoration: none;
      font-weight: 500;
    }

    @media (max-width: 600px) {
      .email-body, .email-footer, .email-header {
        padding: 20px;
      }

      .email-header h1 {
        font-size: 20px;
      }
    }
  </style>
</head>
<body>
  <div class="email-wrapper">
    <!-- Header -->
    <div class="email-header">
      <h1>New Ticket Details</h1>
    </div>

    <!-- Body -->
    <div class="email-body">
      <h2>Hello {{ $content['site_name'] ?? 'Admin' }},</h2>
      <p>We're writing to notify you about a new ticket. Here are the details of your recent ticket submission:</p>

      <table class="email-table">
        <tr>
          <th>ID</th>
          <td>{{ $content['id'] }}</td>
        </tr>
        <tr>
          <th>Member</th>
          <td>{{ $content['member'] }}</td>
        </tr>
        <tr>
          <th>Topic</th>
          <td>{{ $content['topic'] }}</td>
        </tr>
        <tr>
          <th>Message</th>
          <td>{{ $content['message'] }}</td>
        </tr>
        <tr>
          <th>Date</th>
          <td>{{ $content['date'] ?? now()->format('Y-m-d H:i') }}</td>
        </tr>
      </table>
    </div>

    <!-- Footer -->
    <div class="email-footer">
      &copy; {{ date('Y') }} {{ $content['site_name'] ?? '' }}. All rights reserved.<br>
    </div>
  </div>
</body>
</html>
