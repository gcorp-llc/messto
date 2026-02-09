<?php

namespace Gcorpllc\Messto\Gateways;

class Ghasedak extends AbstractGateway
{
    protected string $baseUrl = 'https://api.ghasedak.me/v2/';

    public function send(string $to, string $message): array
    {
        try {
            $response = $this->client->post("{$this->baseUrl}sms/send/simple", [
                'headers' => ['apikey' => $this->config['api_key']],
                'form_params' => [
                    'receptor' => $to,
                    'type' => 1,
                    'message' => $message,
                    'linenumber' => $this->config['from'],
                ],
            ]);

            $result = json_decode($response->getBody()->getContents(), true);

            if (isset($result['result']['status']) && $result['result']['status'] == 200) {
                return $this->success((string)$result['items'][0], $result);
            }

            return $this->failure($result['result']['message'] ?? 'Unknown Error', $result);
        } catch (\Exception $e) {
            return $this->failure($e->getMessage());
        }
    }

    public function sendPattern(string $to, string $pattern, array $params): array
    {
        try {
            $data = [
                'receptor' => $to,
                'type' => 1,
                'template' => $pattern,
            ];

            $i = 1;
            foreach ($params as $value) {
                $data["param{$i}"] = $value;
                $i++;
            }

            $response = $this->client->post("{$this->baseUrl}verification/send/simple", [
                'headers' => ['apikey' => $this->config['api_key']],
                'form_params' => $data,
            ]);

            $result = json_decode($response->getBody()->getContents(), true);

            if (isset($result['result']['status']) && $result['result']['status'] == 200) {
                return $this->success((string)$result['items'][0], $result);
            }

            return $this->failure($result['result']['message'] ?? 'Unknown Error', $result);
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
        // Ghasedak balance check
        return 'N/A';
    }
}
