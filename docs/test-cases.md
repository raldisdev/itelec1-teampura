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
| TC07 | R4: order 2 servings of Pork Adobo | Order saved, servings_left down by 2 | Not run |
| TC08 | R4: order more than servings left | Validation error, nothing saved | Not run |
| TC09 | R4: open order status page | Order and its items shown | Not run |
| TC10 | R5: add an ulam in /admin | Saved, flash message, shows on Menu | Not run |
| TC11 | R5: edit then delete an ulam | Changes saved, deleted ulam gone | Not run |
| TC12 | R5: update an order's status | New status saved and shown | Not run |
| TC13 | R6: open /api/menu | JSON list of ulam from the database | Not run |
| TC14 | R2: view pages at phone width | Layout fits, nothing cut off | Pass |
| TC15 | R7: check every form | Each form has a CSRF token | Not run |

Note for TC15: the Menu search form uses GET, so it has no CSRF token. Only POST forms (Contact Us, and later the order and admin forms) need @csrf. The Contact Us form already has it. TC15 will be run when all forms exist.
