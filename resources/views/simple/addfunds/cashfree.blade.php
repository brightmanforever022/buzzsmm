<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cashfree Checkout</title>
    <script src="https://sdk.cashfree.com/js/v3/cashfree.js"></script>
</head>
<body>
    <script>
        // Initialize Cashfree
        const cashfree = Cashfree({
            mode: "production",
        });

        window.onload = function() {
            let checkoutOptions = {
                paymentSessionId: "{{ $paymentSessionId }}",
                redirectTarget: "_self",
            };
            cashfree.checkout(checkoutOptions);
        };
    </script>
</body>
</html>