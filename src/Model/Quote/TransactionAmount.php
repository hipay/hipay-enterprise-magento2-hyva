<?php

declare(strict_types=1);

namespace HiPay\FullserviceHyvaCheckout\Model\Quote;

use HiPay\FullserviceMagento\Model\ConfigFactory;
use Magento\Quote\Model\Quote;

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
class TransactionAmount
{
    /**
     * @var array<int, bool>
     */
    private array $useOrderCurrency = [];

    /**
     * @param ConfigFactory $configFactory
     */
    public function __construct(
        private ConfigFactory $configFactory
    ) {
    }

    /**
     * Amount sent to HiPay, same rule as the order request
     *
     * @param Quote $quote
     * @return float
     */
    public function getAmount(Quote $quote): float
    {
        return $this->useOrderCurrency($quote)
            ? (float) $quote->getGrandTotal()
            : (float) $quote->getBaseGrandTotal();
    }

    /**
     * Currency sent to HiPay, same rule as the order request
     *
     * @param Quote $quote
     * @return string
     */
    public function getCurrencyCode(Quote $quote): string
    {
        return $this->useOrderCurrency($quote)
            ? (string) $quote->getQuoteCurrencyCode()
            : (string) $quote->getBaseCurrencyCode();
    }

    /**
     * Customer is charged in base currency, different from the displayed one
     *
     * @param Quote $quote
     * @return bool
     */
    public function isBaseCurrencyCharged(Quote $quote): bool
    {
        return !$this->useOrderCurrency($quote)
            && $quote->getBaseCurrencyCode() !== $quote->getQuoteCurrencyCode();
    }

    /**
     * "Use order currency for transaction" setting for the quote store
     *
     * @param Quote $quote
     * @return bool
     */
    private function useOrderCurrency(Quote $quote): bool
    {
        $storeId = (int) $quote->getStoreId();

        if (!isset($this->useOrderCurrency[$storeId])) {
            $config = $this->configFactory->create(['params' => ['storeId' => $storeId]]);
            $this->useOrderCurrency[$storeId] = (bool) $config->useOrderCurrency();
        }

        return $this->useOrderCurrency[$storeId];
    }
}
