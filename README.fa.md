# بسته ارسال پیامک و کد تایید Messto برای لاراول

پکیج **Messto** یک سیستم مدیریت و ارسال پیامک (SMS Aggregator) و تحویل کد تایید (OTP) پیشرفته، مطمئن و عملیاتی برای لاراول است. این پکیج قابلیت پشتیبانی از چندین پنل پیامکی ایرانی و بین‌المللی، مدیریت خودکار Failover (جابجایی هوشمند پنل در صورت بروز خطا)، ارسال صفی/ارسال پس‌زمینه (Queue)، کانال اعلان لاراول (Notification Channel)، و ابزارهای تست خودکار را ارائه می‌دهد.

---

## 🌟 ویژگی‌های کلیدی

- **پشتیبانی از سرویس‌دهندگان متعدد:**
  - پنل‌های ایرانی: **کاوه نگار (Kavenegar)**، **قاصدک (Ghasedak)**، **فراز اس‌ام‌اس / آی‌پی پنل (FarazSMS / IPPanel)**، **SMS.ir**، **ملی پیامک (MeliPayamak)**
  - پنل‌های بین‌المللی: **Twilio**، **Vonage**
  - درایور آزمایشی: **LogDriver** (ثبت در لوگ لاراول)
- **مکانیسم جابجایی هوشمند (Failover):** در صورت بروز اختلال یا خطا در پنل اصلی، سیستم به‌طور خودکار پیامک را از طریق پنل پشتیبان ارسال کرده و رویداد مربوطه را ثبت می‌کند.
- **رابط کاربردی روان (Fluent API):**
  - ارسال الگو/پترن وب‌سرویس (`Lookup`): مناسب برای ارسال سریع کد تایید زیر چند ثانیه.
  - ارسال پیامک استاندارد و تکی.
  - ارسال گروهی و انبوه (`bulkSend`).
  - ارسال صف‌بندی‌شده و غیرهمزمان (`sendAsync`).
- **پشتیبانی از سیستم اعلان‌های لاراول (Notification Channel):** ارسال آسان پیامک با متد `$user->notify(new VerificationSms());`.
- **ثبت لوگ و رویدادها (Events):** ثبت خودکار تمامی پیامک‌ها در دیتابیس و انتشار رویدادهای `SmsSending` ، `SmsSent` ، `SmsFailed` و `ProviderFailedOver`.
- **ابزار Fake و Assertion جهت تست:** امکان شبیه‌سازی ارسال پیامک در تست‌های Automated unit/feature tests با متدهای `assertSentTo` و `assertSentPattern`.

---

## 🔧 نصب و راه‌اندازی

برای نصب پکیج از طریق Composer دستور زیر را اجرا کنید:

```bash
composer require gcorpllc/messto
```

انتشار فایل تنظیمات و مایگریشن‌های دیتابیس:

```bash
php artisan vendor:publish --provider="Gcorpllc\Messto\Providers\MesstoServiceProvider"
```

اجرای مایگریشن دیتابیس:

```bash
php artisan migrate
```

---

## ⚙️ تنظیمات و ساختار الگوها (Pattern / Lookup)

تنظیمات پنل‌های پیامکی در فایل `config/messto.php` یا از طریق فایل `.env` صورت می‌گیرد.

```env
MESSTO_DEFAULT_GATEWAY=kavenegar

# کاوه‌نگار (Kavenegar)
MESSTO_KAVENEGAR_API_KEY=your_api_key
MESSTO_KAVENEGAR_FROM=1000...
MESSTO_KAVENEGAR_OTP_TEMPLATE=verify

# اس‌ام‌اس دات آی‌آر (SMS.ir)
MESSTO_SMSIR_API_KEY=your_api_key
MESSTO_SMSIR_FROM=3000...
MESSTO_SMSIR_OTP_TEMPLATE_ID=100000

# فراز اس‌ام‌اس / آی‌پی پنل (FarazSMS / IPPanel)
MESSTO_FARAZSMS_USERNAME=username
MESSTO_FARAZSMS_PASSWORD=password
MESSTO_FARAZSMS_FROM=+983000...
MESSTO_FARAZSMS_OTP_PATTERN_CODE=pattern_code
```

---

## 📝 نحوه استفاده و نمونه کدها

### ۱. ارسال پیامک بر اساس الگو (Pattern / Verification Lookup)

برای ارسال پیامک‌های خدماتی و OTP با سرعت بالا بدون گیر کردن در لیست سیاه (Blacklist) اپراتورها:

```php
use Gcorpllc\Messto\Facades\Messto;

Messto::to('09123456789')
    ->pattern('welcome-code', ['code' => '1234', 'name' => 'علی'])
    ->send();
```

### ۲. ارسال کد تایید سریع (OTP)

```php
Messto::to('09123456789')
    ->otp('88291')
    ->send();
```

### ۳. ارسال پیامک معمولی

```php
Messto::to('09123456789')
    ->message('سلام، سفارش شما با موفقیت ثبت شد.')
    ->send();
```

### ۴. ارسال گروهی (Bulk SMS)

```php
Messto::to(['09121111111', '09122222222', '09123333333'])
    ->message('اطلاعیه مهم سیستم')
    ->bulkSend();
```

### ۵. ارسال غیرهمزمان و صف‌بندی (Async / Queue)

```php
Messto::to('09123456789')
    ->message('اعلامیه صف‌بندی شده')
    ->sendAsync();
```

---

## 📱 نرمال‌سازی شماره همراه (Sanitization)

سیستم به‌طور خودکار فرمت‌های مختلف شماره همراه مانند `+989123456789`، `00989123456789` و `09123456789` را به فرمت استاندارد درایور هدف تبدیل می‌کند.

---

## 🛠 تست و شبیه‌سازی (Testing)

در تست‌های واحد و یکپارچگی نیازی به ارسال واقعی پیامک نیست:

```php
use Gcorpllc\Messto\Facades\Messto;

public function test_user_registration_sends_sms()
{
    Messto::fake();

    // اجرای کدهای مربوط به ثبت‌نام کاربر...

    Messto::assertSentTo('09123456789');
    Messto::assertSentPattern('09123456789', 'welcome-code', ['code' => '1234']);
}
```

---

## 📜 لایسنس

این پکیج تحت لایسنس MIT منتشر شده است.
