<?php

namespace Gcorpllc\Messto\Gateways;

class Vonage extends AbstractGateway
{
    public function send(string $to, string $message): array
    {
        try {
            $response = $this->client->post("https://rest.nexmo.com/sms/json", [
                'form_params' => [
                    'api_key' => $this->config['api_key'],
                    'api_secret' => $this->config['api_secret'],
                    'to' => $to,
                    'from' => $this->config['from'],
                    'text' => $message,
                ],
            ]);

            $result = json_decode($response->getBody()->getContents(), true);

            if (isset($result['messages'][0]['status']) && $result['messages'][0]['status'] == 0) {
                return $this->success($result['messages'][0]['message-id'], $result);
            }

            return $this->failure($result['messages'][0]['error-text'] ?? 'Unknown Error', $result);
        } catch (\Exception $e) {
            return $this->failure($e->getMessage());
        }
    }

    public function sendPattern(string $to, string $pattern, array $params): array
    {
        $message = $pattern;
        foreach ($params as $key => $value) {
            $message = str_replace("{{{$key}}}", $value, $message);
        }
        return $this->send($to, $message);
    }

    public function sendOtp(string $to, string $code): array
    {
        return $this->send($to, "Your code is: {$code}");
    }

    public function getBalance(): float|string
    {
        try {
            $response = $this->client->get("https://rest.nexmo.com/account/get-balance", [
                'query' => [
                    'api_key' => $this->config['api_key'],
                    'api_secret' => $this->config['api_secret'],
                ],
            ]);
            $result = json_decode($response->getBody()->getContents(), true);
            return $result['value'] ?? 0;
        } catch (\Exception $e) {
            return 0;
        }
    }
}
