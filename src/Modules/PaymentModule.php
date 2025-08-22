<?php

namespace AppAtOnce\Modules;

class PaymentModule extends BaseModule
{
    protected function getBaseEndpoint(): string
    {
        return '/payment';
    }

    public function createPaymentIntent(array $data): array
    {
        return $this->post('/intent', $data);
    }

    public function processPayment(array $data): array
    {
        return $this->post('/process', $data);
    }

    public function getPayment(string $paymentId): array
    {
        return $this->get("/payments/{$paymentId}");
    }
}