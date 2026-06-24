# Architecture — Feature #5: Финансовый коэффициент скрытия

**Issue:** #5  
**Date:** 2026-06-24  
**Author:** architect

---

## ERD — новые/изменённые таблицы

```
users (existing)
  + is_superadmin TINYINT(1) DEFAULT 0 NOT NULL

settings (new)
  key   VARCHAR(64) PRIMARY KEY
  value TEXT
  -- row: ('financial_coefficient', '0.70')
```

---

## Architecture Decision Record (ADR)

### ADR-1: Где хранить коэффициент

**Context:** Коэффициент нужен при каждом рендере отчёта.  
**Decision:** Таблица `settings` с key-value парами — одна строка `financial_coefficient`.  
**Rationale:** Простейшее решение, не требует новой модели с отдельными полями. Можно позже расширить.  
**Consequences:** Нет схемы валидации в БД, но валидация в PHP (0.01–1.00).

### ADR-2: Где применять коэффициент

**Context:** Коэффициент нужен в 6 view-файлах.  
**Decision:** Компонент `app\components\FinancialHelper` со статичным методом `applyCoefficient($amount)`.  
Внутри: если текущий пользователь `is_superadmin` → вернуть сумму без изменений; иначе → умножить на коэффициент из кеша/БД.  
**Rationale:** Единственное место логики — не размазывать по controllers/views.  
**Consequences:** Нужно подключить компонент в `config/web.php` → `components`.

### ADR-3: Кеширование коэффициента

**Context:** Не делать запрос к БД на каждую строку GridView.  
**Decision:** Использовать `Yii::$app->session` — хранить коэффициент в сессии. При изменении — сбрасывать сессионный ключ.  
**Rationale:** FileCache уже настроен. Сессия проще для пользовательских данных.

---

## API / Action Contracts

### GET /admin/settings

**Controller:** `AdminController::actionSettings()`  
**Access:** только `is_superadmin=1`  
**Response:** рендер `views/admin/settings.php` с текущим коэффициентом

### POST /admin/save-coefficient

**Controller:** `AdminController::actionSaveCoefficient()`  
**Input:** `coefficient` (float, 0.01–1.00)  
**Access:** только `is_superadmin=1`  
**Response:** redirect к /admin/settings с flash-сообщением  
**Side effects:** обновляет `settings` таблицу, сбрасывает сессионный ключ `financial_coefficient`

---

## Новые файлы

```
components/FinancialHelper.php          — статичный хелпер applyCoefficient($amount)
migrations/m260624_000001_add_superadmin_and_settings.php
views/admin/settings.php               — форма ввода коэффициента
```

## Изменённые файлы

```
models/Users.php                        — добавить поле is_superadmin в rules() + attributeLabels()
controllers/AdminController.php         — добавить actionSettings() + actionSaveCoefficient()
views/sell/report.php                   — обернуть денежные значения в FinancialHelper::applyCoefficient()
views/sell/report_num.php               — то же
views/arrival/report.php               — то же
views/arrival/rest.php                 — то же
views/sell/dclient.php                 — то же (колонка debt + footer)
views/debt/index.php                   — то же
```

---

## Code Stubs

### components/FinancialHelper.php

```php
<?php
namespace app\components;

use Yii;

class FinancialHelper
{
    public static function applyCoefficient($amount)
    {
        $user = Yii::$app->user->identity;
        if (!$user || $user->is_superadmin) {
            return $amount;
        }
        $coefficient = Yii::$app->session->get('financial_coefficient');
        if ($coefficient === null) {
            $setting = \Yii::$app->db->createCommand(
                "SELECT value FROM settings WHERE `key`='financial_coefficient'"
            )->queryScalar();
            $coefficient = ($setting !== false) ? (float)$setting : 1.0;
            Yii::$app->session->set('financial_coefficient', $coefficient);
        }
        return round($amount * $coefficient, 2);
    }
}
```

### Пример применения в view

```php
// Было:
'value' => function($model) { return round($model['sum'], 2); }

// Стало:
'value' => function($model) { return \app\components\FinancialHelper::applyCoefficient($model['sum']); }
```

### Migration stub

```php
public function up()
{
    $this->addColumn('users', 'is_superadmin', $this->tinyInteger(1)->notNull()->defaultValue(0));
    $this->createTable('settings', [
        'key'   => $this->string(64)->notNull(),
        'value' => $this->text(),
        'PRIMARY KEY ([[key]])',
    ]);
    $this->insert('settings', ['key' => 'financial_coefficient', 'value' => '1.00']);
}
```
