<?php

namespace Database\Seeders;

use App\Models\Inventory;
use App\Models\Product;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ── Demo admin user ────────────────────────────────
        User::firstOrCreate(
            ['email' => 'admin@inventory.com'],
            [
                'name'              => 'Admin User',
                'password'          => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );

        // ── Suppliers ──────────────────────────────────────
        $suppliers = [
            [
                'name'            => 'TechParts PH',
                'email'           => 'orders@techparts.ph',
                'phone'           => '+63 32 234 5678',
                'address'         => '123 IT Park Blvd',
                'city'            => 'Cebu City',
                'country'         => 'Philippines',
                'contact_person'  => 'Juan dela Cruz',
                'status'          => 'active',
            ],
            [
                'name'            => 'Global Electronics Inc.',
                'email'           => 'supply@globalelec.com',
                'phone'           => '+63 2 8888 0001',
                'address'         => '45 Ayala Ave',
                'city'            => 'Makati',
                'country'         => 'Philippines',
                'contact_person'  => 'Maria Santos',
                'status'          => 'active',
            ],
            [
                'name'            => 'OfficeWorks Davao',
                'email'           => 'hello@officeworks.ph',
                'phone'           => '+63 82 333 4455',
                'address'         => '78 Quimpo Blvd',
                'city'            => 'Davao City',
                'country'         => 'Philippines',
                'contact_person'  => 'Pedro Reyes',
                'status'          => 'active',
            ],
        ];

        $createdSuppliers = [];
        foreach ($suppliers as $data) {
            $createdSuppliers[] = Supplier::firstOrCreate(['email' => $data['email']], $data);
        }

        // ── Products + Inventories ─────────────────────────
        $products = [
            // TechParts PH
            [
                'supplier'    => 0,
                'name'        => 'Mechanical Keyboard TKL',
                'description' => 'Tenkeyless mechanical keyboard with Cherry MX Red switches, RGB backlit.',
                'category'    => 'Peripherals',
                'brand'       => 'Keychron',
                'unit'        => 'piece',
                'price'       => 3499.00,
                'cost_price'  => 2100.00,
                'status'      => 'active',
                'qty'         => 85,
                'reserved'    => 5,
                'reorder'     => 15,
            ],
            [
                'supplier'    => 0,
                'name'        => 'USB-C Hub 7-in-1',
                'description' => '7-in-1 USB-C hub with HDMI 4K, 3x USB-A, SD/microSD, PD 100W.',
                'category'    => 'Accessories',
                'brand'       => 'Anker',
                'unit'        => 'piece',
                'price'       => 1899.00,
                'cost_price'  => 950.00,
                'status'      => 'active',
                'qty'         => 120,
                'reserved'    => 12,
                'reorder'     => 20,
            ],
            [
                'supplier'    => 0,
                'name'        => 'Wireless Mouse Ergonomic',
                'description' => 'Vertical ergonomic wireless mouse, 2.4GHz, 6 buttons, DPI 800-3200.',
                'category'    => 'Peripherals',
                'brand'       => 'Logitech',
                'unit'        => 'piece',
                'price'       => 1299.00,
                'cost_price'  => 700.00,
                'status'      => 'active',
                'qty'         => 9,   // low stock
                'reserved'    => 2,
                'reorder'     => 10,
            ],
            [
                'supplier'    => 0,
                'name'        => 'Monitor 27" IPS 144Hz',
                'description' => '27-inch QHD IPS gaming monitor, 144Hz, 1ms response, HDR400.',
                'category'    => 'Displays',
                'brand'       => 'LG',
                'unit'        => 'piece',
                'price'       => 18999.00,
                'cost_price'  => 13500.00,
                'status'      => 'active',
                'qty'         => 22,
                'reserved'    => 3,
                'reorder'     => 5,
            ],
            // Global Electronics
            [
                'supplier'    => 1,
                'name'        => 'SSD 1TB NVMe M.2',
                'description' => '1TB PCIe Gen 4 NVMe M.2 SSD, up to 7000MB/s read speed.',
                'category'    => 'Storage',
                'brand'       => 'Samsung',
                'unit'        => 'piece',
                'price'       => 4299.00,
                'cost_price'  => 2800.00,
                'status'      => 'active',
                'qty'         => 65,
                'reserved'    => 8,
                'reorder'     => 15,
            ],
            [
                'supplier'    => 1,
                'name'        => 'RAM DDR5 32GB Kit',
                'description' => '32GB (2x16GB) DDR5-5600 CL36 desktop memory kit.',
                'category'    => 'Memory',
                'brand'       => 'Corsair',
                'unit'        => 'piece',
                'price'       => 7500.00,
                'cost_price'  => 5200.00,
                'status'      => 'active',
                'qty'         => 40,
                'reserved'    => 4,
                'reorder'     => 10,
            ],
            [
                'supplier'    => 1,
                'name'        => 'GPU RTX 4060',
                'description' => 'NVIDIA GeForce RTX 4060 8GB GDDR6, dual-fan, PCIe 4.0.',
                'category'    => 'Graphics',
                'brand'       => 'ASUS',
                'unit'        => 'piece',
                'price'       => 22500.00,
                'cost_price'  => 18000.00,
                'status'      => 'active',
                'qty'         => 0,   // out of stock
                'reserved'    => 0,
                'reorder'     => 5,
            ],
            // OfficeWorks Davao
            [
                'supplier'    => 2,
                'name'        => 'Office Chair Mesh High-Back',
                'description' => 'Ergonomic mesh high-back office chair with lumbar support, armrests, tilt lock.',
                'category'    => 'Furniture',
                'brand'       => 'Ergohuman',
                'unit'        => 'piece',
                'price'       => 12500.00,
                'cost_price'  => 8500.00,
                'status'      => 'active',
                'qty'         => 30,
                'reserved'    => 5,
                'reorder'     => 8,
            ],
            [
                'supplier'    => 2,
                'name'        => 'Whiteboard 4x3 ft Magnetic',
                'description' => '4x3 ft magnetic whiteboard with aluminum frame, includes markers and eraser.',
                'category'    => 'Office Supplies',
                'brand'       => 'MasterVision',
                'unit'        => 'piece',
                'price'       => 2850.00,
                'cost_price'  => 1600.00,
                'status'      => 'active',
                'qty'         => 18,
                'reserved'    => 0,
                'reorder'     => 5,
            ],
            [
                'supplier'    => 2,
                'name'        => 'Label Printer Thermal',
                'description' => 'Thermal label printer, USB + Bluetooth, 203dpi, compatible with Dymo labels.',
                'category'    => 'Office Equipment',
                'brand'       => 'Zebra',
                'unit'        => 'piece',
                'price'       => 5999.00,
                'cost_price'  => 3900.00,
                'status'      => 'active',
                'qty'         => 7,
                'reserved'    => 1,
                'reorder'     => 5,
            ],
        ];

        foreach ($products as $data) {
            $supplier = $createdSuppliers[$data['supplier']];

            $product = Product::firstOrCreate(
                ['name' => $data['name'], 'supplier_id' => $supplier->id],
                [
                    'supplier_id' => $supplier->id,
                    'name'        => $data['name'],
                    'slug'        => Str::slug($data['name']) . '-' . Str::random(5),
                    'sku'         => strtoupper(Str::random(3)) . '-' . now()->format('ymd') . '-' . rand(1000, 9999),
                    'description' => $data['description'],
                    'category'    => $data['category'],
                    'brand'       => $data['brand'],
                    'unit'        => $data['unit'],
                    'price'       => $data['price'],
                    'cost_price'  => $data['cost_price'],
                    'status'      => $data['status'],
                ]
            );

            Inventory::firstOrCreate(
                ['product_id' => $product->id],
                [
                    'product_id'          => $product->id,
                    'quantity_on_hand'    => $data['qty'],
                    'quantity_reserved'   => $data['reserved'],
                    'reorder_level'       => $data['reorder'],
                    'reorder_quantity'    => $data['reorder'] * 4,
                    'max_stock_level'     => 500,
                    'warehouse_location'  => 'WH-' . strtoupper(Str::random(2)),
                    'bin_location'        => chr(rand(65, 68)) . '-' . rand(1, 5) . rand(1, 9),
                    'last_restocked_at'   => now()->subDays(rand(1, 30)),
                    'last_counted_at'     => now()->subDays(rand(1, 7)),
                ]
            );
        }

        $this->command->info('✅ Seeder complete: 1 admin, 3 suppliers, 10 products with inventories.');
    }
}
