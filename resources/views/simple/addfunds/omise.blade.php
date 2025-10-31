<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Sample 1: Simple Integration</title>
  <link rel="stylesheet" href="styles/examples.css">
</head>
<body>

  <div class="form">

    <h1>Example 1: Simple Integration</h1>
    <form name="checkoutForm" method="GET" action="/">
        <script>
            console.log("{{$public_key}}")
        </script>
        <script type="text/javascript" src="https://cdn.omise.co/omise.js"
                data-key="{{$public_key}}"
                data-image="https://cdn.omise.co/assets/dashboard/images/omise-logo.png"
                data-amount="99500"
                data-currency="thb"
                data-button-label="Pay now"
                data-frame-label="Example 1"
                data-submit-label="Checkout">
        </script>
    </form>

  </div>

</body>
</html>