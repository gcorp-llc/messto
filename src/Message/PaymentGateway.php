<?php

namespace Gcorpllc\Paypey\Payment;

interface PaymentGateway
{
    public function pay(float $amount, array $options = []): string;
}
