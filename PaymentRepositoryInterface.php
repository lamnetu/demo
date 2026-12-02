<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Enum\PaymentStatus;
use App\Models\Payment;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\LazyCollection;

interface PaymentRepositoryInterface
{
    public function find(int $id): ?Payment;

    /**
     * @return Collection<int,Payment>
     */
    public function findAll(?PaymentStatus $status = PaymentStatus::SUCCESS): Collection;

    /**
     * @return LazyCollection<int,Payment>
     */
    public function findAllNot(PaymentStatus $status = PaymentStatus::SUCCESS): LazyCollection;

    public function findByOrderLike(string $order): ?Payment;

    public function save(Payment $model): void;
}
