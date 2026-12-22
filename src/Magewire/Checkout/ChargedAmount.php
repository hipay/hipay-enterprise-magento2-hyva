<?php

declare(strict_types=1);

namespace HiPay\FullserviceHyvaCheckout\Magewire\Checkout;

use HiPay\FullserviceHyvaCheckout\Model\Quote\TransactionAmount;
use Magento\Checkout\Model\Session;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Exception\NoSuchEntityException;
use Magento\Framework\Pricing\PriceCurrencyInterface;
use Magewirephp\Magewire\Component;

/**
 * HiPay Fullservice Magento - Hyvä Checkout
 *
 * NOTICE OF LICENSE
 *
 * This source file is subject to the Apache 2.0 Licence
 * that is bundled with this package in the file LICENSE.md.
 * It is also available through the world-wide-web at this URL:
 * http://www.apache.org/licenses/LICENSE-2.0
 *
 * @copyright Copyright (c) 2024 - HiPay
 * @license   http://www.apache.org/licenses/LICENSE-2.0 Apache 2.0 Licence
 */
class ChargedAmount extends Component
{
    /**
     * @var array<string, string>
     */
    protected $listeners = [
        'shipping_method_selected' => 'refresh',
        'payment_method_selected' => 'refresh',
        'coupon_code_applied' => 'refresh',
        'coupon_code_revoked' => 'refresh',
        'shipping_address_saved' => 'refresh',
        'shipping_address_activated' => 'refresh',
        'billing_address_saved' => 'refresh',
        'billing_address_activated' => 'refresh',
    ];

    /**
     * @param Session                $checkoutSession
     * @param TransactionAmount      $transactionAmount
     * @param PriceCurrencyInterface $priceCurrency
     */
    public function __construct(
        private Session $checkoutSession,
        private TransactionAmount $transactionAmount,
        private PriceCurrencyInterface $priceCurrency
    ) {
    }

    /**
     * Force a Magewire refresh after checkout events.
     */
    public function refresh(): void
    {
        // Intentionally empty: used to trigger Magewire re-render
    }

    /**
     * Base amount charged when it differs from the displayed currency, null otherwise
     *
     * @return string|null
     * @throws LocalizedException
     * @throws NoSuchEntityException
     */
    public function getChargedAmount(): ?string
    {
        $quote = $this->checkoutSession->getQuote();

        if (!$this->transactionAmount->isBaseCurrencyCharged($quote)) {
            return null;
        }

        return $this->priceCurrency->format(
            $quote->getBaseGrandTotal(),
            false,
            PriceCurrencyInterface::DEFAULT_PRECISION,
            $quote->getStore(),
            $quote->getBaseCurrencyCode()
        );
    }
}
