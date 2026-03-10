<?php

namespace Database\Seeders;

use App\Models\Medicine;
use Illuminate\Database\Seeder;

class MedicineSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $medicines = [
            ['name' => 'Paracetamol 500mg', 'unit' => 'tablet', 'purchase_price' => 200, 'selling_price' => 500, 'stock' => 500, 'description' => 'Obat penurun panas dan pereda nyeri'],
            ['name' => 'Amoxicillin 500mg', 'unit' => 'tablet', 'purchase_price' => 300, 'selling_price' => 700, 'stock' => 300, 'description' => 'Antibiotik untuk infeksi bakteri'],
            ['name' => 'Ibuprofen 400mg', 'unit' => 'tablet', 'purchase_price' => 250, 'selling_price' => 600, 'stock' => 400, 'description' => 'Obat antiinflamasi nonsteroid'],
            ['name' => 'Cetirizine 10mg', 'unit' => 'tablet', 'purchase_price' => 150, 'selling_price' => 400, 'stock' => 350, 'description' => 'Obat alergi antihistamin'],
            ['name' => 'Omeprazole 20mg', 'unit' => 'tablet', 'purchase_price' => 500, 'selling_price' => 1000, 'stock' => 200, 'description' => 'Obat asam lambung'],
            ['name' => 'Vitamin C 500mg', 'unit' => 'tablet', 'purchase_price' => 100, 'selling_price' => 300, 'stock' => 1000, 'description' => 'Suplemen vitamin C'],
            ['name' => 'Antasida Doen', 'unit' => 'tablet', 'purchase_price' => 150, 'selling_price' => 350, 'stock' => 450, 'description' => 'Obat maag dan asam lambung'],
            ['name' => 'CTM (Chlorpheniramine)', 'unit' => 'tablet', 'purchase_price' => 50, 'selling_price' => 200, 'stock' => 600, 'description' => 'Obat gatal dan alergi'],
            ['name' => 'OBH Sirup 100ml', 'unit' => 'botol', 'purchase_price' => 8000, 'selling_price' => 12000, 'stock' => 50, 'description' => 'Obat batuk hitam'],
            ['name' => 'Salep Acyclovir 5%', 'unit' => 'tube', 'purchase_price' => 4500, 'selling_price' => 7500, 'stock' => 30, 'description' => 'Salep antivirus herpes'],
            ['name' => 'Betadine 15ml', 'unit' => 'botol', 'purchase_price' => 4000, 'selling_price' => 6500, 'stock' => 40, 'description' => 'Antiseptik luka luar'],
            ['name' => 'Dexa 0.5mg', 'unit' => 'tablet', 'purchase_price' => 100, 'selling_price' => 250, 'stock' => 500, 'description' => 'Obat radang dan alergi berat'],
            ['name' => 'Oralit', 'unit' => 'sachet', 'purchase_price' => 800, 'selling_price' => 1500, 'stock' => 150, 'description' => 'Cairan pengganti dehidrasi'],
            ['name' => 'Mefenamat Acid 500mg', 'unit' => 'tablet', 'purchase_price' => 250, 'selling_price' => 600, 'stock' => 350, 'description' => 'Obat pereda nyeri sendi / gigi'],
            ['name' => 'Sanmol Sirup', 'unit' => 'botol', 'purchase_price' => 12000, 'selling_price' => 17000, 'stock' => 40, 'description' => 'Paracetamol sirup untuk anak'],
        ];

        foreach ($medicines as $key => $medicine) {
            $medicine['sku'] = 'MED-' . str_pad($key + 1, 4, '0', STR_PAD_LEFT);
            $medicine['expired_at'] = now()->addMonths(rand(12, 36));
            Medicine::create($medicine);
        }
    }
}
