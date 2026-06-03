<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('products')->insert([
            [
                'slug' => 'pack-starter',
                'name_pt' => 'Pack Starter',
                'name_en' => 'Starter Pack',
                'name_es' => 'Pack Starter',
                'description_pt' => '3 bots essenciais para iniciantes: XAU/USD, EUR/USD, USDCAD',
                'description_en' => '3 essential bots for beginners: XAU/USD, EUR/USD, USDCAD',
                'description_es' => '3 bots esenciales para principiantes: XAU/USD, EUR/USD, USDCAD',
                'price_cents' => 9700,
                'stripe_price_id' => null,
                'bots' => json_encode(['XAU/USD', 'EUR/USD', 'USDCAD']),
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'slug' => 'pack-trader',
                'name_pt' => 'Pack Trader',
                'name_en' => 'Trader Pack',
                'name_es' => 'Pack Trader',
                'description_pt' => '4 bots para traders: XAU/USD, EUR/USD, USDCAD, SPX500',
                'description_en' => '4 bots for traders: XAU/USD, EUR/USD, USDCAD, SPX500',
                'description_es' => '4 bots para traders: XAU/USD, EUR/USD, USDCAD, SPX500',
                'price_cents' => 14700,
                'stripe_price_id' => null,
                'bots' => json_encode(['XAU/USD', 'EUR/USD', 'USDCAD', 'SPX500']),
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'slug' => 'pack-pro',
                'name_pt' => 'Pack Pro',
                'name_en' => 'Pro Pack',
                'name_es' => 'Pack Pro',
                'description_pt' => '5 bots completos + afiliados + bot drops: XAU/USD, EUR/USD, USDCAD, SPX500, NAS100',
                'description_en' => '5 complete bots + affiliates + bot drops: XAU/USD, EUR/USD, USDCAD, SPX500, NAS100',
                'description_es' => '5 bots completos + afiliados + bot drops: XAU/USD, EUR/USD, USDCAD, SPX500, NAS100',
                'price_cents' => 19700,
                'stripe_price_id' => null,
                'bots' => json_encode(['XAU/USD', 'EUR/USD', 'USDCAD', 'SPX500', 'NAS100']),
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'slug' => 'funding-extra',
                'name_pt' => 'Funding Extra Pack',
                'name_en' => 'Funding Extra Pack',
                'name_es' => 'Funding Extra Pack',
                'description_pt' => 'Presets conservadores para contas de prop firms — bónus de lançamento',
                'description_en' => 'Conservative presets for prop firm accounts — launch bonus',
                'description_es' => 'Presets conservadores para cuentas de prop firms — bonus de lanzamiento',
                'price_cents' => 4700,
                'stripe_price_id' => null,
                'bots' => json_encode(['Funding Presets']),
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
