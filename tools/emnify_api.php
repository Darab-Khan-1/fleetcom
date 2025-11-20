<?php
class EmnifyAPI
{
    private $baseUrl = "https://cdn.emnify.net/api/v1";
    private $token;

    public function __construct($token)
    {
        $this->token = $token;
    }

    // Function to get SIM ID using ICCID
    public function getSimIdByIccid($iccid)
    {
        $url = $this->baseUrl . "/sim";
        $headers = [
            "Authorization: Bearer " . $this->token,
            "accept: application/json"
        ];

        $query = http_build_query([
            "q" => "iccid_with_luhn:" . $iccid,
            "per_page" => 2
        ]);

        $response = $this->makeRequest("GET", "$url?$query", $headers);

        if (isset($response[0]['id'])) {
            return $response[0]['id'];
        }

        return null;
    }

    // Function to get SIM stats by SIM ID
    public function getSimStatsBySimId($simId)
    {
        $url = $this->baseUrl . "/sim/" . $simId . "/stats";
        $headers = [
            "Authorization: Bearer " . $this->token,
            "accept: application/json"
        ];

        $response = $this->makeRequest("GET", $url, $headers);

        return $response;
    }

    // Function to get SIM stats by ICCID (direct method)
    public function getSimStatsByIccid($iccid)
    {
        // Get SIM ID using ICCID
        echo $simId = $this->getSimIdByIccid($iccid);

        if ($simId) {
            // Get stats by SIM ID
            return $this->getSimStatsBySimId($simId);
        } else {
            return "SIM with ICCID $iccid not found.";
        }
    }

    // Helper function to make HTTP request
    private function makeRequest($method, $url, $headers = [])
    {
        $curl = curl_init();

        curl_setopt($curl, CURLOPT_URL, $url);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($curl, CURLOPT_CUSTOMREQUEST, $method);
        curl_setopt($curl, CURLOPT_HTTPHEADER, $headers);

        $response = curl_exec($curl);
        $httpCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);

        curl_close($curl);

        if ($httpCode >= 200 && $httpCode < 300) {
            return json_decode($response, true);
        } else {
            return null;
        }
    }
}

// Usage example:

$token = "eyJhbGciOiJIUzUxMiIsInR5cCI6IkpXVCJ9.eyJlc2MudXNlciI6MTk0MzI3LCJzdWIiOiJpbmZvQGUtdGVjaHNob3AuY29tIiwiZXNjLm9yZyI6MTk1MiwiZXNjLm9yZ05hbWUiOiJlLXRlY2hzaG9wIiwiYXBpX2tleSI6IiIsImVzYy5tYWluT3JnIjoxOTUyLCJlc2MudXNlckZ1bGxOYW1lIjoiQXRoYW5hc2lvcyBaZXJ2b3VkYWtpcyIsImVzYy5yb2xlcyI6WzFdLCJpYXQiOjE3MjgwNDk1NjUsImV4cCI6MTcyODA2Mzk2NSwiYXVkIjoiL2FwaS92MS9hdXRoZW50aWNhdGlvbiIsImlzcyI6ImVzYS1hcGkifQ.d0ZFoIgYnXt27aowH2h91pCXAoxtMxaS9YwmGXx3lbNG1MAzx9dIdnwrpTIc6_kvvimaAjlbdnI2hXHC64Xq8Q";

$api = new EmnifyAPI($token);

// Example ICCID with Luhn checksum
$iccid = "89883030000001157889";

// Get SIM stats by ICCID
$simStats = $api->getSimStatsByIccid($iccid);

if ($simStats) {
    echo "<pre>";
    print_r($simStats);
    echo "</pre>";
} else {
    echo "No stats found for SIM with ICCID: " . $iccid;
}
?>
