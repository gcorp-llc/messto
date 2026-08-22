<?php

namespace Gcorpllc\Messto\Gateways;

class SMSir extends AbstractGateway
{
    protected string $baseUrl = 'https://api.sms.ir/v1/';

    public function send(string $to, string $message): array
    {
        try {
            $response = $this->client->post("{$this->baseUrl}send/bulk", [
                'headers' => [
                    'X-API-KEY' => $this->config['api_key'] ?? '',
                    'Accept' => 'application/json',
                    'Content-Type' => 'application/json',
                ],
                'json' => [
                    'lineNumber' => $this->config['from'] ?? '',
                    'MessageText' => $message,
                    'Mobiles' => [$to],
                ],
            ]);

            $result = json_decode($response->getBody()->getContents(), true);

            if (isset($result['status']) && $result['status'] == 1) {
                $packId = $result['data']['packId'] ?? 'success';
                return $this->success((string)$packId, $result);
            }

            return $this->failure($result['message'] ?? 'SMS.ir Error', $result);
        } catch (\Exception $e) {
            return $this->failure($e->getMessage());
        }
    }

    public function sendPattern(string $to, string $pattern, array $params): array
    {
        try {
            $parameters = [];
            foreach ($params as $name => $value) {
                $parameters[] = [
                    'name' => (string)$name,
                    'value' => (string)$value,
                ];
            }

            $response = $this->client->post("{$this->baseUrl}send/verify", [
                'headers' => [
                    'X-API-KEY' => $this->config['api_key'] ?? '',
                    'Accept' => 'application/json',
                    'Content-Type' => 'application/json',
                ],
                'json' => [
                    'mobile' => $to,
                    'templateId' => (int)$pattern,
                    'parameters' => $parameters,
                ],
            ]);

            $result = json_decode($response->getBody()->getContents(), true);

            if (isset($result['status']) && $result['status'] == 1) {
                $messageId = $result['data']['messageId'] ?? 'success';
                return $this->success((string)$messageId, $result);
            }

            return $this->failure($result['message'] ?? 'SMS.ir Verify Error', $result);
        } catch (\Exception $e) {
            return $this->failure($e->getMessage());
        }
    }

    public function sendOtp(string $to, string $code): array
    {
        $templateId = $this->config['otp_template_id'] ?? $this->config['template_id'] ?? '';
        return $this->sendPattern($to, $templateId, ['code' => $code]);
    }

    public function getBalance(): float|string
    {
        try {
            $response = $this->client->get("{$this->baseUrl}credit", [
                'headers' => [
                    'X-API-KEY' => $this->config['api_key'] ?? '',
                    'Accept' => 'application/json',
                ],
            ]);
            $result = json_decode($response->getBody()->getContents(), true);
            return $result['data'] ?? 0;
        } catch (\Exception $e) {
            return 0;
        }
    }
}
