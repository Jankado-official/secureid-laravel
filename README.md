# SecureID Laravel Wrapper

A beautiful Laravel wrapper for the SecureID Verification API.

## Installation
```bash
composer require jankado/secureid-laravel
```

Publish the config file:
```bash
php artisan vendor:publish --tag="secureid-config"
```

## Setup
Add your variables to `.env`:
```env
SECUREID_API_KEY=your_key
SECUREID_SANDBOX=true
SECUREID_BASE_URL=https://api.yourdomain.com/api/
```

## Usage
```php
use Jankado\SecureID\Laravel\Facades\SecureID;

$result = SecureID::verifyNIN('12345678901');
```
