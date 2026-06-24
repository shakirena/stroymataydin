# Story Memory — Feature #5

---

## 📋 Задача
*(заполнил analyst)*

**Feature:** Финансовый коэффициент скрытия
**Issue:** #5
**Stories:** #6 (SD-1 миграция БД), #7 (SD-2 FinancialHelper), #8 (SD-3 форма настройки), #9 (SD-4 применить в views)
**Business value:** Скрыть реальные финансовые цифры от рядовых сотрудников; суперадмин видит реальные данные
**Domain:** Balance / Sell / Arrival / Debt
**Size:** M (суммарно по 4 stories)

**AC (кратко):**
- Given пользователь с is_superadmin=1 When открывает отчёт Then видит реальные суммы
- Given пользователь с is_superadmin=0 When открывает отчёт Then видит суммы × coefficient
- Given суперадмин When сохраняет новый коэффициент Then он применяется немедленно

---

## 🏗️ Архитектура
*(заполнил architect)*

**Новые файлы:**
- `components/FinancialHelper.php` — статичный хелпер applyCoefficient($amount)
- `migrations/m260624_000001_add_superadmin_and_settings.php` — миграция
- `views/admin/settings.php` — форма коэффициента

**Изменённые файлы:**
- `models/Users.php` — добавить is_superadmin в rules() + attributeLabels()
- `controllers/AdminController.php` — actionSettings() + actionSaveCoefficient()
- `views/sell/report.php` — FinancialHelper::applyCoefficient() на денежные колонки
- `views/sell/report_num.php` — то же
- `views/arrival/report.php` — то же
- `views/arrival/rest.php` — то же
- `views/sell/dclient.php` — колонка debt + footer
- `views/debt/index.php` — суммы долгов

**DB Changes:**
- `users`: +`is_superadmin TINYINT(1) DEFAULT 0`
- Новая таблица: `settings(key VARCHAR(64) PK, value TEXT)`, запись `financial_coefficient=1.00`

**Key Decisions:**
- ADR-1: settings таблица key-value для коэффициента (не отдельная колонка)
- ADR-2: FinancialHelper компонент — единственное место логики
- ADR-3: Кеш коэффициента в сессии Yii2 (1 запрос к БД за сессию)

---

## 💻 Реализация
*(заполняет developer)*

**Branch:** `feature/5-financial-coefficient`

---

## 🔒 Security Review
*(заполняет security-reviewer)*

---

## ✅ QA
*(заполнил qa-lead 2026-06-24)*

**Unit tests:** 8 passed (4 new: FinancialHelperTest)
**Coverage (new files):** FinancialHelper.php — 4 test methods, all branches covered
**TC doc:** docs/test-cases/feature-5-financial-coefficient.md (7 TCs)
**Verdict:** qa:passed ✅
