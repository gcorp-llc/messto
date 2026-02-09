<?php

namespace Gcorpllc\Messto\Gateways;

class FarazSMS extends AbstractGateway
{
    public function send(string $to, string $message): array
    {
        try {
            $response = $this->client->post('https://ippanel.com/services.jspd', [
                'json' => [
                    'op' => 'send',
                    'uname' => $this->config['username'],
                    'pass' => $this->config['password'],
                    'message' => $message,
                    'from' => $this->config['from'],
                    'to' => [$to],
                ],
            ]);

            $result = json_decode($response->getBody()->getContents(), true);

            if (isset($result[0]) && $result[0] > 0) {
                return $this->success((string)$result[0], $result);
            }

            return $this->failure('Error Code: ' . ($result[0] ?? 'Unknown'), $result);
        } catch (\Exception $e) {
            return $this->failure($e->getMessage());
        }
    }

    public function sendPattern(string $to, string $pattern, array $params): array
    {
        try {
            $response = $this->client->post('https://ippanel.com/services.jspd', [
                'json' => [
                    'op' => 'pattern',
                    'uname' => $this->config['username'],
                    'pass' => $this->config['password'],
                    'from' => $this->config['from'],
                    'to' => $to,
                    'pattern_code' => $pattern,
                    'input_data' => $params,
                ],
            ]);

            $result = json_decode($response->getBody()->getContents(), true);

            if (isset($result) && (int)$result > 0) {
                return $this->success((string)$result, $result);
            }

            return $this->failure('Error code: ' . $result, $result);
        } catch (\Exception $e) {
            return $this->failure($e->getMessage());
        }
    }

    public function sendOtp(string $to, string $code): array
    {
        return $this->sendPattern($to, $this->config['otp_pattern_code'], ['code' => $code]);
    }

    public function getBalance(): float|string
    {
        try {
            $response = $this->client->post('https://ippanel.com/services.jspd', [
                'json' => [
                    'op' => 'credit',
                    'uname' => $this->config['username'],
                    'pass' => $this->config['password'],
                ],
            ]);
            $result = json_decode($response->getBody()->getContents(), true);
            return $result ?? 0;
        } catch (\Exception $e) {
            return 0;
        }
    }
}
