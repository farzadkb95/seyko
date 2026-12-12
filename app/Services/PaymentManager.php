<?php

namespace App\Services;

use App\Contracts\PaymentGateway;

/** Registry of online gateways. To add a bank: write a class implementing PaymentGateway and list it here. */
class PaymentManager
{
    /** @var array<string, PaymentGateway> */
    private array $gateways;

    public function __construct(ZarinpalGateway $zarinpal, ZibalGateway $zibal)
    {
        $this->gateways = [$zarinpal->key() => $zarinpal, $zibal->key() => $zibal];
    }

    /** @return array<string, PaymentGateway> */
    public function enabled(): array
    {
        return array_filter($this->gateways, fn (PaymentGateway $g) => $g->enabled());
    }

    public function get(?string $key): ?PaymentGateway
    {
        return $this->gateways[$key ?? 'zarinpal'] ?? null;
    }

    public function label(?string $key): string
    {
        return $this->get($key)?->label() ?? '—';
    }
}
