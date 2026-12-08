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
| TC10 | Admin ulam create validation | Open `/admin/ulams/create`, leave blank, click **Save ulam** | Required field errors shown; no row added | Pass |
| TC11 | Admin ulam create, edit, delete | Create *Bicol Express*, edit price/servings, click **Delete** and confirm prompt | Each action updates DB and displays green flash message | Pass |
| TC12 | Admin order status update | Open `/admin/orders`, change order status from `Pending` to `Completed`, click **Update** | Order status updates to `Completed` with flash confirmation | Pass |
| TC13 | R6: open /api/catalog | JSON list of ulam from the database | Pass |
| TC14 | R2: view pages at phone width | Layout fits, nothing cut off | Pass |
| TC15 | R7: check every form | Each form has a CSRF token | Not run |

Notes:
- TC13: the JSON endpoint is /api/catalog (also /api/catalog?category=1 filters by category).
- TC15: the Menu search form uses GET, so it has no CSRF token. Only POST/PUT/PATCH/DELETE forms need @csrf: Contact Us, the order form, the admin create/edit forms, the delete forms, and the status forms.

## Milestone 4: Orders & Transactions
| ID | Scenario | Steps | Expected Result | Status |
| :--- | :--- | :--- | :--- | :--- |
| TC07 | Empty order submission | Open `/orders/create`, leave all fields blank, click **Place order** | Validation error list displayed; nothing saved to `orders` | Pass |
| TC08 | Valid pickup order | Fill valid customer name, contact, future pickup time, Pork Adobo, quantity 2; submit | Redirects to `/orders/{ref}` with flash message; `servings_left` decrements by 2 | Pass |
| TC09 | Insufficient servings rollback | Request 99 servings when 18 remain | Transaction rolls back; `Not enough servings` error shown; old input preserved | Pass |
