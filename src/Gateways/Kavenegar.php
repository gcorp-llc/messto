<?php

namespace Gcorpllc\Messto\Gateways;

class Kavenegar extends AbstractGateway
{
    protected string $baseUrl = 'https://api.kavenegar.com/v1/';

    public function send(string $to, string $message): array
    {
        try {
            $apiKey = $this->config['api_key'];
            $response = $this->client->post("{$this->baseUrl}{$apiKey}/sms/send.json", [
                'form_params' => [
                    'receptor' => $to,
                    'sender' => $this->config['from'],
                    'message' => $message,
                ],
            ]);

            $result = json_decode($response->getBody()->getContents(), true);

            if (isset($result['return']['status']) && $result['return']['status'] == 200) {
                return $this->success($result['entries'][0]['messageid'], $result);
            }

            return $this->failure($result['return']['message'] ?? 'Unknown Error', $result);
        } catch (\Exception $e) {
            return $this->failure($e->getMessage());
        }
    }

    public function sendPattern(string $to, string $pattern, array $params): array
    {
        try {
            $apiKey = $this->config['api_key'];
            $data = [
                'receptor' => $to,
                'template' => $pattern,
            ];

            $i = 1;
            foreach ($params as $value) {
                $data["token" . ($i == 1 ? "" : $i)] = $value;
                $i++;
                if ($i > 3) break; // Kavenegar supports token, token2, token3
            }

            $response = $this->client->post("{$this->baseUrl}{$apiKey}/verify/lookup.json", [
                'form_params' => $data,
            ]);

            $result = json_decode($response->getBody()->getContents(), true);

            if (isset($result['return']['status']) && $result['return']['status'] == 200) {
                return $this->success($result['entries'][0]['messageid'], $result);
            }

            return $this->failure($result['return']['message'] ?? 'Unknown Error', $result);
        } catch (\Exception $e) {
            return $this->failure($e->getMessage());
        }
    }

    public function sendOtp(string $to, string $code): array
    {
        return $this->sendPattern($to, $this->config['otp_template'], [$code]);
    }

    public function getBalance(): float|string
    {
        try {
            $apiKey = $this->config['api_key'];
            $response = $this->client->get("{$this->baseUrl}{$apiKey}/account/info.json");
            $result = json_decode($response->getBody()->getContents(), true);
            return $result['entries']['remaincredit'] ?? 0;
        } catch (\Exception $e) {
            return 0;
        }
    }
}
