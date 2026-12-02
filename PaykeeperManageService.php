<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Paykeeper;
use App\Repositories\PaykeeperRepositoryInterface;
use App\Services\Centrsvyaz\CentrsvyazClientApi;
use App\Services\Dto\CreateOrUpdatePaykeeperDto;
use DB;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

final class PaykeeperManageService
{
    public function __construct(
        private readonly PaykeeperRepositoryInterface $paykeeperRepository,
        private readonly CentrsvyazClientApi $clientApi,
    ) {}

    public function add(CreateOrUpdatePaykeeperDto $dto): Paykeeper
    {
        $paykeeper = Paykeeper::new($dto);
        $this->paykeeperRepository->save($paykeeper);

        return $paykeeper;
    }

    public function edit(CreateOrUpdatePaykeeperDto $dto, int $id): void
    {
        $paykeeper = $this->paykeeperRepository->find($id);
        if (empty($paykeeper)) {
            throw new NotFoundHttpException('Paykeeper not found');
        }
        $paykeeper->edit($dto);
        $this->paykeeperRepository->save($paykeeper);
    }

    public function activate(int $paykeeperId): bool
    {
        return DB::transaction(function () use ($paykeeperId): bool {
            $paykeeper = $this->paykeeperRepository->findByPaykeeperId($paykeeperId);
            if (empty($paykeeper)) {
                throw new NotFoundHttpException('Paykeeper not found');
            }
            $this->paykeeperRepository->activate($paykeeper);

            $url = config('centrsvyaz.switch_payments_api_url');
            $sendData = ['form_params' => ['payments' => [1 => ['id' => $paykeeper->paykeeper_id, 'name' => $paykeeper->name]]]];

            $response = $this->clientApi->send($url, $sendData);

            if (!empty($response->{1}->id) && $response->{1}->id == $paykeeper->paykeeper_id) {
                return true;
            }

            return false;
        });
    }
}
