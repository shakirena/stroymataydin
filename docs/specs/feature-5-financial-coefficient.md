# Spec — Feature #5: Финансовый коэффициент скрытия

**Issue:** #5  
**Date:** 2026-06-24  
**Author:** analyst

---

## Business Context

Владелец бизнеса хочет скрывать реальные финансовые цифры от рядовых сотрудников.  
Суперадмин видит реальные данные; остальные пользователи видят суммы умноженные на коэффициент (например 0.7 — показывает 70% от реальной суммы).

---

## Functional Requirements

| FR | Description |
|----|-------------|
| FR-1 | Поле `is_superadmin` (TINYINT) в таблице `users` — различает суперадмина от остальных |
| FR-2 | Таблица `settings` с записью `financial_coefficient` — хранит коэффициент (DECIMAL 0.01–1.00) |
| FR-3 | Суперадмин: отдельная форма редактирования коэффициента в Admin-панели |
| FR-4 | Коэффициент применяется к денежным колонкам в: sell/report, sell/report-num, arrival/report, arrival/rest, sell/dialog, debt/index |
| FR-5 | Суперадмин видит реальные суммы (коэффициент не применяется) |

## Non-Functional Requirements

| NFR | Description |
|-----|-------------|
| NFR-1 | Коэффициент кешируется в сессии/кеше, не делает запрос к БД на каждую строку |
| NFR-2 | Без права суперадмина — форма настройки коэффициента недоступна (403) |
| NFR-3 | Изменение коэффициента немедленно отражается в отчётах (без кеша долее 1 запроса) |

---

## User Stories

### Story SD-1: Суперадмин видит реальные суммы

**Given** пользователь авторизован с флагом `is_superadmin=1`  
**When** он открывает любой финансовый отчёт (sell/report, debt/index и т.д.)  
**Then** суммы отображаются без изменений (коэффициент = 1.0)

**Size:** S  
**Priority:** High  
**Component:** backend

---

### Story SD-2: Обычный пользователь видит изменённые суммы

**Given** пользователь авторизован с флагом `is_superadmin=0`  
**When** он открывает финансовый отчёт  
**Then** все денежные суммы умножены на коэффициент из настроек

**Size:** M  
**Priority:** High  
**Component:** backend + frontend

---

### Story SD-3: Суперадмин управляет коэффициентом

**Given** суперадмин открывает страницу настроек (`/admin/settings`)  
**When** он вводит новый коэффициент (число от 0.01 до 1.00) и сохраняет  
**Then** новый коэффициент сохраняется в БД и применяется немедленно

**Size:** S  
**Priority:** High  
**Component:** backend + frontend

---

### Story SD-4: Миграция БД для is_superadmin и settings

**Given** выполнена команда `php yii migrate/up --interactive=0`  
**When** миграция применена  
**Then** в таблице `users` появилось поле `is_superadmin TINYINT(1) DEFAULT 0` и создана таблица `settings(key VARCHAR, value TEXT)`

**Size:** XS  
**Priority:** High  
**Component:** backend

---

## Affected Views

| Route | View File | Financial Columns |
|-------|-----------|------------------|
| sell/report | views/sell/report.php | sum, price, итоги |
| sell/report-num | views/sell/report_num.php | sum, итоги |
| arrival/report | views/arrival/report.php | price, sum, итоги |
| arrival/rest | views/arrival/rest.php | price, sum, итоги |
| sell/dialog | views/sell/dclient.php | debt, footer суммы |
| debt/index | views/debt/index.php | sum, итоги |
