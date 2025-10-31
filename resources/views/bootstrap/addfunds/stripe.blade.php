<!-- <!DOCTYPE html>
<html>
<head>
    <title>Stripe Elements Payment</title>
    <style>
        #card-element {
            border: 1px solid #ccc;
            padding: 10px;
            border-radius: 4px;
        }
    </style>
</head>
<body>
    <h2>Pay with Card</h2>

    @if(session('success'))
        <p style="color: green">{{ session('success') }}</p>
    @endif

    <form id="payment-form" action="{{ route('stripe.process') }}" method="POST">
        @csrf
        <div id="card-element"></div>
        <button type="submit">Pay Now</button>
        <div id="card-errors" role="alert" style="color: red;"></div>
    </form>

    <script src="https://js.stripe.com/v3/"></script>
    <script>
        const stripe = Stripe("pk_test_51KSbToSEd8tWSN3fGXnptO6EvervhLFjs7q7M5z7YB6R5Je362HAJ4hYdtOwKiMecMe9XYalyZYXrLEWToIe27m800QP61vlCD"); 
        const elements = stripe.elements();
        const card = elements.create('card');
        card.mount('#card-element');

        card.on('change', function(event) {
            const displayError = document.getElementById('card-errors');
            if (event.error) {
                displayError.textContent = event.error.message;
            } else {
                displayError.textContent = '';
            }
        });

        const form = document.getElementById('payment-form');
        form.addEventListener('submit', async function(event) {
            event.preventDefault();

            const {token, error} = await stripe.createToken(card);

            if (error) {
                document.getElementById('card-errors').textContent = error.message;
            } else {
                const hiddenInput = document.createElement('input');
                hiddenInput.setAttribute('type', 'hidden');
                hiddenInput.setAttribute('name', 'stripeToken');
                hiddenInput.setAttribute('value', token.id);
                form.appendChild(hiddenInput);

                form.submit();
            }
        });
    </script>
</body>
</html> -->

<!-- payment_type on click fetch STRIPE_KEY by ajax api calling -->

<form id="payment-form">
    @csrf
    <input type="hidden" name="currency" value="INR">
    <input type="hidden" name="amount" value="10">
    <div id="card-element"></div>
    <div id="card-errors" class="text-danger mt-2"></div>
    <button type="submit">Pay Now</button>
</form>

<script src="https://js.stripe.com/v3/"></script>

<script>
    const stripe = Stripe("pk_test_51KSbToSEd8tWSN3fGXnptO6EvervhLFjs7q7M5z7YB6R5Je362HAJ4hYdtOwKiMecMe9XYalyZYXrLEWToIe27m800QP61vlCD");
    const elements = stripe.elements();
    const card = elements.create('card');
    card.mount('#card-element');

    const form = document.getElementById('payment-form');

    form.addEventListener('submit', async (e) => {
        e.preventDefault();

        const {paymentMethod, error} = await stripe.createPaymentMethod({
            type: 'card',
            card: card,
        });

        if (error) {
            document.getElementById('card-errors').textContent = error.message;
            return;
        }

        const response = await fetch("{{ route('stripe.payment') }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value
            },
            body: JSON.stringify({
                payment_method: paymentMethod.id,
                currency: 'INR',
                amount: 10
            })
        });

        const result = await response.json();

        if (result.status === 'succeeded') {
            alert("Payment successful!");
        } else {
            alert("Payment failed or requires further action.");
        }
    });
</script>
