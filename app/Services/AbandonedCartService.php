<?php

namespace App\Services;

use App\Models\AbandonedCart;
use App\Models\User;

class AbandonedCartService
{
    /** Persist only an opted-in customer's cart identifiers and quantities, never prices or addresses. */
    public function sync(User $user, array $items): void
    {
        if (! $user->cart_reminders) {
            AbandonedCart::where('user_id', $user->id)->delete();

            return;
        }

        $normalized = collect($items)->mapWithKeys(fn ($qty, $key) => [(string) $key => max(0, (int) $qty)])
            ->filter(fn ($qty) => $qty > 0)->all();

        if ($normalized === []) {
            $this->markRecovered($user);

            return;
        }

        AbandonedCart::updateOrCreate(
            ['user_id' => $user->id],
            ['items' => $normalized, 'last_activity_at' => now(), 'reminded_at' => null, 'recovered_at' => null],
        );
    }

    public function markRecovered(User $user): void
    {
        AbandonedCart::where('user_id', $user->id)->whereNull('recovered_at')->update(['recovered_at' => now()]);
    }

    public function forget(User $user): void
    {
        AbandonedCart::where('user_id', $user->id)->delete();
    }
}
