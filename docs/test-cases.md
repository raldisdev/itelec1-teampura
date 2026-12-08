# Test Cases: TEAMpura Carinderia System

Tester: Airene Q. Villacorta

Status values: Not run / Pass / Fail (update after testing each feature)

| ID | What to test | Expected result | Status |
|----|--------------|-----------------|--------|
| TC01 | R1: run php artisan migrate:fresh --seed | Finishes with no errors | Pass |
| TC02 | R1: open ulams table in phpMyAdmin | 12 ulam rows, 6 categories | Pass |
| TC03 | R3: open the Menu page | Ulam list loads from the database | Pass |
| TC04 | R3: search the Menu for adobo | Only matching ulam shown | Pass |
| TC05 | R3: submit Contact Us with valid data | Saved to DB and success message | Pass |
| TC06 | R3: submit Contact Us empty | Validation errors, nothing saved | Pass |
| TC07 | R4: order 2 servings of Pork Adobo | Order saved, servings_left down by 2 | Pass |
| TC08 | R4: order more than servings left | Validation error, nothing saved | Pass |
| TC09 | R4: open order status page | Order and its items shown | Pass |
| TC10 | R6: admin ulam create validation | Required field errors shown; no row added | Pass |
| TC11 | R6: admin ulam create, edit, delete | Each action updates DB and displays green flash message | Pass |
| TC12 | R6: admin order status update | Order status updates to Completed with flash confirmation | Pass |
| TC13 | R7: JSON catalog web service | Returns JSON object with count and data array of active ulams | Pass |
| TC14 | R2: view pages at phone width | Layout fits, nothing cut off | Pass |
| TC15 | R7: check every form | Each POST/PUT/PATCH/DELETE form has a CSRF token | Pass |

Notes:
- TC13: the JSON endpoint is `/api/catalog` (also `/api/catalog?category=1` filters by category).
- TC15: the Menu search form uses GET, so it has no CSRF token. Only POST/PUT/PATCH/DELETE forms need `@csrf`: Contact Us, the order form, the admin create/edit forms, the delete forms, and the status forms.
