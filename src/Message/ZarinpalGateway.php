<?php

namespace Gcorpllc\Paypey\Payment;

class ZarinpalGateway  implements PaymentGateway
{
    public function pay(float $amount, array $options = []): string
    {
        return "پرداخت {$amount} تومان با زرین‌پال انجام شد.";
    }
}
