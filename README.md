# Messto - Production-Ready Laravel SMS & OTP Package

[![Latest Version on Packagist](https://img.shields.io/packagist/v/gcorpllc/messto.svg?style=flat-square)](https://packagist.org/packages/gcorpllc/messto)
[![Total Downloads](https://img.shields.io/packagist/dt/gcorpllc/messto.svg?style=flat-square)](https://packagist.org/packages/gcorpllc/messto)
[![License](https://img.shields.io/packagist/l/gcorpllc/messto.svg?style=flat-square)](LICENSE.md)

**Messto** is a highly reliable, multi-provider SMS aggregator and OTP (One-Time Password) delivery package built specifically for Laravel. It features automatic failover mechanisms, fluent API messaging, native queueing, Laravel Notification Channel integration, Filament Admin Panel compatibility, and complete testing assertion utilities.

---

## 🚀 Features

- **Multi-Driver Architecture:** Out-of-the-box support for:
  - Iranian Gateways: `Kavenegar`, `Ghasedak`, `FarazSMS` (IPPanel), `SMS.ir`, `MeliPayamak`
  - International Gateways: `Twilio`, `Vonage`
  - Local / Testing: `LogDriver`
- **Automatic Failover:** Seamless backup driver chain execution if the primary provider fails.
- **Fluent Messaging API:**
  - Simple & Custom SMS (`Messto::to()->message()->send()`)
  - Pattern / Lookup SMS (`Messto::to()->pattern()->params()->send()`)
  - OTP Delivery (`Messto::to()->otp()->send()`)
  - Bulk SMS (`Messto::to(['...'])->message()->bulkSend()`)
  - Async Queued Sending (`Messto::to()->message()->sendAsync()`)
- **Laravel Notification Channel:** Use `$user->notify(new VerificationNotification())` out of the box.
- **Events & Analytics:** Dispatches `SmsSending`, `SmsSent`, `SmsFailed`, and `ProviderFailedOver`.
- **Testing & Faking:** Assertions like `Messto::assertSentTo()`, `Messto::assertSentPattern()`, and `Messto::assertNothingSent()`.
- **Filament Admin Panel Integration:** Dedicated resources for managing gateway settings, checking credit balances, and inspecting message logs.

---

## 📦 Installation

Install the package via Composer:

```bash
composer require gcorpllc/messto
```

Publish the configuration file and database migrations:

```bash
php artisan vendor:publish --provider="Gcorpllc\Messto\Providers\MesstoServiceProvider"
```

Run database migrations:

```bash
php artisan migrate
```

---

## ⚙️ Configuration

Configure your default driver and provider credentials in `config/messto.php` or via `.env`:

```env
MESSTO_DEFAULT_GATEWAY=kavenegar

# Kavenegar
MESSTO_KAVENEGAR_API_KEY=your-api-key
MESSTO_KAVENEGAR_FROM=1000...
MESSTO_KAVENEGAR_OTP_TEMPLATE=verify

# SMS.ir
MESSTO_SMSIR_API_KEY=your-api-key
MESSTO_SMSIR_FROM=3000...
MESSTO_SMSIR_OTP_TEMPLATE_ID=100000

# FarazSMS / IPPanel
MESSTO_FARAZSMS_USERNAME=uname
MESSTO_FARAZSMS_PASSWORD=pass
MESSTO_FARAZSMS_FROM=+983000...
MESSTO_FARAZSMS_OTP_PATTERN_CODE=pattern_code

# Twilio
MESSTO_TWILIO_ACCOUNT_SID=sid
MESSTO_TWILIO_AUTH_TOKEN=token
MESSTO_TWILIO_FROM=+1234567890
```

### Automatic Failover Chain

Set up a fallback chain in `config/messto.php`:

```php
'failover_chain' => [
    'kavenegar',
    'smsir',
    'melipayamak',
],
```

---

## 💻 Usage

### 1. Sending Standard SMS

```php
use Gcorpllc\Messto\Facades\Messto;

Messto::to('09123456789')
    ->message('Hello from Messto!')
    ->send();
```

### 2. Pattern / Lookup SMS

```php
Messto::to('09123456789')
    ->pattern('welcome-template', ['code' => '1234', 'name' => 'John'])
    ->send();
```

### 3. OTP (One-Time Password)

```php
Messto::to('09123456789')
    ->otp('54321')
    ->send();
```

### 4. Runtime Driver Override

```php
Messto::driver('twilio')
    ->to('+1234567890')
    ->message('Hello USA!')
    ->send();
```

### 5. Bulk SMS

```php
Messto::to(['09121111111', '09122222222'])
    ->message('Special Offer!')
    ->bulkSend();
```

### 6. Asynchronous / Queued SMS

```php
Messto::to('09123456789')
    ->message('Queued notification')
    ->sendAsync();
```

---

## 🔔 Laravel Notification Channel

Add `MesstoChannel::class` to your notification class:

```php
use Gcorpllc\Messto\Channels\MesstoChannel;
use Illuminate\Notifications\Notification;

class VerificationSms extends Notification
{
    public function via($notifiable)
    {
        return [MesstoChannel::class];
    }

    public function toMessto($notifiable)
    {
        return 'Your verification code is 9876';
    }
}
```

Define the recipient route in your Notifiable model:

```php
public function routeNotificationForMessto()
{
    return $this->mobile;
}
```

---

## 🧪 Testing & Faking

Easily fake SMS dispatches in your unit and feature tests:

```php
use Gcorpllc\Messto\Facades\Messto;

public function test_user_receives_otp()
{
    Messto::fake();

    // Perform action...

    Messto::assertSentTo('09123456789', function ($item) {
        return $item['message'] === 'Your code is 1234';
    });

    Messto::assertSentPattern('09123456789', 'otp-template', ['code' => '1234']);
}
```

---

## 🇮🇷 Persian Documentation

For detailed Persian documentation regarding Iranian SMS panel lookup configurations, pattern parameter mapping, and phone number sanitization, please see **[README.fa.md](README.fa.md)**.

---

## 📄 License

The MIT License (MIT). Please see [License File](LICENSE.md) for more information.
