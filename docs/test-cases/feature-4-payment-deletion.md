# Test Cases: Оплаты задолженностей клиентов удаляются
**Issue:** #4  
**Type:** critical bug fix  
**Component:** backend (SellController, ReturnpController)  
**Date:** 2026-04-27  

---

## TC-1: Платёж записывается корректно при любом состоянии клиента

**AC:** `actionReceivedDebt` не падает с Fatal Error

### Happy Path
| Шаг | Действие | Ожидаемый результат |
|-----|---------|-------------------|
| 1 | Клиент с активным долгом — нажать "Ödəmək" | Форма оплаты открылась |
| 2 | Ввести сумму и подтвердить | Запрос POST → `sell/received-debt` |
| 3 | Проверить dclient таблицу | Новая запись: `debt = -sum, id_client = X, number = NULL` |
| 4 | Проверить costs таблицу | Новая запись: `id_type = 1, fid = dclient.id, sum = amount` |

### Error Case (клиент без активных продаж)
| Шаг | Действие | Ожидаемый результат |
|-----|---------|-------------------|
| 1 | Вызвать `sell/received-debt?id=X&sum=100&...` | Возвращает `0` (не fatal error) |
| 2 | Проверить `runtime/logs/app.log` | Ошибка залогирована через `Yii::error()` |

### Транзакционность
| Шаг | Проверка | Ожидаемый результат |
|-----|---------|-------------------|
| 1 | dclient.save() ✓, cost.save() ✗ | Rollback — ни одна запись не сохранена |
| 2 | Оба save() ✓ | Commit — обе записи атомарно сохранены |

---

## TC-2: Отмена продажи не удаляет платёжные записи

**AC:** `actionCancel` с `debt >= 0` условием

### Happy Path
| Шаг | Действие | Ожидаемый результат |
|-----|---------|-------------------|
| 1 | Записать платёж для клиента → dclient #X (debt=-500, number=NULL) | Платёж создан |
| 2 | Отменить продажу #Y (`sell/cancel?number=Y`) | `actionCancel` вызван |
| 3 | Проверить dclient | Платёжная запись #X **НЕ удалена** (debt<0, number=NULL) |
| 4 | Проверить dclient | Долговая запись для #Y **удалена** (debt>=0, number=Y) |

### Guard: нулевой номер не триггерит массовое удаление
| Шаг | Действие | Ожидаемый результат |
|-----|---------|-------------------|
| 1 | Гипотетический вызов с number=null/0 | `if ($number)` guard → deleteAll НЕ вызван |
| 2 | Проверить dclient | Все 8464+ платёжных записей остались нетронутыми |

---

## TC-3: ReturnpController::actionCancel не вызывает массовое удаление

**AC:** Используется `$number` напрямую, не `$row->number`

### Happy Path
| Шаг | Действие | Ожидаемый результат |
|-----|---------|-------------------|
| 1 | Отменить возврат `returnp/cancel?number=N` | Только dclient записи с `number=N AND number IS NOT NULL` удалены |
| 2 | Проверить платёжные записи (number IS NULL) | Все сохранены |

---

## TC-4: Unit tests (автоматизированные)

| Тест | Результат |
|------|-----------|
| ContactFormTest | ✅ PASS |
| LoginFormTest: Login no user | ✅ PASS |
| LoginFormTest: Login wrong password | ✅ PASS |
| LoginFormTest: Login correct | ✅ PASS |

**Итого:** 4 tests, 15 assertions, 0 failures

**Coverage новых файлов:** N/A — изменены существующие контроллеры, новых PHP-файлов нет

---

## Трассировка AC → TC

| AC | TC | Тип |
|----|-----|-----|
| actionReceivedDebt не крашится | TC-1 | Ручное |
| Платёж атомарно сохраняется | TC-1 транзакция | Ручное |
| actionCancel не удаляет платежи | TC-2 | Ручное |
| Guard против number=null | TC-2 guard | Ручное |
| ReturnpController безопасен | TC-3 | Ручное |
