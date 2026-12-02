<?php

declare(strict_types=1);

namespace App\Http\Controllers\v1;

use App\Events\PaykeeperPaymentSuccess;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PaymentNoticeRequest;
use App\Repositories\PaymentRepositoryInterface;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Log;

final class PaymentController extends Controller
{
    public function __construct(private PaymentRepositoryInterface $paymentRepository
    ) {}

    public function notice(PaymentNoticeRequest $request): Response
    {
        // для платежа из ms access, такое же поведение, если бы платеж получили из кипера
        Log::channel('logPaymentNotice')->info('Payment::notice:' . json_encode($request->all(),
            JSON_UNESCAPED_UNICODE));
        $dto = $request->getDto();

        $payment = $this->paymentRepository->findByOrderLike('#1' . $dto->order);
        if ($payment != null) {
            PaykeeperPaymentSuccess::dispatch($payment);
        }

        return response()->noContent(Response::HTTP_OK);
    }
}
