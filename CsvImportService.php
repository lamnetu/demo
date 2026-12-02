<?php

declare(strict_types=1);

namespace App\Services;

use App\Events\ImportCsvItem;
use App\Imports\Dto\ImportCsvItemDto;
use App\Models\Product;
use App\Models\ProductPayment;
use App\Repositories\InstallerRepositoryInterface;
use App\Repositories\ProductPaymentRepositoryInterface;
use App\Repositories\ProductRepositoryInterface;
use App\Repositories\SettingsRepositoryInterface;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Symfony\Component\CssSelector\Exception\InternalErrorException;

final class CsvImportService
{
    private readonly Collection $installers;
    private Collection $products;

    private array $payments = [];
    private array $deletePayments = [];
    private array $errors = [];

    public function __construct(
        protected readonly ProductPaymentRepositoryInterface $paymentRepository,
        protected readonly InstallerRepositoryInterface $installerRepository,
        protected readonly ProductRepositoryInterface $productRepository,
        protected readonly SettingsRepositoryInterface $settingsRepository
    ) {
        $this->installers = $this->installerRepository->findAll()->keyBy('number');
        $this->products = $this->productRepository->findAll()->keyBy('offer_number');
    }

    public function importCsv(Collection $items): array
    {
        return DB::transaction(function () use ($items): array {
            $items->each(function (ImportCsvItemDto $item): void {
                try {
                    if ($item->issid !== null) {
                        $this->importItem($item);
                    }
                } catch (InternalErrorException $e) {
                    Log::channel('logApi')->info('CsvImportService:importCsv - error: ' . $e->getMessage());
                    $this->errors[] = $e->getMessage();
                }
            });

            /** @psalm-suppress UndefinedMagicMethod */
            ProductPayment::whereIn('product_id', $this->deletePayments)->delete();
            collect($this->payments)->chunk(100)->each(static function ($chunk): void {
                /** @psalm-suppress UndefinedMagicMethod */
                ProductPayment::insert($chunk->toArray());
            });

            return $this->errors;
        });
    }

    private function importItem(ImportCsvItemDto $item): void
    {
        $installer = $this->installers[$item->installerNumber ?? -1] ?? null;
        if ($installer == null) {
            throw new InternalErrorException('Installer not found');
        }

        /** @var ?Product $product */
        $product = $this->products[$item->offerNumber ?? -1] ?? null;

        if ($product == null) {
            $product = Product::create($item, $installer->id);
            $this->products[$installer->id . '-' . $item->issid] = $product;
        } else {
            $product->edit($item, $installer->id);
        }
        $this->productRepository->save($product);

        ImportCsvItem::dispatch($product);

        $this->payments = array_merge($this->payments, $product->addPayment($item, $product->id));
        $this->deletePayments[] = $product->id;
    }
}
