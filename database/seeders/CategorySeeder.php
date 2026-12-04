<?php
namespace Database\Seeders;
use App\Models\Category;
use Illuminate\Database\Seeder;
class CategorySeeder extends Seeder
{
    public function run(): void
    {
        foreach (['Pork', 'Chicken', 'Beef', 'Fish', 'Vegetables', 'Soup'] as $name) {
            Category::firstOrCreate(['name' => $name]);
        }
    }
}