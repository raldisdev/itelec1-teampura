<?php
namespace Database\Seeders;
use App\Models\Category;
use App\Models\Ulam;
use Illuminate\Database\Seeder;
class UlamSeeder extends Seeder
{
    public function run(): void
    {
        $menu = [
            ['Pork', 'Pork Adobo', 'Braised in soy sauce and vinegar', 65, 20],
            ['Pork', 'Lechon Kawali', 'Crispy fried pork belly', 80, 15],
            ['Pork', 'Sinigang na Baboy', 'Pork in sour tamarind broth', 70, 12],
            ['Chicken', 'Chicken Adobo', 'Chicken in garlic and soy sauce', 60, 25],
            ['Chicken', 'Chicken Tinola', 'Ginger chicken soup with papaya', 60, 18],
            ['Chicken', 'Fried Chicken', 'Crispy fried chicken leg', 55, 30],
            ['Beef', 'Beef Kaldereta', 'Beef stew in tomato sauce', 90, 10],
            ['Beef', 'Beef Nilaga', 'Boiled beef with potatoes', 85, 10],
            ['Fish', 'Fried Tilapia', 'Whole tilapia, fried', 55, 14],
            ['Fish', 'Paksiw na Bangus', 'Milkfish simmered in vinegar', 60, 12],
            ['Vegetables', 'Ginisang Monggo', 'Mung bean stew with spinach', 40, 20],
            ['Vegetables', 'Pinakbet', 'Mixed vegetables with shrimp paste', 45, 16],
        ];
        foreach ($menu as [$category, $name, $description, $price, $servings]) {
            Ulam::firstOrCreate(['name' => $name], [
                'category_id'   => Category::where('name', $category)->first()->id,
                'description'   => $description,
                'price'         => $price,
                'servings_left' => $servings,
                'is_available'  => true,
            ]);
        }
    }
}