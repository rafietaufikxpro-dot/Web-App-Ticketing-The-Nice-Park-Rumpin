<?php

namespace App\Policies;

use App\Models\Order;
use App\Models\User;

class OrderPolicy
{
    /**
     * Tentukan apakah pengguna boleh melihat detail pesanan.
     */
    public function view(User $user, Order $order): bool
    {
        return $user->isAdmin() || $order->user_id === $user->id;
    }

    /**
     * Tentukan apakah pengguna boleh membayar pesanan ini.
     */
    public function pay(User $user, Order $order): bool
    {
        return $order->user_id === $user->id;
    }

    /**
     * Tentukan apakah pengguna boleh melihat atau mengunduh E-Ticket pesanan ini.
     */
    public function viewTicket(User $user, Order $order): bool
    {
        return $user->isAdmin() || $order->user_id === $user->id;
    }

    /**
     * Tentukan apakah pengguna boleh membatalkan pesanan miliknya sendiri.
     */
    public function cancel(User $user, Order $order): bool
    {
        return $order->user_id === $user->id;
    }
}
