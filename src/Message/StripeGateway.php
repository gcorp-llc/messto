<?php

namespace Gcorpllc\Paypey\Payment;

class StripeGateway implements PaymentGateway
{
    public function pay(float $amount, array $options = []): string
    {
        return "پرداخت {$amount} تومان با striper انجام شد.";
    }
}
