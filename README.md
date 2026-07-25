# WPZylos Logger

[![PHP Version](https://img.shields.io/badge/php-%5E8.0-blue)](https://php.net)
[![License](https://img.shields.io/badge/license-MIT-green)](LICENSE)
[![GitHub](https://img.shields.io/badge/GitHub-KYNetCode-181717?logo=github)](https://github.com/KYNetCode/wpzylos-logger)

PSR-3 compliant logging for WPZylos framework.

📖 **[Full Documentation](https://wpzylos.com)** | 🐛 **[Report Issues](https://github.com/KYNetCode/wpzylos-logger/issues)**

---

## ✨ Features

- **PSR-3 Compliant** — Standard `LoggerInterface` implementation
- **8 Log Levels** — Emergency through Debug
- **Context Interpolation** — `{placeholder}` token support
- **Exception Stack Traces** — Auto-appended via `exception` context key
- **Daily Log Files** — Automatic daily file rotation
- **Minimum Level Filter** — Only log above a threshold
- **Log Cleanup** — `cleanOldLogs()` deletes old files
- **ServiceProvider** — Container-ready with PSR-3 binding

---

## 📋 Requirements

| Requirement | Version |
| ----------- | ------- |
| PHP         | ^8.0    |
| WordPress   | 6.0+    |

---

## 🚀 Installation

```bash
composer require KYNetCode/wpzylos-logger
```

---

## 📖 Quick Start

### 1. Register ServiceProvider

```php
$app->register(new \WPZylos\Framework\Logger\LoggerServiceProvider());
```

### 2. Use via Container

```php
use Psr\Log\LoggerInterface;

$logger = $app->make(LoggerInterface::class);
// or: $app->make('log');
// or: $app->make('logger');

$logger->info('User {name} logged in', ['name' => 'John']);
$logger->error('Payment failed', ['order_id' => 456]);
```

### 3. Direct Instantiation

```php
use WPZylos\Framework\Logger\Logger;

$logger = new Logger($context, null, 'warning');
$logger->warning('Low disk space');
```

---

## 🏗️ Core Features

### Log Levels

```php
$logger->emergency('System is unusable');
$logger->alert('Action must be taken immediately');
$logger->critical('Critical conditions');
$logger->error('Error conditions');
$logger->warning('Warning conditions');
$logger->notice('Normal but significant condition');
$logger->info('Informational messages');
$logger->debug('Debug-level messages');
```

### Context Data

```php
$logger->info('Order placed', [
    'order_id' => $order->id,
    'user_id' => $user->id,
    'total' => $order->total,
]);
```

### Log Files

```php
// Logs written to: wp-content/uploads/{slug}/logs/2025-01-15.log
$logger->info('Application started');

// Clean old logs (30 days default)
$deleted = $logger->cleanOldLogs(30);
```

---

## 📦 Related Packages

| Package                                                                | Description            |
| ---------------------------------------------------------------------- | ---------------------- |
| [wpzylos-core](https://github.com/KYNetCode/wpzylos-core)         | Application foundation |
| [wpzylos-scaffold](https://github.com/KYNetCode/wpzylos-scaffold) | Plugin template        |

---

## 📖 Documentation

For comprehensive documentation, tutorials, and API reference, visit **[wpzylos.com](https://wpzylos.com)**.

---

## ☕ Support the Project

- [GitHub Sponsors](https://github.com/sponsors/KYNetCode)
- [PayPal Donate](https://www.paypal.com/donate/?hosted_button_id=66U4L3HG4TLCC)

---

## 📄 License

MIT License. See [LICENSE](LICENSE) for details.

---

## 🤝 Contributing

Contributions are welcome! Please see [CONTRIBUTING.md](CONTRIBUTING.md) for guidelines.

---

**Made with ❤️ by [KYNetCode](https://github.com/KYNetCode)**
