<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\MenuItem;
use App\Models\User;
use Illuminate\Database\Seeder;

class CoffeeSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Maya Lin', 'email' => 'maya.lin@brewcafe.co', 'phone' => '+1 (415) 555-0194',
            'address' => '128 Oak Street, Apt 4B', 'password' => 'password',
        ]);
        $admin = User::create(['name' => 'Cafe Admin', 'email' => 'admin@brewcafe.co', 'password' => 'password']);
        $admin->forceFill(['is_admin' => true])->save();

        $cats = [];
        foreach (['Coffee', 'Tea', 'Smoothies', 'Bakery'] as $name) {
            $cats[$name] = Category::create(['name' => $name]);
        }

        $milks = ['Oat Milk', 'Whole Milk', 'Almond Milk'];
        $sizes = fn (float $p) => [
            ['name' => 'Small', 'price' => $p - 0.5],
            ['name' => 'Medium', 'price' => $p],
            ['name' => 'Large', 'price' => $p + 0.5],
        ];

        // Images from the Stitch design, in the same order as $items below
        $images = [
            'https://lh3.googleusercontent.com/aida/ALJJyrBV88wRQJHWyxfBauJT3CFyU3-LDrUV3wXeXdhKAJ3qifDdj5BdK9ElQTZYZS14MAJ5u_jO10KSOPl2shpmR9a-VuIHYdWU5JDaqSf8jcTWXs6pML9lD-PzP0tqoITQSLk8YpVU6kLjdxdIjRFaHfJaQNsXWcEZTFwSjnAvZfowHxg9At7YC1L-G3AXXUnp-hkE4WOXrzdM5BUjwHE_pt64lKzdaC_wdgCPg7m2VNMYGJ_hI9uVeR5P5P1WiQ',
            'https://lh3.googleusercontent.com/aida/ALJJyrBonZzdxrpoVgB9yydzro0m4R1_d2X3dmCN76G5UjiLtaWnjsPOSUayad0FGFUb6UUzOdF5iladZTxXqBtuYOvf-JH3CMx_HksA9cAW-t1VNNDYR3bMJlpwg6Q7o3NhqIcnycir00a1B3jNvHKHQzMWBXZGX_TA4u6K2_9dF6dL66wLAz6QW2a7vUWQo5Zl_IIfObhH0pPAGLM1t_WjNmLVhpen-MMm7W2P5vibCsz1WprAhlvXD6XE7w',
            'https://lh3.googleusercontent.com/aida/ALJJyrBTCMgoXF53xstd8msz5UUpmhQzPWtFHTbbUnO2DTwOUGamdPhoBQDra2uTDDpxYuySHAIpYoJ-wIueoG3ARsYTFGfgejvORYVmoxkunAqugu9-jk3gehjc4rV2cjIf0tFkvNZpd7IdjKX-RRd0pDw8YR5wFuCmLf9hJw2vai1lfLrhqkpyRZwOoMVkgH3D_HjPgoTEzN9QIn5DnDRY2vsS8tEKjbZMD4qJhxTVys3Q3e4V62NMi_5SRSE',
            'https://lh3.googleusercontent.com/aida/ALJJyrAU5iIknhRmmuWGR1nRMeOf3GENDRRdRBSAMpzEXLKozbSgaAtHzaryfyEe1X16_uykS6pEnNPgzA8w4xnHHVU2WLIkQSheAo9dFi5FbDExQNcuYyMtlA5486cxGs0K-MyhIvK2pby9Uzk4G3G69xndF_cM0N6_EcPb2NlRfA2Yt1h7E5-sZ5R8zS67qwC4FF4cYNY3f0AtgXjlJ4CZGlubFUA5IIWaDoRQOm360takcRseC5WzRHYn7DCG7t8',
            'https://lh3.googleusercontent.com/aida/ALJJyrCglgbo-GnL3abYmThEXqST2RFKcmd_mxMe9XZt0qeoF6WPKJ3BVeNQ7q7F5tQ9hAC4phZ9VlxDsEDvpCE1lYEITF1WBg_i-TE4IWGinuA5rZDaujbQTiqdiRP_kbjcQjiq7KvHARebAlWcp0K8qDK0Z0_vSiIIR701zK68wwc359tm9s5bb6HtAbbAqpRZsu3tXFJlOFaNd3iU50164FneUro1zGijhEJdEjEVJ4tIrQC7N3ACU4QGlydd1lLYJQ',
            'https://lh3.googleusercontent.com/aida/ALJJyrArGyKl7p7my_DqD_uxsPlrgSwsljximA6U1mxo0mwU4tproMORRMGadfO_RdyMIed7Is_45pHiPbUnChyhrHcUznI_hRo1-jQtj7uCjCdCXuUzNlXfKVmBU8GHuZ8gSqzgn0UJhIwt0L3q0fWidoJQRqZ8ppZbrE-NZHSx-1XFVZXDKLoO8DatP9cO1v5J6mldEihuoZvO_Z_uvdF68DfEpsQpD3nUmUWPKVgqJwBp9NfV7rmemV6vz6sy_wHsfA',
            'https://lh3.googleusercontent.com/aida/ALJJyrBV88wRQJHWyxfBauJT3CFyU3-LDrUV3wXeXdhKAJ3qifDdj5BdK9ElQTZYZS14MAJ5u_jO10KSOPl2shpmR9a-VuIHYdWU5JDaqSf8jcTWXs6pML9lD-PzP0tqoITQSLk8YpVU6kLjdxdIjRFaHfJaQNsXWcEZTFwSjnAvZfowHxg9At7YC1L-G3AXXUnp-hkE4WOXrzdM5BUjwHE_pt64lKzdaC_wdgCPg7m2VNMYGJ_hI9uVeR5P5P1WiQ',
        ];

        // [category, name, description, price, rating, rating_count, popular, hasOptions]
        $items = [
            ['Coffee', 'Caramel Oat Latte', 'Double shot of our house-roasted espresso poured over velvety oat milk and finished with sea-salt caramel drizzle.', 5.25, 4.9, 128, true, true],
            ['Coffee', 'Classic Cappuccino', 'Velvety microfoam over a rich double espresso.', 4.50, 4.8, 96, false, true],
            ['Tea', 'Iced Matcha Latte', 'Uji matcha & oat milk over ice.', 5.50, 4.9, 74, false, true],
            ['Smoothies', 'Berry Oat Smoothie', 'Berry, banana & honey blended with oat milk.', 6.25, 4.7, 41, false, false],
            ['Bakery', 'Almond Croissant', 'Flaky almond pastry, warmed.', 4.25, 4.9, 88, false, false],
            ['Bakery', 'Cardamom Brioche', 'Warm spiced bun.', 4.00, 4.8, 52, false, false],
            ['Coffee', 'Iced Caramel Latte', 'Chilled oat espresso with caramel.', 5.25, 4.9, 63, false, true],
        ];

        foreach ($items as $i => [$cat, $name, $desc, $price, $rating, $count, $popular, $opts]) {
            MenuItem::create([
                'category_id' => $cats[$cat]->id,
                'name' => $name,
                'description' => $desc,
                'price' => $price,
                'rating' => $rating,
                'rating_count' => $count,
                'image_url' => $images[$i],
                'is_popular' => $popular,
                'sizes' => $opts ? $sizes($price) : null,
                'milk_options' => $opts ? $milks : null,
            ]);
        }
    }
}
