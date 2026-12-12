<?php

namespace App\Contracts;

use App\Models\Order;
use Illuminate\Http\Request;

/** Every online gateway speaks this language, so adding a new bank = one new class. */
interface PaymentGateway
{
    public function key(): string;

    public function label(): string;

    public function enabled(): bool;

    /** Start payment: store the gateway's id on the order and return the bank URL (null on failure). */
    public function request(Order $order): ?string;

    /** The order identifier the bank sends back to the callback. */
    public function authorityFrom(Request $request): ?string;

    /** Did the customer finish payment at the bank (before verify)? */
    public function returnedSuccessfully(Request $request): bool;

    /** Confirm with the bank; returns the bank reference number on success. */
    public function verify(Order $order): ?string;
}
