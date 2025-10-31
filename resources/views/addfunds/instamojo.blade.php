<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Instamojo Payment</title>
</head>
<body>
    <h2>Make a Payment</h2>

    <form action="{{ route('payment.create') }}" method="POST">
        @csrf
        <input type="text" name="name" placeholder="Your Name" required>
        <input type="email" name="email" placeholder="Your Email" required>
        <input type="number" name="amount" placeholder="Amount" required>
        <button type="submit">Pay Now</button>
    </form>

    @if(session('error'))
        <p style="color: red">{{ session('error') }}</p>
    @endif

    @if(session('success'))
        <p style="color: green">{{ session('success') }}</p>
    @endif
</body>
</html>
