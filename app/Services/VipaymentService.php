<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class VipaymentService
{
    protected $apiId;
    protected $apiKey;
    protected $baseUrl;

    public function __construct()
    {
        // Credentials can be added to .env
        // VIP_API_ID=xxx
        // VIP_API_KEY=xxx
        // VIP_API_BASE_URL=https://vip-reseller.co.id/api
        $this->apiId = env('VIP_API_ID', '');
        $this->apiKey = env('VIP_API_KEY', '');
        $this->baseUrl = env('VIP_API_BASE_URL', 'https://vip-reseller.co.id/api');
    }

    /**
     * Generate MD5 signature required by Vip Reseller
     */
    protected function generateSign()
    {
        return md5($this->apiId . $this->apiKey);
    }

    /**
     * Helper to make POST request
     */
    protected function postRequest($endpoint, $payload = [])
    {
        // Base payload that is always required
        $basePayload = [
            'key' => $this->apiKey,
            'sign' => $this->generateSign(),
        ];

        $finalPayload = array_merge($basePayload, $payload);

        try {
            $response = Http::asForm()->post($this->baseUrl . $endpoint, $finalPayload);
            return $response->json();
        } catch (\Exception $e) {
            Log::error('Vipayment API Error: ' . $e->getMessage());
            return [
                'result' => false,
                'message' => 'Failed to connect to API.',
                'data' => null
            ];
        }
    }

    /**
     * Get profile info (Check balance, etc)
     */
    public function getProfile()
    {
        return $this->postRequest('/profile');
    }

    /**
     * Get all services based on filter
     */
    public function getServices($filterType = 'game', $filterValue = '', $filterStatus = 'available')
    {
        return $this->postRequest('/game-feature', [
            'type' => 'services',
            'filter_type' => $filterType,
            'filter_value' => $filterValue,
            'filter_status' => $filterStatus,
        ]);
    }

    /**
     * Create Order
     */
    public function createOrder($serviceCode, $dataNo, $dataZone = null)
    {
        $payload = [
            'type' => 'order',
            'service' => $serviceCode,
            'data_no' => $dataNo,
        ];

        if ($dataZone) {
            $payload['data_zone'] = $dataZone;
        }

        return $this->postRequest('/game-feature', $payload);
    }

    /**
     * Check Order Status
     */
    public function checkStatus($trxId)
    {
        return $this->postRequest('/game-feature', [
            'type' => 'status',
            'trxid' => $trxId,
        ]);
    }
}
