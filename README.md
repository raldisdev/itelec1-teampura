# itelec1-teampura

- Group name: TEAMpura
- Course: 05368-IT ELEC 1 (PHP) Final Project
- Scenario: Neighborhood Carinderia (pickup orders that reduce servings left)

## Members
- Rald Vincent C. Sillar: Project lead and integrator
- Airene Q. Villacorta: QA and documentation
- Glyzelle D. Laresma: Frontend and Blade developer
- Jeryl Clouie M. Adlawan: Frontend and Blade developer
- Dinah Bathshebha Callelero: Database and backend developer

## Setup
1. git clone https://github.com/raldisdev/itelec1-teampura.git
2. composer install
3. copy .env.example .env, then php artisan key:generate
4. Create an empty MySQL database named carinderia
5. php artisan migrate:fresh --seed
6. php artisan serve

.env is never committed. All sample data is made up.
