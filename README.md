# itelec1-teampura

- **Group name:** TEAMpura
- **Course:** 05368-IT ELEC 1 (PHP) Final Project
- **Scenario:** Neighborhood Carinderia (pickup orders that reduce servings left)

## Features Implemented (R1–R7)
- **R1 & R2 — Shared Layout & Public Pages:** Blade layout (`layouts.app`) with responsive navigation across Home, About, Menu, Order, Contact Us, and Admin.
- **R3 — Catalog Search & Category Filter:** Live search by dish name and filtering by category on `/menu`.
- **R4 — Validated Contact Form:** Saves customer inquiries to `contact_messages` with flash confirmation.
- **R5 — Atomic Pickup Orders (`DB::transaction`):** Locks the selected `ulams` row (`lockForUpdate()`), creates `orders` and `order_items` records, decrements `servings_left`, and tracks `last_order_reference` in session.
- **R6 — Admin Management:** Full CRUD for ulams under `/admin/ulams` (with validation and delete confirmation) plus order status management under `/admin/orders`.
- **R7 — JSON Web Service:** Public `/api/catalog` endpoint returning live menu data as JSON.

## Group Members
| # | Full Name | Role |
| :---: | :--- | :--- |
| 1 | Rald Vincent C. Sillar | Project lead and integrator |
| 2 | Airene Q. Villacorta | QA and documentation |
| 3 | Glyzelle D. Laresma | Frontend and Blade developer |
| 4 | Jeryl Clouie M. Adlawan | Frontend and Blade developer |
| 5 | Dinah Bathshebha Callelero | Database and backend developer |

## Setup & Installation

### Prerequisites
- PHP 8.2 or higher
- Composer
- MySQL / MariaDB (e.g., XAMPP)

### Installation Steps
1. Clone the repository and enter the project folder:
   git clone [https://github.com/raldisdev/itelec1-teampura.git](https://github.com/raldisdev/itelec1-teampura.git)
   cd itelec1-teampura
2. Install PHP dependencies:
   composer install
3. Create your environment file and generate the application key:
   cp .env.example .env
   php artisan key:generate
4. Create an empty MySQL database named `carinderia`
5. `php artisan migrate:fresh --seed`
6. `php artisan serve`

`.env` is never committed. All sample data is made up.
