<?php

namespace app\Services;

use paytm\paytmchecksum\PaytmChecksum;

class EncdecPaytm
{
    // Your Paytm Merchant Key (this is provided by Paytm)
    protected $merchantKey;

    // Paytm Environment URL (For testing or production)
    protected $paytmUrl;

    public function __construct()
    {
        // Example Merchant Key from Paytm (replace with your actual key)
        $this->merchantKey = '0SvR5osptrWTH2hb'; 

        // Set the Paytm URL based on the environment (production or staging)
        $this->paytmUrl = 'https://securegw-stage.paytm.in';  // Example: 'https://securegw-stage.paytm.in'
    }

    /**
     * Generate checksum from the parameter list.
     *
     * @param array $paramList
     * @return string
     */
    public function generateChecksum($paramList)
    {
        // Using Paytm's checksum helper class to generate checksum
        $checksum = PaytmChecksum::generateSignature($paramList, $this->merchantKey);

        return $checksum;
    }

    /**
     * Verify the checksum against the response received.
     *
     * @param array $response
     * @param string $checksum
     * @return bool
     */
    public function verifyChecksum($response, $checksum)
    {
        // Use Paytm's checksum helper class to verify the checksum
        $isChecksumValid = PaytmChecksum::verifySignature($response, $this->merchantKey, $checksum);

        return $isChecksumValid;
    }

    /**
     * Check transaction status.
     *
     * @param array $paramList
     * @return array
     */
    public function getTxnStatusNew($paramList)
    {
        // Generate checksum for the request
        $checksum = $this->generateChecksum($paramList);

        // Add checksum to the parameter list
        $paramList['CHECKSUMHASH'] = $checksum;

        // Send the request to Paytm for transaction status
        $response = $this->sendRequestToPaytm($paramList);

        return $response;
    }

    /**
     * Send the request to Paytm's gateway.
     *
     * @param array $paramList
     * @return array
     */
    private function sendRequestToPaytm($paramList)
    {
        // Convert the parameters into URL-encoded format for Paytm
        $url = $this->paytmUrl . "/merchant-status/getTxnStatus";  // Change according to Paytm URL

        // Initialize cURL session
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($paramList));

        // Execute cURL and capture response
        $response = curl_exec($ch);
        curl_close($ch);

        // Decode the response into an array
        return json_decode($response, true);
    }
}
