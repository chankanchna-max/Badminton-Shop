<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Badminton Rackets',
                'description' => 'Professional and beginner badminton rackets.',
                'image' => 'https://www.yonex.com/cdn/shop/files/ALL_3AX99-P_530-1_004812ed-fbd3-4294-8a67-c0d191108bef.jpg?v=1787870198&width=1445',
            ],
            [
                'name' => 'Shuttlecocks',
                'description' => 'Feather and nylon shuttlecocks.',
                'image' => 'https://atrsports.com/cdn/shop/products/aerosensa50.jpg?v=1762441695',
            ],
            [
                'name' => 'Badminton Shoes',
                'description' => 'Indoor badminton court shoes.',
                'image' => 'https://sgp.mizuno.com/cdn/shop/files/SH_71GA247341_00.jpg?v=1789630106&width=480',
            ],
            [
                'name' => 'Badminton Bags',
                'description' => 'Racket bags and sports backpacks.',
                'image' => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRVohlsJXKDBN4m2ejaumJPq585SyLqfOGI6ATWx3owPQ&s=10',
            ],
            [
                'name' => 'Grips & Accessories',
                'description' => 'Racket grips, strings and accessories.',
                'image' => 'https://www.spphoneix.com/cdn/shop/files/FullSizeRender_8b682bf1-4a5c-466c-b104-8200b07d20ea.jpg?v=1734463174&width=1600',
            ],
            [
                'name' => 'Sports Clothing',
                'description' => 'Badminton jerseys and sportswear.',
                'image' => 'https://www.yonex.com/cdn/shop/files/ALL_3AX99-P_530-1_004812ed-fbd3-4294-8a67-c0d191108bef.jpg?v=1787870198&width=1445',
            ],
        ];

        foreach ($categories as $category) {
            Category::updateOrCreate(
                ['name' => $category['name']],
                $category
            );
        }

        $this->command->info('6 categories completed!');
    }
}
