<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Merchant;

class MerchantSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $merchants = [
            [
                'name' => 'THAN TAL 247 Team 1',
                'username' => 'THAN_TAL_247_Team1',
                'total_orders' => 7078,
                'success_rate' => 100.00,
                'like_rate' => 99.84,
                'rate' => 25.786,
                'min_limit' => 300000,
                'max_limit' => 1500000000,
                'available_amount' => 588815.59,
                'time_limit' => 15,
                'is_featured' => true,
                'is_verified' => true,
                'status' => true,
            ],
            [
                'name' => 'Giao Dịch Uy Tín 247',
                'username' => 'GiaoDichUyTin-247',
                'total_orders' => 5667,
                'success_rate' => 98.40,
                'like_rate' => 95.59,
                'rate' => 26.713,
                'min_limit' => 700000000,
                'max_limit' => 3000000000,
                'available_amount' => 1410451.56,
                'time_limit' => 15,
                'is_featured' => false,
                'is_verified' => true,
                'status' => true,
            ],
            [
                'name' => 'VIP Trader PRO',
                'username' => 'VipTraderPRO',
                'total_orders' => 13424,
                'success_rate' => 99.90,
                'like_rate' => 95.91,
                'rate' => 26.713,
                'min_limit' => 700000000,
                'max_limit' => 3000000000,
                'available_amount' => 1574423.15,
                'time_limit' => 15,
                'is_featured' => false,
                'is_verified' => true,
                'status' => true,
            ],
            [
                'name' => 'Giao Dịch Nhanh 30s',
                'username' => 'GDNhanh30s',
                'total_orders' => 5970,
                'success_rate' => 99.60,
                'like_rate' => 95.57,
                'rate' => 26.713,
                'min_limit' => 700000000,
                'max_limit' => 20000000000,
                'available_amount' => 2447640.14,
                'time_limit' => 15,
                'is_featured' => false,
                'is_verified' => true,
                'status' => true,
            ],
            [
                'name' => 'Flash Trade VN',
                'username' => 'FlashTradeVN',
                'total_orders' => 3245,
                'success_rate' => 97.80,
                'like_rate' => 94.20,
                'rate' => 26.720,
                'min_limit' => 500000,
                'max_limit' => 10000000000,
                'available_amount' => 892345.67,
                'time_limit' => 20,
                'is_featured' => false,
                'is_verified' => true,
                'status' => true,
            ],
            [
                'name' => 'Crypto Master',
                'username' => 'CryptoMaster2024',
                'total_orders' => 8956,
                'success_rate' => 99.45,
                'like_rate' => 96.78,
                'rate' => 26.705,
                'min_limit' => 1000000,
                'max_limit' => 5000000000,
                'available_amount' => 1234567.89,
                'time_limit' => 15,
                'is_featured' => true,
                'is_verified' => true,
                'status' => true,
            ]
        ];

        foreach ($merchants as $merchantData) {
            Merchant::create($merchantData);
        }
    }
}
