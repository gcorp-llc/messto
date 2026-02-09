<?php

namespace Gcorpllc\Messto\Gateways;

class Twilio extends AbstractGateway
{
    public function send(string $to, string $message): array
    {
        try {
            $sid = $this->config['account_sid'];
            $token = $this->config['auth_token'];
            $from = $this->config['from'];

            $response = $this->client->post("https://api.twilio.com/2010-04-01/Accounts/{$sid}/Messages.json", [
                'auth' => [$sid, $token],
                'form_params' => [
                    'To' => $to,
                    'From' => $from,
                    'Body' => $message,
                ],
            ]);

            $result = json_decode($response->getBody()->getContents(), true);

            if (isset($result['sid'])) {
                return $this->success($result['sid'], $result);
            }

            return $this->failure($result['message'] ?? 'Unknown Error', $result);
        } catch (\Exception $e) {
            return $this->failure($e->getMessage());
        }
    }

    public function sendPattern(string $to, string $pattern, array $params): array
    {
        // Twilio doesn't have a direct "pattern" service like Iranian gateways in the same way,
        // but it has Templates. For now, we'll just send a formatted message or use Content API if needed.
        // Simplest: Replace placeholders in pattern (which could be the message body)
        $message = $pattern;
        foreach ($params as $key => $value) {
            $message = str_replace("{{{$key}}}", $value, $message);
        }
        return $this->send($to, $message);
    }

    public function sendOtp(string $to, string $code): array
    {
        return $this->send($to, "Your verification code is: {$code}");
    }

    public function getBalance(): float|string
    {
        // Twilio balance check usually requires a different API or is not easily available via simple REST
        return 'N/A';
    }
}
