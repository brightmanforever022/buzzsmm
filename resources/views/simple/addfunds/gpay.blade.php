<html>
    <head>
        <title></title>
    </head>
    <body>
        <div id="google-pay-button" onclick="onGooglePayButtonClicked()">
            <button type="button" aria-label="Buy with GPay" id="gpay-button-online-api-id" class="gpay-card-info-container black long en border-inset">
                <div class="gpay-card-info-animation-container black border-inset gpay-card-info-animation-container-fade-out">
                    <div class="gpay-card-info-placeholder-container">
                        <div class="gpay-card-info-animation-gpay-logo black"></div>
                        <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" direction="ltr" height="36px" width="130px">
                            <style>@import url(//fonts.googleapis.com/css?family=Google+Sans_old:500)</style>
                            <line x1="2" y1="10.5" x2="2" y2="29.5" style="stroke: #5F6368; stroke-width:2"></line>
                            <image x="11" y="6" width="37.5" height="29" preserveAspectRatio="none" xlink:href="https://www.gstatic.com/images/icons/material/system/1x/payment_white_36dp.png"></image>
                            <text x="52" y="25.5" class="small" style="font: 15px 'Google Sans', sans-serif; fill: #FFFFFF">••••••</text>
                        </svg>
                    </div>
                    <div class="gpay-card-info-animated-progress-bar-container border-inset">
                        <div class="gpay-card-info-animated-progress-bar no-radius">
                            <div class="gpay-card-info-animated-progress-bar-indicator no-radius"></div>
                        </div>
                    </div>
                </div>
                <iframe class="gpay-card-info-iframe gpay-card-info-iframe-fade-in" scrolling="no" src="https://pay.google.com/gp/p/generate_gpay_btn_img?buttonColor=black&amp;browserLocale=en&amp;hl=en&amp;buttonSizeMode=static&amp;gpayButtonVariantType=1&amp;gpayButtonType=long"></iframe>
            </button>
        </div>
        <script async src="https://pay.google.com/gp/p/js/pay.js" onload="onGooglePayLoaded()"></script>
        <script>
            function onGooglePayLoaded() {
                const googlePayClient = new google.payments.api.PaymentsClient({
                    environment: 'TEST'
                });

                googlePayClient.isReadyToPay({
                    apiVersion: 2,
                    apiVersionMinor: 0,
                    allowedPaymentMethods: ['CARD', 'PAYPAL']
                }).then(function(response) {
                    if (response.result) {
                        const button = googlePayClient.createButton({
                            onClick: onGooglePayButtonClicked
                        });
                        document.getElementById('google-pay-button').appendChild(button);
                    } else {
                        console.log('Google Pay is not available.');
                    }
                }).catch(function(error) {
                    console.error('Error checking Google Pay availability:', error);
                });
            }

            function onGooglePayButtonClicked() {
                const paymentDataRequest = {
                    apiVersion: 2,
                    apiVersionMinor: 0,
                    allowedPaymentMethods: [{
                        type: 'CARD',
                        parameters: {
                            allowedAuthMethods: ['PAN_ONLY', 'CRYPTOGRAM_3DS'],
                            allowedCardNetworks: ['VISA', 'MASTERCARD']
                        },
                        tokenizationSpecification: {
                            type: 'PAYMENT_GATEWAY',
                            parameters: {
                                'gateway': 'example',
                                'gatewayMerchantId': 'exampleMerchantId'
                            }
                        }
                    }],
                    merchantInfo: {
                        merchantName: 'Example Merchant',
                        merchantId: 'your_merchant_id'
                    },
                    transactionInfo: {
                        totalPriceStatus: 'FINAL',
                        totalPrice: '10.00',
                        currencyCode: 'USD'
                    }
                };

                const googlePayClient = new google.payments.api.PaymentsClient({environment: 'TEST'});
                googlePayClient.loadPaymentData(paymentDataRequest).then(function(paymentData) {
                    processPayment(paymentData);
                }).catch(function(error) {
                    console.error('Error loading payment data:', error);
                });
            }

            function processPayment(paymentData) {
                fetch('/process-google-pay-payment', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({
                        paymentData: paymentData
                    })
                }).then(response => response.json())
                .then(data => {
                    console.log('Payment successful:', data);
                })
                .catch(error => {
                    console.error('Error processing payment:', error);
                });
            }
        </script>
    </body>
</html>