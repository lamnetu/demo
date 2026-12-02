<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Payment;
use App\Repositories\PaymentRepositoryInterface;
use App\Services\Dto\CreatePaymentDto;

final class PaymentManageService
{
    public function __construct(
        private readonly PaymentRepositoryInterface $paymentRepository
    ) {}

    public function add(CreatePaymentDto $dto): Payment
    {
        $payment = Payment::new($dto);
        $this->paymentRepository->save($payment);

        return $payment;
    }
}
