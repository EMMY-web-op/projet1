<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RealExamplesSeeder extends Seeder
{
    public function run(): void
    {
        // Purge existing demo data (order matters due to FKs)
        DB::table('stock_movements')->delete();
        DB::table('lots')->delete();
        DB::table('products')->delete();
        DB::table('suppliers')->delete();

        // Suppliers (realistic)
        $suppliers = [
            ['name'=>'AgriFert Maroc','contact_name'=>'Youssef Amrani','phone'=>'+212 522-123456','email'=>'contact@agrifert.ma','address'=>'Casablanca, Maroc','is_active'=>true],
            ['name'=>'PhytoProtect','contact_name'=>'Salma El Idrissi','phone'=>'+212 537-654321','email'=>'support@phytoprotect.ma','address'=>'Rabat, Maroc','is_active'=>true],
            ['name'=>'GreenHarvest','contact_name'=>'Karim Bouzid','phone'=>'+212 524-777888','email'=>'sales@greenharvest.ma','address'=>'Marrakech, Maroc','is_active'=>true],
            ['name'=>'Atlas Agro','contact_name'=>'Imane Rachidi','phone'=>'+212 528-112233','email'=>'info@atlasagro.ma','address'=>'Agadir, Maroc','is_active'=>true],
            ['name'=>'Sahara Seeds','contact_name'=>'Omar Bakkali','phone'=>'+212 529-334455','email'=>'hello@saharaseeds.ma','address'=>'Laâyoune, Maroc','is_active'=>true],
        ];
        DB::table('suppliers')->insert($suppliers);

        $supplierIds = DB::table('suppliers')->pluck('id','name');

        // Products (5 realistic examples with thresholds)
        $products = [
            ['name'=>'Engrais NPK 15-15-15','type'=>'fertilizer','unit'=>'kg','supplier_id'=>$supplierIds['AgriFert Maroc'] ?? null,'barcode'=>'NPK151515','description'=>'Engrais équilibré pour céréales et maraîchage','is_active'=>true],
            ['name'=>'Herbicide Glyphosate 360','type'=>'phytosanitary','unit'=>'L','supplier_id'=>$supplierIds['PhytoProtect'] ?? null,'barcode'=>'GLY360','description'=>'Herbicide systémique non sélectif','is_active'=>true],
            ['name'=>'Fertilisant UREE 46%','type'=>'fertilizer','unit'=>'kg','supplier_id'=>$supplierIds['GreenHarvest'] ?? null,'barcode'=>'UREE46','description'=>'Azote hautement concentré','is_active'=>true],
            ['name'=>'Insecticide Lambda-cyhalothrin','type'=>'phytosanitary','unit'=>'L','supplier_id'=>$supplierIds['Atlas Agro'] ?? null,'barcode'=>'LAMBDACY','description'=>'Insecticide de contact et ingestion','is_active'=>true],
            ['name'=>'Engrais Potasse K2O 60%','type'=>'fertilizer','unit'=>'kg','supplier_id'=>$supplierIds['Sahara Seeds'] ?? null,'barcode'=>'POTK60','description'=>'Chlorure de Potassium','is_active'=>true],
        ];
        DB::table('products')->insert($products);

        $productIds = DB::table('products')->pluck('id','name');

        // Thresholds
        $thresholds = [
            ['product_id'=>$productIds['Engrais NPK 15-15-15'] ?? null,'minimum_quantity'=>200,'unit'=>'kg','created_at'=>now(),'updated_at'=>now()],
            ['product_id'=>$productIds['Herbicide Glyphosate 360'] ?? null,'minimum_quantity'=>50,'unit'=>'L','created_at'=>now(),'updated_at'=>now()],
            ['product_id'=>$productIds['Fertilisant UREE 46%'] ?? null,'minimum_quantity'=>150,'unit'=>'kg','created_at'=>now(),'updated_at'=>now()],
            ['product_id'=>$productIds['Insecticide Lambda-cyhalothrin'] ?? null,'minimum_quantity'=>30,'unit'=>'L','created_at'=>now(),'updated_at'=>now()],
            ['product_id'=>$productIds['Engrais Potasse K2O 60%'] ?? null,'minimum_quantity'=>180,'unit'=>'kg','created_at'=>now(),'updated_at'=>now()],
        ];
        DB::table('thresholds')->insert(array_filter($thresholds, fn($t)=>!empty($t['product_id'])));

        // Lots (initial)
        $lots = [
            ['product_id'=>$productIds['Engrais NPK 15-15-15'] ?? null,'lot_number'=>'NPK-2409','entry_date'=>now()->subDays(10)->toDateString(),'expiration_date'=>null,'quantity_initial'=>500,'quantity_remaining'=>500,'unit'=>'kg','supplier_id'=>$supplierIds['AgriFert Maroc'] ?? null,'created_at'=>now(),'updated_at'=>now()],
            ['product_id'=>$productIds['Herbicide Glyphosate 360'] ?? null,'lot_number'=>'GLY-2408','entry_date'=>now()->subDays(20)->toDateString(),'expiration_date'=>now()->addMonths(12)->toDateString(),'quantity_initial'=>120,'quantity_remaining'=>120,'unit'=>'L','supplier_id'=>$supplierIds['PhytoProtect'] ?? null,'created_at'=>now(),'updated_at'=>now()],
            ['product_id'=>$productIds['Fertilisant UREE 46%'] ?? null,'lot_number'=>'UR-2409','entry_date'=>now()->subDays(15)->toDateString(),'expiration_date'=>null,'quantity_initial'=>400,'quantity_remaining'=>400,'unit'=>'kg','supplier_id'=>$supplierIds['GreenHarvest'] ?? null,'created_at'=>now(),'updated_at'=>now()],
            ['product_id'=>$productIds['Insecticide Lambda-cyhalothrin'] ?? null,'lot_number'=>'LC-2407','entry_date'=>now()->subDays(30)->toDateString(),'expiration_date'=>now()->addMonths(18)->toDateString(),'quantity_initial'=>80,'quantity_remaining'=>80,'unit'=>'L','supplier_id'=>$supplierIds['Atlas Agro'] ?? null,'created_at'=>now(),'updated_at'=>now()],
            ['product_id'=>$productIds['Engrais Potasse K2O 60%'] ?? null,'lot_number'=>'K-2409','entry_date'=>now()->subDays(5)->toDateString(),'expiration_date'=>null,'quantity_initial'=>450,'quantity_remaining'=>450,'unit'=>'kg','supplier_id'=>$supplierIds['Sahara Seeds'] ?? null,'created_at'=>now(),'updated_at'=>now()],
        ];
        DB::table('lots')->insert(array_filter($lots, fn($l)=>!empty($l['product_id'])));
    }
}













