# Changelog

## 1.6.0
- **Fix** : Fixed PayPal and Apple Pay amount and currency to follow the "Use order currency for transaction" setting, and added the "You will be charged for" amount in the order summary.
- **Fix** : Fixed Apple Pay showing the terms and conditions message and the unsupported browser message at the same time.
- **Fix** : Fixed saved cards (one-click) layout overflowing the payment column in the Hyvä one-page checkout.
- **Fix** : Fixed saved card deletion from the customer account.
- **Fix** : Fixed security of order cancellation on return from the HiPay payment page.
- **Add** : Added Google Pay payment method.
- **Add** : Added native Hyvä Checkout payment API integration with a shared payment script for all payment methods.
- **Fix** : Fixed security of payment data sent from the checkout: only the fields allowed by each payment method are saved.
- **Add** : Added compatibility with Hyvä Checkout 3.x.

## 1.5.0
- **Add** : Added Bizum payment method.
- **Add** : Added Bancomat Pay payment method.
- **Add** : Added MyBank payment method.
- **Add** : Added multi-browser support for Apple Pay.
- **Fix** : Fixed various checkout issues affecting payment method selection, order cancellation, and Apple Pay display.

## 1.4.1
- **Fix** : Fixed MB Way payment methods with recent Hyvä Checkout 1.3.x versions.

## 1.4.0
- **Add** : Added iDEAL payment method (hosted page and hosted fields).
- **Add** : Added Bancontact hosted fields payment method.
- **Add** : Added Multibanco payment method (hosted page with payment reference and hosted fields).
- **Add** : Added MB Way payment method (hosted page and hosted fields).
- **Add** : Added Przelewy24 payment method.

## 1.3.0
- Added compatibility with Hyvä Checkout 1.3.x with full Content Security Policy (CSP) support.
- Improved PayPal and Apple Pay rendering: terms & required-address validation before payment, and clearer error messaging.
## 1.0.0
- Add Hyvä Checkout initial compatibility with Credit Card hosted fields, Alma (3x and 4x), Apple Pay, Paypal integrated payment methods and from HiPay Enterprise hosted page payment service
