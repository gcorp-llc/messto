<?php

namespace Gcorpllc\Messto\Gateways;

class MeliPayamak extends AbstractGateway
{
    public function send(string $to, string $message): array
    {
        try {
            $response = $this->client->post('https://rest.payamak-panel.com/api/SendSMS/SendSimpleSMS', [
                'form_params' => [
                    'username' => $this->config['username'],
                    'password' => $this->config['password'],
                    'to' => $to,
                    'from' => $this->config['from'],
                    'text' => $message,
                    'isflash' => false,
                ],
            ]);

            $result = json_decode($response->getBody()->getContents(), true);

            if (isset($result['Value']) && strlen($result['Value']) > 10) {
                return $this->success($result['Value'], $result);
            }

            return $this->failure($result['RetStatus'] ?? 'Unknown Error', $result);
        } catch (\Exception $e) {
            return $this->failure($e->getMessage());
        }
    }

    public function sendPattern(string $to, string $pattern, array $params): array
    {
        try {
            $response = $this->client->post('https://rest.payamak-panel.com/api/SendSMS/BaseServiceNumber', [
                'form_params' => [
                    'username' => $this->config['username'],
                    'password' => $this->config['password'],
                    'text' => implode(';', $params),
                    'to' => $to,
                    'bodyId' => $pattern,
                ],
            ]);

            $result = json_decode($response->getBody()->getContents(), true);

            if (isset($result['Value']) && strlen($result['Value']) > 10) {
                return $this->success($result['Value'], $result);
            }

            return $this->failure($result['RetStatus'] ?? 'Unknown Error', $result);
        } catch (\Exception $e) {
            return $this->failure($e->getMessage());
        }
    }

    public function sendOtp(string $to, string $code): array
    {
        return $this->sendPattern($to, $this->config['otp_pattern_id'], [$code]);
    }

    public function getBalance(): float|string
    {
        try {
            $response = $this->client->post('https://rest.payamak-panel.com/api/SendSMS/GetCredit', [
                'form_params' => [
                    'username' => $this->config['username'],
                    'password' => $this->config['password'],
                ],
            ]);
            $result = json_decode($response->getBody()->getContents(), true);
            return $result['Value'] ?? 0;
        } catch (\Exception $e) {
            return 0;
        }
    }
}
