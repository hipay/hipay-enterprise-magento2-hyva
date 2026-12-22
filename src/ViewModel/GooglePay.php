<?php

declare(strict_types=1);

namespace HiPay\FullserviceHyvaCheckout\ViewModel;

use HiPay\FullserviceHyvaCheckout\Model\Quote\TransactionAmount;
use Magento\Checkout\Model\Session;
use Magento\Directory\Helper\Data as DirectoryHelper;
use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Exception\NoSuchEntityException;
use Magento\Framework\Locale\ResolverInterface;
use Magento\Framework\View\Element\Block\ArgumentInterface;
use Magento\Quote\Model\Quote;
use Magento\Store\Model\ScopeInterface;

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
class GooglePay implements ArgumentInterface
{
    /**
     * @param Session              $checkoutSession
     * @param TransactionAmount    $transactionAmount
     * @param ScopeConfigInterface $scopeConfig
     * @param ResolverInterface    $localeResolver
     */
    public function __construct(
        private Session $checkoutSession,
        private TransactionAmount $transactionAmount,
        private ScopeConfigInterface $scopeConfig,
        private ResolverInterface $localeResolver
    ) {
    }

    /**
     * Return true when Google Pay is enabled for the current store.
     *
     * @return bool
     */
    public function isActive(): bool
    {
        return $this->scopeConfig->isSetFlag('payment/hipay_googlepay/active', ScopeInterface::SCOPE_STORE);
    }

    /**
     * Return the store locale sent to the HiPay SDK.
     *
     * @return string
     */
    public function getLocale(): string
    {
        return strtolower((string) $this->localeResolver->getLocale());
    }

    /**
     * Return quote data required by the Google Pay frontend initializer.
     *
     * @return array{country_id: string, currency_code: string, grand_total: float}
     * @throws LocalizedException
     * @throws NoSuchEntityException
     */
    public function getQuoteInformations(): array
    {
        $quote = $this->checkoutSession->getQuote();

        return [
            'country_id' => $this->getCountryId($quote),
            'currency_code' => $this->transactionAmount->getCurrencyCode($quote),
            'grand_total' => $this->transactionAmount->getAmount($quote),
        ];
    }

    /**
     * Resolve the country from the billing address, then shipping, then the store default.
     *
     * @param Quote $quote
     * @return string
     */
    private function getCountryId(Quote $quote): string
    {
        $countryId = (string) $quote->getBillingAddress()->getCountryId();

        if ($countryId === '' && !$quote->getIsVirtual()) {
            $countryId = (string) $quote->getShippingAddress()->getCountryId();
        }

        if ($countryId === '') {
            $countryId = (string) $this->scopeConfig->getValue(
                DirectoryHelper::XML_PATH_DEFAULT_COUNTRY,
                ScopeInterface::SCOPE_STORE,
                $quote->getStoreId()
            );
        }

        return $countryId;
    }
}
