<?php

declare(strict_types=1);

namespace App\Models;

use App\Enum\PaymentStatus;
use App\Services\Dto\CreatePaymentDto;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property string $order
 * @property int $total
 * @property int $quantity
 * @property int $paykeeper_id
 * @property string $paykeeper_url
 * @property string $order_type
 * @property int|null $product_id
 * @property int|null $setting_id
 * @property int|null $product_settings_id
 * @property int|null $user_id
 * @property string|null $external_id
 * @property string $status
 * @property string|null $data
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read Paykeeper $paykeeper
 * @property-read Product|null $product
 * @property-read User|null $user
 *
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Payment newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Payment newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Payment query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Payment whereAmount($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Payment whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Payment whereData($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Payment whereExternalId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Payment whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Payment whereOrder($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Payment whereOrderType($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Payment wherePaykeeperId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Payment wherePaykeeperUrl($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Payment whereProductId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Payment whereSettingId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Payment whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Payment whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Payment whereUserId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Payment whereProductSettingsId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Payment whereQuantity($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Payment whereTotal($value)
 *
 * @mixin \Eloquent
 */
final class Payment extends Model
{
    protected $table = 'payments';

    protected $casts = [
        'date' => 'datetime',
        'created_at' => 'datetime',
    ];

    public static function new(CreatePaymentDto $dto): self
    {
        $model = new self();
        $model->order = $dto->order;
        $model->order_type = $dto->orderType;
        $model->total = $dto->total;
        $model->quantity = $dto->quantity;
        $model->paykeeper_id = $dto->paykeeperId;
        $model->product_id = $dto->productId;
        $model->setting_id = $dto->settingId;
        $model->product_settings_id = $dto->productSettingId;
        $model->user_id = $dto->userId;
        $model->data = $dto->data;
        $model->paykeeper_url = $dto->paykeeperUrl;

        return $model;
    }

    public function setStatus(PaymentStatus $status): void
    {
        $this->status = $status->name;
    }

    public function isSuccess(): bool
    {
        return $this->status === PaymentStatus::SUCCESS->name;
    }

    public function paykeeper(): BelongsTo
    {
        return $this->belongsTo(Paykeeper::class, 'paykeeper_id');
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'product_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
