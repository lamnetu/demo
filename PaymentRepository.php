<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Enum\PaymentStatus;
use App\Models\Payment;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\LazyCollection;
use RuntimeException;

class PaymentRepository implements PaymentRepositoryInterface
{
    public function find(int $id): ?Payment
    {
        /** @psalm-suppress all */
        return Payment::find($id);
    }

    /** @psalm-suppress all */
    public function findAll(?PaymentStatus $status = PaymentStatus::SUCCESS): Collection
    {
        return Payment::when($status != null, static function (Builder $query) use ($status): void {
            $query->where(['status' => $status->value ?? null]);
        })->get();
    }

    /** @psalm-suppress all */
    public function findAllNot(PaymentStatus $status = PaymentStatus::SUCCESS): LazyCollection
    {
        return Payment::where('status','<>', $status->name)
            ->where('status','<>', PaymentStatus::FAILED->name)
            ->where('created_at','>=', Carbon::now()->subHours(5)->format('Y-m-d H:i:s'))
            ->get()
            ->lazy();
    }

    /** @psalm-suppress all */
    public function findByOrderLike(string $order): ?Payment
    {
        return Payment::where('order', 'like', '%' . $order . '%')->first();
    }

    public function save(Payment $model): void
    {
        if (!$model->save()) {
            throw new RuntimeException('Saving error.');
        }
    }
}
