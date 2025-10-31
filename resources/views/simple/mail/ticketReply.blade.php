<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ticket Reply Details</title>

    <!-- Bootstrap CSS CDN -->
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">

    <!-- jQuery CDN -->
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>

    <!-- Bootstrap JS CDN -->
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.bundle.min.js"></script>
</head>

<body>
    <!-- Your content goes here -->
    <div class="container">
        <h2 class="my-4">Ticket Reply From Admin</h2>
        <hr />
        <div class="my-1">
            <p class="text-dark">Ticket Id:- <span class="text-gray-800">{{ $content['ticket_id'] }}</span></p>
            <p class="text-dark">Subject:- <span class="text-gray-800">{{ $content['ticket_subject'] }}</span></p>
            <p class="text-dark">Admin Reply:- <span class="text-gray-800">{{ $content['admin_message'] }}</span></p>
        </div>
    </div>
</body>

</html>
