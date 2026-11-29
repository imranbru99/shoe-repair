<?php

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\Customer;
use App\Models\Invoice;
use App\Models\KnowledgeArticle;
use App\Models\Payment;
use App\Models\Post;
use App\Models\Product;
use App\Models\Project;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['admin', 'manager', 'staff'] as $role) {
            Role::findOrCreate($role);
        }

        $admin = User::query()->updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '(401) 555-0433',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@lastmend.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(401) 555-0433',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'bench@lastmend.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(401) 555-0433',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Lastmend Cobblers',
            'company_phone' => '(401) 555-0433',
            'company_email' => 'hello@lastmend.example',
            'whatsapp' => '14015550433',
            'service_area' => 'Providence, Cranston, Warwick, Pawtucket & East Bay',
            'tax_rate' => '7.00',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Sole Rebuild Pair', 'sku' => 'SR-SOLE', 'category' => 'service', 'unit_cost' => 35, 'unit_price' => 95, 'stock_qty' => 999],
            ['name' => 'Heel Replace Pair', 'sku' => 'SR-HEEL', 'category' => 'service', 'unit_cost' => 18, 'unit_price' => 45, 'stock_qty' => 999],
            ['name' => 'Stitch Repair', 'sku' => 'SR-STCH', 'category' => 'service', 'unit_cost' => 22, 'unit_price' => 55, 'stock_qty' => 999],
            ['name' => 'Stretch Service', 'sku' => 'SR-STR', 'category' => 'service', 'unit_cost' => 12, 'unit_price' => 30, 'stock_qty' => 999],
            ['name' => 'Zipper Repair', 'sku' => 'SR-ZIP', 'category' => 'service', 'unit_cost' => 20, 'unit_price' => 50, 'stock_qty' => 999],
            ['name' => 'Half Sole Rubber', 'sku' => 'SUP-HS', 'category' => 'inventory', 'unit_cost' => 6.5, 'unit_price' => 0, 'stock_qty' => 70],
            ['name' => 'Heel Tip Assort', 'sku' => 'SUP-TIP', 'category' => 'inventory', 'unit_cost' => 1.8, 'unit_price' => 0, 'stock_qty' => 150],
            ['name' => 'Leather Conditioner', 'sku' => 'SUP-COND', 'category' => 'inventory', 'unit_cost' => 4.2, 'unit_price' => 0, 'stock_qty' => 40],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Maya Costa', 'email' => 'maya.costa@example.com', 'phone' => '(401) 555-8301', 'company' => null, 'city' => 'Providence', 'state' => 'RI', 'zip' => '02903', 'address' => '100 Westminster'],
            ['name' => 'Ben Walsh', 'email' => 'ben@eastbaylaw.example', 'phone' => '(401) 555-8310', 'company' => 'East Bay Law', 'city' => 'Providence', 'state' => 'RI', 'zip' => '02906', 'address' => '250 Hope St'],
            ['name' => 'Sofia Reed', 'email' => 'sofia.reed@example.com', 'phone' => '(401) 555-8322', 'company' => null, 'city' => 'Cranston', 'state' => 'RI', 'zip' => '02920', 'address' => '1400 Reservoir'],
            ['name' => 'Owen Park', 'email' => 'owen@warwickclinic.example', 'phone' => '(401) 555-8333', 'company' => 'Warwick Clinic', 'city' => 'Warwick', 'state' => 'RI', 'zip' => '02886', 'address' => '300 Toll Gate'],
            ['name' => 'Iris Bloom', 'email' => 'iris.bloom@example.com', 'phone' => '(401) 555-8344', 'company' => null, 'city' => 'Pawtucket', 'state' => 'RI', 'zip' => '02860', 'address' => '75 Main St'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Sole rebuild — Costa boots', 'service_type' => 'sole', 'status' => 'scheduled', 'sq_ft' => 1, 'quoted_amount' => 95],
            ['customer' => 1, 'title' => 'Heel tips — East Bay Law', 'service_type' => 'heel', 'status' => 'in_progress', 'sq_ft' => 2, 'quoted_amount' => 90],
            ['customer' => 2, 'title' => 'Stretch — Reed flats', 'service_type' => 'stretch', 'status' => 'quoted', 'sq_ft' => 1, 'quoted_amount' => 30],
            ['customer' => 3, 'title' => 'Stitch repair — Park loafers', 'service_type' => 'stitch', 'status' => 'completed', 'sq_ft' => 1, 'quoted_amount' => 55, 'final_amount' => 55],
            ['customer' => 4, 'title' => 'Zipper — Bloom boots', 'service_type' => 'zipper', 'status' => 'invoiced', 'sq_ft' => 1, 'quoted_amount' => 50, 'final_amount' => 50],
        ];

        $projectModels = [];
        foreach ($projects as $i => $p) {
            $customer = $customers[$p['customer']];
            $projectModels[] = Project::query()->updateOrCreate(
                ['job_number' => 'JOB-26'.str_pad((string) ($i + 1), 3, '0', STR_PAD_LEFT)],
                [
                    'customer_id' => $customer->id,
                    'title' => $p['title'],
                    'service_type' => $p['service_type'],
                    'status' => $p['status'],
                    'sq_ft' => $p['sq_ft'],
                    'quoted_amount' => $p['quoted_amount'],
                    'final_amount' => $p['final_amount'] ?? null,
                    'start_date' => now()->subDays(10 - $i)->toDateString(),
                    'site_address' => trim(($customer->address ?? '').', '.$customer->city.', '.$customer->state),
                    'notes' => 'Seeded demo job for Lastmend ERP.',
                ]
            );
        }

        foreach ([0, 1, 3, 4] as $idx) {
            $project = $projectModels[$idx];
            $invoice = Invoice::query()->updateOrCreate(
                ['invoice_number' => 'INV-26'.str_pad((string) ($idx + 1), 3, '0', STR_PAD_LEFT)],
                [
                    'customer_id' => $project->customer_id,
                    'project_id' => $project->id,
                    'issue_date' => now()->subDays(8 - $idx)->toDateString(),
                    'due_date' => now()->addDays(14)->toDateString(),
                    'subtotal' => $project->final_amount ?? $project->quoted_amount,
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (7.00/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+7.00/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+7.00/100), 2) : 0,
                    'status' => in_array($project->status, ['completed', 'invoiced'], true) ? 'paid' : 'sent',
                ]
            );

            if ($invoice->status === 'paid') {
                Payment::query()->updateOrCreate(
                    ['reference' => 'PMT-'.$invoice->invoice_number],
                    [
                        'invoice_id' => $invoice->id,
                        'amount' => $invoice->total,
                        'paid_at' => now()->subDays(3)->toDateString(),
                        'method' => 'card',
                        'notes' => 'Demo payment',
                    ]
                );
            }
        }

        Appointment::query()->updateOrCreate(
            ['title' => 'Drop-off — Costa sole rebuild'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'intake',
                'starts_at' => now()->addDays(1)->setTime(10, 0),
                'ends_at' => now()->addDays(1)->setTime(11, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Pickup — Park stitch repair'],
            [
                'customer_id' => $customers[3]->id,
                'project_id' => $projectModels[3]->id,
                'type' => 'pickup',
                'starts_at' => now()->addDays(2)->setTime(15, 0),
                'ends_at' => now()->addDays(2)->setTime(16, 0),
                'status' => 'confirmed',
                'location' => $customers[3]->address,
            ]
        );

        $posts = [
            [
                'title' => 'When a Half Sole Beats a Full Rebuild',
                'excerpt' => 'Wear patterns decide.',
                'cover' => 'https://images.unsplash.com/photo-1449505278894-297fdb3edbc1?auto=format&fit=crop&w=1200&q=80',
                'body' => "Lastmend photographs soles so Providence clients see the recommendation.",
            ],
            [
                'title' => 'Heel Tips Fail From Height Mismatch',
                'excerpt' => 'Measure twice.',
                'cover' => 'https://images.unsplash.com/photo-1515347619252-60a4bf4fff4f?auto=format&fit=crop&w=1200&q=80',
                'body' => "We store tip SKU and height on every heel ticket.",
            ],
            [
                'title' => 'Stretching Without Guesswork',
                'excerpt' => 'Hot spots have maps.',
                'cover' => 'https://images.pexels.com/photos/267301/pexels-photo-267301.jpeg?auto=compress&cs=tinysrgb&w=1200',
                'body' => "Stretch jobs note treated zones and break-in advice.",
            ],
        ];
        foreach ($posts as $post) {
            Post::query()->updateOrCreate(
                ['slug' => Str::slug($post['title'])],
                [
                    'title' => $post['title'],
                    'excerpt' => $post['excerpt'],
                    'body' => $post['body'],
                    'cover_image' => $post['cover'],
                    'is_published' => true,
                    'published_at' => now()->subDays(random_int(2, 20)),
                ]
            );
        }

        $articles = [
            ['category' => 'issues', 'title' => 'New sole separates early', 'body' => "1. Check bond area clean.
2. Verify cement cure.
3. Inspect welt condition.
4. Rebond or escalate."],
            ['category' => 'issues', 'title' => 'Zipper slider skips teeth', 'body' => "Match tooth size, replace slider or tape, test full travel, bag old parts."],
            ['category' => 'guides', 'title' => 'Drop-off checklist', 'body' => "1. Note pain points.
2. Leave spare laces if needed.
3. Confirm phone.
4. Ask for photo on ticket."],
            ['category' => 'guides', 'title' => 'From intake to pickup', 'body' => "Photo.
Estimate.
Parts.
Bench.
Polish.
Invoice."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add customers.
2. Create repair tickets.
3. Schedule intake and pickup.
4. Track supplies.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: tickets, inventory, invoices, scheduling.
Staff: bench notes and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Heel tip stock shows zero', 'body' => "Recount drawer. Adjust inventory. Hold against open heel jobs."],
            ['category' => 'troubleshoot', 'title' => 'Chatbot giving demo answers only', 'body' => "Add OPENAI_API_KEY or GEMINI_API_KEY to .env, then clear config cache."],
        ];
        foreach ($articles as $article) {
            KnowledgeArticle::query()->updateOrCreate(
                ['slug' => Str::slug($article['title'])],
                [
                    'title' => $article['title'],
                    'category' => $article['category'],
                    'body' => $article['body'],
                    'is_published' => true,
                ]
            );
        }

        $this->call(BusinessOpsSeeder::class);
    }
}
