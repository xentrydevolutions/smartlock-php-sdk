<?php
class SmartLock {
    private $ip;
    private $apiKey;
    private $timeout = 5;
    
    public function __construct($ip, $apiKey) {
        $this->ip = $ip;
        $this->apiKey = $apiKey;
    }
    
    private function request($endpoint, $method = 'GET') {
        $url = "http://{$this->ip}{$endpoint}";
        
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, $this->timeout);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'X-API-Key: ' . $this->apiKey
        ]);
        
        if ($method === 'POST') {
            curl_setopt($ch, CURLOPT_POST, true);
        }
        
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);
        curl_close($ch);
        
        if ($error) {
            return ['success' => false, 'error' => $error];
        }
        
        $data = json_decode($response, true);
        $data['http_code'] = $httpCode;
        
        return $data;
    }
    
    public function unlock() {
        return $this->request('/unlock', 'POST');
    }
    
    public function status() {
        return $this->request('/status');
    }
    
    public function info() {
        return $this->request('/info');
    }
}
