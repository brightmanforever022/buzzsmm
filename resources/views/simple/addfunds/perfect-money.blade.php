            <div class="dimmer active" style="min-height: 400px;">
                          <div class="loader"></div>
                          <div class="dimmer-content">
                            <center><h2>Please do not refresh this page</h2></center>
                            <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" style="margin:auto;background:#fff;display:block;" width="200px" height="200px" viewBox="0 0 100 100" preserveAspectRatio="xMidYMid">
                              <circle cx="50" cy="50" r="32" stroke-width="8" stroke="#e15b64" stroke-dasharray="50.26548245743669 50.26548245743669" fill="none" stroke-linecap="round">
                                <animateTransform attributeName="transform" type="rotate" dur="1s" repeatCount="indefinite" keyTimes="0;1" values="0 50 50;360 50 50"></animateTransform>
                              </circle>
                              <circle cx="50" cy="50" r="23" stroke-width="8" stroke="#f8b26a" stroke-dasharray="36.12831551628262 36.12831551628262" stroke-dashoffset="36.12831551628262" fill="none" stroke-linecap="round">
                                <animateTransform attributeName="transform" type="rotate" dur="1s" repeatCount="indefinite" keyTimes="0;1" values="0 50 50;-360 50 50"></animateTransform>
                              </circle>
                            </svg>
                            <form method="post" action="https://perfectmoney.is/api/step1.asp" id="redirection_form">
							<input type="hidden" value="{{csrf_token()}}" name="_token" id="token">
                              <input type="hidden" name="PAYMENT_AMOUNT" value="{{ $amount }}">
                              <input type="hidden" name="PAYEE_ACCOUNT" value="{{ $paramList['PAYEE_ACCOUNT'] }}">
                              <input type="hidden" name="PAYEE_NAME" value="{{ $paramList['PAYEE_NAME'] }}">
                              <input type="hidden" name="PAYMENT_UNITS" value="{{ $paramList['PAYMENT_UNITS'] }}">
                              <input type="hidden" name="STATUS_URL" value="{{ $paramList['STATUS_URL'] }}">
                              <input type="hidden" name="PAYMENT_URL" value="{{ $paramList['PAYMENT_URL'] }}">
                              <input type="hidden" name="NOPAYMENT_URL" value="{{ $paramList['NOPAYMENT_URL'] }}">
                              <input type="hidden" name="BAGGAGE_FIELDS" value="{{ $paramList['BAGGAGE_FIELDS'] }}">
                              <input type="hidden" name="ORDER_NUM" value="{{ $paramList['ORDER_NUM'] }}">
                              <input type="hidden" name="CUST_NUM" value="{{ $paramList['CUST_NUM'] }}">
                              <input type="hidden" name="PAYMENT_ID" value="{{ $paramList['PAYMENT_ID']}}">
                              <input type="hidden" name="PAYMENT_URL_METHOD" value="POST">
                              <input type="hidden" name="NOPAYMENT_URL_METHOD" value="POST">
                              <input type="hidden" name="SUGGESTED_MEMO" value="{{ $paramList['memo'] }}">
                              <script type="text/javascript">
                                document.getElementById("redirection_form").submit();
                              </script>
                            </form>
                          </div>
                        </div>