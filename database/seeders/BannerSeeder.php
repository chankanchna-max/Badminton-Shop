<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Banner;

class BannerSeeder extends Seeder
{
    public function run(): void
    {
        $banners = [
            [
                'title' => 'Move Faster.',
                'image' => 'https://images.openai.com/static-rsc-4/1YBbUt3jO7iZR5qsN6qy6mX6G-y0izMCnqJquILkBPSssl_i0waicRJEr_tf3zMF0MOJrgnqj_-J_OEj3jRpRVU1oSIQ0uPFSydnYYIHkt8hy0XI05EWFW1Q9XvkZolMO5QWf5lzC4H0IBJPAj8YKUYfp_s8pBGhMJFOeKnp8L7SI6nNIDtX4u7p3EIJ3hBX?purpose=fullsize',
                'status' => 1,
            ],
            [
                'title' => 'Beyond Limits.',
                'image' => 'https://images.openai.com/static-rsc-4/I7hvgOtttDa25AeAEWnojU9NlxJFhlQWwQjwxWGxHxAdPTXkU60mCTZjI0JGKR3X80qSfX5Zkvgd-7cK_FYvAwrMD4Apz5SONT62rnPF6VggKNDX7aAkQ3gIREfg16qjxYYgH7wq9pNzFm7e-ZMCmv9LzkLDYS1yZFbwSegaJy081l57lzgQC8C7ZSUGLluf?purpose=fullsize',
                'status' => 1,
            ],
            [
                'title' => 'Game On.',
                'image' => 'https://images.openai.com/static-rsc-4/95Wt3xJXaQvhclVeK1J4nB1QsHIJ38tdcT0q8XJut-D-zFPlVZKPNIYeADmmjhYpQ4ziTK4bp8qI-RvkO_2I_4tqUK01XiMi6AzjWGlAkyBddqKwwwOb0B1aY3RPb7VsymuIQ6APTJngZJqXPPUEmBdIWGnnSOc8xxk4YzCW_p0xSAyLivgQ0NNAefzdxYHT?purpose=fullsize',
                'status' => 1,
            ],
            [
                'title' => 'Own The Court.',
                'image' => 'https://images.openai.com/static-rsc-4/TOe3ewJcnx8C2XgpN6hqHk7NCf4cRs6sk6UeLYjOHYH7yymorkU2VnHKnCItbGJKtd5MBNKHZdIYkoufWjnhi_NCJvvFXMk4vVNBqw4hiW0Z3w0uNTpc11Jd5Vtf5w2QEb3OUVMU5Fz4Bab89UbigkpSiucO93kZYByvDZGLvl96XeHrNBv_DDZG8SQIb8D3?purpose=fullsize',
                'status' => 1,
            ],
        ];

        foreach ($banners as $banner) {

            Banner::updateOrCreate(
                ['title' => $banner['title']],
                [
                    'image' => $banner['image'],
                    'status' => $banner['status'],
                ]
            );

        }
    }
}
