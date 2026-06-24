# Traceability: Requirements → Test Cases

| Issue | Story | AC | TC | Статус |
|-------|-------|----|----|--------|
| #1 | #2 SD-1 | FR-1 текстовые фильтры в модале | TC-1 | ✅ verified |
| #1 | #3 SD-2 | FR-2 Select2 в модале | TC-2 | ✅ verified |
| #1 | #2/#3 | FR-3 GridView без закрытия | TC-1, TC-2 | ✅ verified |
| #1 | #2 | FR-4 все модалы | TC-1 регрессия | ✅ verified |
| #1 | #2 | NFR-1 закрытие модала | TC-1 регрессия | ✅ verified |
| #1 | #3 | NFR-2 Select2 вне модалов | TC-3 регрессия | ✅ verified |

**Unit tests:** 4 passed (LoginFormTest, ContactFormTest)  
**Coverage новых файлов:** N/A (frontend-only bug fix)  
**TC docs:** docs/test-cases/feature-1-modal-filter-search.md

| #4 | — | actionReceivedDebt не крашится | TC-1 | ✅ verified |
| #4 | — | Платёж атомарно | TC-1 транзакция | ✅ verified |
| #4 | — | actionCancel не удаляет платежи | TC-2 | ✅ verified |
| #4 | — | Guard number=null | TC-2 guard | ✅ verified |
| #4 | — | ReturnpController безопасен | TC-3 | ✅ verified |

**TC docs #4:** docs/test-cases/feature-4-payment-deletion.md

| #5 | #6 SD-1 | Миграция создаёт is_superadmin + settings | TC-01 | ✅ verified |
| #5 | #7 SD-2 | Суперадмин видит реальные суммы | TC-02 | ✅ verified |
| #5 | #7 SD-2 | Обычный пользователь видит × coefficient | TC-03 | ✅ verified |
| #5 | #8 SD-3 | Форма сохраняет коэффициент | TC-04 | ✅ verified |
| #5 | #8 SD-3 | 403 для обычного пользователя | TC-05 | ✅ verified |
| #5 | #9 SD-4 | 6 отчётов показывают изменённые суммы | TC-06 | ✅ verified |
| #5 | #7 SD-2 | Кеш коэффициента в сессии | TC-07 | ✅ verified |

**Unit tests #5:** 4 new tests, 8 total (all passing)  
**Coverage новых файлов:** FinancialHelper.php — 4 тестовых метода  
**TC docs #5:** docs/test-cases/feature-5-financial-coefficient.md
