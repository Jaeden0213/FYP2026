<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\StoreItem;

class RewardSeeder extends Seeder
{
    public function run(): void
    {
        StoreItem::create([
            'name' => 'Grab RM10 Voucher',
            'brand' => 'Grab',
            'points_cost' => 100,
            'stock' => 50,
            'is_active' => 1,
            'description' => 'RM10 Grab voucher reward',
            'image_path' => 'rewards/grab10.png'
        ]);

        StoreItem::create([
            'name' => 'Grab RM20 Voucher',
            'brand' => 'Grab',
            'points_cost' => 200,
            'stock' => 50,
            'is_active' => 1,
            'description' => 'RM20 Grab voucher reward',
            'image_path' => 'rewards/grab20.png'
        ]);

        StoreItem::create([
            'name' => 'Grab RM30 Voucher',
            'brand' => 'Grab',
            'points_cost' => 300,
            'stock' => 50,
            'is_active' => 1,
            'description' => 'RM30 Grab voucher reward',
            'image_path' => 'rewards/grab30.png'
        ]);

        StoreItem::create([
            'name' => 'Grab RM50 Voucher',
            'brand' => 'Grab',
            'points_cost' => 500,
            'stock' => 50,
            'is_active' => 1,
            'description' => 'RM50 Grab voucher reward',
            'image_path' => 'rewards/grab50.png'
        ]);

        StoreItem::create([
            'name' => 'McDonalds RM10 Voucher',
            'brand' => 'McDonalds',
            'points_cost' => 120,
            'stock' => 50,
            'is_active' => 1,
            'description' => 'RM10 McDonalds voucher reward',
            'image_path' => 'rewards/mcd10.png'
        ]);

        StoreItem::create([
            'name' => 'Foodpanda RM10 Voucher',
            'brand' => 'Foodpanda',
            'points_cost' => 100,
            'stock' => 50,
            'is_active' => 1,
            'description' => 'RM10 Foodpanda voucher reward',
            'image_path' => 'rewards/panda10.png'
        ]);

        StoreItem::create([
            'name' => 'Foodpanda RM20 Voucher',
            'brand' => 'Foodpanda',
            'points_cost' => 200,
            'stock' => 50,
            'is_active' => 1,
            'description' => 'RM20 Foodpanda voucher reward',
            'image_path' => 'rewards/panda20.png'
        ]);

        StoreItem::create([
            'name' => 'Foodpanda RM30 Voucher',
            'brand' => 'Foodpanda',
            'points_cost' => 300,
            'stock' => 50,
            'is_active' => 1,
            'description' => 'RM30 Foodpanda voucher reward',
            'image_path' => 'rewards/panda30.png'
        ]);

        StoreItem::create([
            'name' => 'Foodpanda RM50 Voucher',
            'brand' => 'Foodpanda',
            'points_cost' => 500,
            'stock' => 50,
            'is_active' => 1,
            'description' => 'RM50 Foodpanda voucher reward',
            'image_path' => 'rewards/panda50.png'
        ]);

        StoreItem::create([
            'name' => 'Starbucks RM10 Voucher',
            'brand' => 'Starbucks',
            'points_cost' => 120,
            'stock' => 50,
            'is_active' => 1,
            'description' => 'RM10 Starbucks voucher reward',
            'image_path' => 'rewards/starbuck10.png'
        ]);

        StoreItem::create([
            'name' => 'Zeus Buy 1 Free 1 Coffee',
            'brand' => 'Zeus',
            'points_cost' => 150,
            'stock' => 50,
            'is_active' => 1,
            'description' => 'Buy 1 Free 1 Zeus Coffee voucher',
            'image_path' => 'rewards/zeusb1f1.png'
        ]);
    }
}