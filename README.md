# Insurance Calculation API (ВЗР)

REST API для расчета стоимости страховки для выезжающих за рубеж. Приложение реализовано на Symfony с соблюдением принципов SOLID, PSR стандартов и лучших практик разработки.

## 🚀 Основные возможности

- **Расчет стоимости страховки** по формуле: `(Коэффициент дня × Количество дней)`
- **Поддержка multiple currencies** (EUR, USD) с конвертацией в рубли
- **Валидация входных данных** с детализированными ошибками
- **Чистая архитектура** с разделением ответственности
- **Полная документация** кода и API

## 📊 Форматы данных

### Входные данные (JSON)
```json
{
  "amount": 30000,
  "startDate": "2025-10-01",
  "endDate": "2025-10-03",
  "currencyCode": "EUR"
}
```

### Выходные данные (JSON)
```json
{
  "priceInCurrency": 1.8,
  "priceInRubles": 144.0,
  "days": 3,
  "dayRate": 0.6,
  "currencyRate": 80.0,
  "amount": 30000
}
```

## 🛠 Технологический стек

- **Framework**: Symfony 7.x
- **PHP**: 8.2+
- **Денежные расчеты**: MoneyPHP library
- **Документация**: PHPDoc

## 📦 Установка и запуск

### Требования
- PHP 8.2+
- Composer
- Symfony CLI (опционально)

### Установка
```bash
# Создание проекта
git clone https://github.com/3au4uwkos/insurance-calculation.git

# Установка зависимостей
composer install

# Запуск сервера
symfony server:start
# или
php -S localhost:8000 -t public/
```

## 🏗 Архитектура приложения

### Структура проекта
```
src/
├── Controller/
│   └── InsuranceCalculationController.php
├── Service/
│   ├── Insurance/
│   │   ├── InsuranceCalculator.php
│   │   └── DayRateCoefficientProvider.php
│   └── Currency/
│       ├── CurrencyExchangeServiceInterface.php
│       └── MockCurrencyExchangeService.php
└── Dto/
    ├── CalculationRequest.php
    └── CalculationResponse.php
```

### Ключевые компоненты

#### 1. DTO объекты
- **`CalculationRequest`** - Входные данные с валидацией
- **`CalculationResponse`** - Выходные данные расчета

#### 2. Сервисы
- **`InsuranceCalculator`** - Основной сервис расчета
- **`DayRateCoefficientProvider`** - Провайдер коэффициентов
- **`CurrencyExchangeServiceInterface`** - Интерфейс конвертации валют
- **`MockCurrencyExchangeService`** - Реализация с фиксированными курсами

#### 3. Контроллер
- **`InsuranceCalculationController`** - Обработка HTTP запросов

## 🔧 Конфигурация

### Коэффициенты расчета
```php
// DayRateCoefficientProvider.php
private const array RATE_MAP = [
    30000 => '0.6', // Для суммы 30,000
    50000 => '0.8'  // Для суммы 50,000
];
```

### Курсы валют
```php
// MockCurrencyExchangeService.php
private const array RATE_MAP = [
    'USD' => ['RUB' => '70'],
    'EUR' => ['RUB' => '80']
];
```

## 📡 API Endpoints

### Расчет стоимости страховки
**POST** `/api/calculate`

```bash
curl -X POST http://localhost:8000/api/calculate \
  -H "Content-Type: application/json" \
  -d '{
    "amount": 30000,
    "startDate": "2025-10-01",
    "endDate": "2025-10-03",
    "currencyCode": "EUR"
  }'
```

### Пример ответа
```json
{
  "priceInCurrency": 1.8,
  "priceInRubles": 144.0,
  "days": 3,
  "dayRate": 0.6,
  "currencyRate": 80.0,
  "amount": 30000
}
```

### Пример ошибки
```json
{
  "success": false,
  "errors": [
    {
      "propertyPath": "amount",
      "message": "Insurance amount 25000 is not supported."
    }
  ]
}
```

## ✅ Валидация

Приложение проверяет:
- ✅ Страховая сумма (30000 или 50000)
- ✅ Формат дат (YYYY-MM-DD)
- ✅ Корректность дат (дата начала ≤ дата окончания)
- ✅ Код валюты (EUR или USD)

## 💡 Принципы разработки

### SOLID принципы
- **Single Responsibility** - Каждый сервис отвечает за одну задачу
- **Open/Closed** - Легкое добавление новых валют и коэффициентов
- **Liskov Substitution** - Интерфейсы позволяют заменять реализации
- **Interface Segregation** - Узкоспециализированные интерфейсы
- **Dependency Inversion** - Зависимости через интерфейсы

### PSR стандарты
- **PSR-4** - Autoloading
- **PSR-7** - HTTP Message Interface
- **PSR-11** - Container Interface
- **PSR-12** - Coding Style

## Безопасность
- ✅ Защита от переполнения числовых значений
- ✅ Обработка исключений
- ✅ Предсказуемые ответы API

## 🔮 Расширение функциональности

### Легкое добавление новых валют
```php
// Добавить в RATE_MAP
private const array RATE_MAP = [
    'USD' => ['RUB' => '70'],
    'EUR' => ['RUB' => '80'],
    'GBP' => ['RUB' => '90'] // Новая валюта
];
```

### Добавление новых коэффициентов
```php
// Расширить RATE_MAP
private const array RATE_MAP = [
    30000 => '0.6',
    50000 => '0.8',
    100000 => '1.0' // Новый коэффициент
];
```

## 📊 Примеры расчетов

### Пример 1: EUR, 3 дня, 30000
```
Коэффициент: 0.6 × 3 дня = 1.8 EUR
Курс: 1 EUR = 80 RUB
Итого: 1.8 × 80 = 144 RUB
```

### Пример 2: USD, 5 дней, 50000
```
Коэффициент: 0.8 × 5 дней = 4.0 USD
Курс: 1 USD = 70 RUB
Итого: 4.0 × 70 = 280 RUB
```

## 🤝 Разработчик

**Матвей Зайцев**  
Email: [3au4uwkos@gmail.com](mailto:3au4uwkos@gmail.com)  
GitHub: [https://github.com/username](https://github.com/3au4uwkos)

## 📄 Лицензия

Проект разработан в рамках тестового задания. Использование разрешено для образовательных целей.
