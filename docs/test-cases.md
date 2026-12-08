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

## Detailed Execution Steps (Milestones 4 & 5)
| ID | Steps | Actual Result |
| :--- | :--- | :--- |
| TC07 | Open `/orders/create`, enter valid customer details, future pickup time, Pork Adobo, and 2 servings; click **Place order** | Redirected to `/orders/{ref}` with green flash message; `servings_left` dropped from 20 to 18 |
| TC08 | Submit `/orders/create` requesting 99 servings of Pork Adobo when only 18 remain | Transaction rolled back; `Not enough servings. Only 18 left.` displayed; old input kept |
| TC09 | Open `/orders/{ref}` after placing an order | Displayed reference number, `Pending` status, customer info, item table, and total |
| TC10 | Open `/admin/ulams/create`, leave all fields blank, click **Save ulam** | Displayed 4 required-field validation errors; nothing inserted |
| TC11 | Create *Bicol Express*, edit price to ₱100.00 and servings to 10, click **Delete** and confirm browser prompt | Created, updated, and deleted cleanly with green flash messages |
| TC12 | Open `/admin/orders`, change order `ORD-KFAPZC` from `Pending` to `Completed`, click **Update** | Status badge changed to green `Completed` with flash confirmation |
| TC13 | Visit `/api/catalog` in browser | Returned JSON with `"count": 12` and full `"data"` array of active ulams |
| TC15 | Inspect page source across Contact, Order, Admin Ulam, and Admin Order forms | Verified `@csrf` hidden `_token` input present on every state-changing form |
