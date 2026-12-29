<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Category;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            // BADMINTON RACKETS
            [
                'Badminton Rackets', 'Yonex Astrox 99 Pro', 'RKT-001',
                'Professional head-heavy racket.', 220, 15,
                'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSbKL21OceGVf_V4d3hr2_0o_0Qt8325kSoFQTy_sDU1Q&s=10'
            ],
            [
                'Badminton Rackets', 'Yonex Astrox 100 ZZ', 'RKT-002',
                'Advanced attacking racket.', 250, 10,
                'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQOeoRMVZuxYVu8ferNIxIcrex9c2PE8Fth4G2J2r8iGQ&s=10'
            ],
            [
                'Badminton Rackets', 'Yonex Nanoflare 800', 'RKT-003',
                'Lightweight speed racket.', 190, 20,
                'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcS9AN-KWGtnvLnOvXYap123RfNfvdpt6iVsRrpEJvBh5w&s=10'
            ],
            [
                'Badminton Rackets', 'Victor Thruster Ryuga II', 'RKT-004',
                'Powerful attacking racket.', 180, 12,
                'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcR-V0pztP1Pot-pWY3eEVfttOxV0DfyWHbSK2iEThvDPQ&s=10'
            ],
            [
                'Badminton Rackets', 'Li-Ning Axforce 90', 'RKT-005',
                'Premium attacking racket.', 210, 8,
                'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSYgg5HM4a8nfyRf0x86Hci_CPHwGt3H0JDYoJMp9Yd9Q&s=10'
            ],

            // SHUTTLECOCKS
            [
                'Shuttlecocks', 'Yonex Aerosensa 50', 'SHU-001',
                'Premium feather shuttlecock.', 38, 30,
                'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSTjyIic3vFM8BK1nhI75nf-RcqRqiVM6amM5CVRlswfw&s'
            ],
            [
                'Shuttlecocks', 'Yonex Aerosensa 30', 'SHU-002',
                'Feather shuttlecock for training.', 28, 25,
                'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSFbk30mfXdrM0b6LJ2mO5fVVb7q0r7XW-n4UHmdfgrBw&s=10'
            ],
            [
                'Shuttlecocks', 'Yonex Mavis 350', 'SHU-003',
                'Durable nylon shuttlecock.', 15, 40,
                'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSdRhFOpR8Fi6z5RLbke1HPmRQB-Mejd3efpEpKb9j-Iw&s=10'
            ],
            [
                'Shuttlecocks', 'Victor Master Ace', 'SHU-004',
                'Stable feather shuttlecock.', 32, 18,
                'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTdVM_9gTJNINdcfUBjQRdy728hRZEaLw4nrBSpnEQHrA&s'
            ],
            [
                'Shuttlecocks', 'victor Master No.7', 'SHU-005',
                'Competition feather shuttlecock.', 30, 22,
                'https://down-ph.img.susercontent.com/file/id-11134207-81ztg-muxbno33uv4559'
            ],

            // SHOES
            [
                'Badminton Shoes', 'Yonex Power Cushion 65 Z3', 'SHO-001',
                'Comfortable court shoes.', 145, 12,
                'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQhDqv3zwR9BaXLLogOHZXZPKbZOUcgvQSrURtfUwrYBA&s'
            ],
            [
                'Badminton Shoes', 'Yonex Aerus Z2', 'SHO-002',
                'Lightweight court shoes.', 135, 10,
                'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRKpynAmRzcyM4xkf76lthIg86W_eq8V8tAXppdlr_ZAg&s=10'
            ],
            [
                'Badminton Shoes', 'Victor P9200 III', 'SHO-003',
                'Stable badminton shoes.', 110, 15,
                'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQH-ATENjYsWHrJLKfX0qyFjtElsLFsy5pmi7GtzBst6Q&s'
            ],
            [
                'Badminton Shoes', 'Li-Ning Saga Lite', 'SHO-004',
                'Lightweight indoor shoes.', 85, 18,
                'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSA2OtJ7VfkJGk1JLC0WsGGR44b-blFQUi1gD4sO-KCYw&s=10'
            ],
            [
                'Badminton Shoes', 'Mizuno Wave Fang 2', 'SHO-005',
                'Indoor court shoes.', 120, 9,
                'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSyGL6LvaKFeMPl-svRRUjc7z4OVH-zLYXxKef7xzsn1A&s'
            ],

            // BAGS
            [
                'Badminton Bags', 'Yonex Pro Tournament Bag', 'BAG-001',
                'Large tournament racket bag.', 95, 12,
                'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcS28uv_dUkPkZIjo9l7XMMNB-dy4K1BxdGF8QuPeAp-qw&s'
            ],
            [
                'Badminton Bags', 'Yonex Expert Racket Bag', 'BAG-002',
                'Multi-compartment racket bag.', 75, 15,
                'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTa7RboZDoAdm6VGVmkSDY_eOuaeRYfUeZLrgONcgsn6Q&s=10'
            ],
            [
                'Badminton Bags', 'Victor Racket Backpack', 'BAG-003',
                'Badminton backpack.', 55, 20,
                'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQlxfSR1HHIHYEiJd72BWQ8yNhIRGPULV86-eqJyQ4SvQ&s=10'
            ],
            [
                'Badminton Bags', 'Li-Ning 6 Racket Bag', 'BAG-004',
                'Six-racket sports bag.', 80, 8,
                'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcT7YhRGayteiNUphJWX6VPIjbjRPSSRamJBV3wPgZEtSA&s=10'
            ],
            [
                'Badminton Bags', 'Yonex Compact Backpack', 'BAG-005',
                'Compact sports backpack.', 45, 25,
                'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTEbFIVHwjhuQzl01uf7Kapf2-ZJbYmhgMyFvkT5Zvabw&s'
            ],

            // GRIPS & ACCESSORIES
            [
                'Grips & Accessories', 'Yonex Super Grap', 'ACC-001',
                'Racket overgrip.', 8, 50,
                'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcR1D8EfFFl4IImJS0RoHpWAGD1tb_WyoFH5QCzqegiJ-w&s=10'
            ],
            [
                'Grips & Accessories', 'Yonex BG65 String', 'ACC-002',
                'Durable racket string.', 10, 40,
                'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSw-q9z3XW8ELazsXdpH2RBrPG04SJEj_-ozoJXRINDTA&s=10'
            ],
            [
                'Grips & Accessories', 'Victor Grip Powder', 'ACC-003',
                'Grip moisture control powder.', 6, 30,
                'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQqQIbQJRQ9yjAj4d73nBdkpSO9TXA5Zj22ABMmLlHKQw&s=10'
            ],
            [
                'Grips & Accessories', 'Badminton Wristband', 'ACC-004',
                'Sports sweat wristband.', 5, 35,
                'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTuWvAtHPMHF0KrH0d_ksJkeLYw_OIvmI5og4o4fQmzZA&s=10'
            ],
            [
                'Grips & Accessories', 'Racket Stringing Tool', 'ACC-005',
                'Racket maintenance tool.', 18, 10,
                'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcR9VhYyJHlCtxNwNImWeEghOwBQBZXpBUQLg2qHsegWaw&s=10'
            ],

            // SPORTS CLOTHING
            [
                'Sports Clothing', 'Yonex Tournament Jersey', 'CLO-001',
                'Breathable badminton jersey.', 35, 20,
                'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTMfxu5J5Jr_Vlycljtbudq0gNsPXFz8aTdZQAq71PdNw&s'
            ],
            [
                'Sports Clothing', 'Victor Sports T-Shirt', 'CLO-002',
                'Quick-dry sports shirt.', 28, 25,
                'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRxgXsRsvq1ATCuj4vZBvBN4GC_nQ09imFh2-f-jzzpfA&s=10'
            ],
            [
                'Sports Clothing', 'Li-Ning Training Shorts', 'CLO-003',
                'Flexible training shorts.', 22, 18,
                'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQ4UJ-uJWVIpa3fRJQOA5FlB5YLTEyXZgv1DGnEOCgmXQ&s'
            ],
            [
                'Sports Clothing', 'Yonex Sports Socks', 'CLO-004',
                'Comfortable sports socks.', 12, 40,
                'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcToYlTTsWeMolAjjf8z8SYA7EuslYxr8OlwGc8cFU0OUw&s=10'
            ],
            [
                'Sports Clothing', 'Badminton Training Jacket', 'CLO-005',
                'Lightweight training jacket.', 48, 10,
                'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcR5IKbJyZQxNryhyS33j1pVoJ9qcsRsaAmd8aDtPE4l6w&s=10'
            ],
        ];

        foreach ($products as $item) {

            $category = Category::where('name', $item[0])->firstOrFail();

            Product::updateOrCreate(
                ['sku' => $item[2]],
                [
                    'category_id' => $category->id,
                    'name' => $item[1],
                    'sku' => $item[2],
                    'description' => $item[3],
                    'price' => $item[4],
                    'stock' => $item[5],
                    'image' => $item[6],
                    'status' => true,
                ]
            );
        }

        $this->command->info('30 products seeded successfully!');
    }
}
