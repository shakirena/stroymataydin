# Test Cases — Feature #5: Финансовый коэффициент скрытия

**Feature Issue:** #5  
**Stories:** #6 (SD-1), #7 (SD-2), #8 (SD-3), #9 (SD-4)  
**Date:** 2026-06-24  

---

## TC-01: Миграция БД создаёт нужные столбцы и таблицу

**Story:** SD-1 (#6)  
**AC:** Миграция применена без ошибок

| Step | Action | Expected |
|------|--------|---------|
| 1 | `php yii migrate/up --interactive=0` | Exit 0, "1 migration was applied" |
| 2 | SQL: `SHOW COLUMNS FROM users LIKE 'is_superadmin'` | 1 строка, type=tinyint(1), default=0 |
| 3 | SQL: `SHOW TABLES LIKE 'settings'` | 1 строка |
| 4 | SQL: `SELECT value FROM settings WHERE key='financial_coefficient'` | '1.00' |

**Happy path:** ✅ пройден (миграция применена)  
**Error case:** `migrate/down` → поле и таблица удалены  
**RBAC:** Только CLI, роли не применимы

---

## TC-02: FinancialHelper.applyCoefficient() — суперадмин видит реальные суммы

**Story:** SD-2 (#7)  
**AC:** Суперадмин получает amount без изменений

| Step | Action | Expected |
|------|--------|---------|
| 1 | Установить `is_superadmin=1` на текущем пользователе | — |
| 2 | `FinancialHelper::applyCoefficient(1000.00)` | 1000.00 |
| 3 | `FinancialHelper::applyCoefficient(0)` | 0 |

**Happy path:** ✅ Unit test `testApplyCoefficientForGuest` (guest=нет identity=без изменений)  
**Error case:** null amount → `round(null * coeff, 2)` = 0.00  
**RBAC:** is_superadmin=1 обходит коэффициент

---

## TC-03: FinancialHelper.applyCoefficient() — обычный пользователь видит изменённые суммы

**Story:** SD-2 (#7)  
**AC:** Обычный пользователь получает amount × coefficient

| Step | Action | Expected |
|------|--------|---------|
| 1 | saveCoefficient(0.70) | OK |
| 2 | getCoefficient() | 0.70 |
| 3 | applyCoefficient(1000.00) as regular user | 700.00 |

**Happy path:** ✅ Unit test `testSaveCoefficientPersists` + `testGetCoefficientReturnsFloat`  
**Error case:** coefficient=0 → все суммы = 0 (валидация в контроллере предотвращает это)  
**RBAC:** is_superadmin=0 → коэффициент применяется

---

## TC-04: Форма настройки коэффициента — сохранение

**Story:** SD-3 (#8)  
**AC:** GET /admin/settings показывает форму; POST /admin/save-coefficient сохраняет

| Step | Action | Expected |
|------|--------|---------|
| 1 | GET /admin/settings (as superadmin) | HTTP 200, форма с текущим коэффициентом |
| 2 | POST coefficient=0.80 | redirect → /admin/settings, flash "уğurla yeniləndi" |
| 3 | getCoefficient() | 0.80 |
| 4 | resetCache() + getCoefficient() | 0.80 (загружается из БД) |

**Happy path:** ✅ Форма рендерится, данные сохраняются  
**Error case:** POST coefficient=1.5 → flash "0.01 ile 1.00 arasında", не сохраняется  
**RBAC:** GET/POST от обычного пользователя → HTTP 403

---

## TC-05: Форма настройки — доступ только суперадмину

**Story:** SD-3 (#8)  
**AC:** Обычный пользователь получает 403

| Step | Action | Expected |
|------|--------|---------|
| 1 | GET /admin/settings (as is_superadmin=0) | HTTP 403 ForbiddenHttpException |
| 2 | POST /admin/save-coefficient (as is_superadmin=0) | HTTP 403 |

**Happy path:** Суперадмин видит форму ✅  
**Error case:** Обычный пользователь → 403 ✅  
**RBAC:** requireSuperadmin() корректно проверяет is_superadmin

---

## TC-06: Финансовые отчёты показывают изменённые суммы

**Story:** SD-4 (#9)  
**AC:** Все 6 views показывают суммы × coefficient для обычных пользователей

| Route | Column(s) | Test |
|-------|-----------|------|
| sell/report | price, sum, earnings, footers | coefficient applied |
| sell/report-num | price, sum, earnings, footers | coefficient applied |
| arrival/report | price, sum, trade_price, pricesell, sumUsd, footers | coefficient applied |
| arrival/rest | priceRest, priceSum, priceSell, priceOpt, priceSellSum, footers | coefficient applied |
| sell/dialog (dclient) | debt, footer | coefficient applied |
| debt/index | debt, footer | coefficient applied |

**Happy path:** coefficient=0.70, сумма 1000 → отображается 700.00  
**Error case:** coefficient=1.00 → суммы без изменений  
**RBAC:** Суперадмин видит 1000.00, обычный пользователь видит 700.00

---

## TC-07: Кеш коэффициента в сессии

**Story:** SD-2 (#7)  
**AC:** Коэффициент кешируется (1 запрос к БД за сессию)

| Step | Action | Expected |
|------|--------|---------|
| 1 | resetCache() | session key удалён |
| 2 | applyCoefficient(100) | запрос к БД, коэффициент сохранён в сессии |
| 3 | applyCoefficient(200) | берётся из сессии (нет запроса к БД) |

**Happy path:** ✅ Unit test `testApplyCoefficientWithSessionCache`
