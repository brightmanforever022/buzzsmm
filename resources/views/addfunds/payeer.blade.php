<div class="dimmer active" style="min-height: 400px;">
  <div class="loader"></div>
  <div class="dimmer-content">
    <center>
      <h2>Please do not refresh this page</h2>
    </center>
    <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" style="margin:auto;background:#fff;display:block;" width="200px" height="200px" viewBox="0 0 100 100" preserveAspectRatio="xMidYMid">
      <circle cx="50" cy="50" r="32" stroke-width="8" stroke="#e15b64" stroke-dasharray="50.26548245743669 50.26548245743669" fill="none" stroke-linecap="round">
        <animateTransform attributeName="transform" type="rotate" dur="1s" repeatCount="indefinite" keyTimes="0;1" values="0 50 50;360 50 50"></animateTransform>
      </circle>
      <circle cx="50" cy="50" r="23" stroke-width="8" stroke="#f8b26a" stroke-dasharray="36.12831551628262 36.12831551628262" stroke-dashoffset="36.12831551628262" fill="none" stroke-linecap="round">
        <animateTransform attributeName="transform" type="rotate" dur="1s" repeatCount="indefinite" keyTimes="0;1" values="0 50 50;-360 50 50"></animateTransform>
      </circle>
    </svg>
    <form method="POST" action="https://payeer.com/merchant/" id="payeerForm">
        <input type="hidden" name="m_shop" value="{{ $m_shop }}">
        <input type="hidden" name="m_orderid" value="{{ $m_orderid }}">
        <input type="hidden" name="m_amount" value="{{ $m_amount }}">
        <input type="hidden" name="m_curr" value="{{ $m_curr }}">
        <input type="hidden" name="m_desc" value="{{ $m_desc }}">
        <input type="hidden" name="m_sign" value="{{ $sign }}">
        
        <input type="submit" value="Proceed to Payeer">
    </form>
    <script type="text/javascript">
      document.getElementById("payeerForm").submit();
    </script>
  </div>
</div>