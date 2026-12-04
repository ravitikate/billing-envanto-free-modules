<?php

namespace App\Models;

use App\Traits\HasCompany;

/**
 * App\Models\PaymentGatewayCredentials
 *
 * @property int $id
 * @property int|null $company_id
 * @property string|null $live_stripe_client_id
 * @property string|null $live_stripe_secret
 * @property string|null $live_stripe_webhook_secret
 * @property string|null $test_stripe_client_id
 * @property string|null $test_stripe_secret
 * @property string|null $test_stripe_webhook_secret
 * @property string $stripe_status
 * @property string $stripe_mode
 * @property string|null $live_razorpay_key
 * @property string|null $live_razorpay_secret
 * @property string|null $test_razorpay_key
 * @property string|null $test_razorpay_secret
 * @property string $razorpay_status
 * @property string $razorpay_mode
 * @property-read \App\Models\Company|null $company
 * @property-read mixed $show_pay
 * @property-read bool $show_pay_webhook
 * @mixin \Eloquent
 */
class PaymentGatewayCredentials extends BaseModel
{

    use HasCompany;

    protected $guarded = ['id'];

    protected $casts = [
        'live_stripe_secret' => 'encrypted',
        'live_stripe_webhook_secret' => 'encrypted',
        'live_razorpay_secret' => 'encrypted',
        'test_stripe_secret' => 'encrypted',
        'test_razorpay_secret' => 'encrypted',
        'test_stripe_webhook_secret' => 'encrypted',
    ];

    public function getShowPayAttribute()
    {
        return in_array('active', [
            $this->attributes['stripe_status'],
            $this->attributes['razorpay_status'],
        ]);
    }

    public function getShowPayWebhookAttribute()
    {
        return in_array('active', [
            $this->attributes['stripe_status'],
            $this->attributes['razorpay_status'],
        ]);
    }

}
