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
                'phone' => '(512) 555-0316',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@latchline.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(512) 555-0316',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'tech@latchline.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(512) 555-0316',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Latchline Handyman',
            'company_phone' => '(512) 555-0316',
            'company_email' => 'hello@latchline.example',
            'whatsapp' => '15125550316',
            'service_area' => 'Austin, Round Rock, Cedar Park & South Travis County',
            'tax_rate' => '8.25',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'LED Can Light Kit', 'sku' => 'FIX-LED-CAN', 'category' => 'fixtures', 'unit_cost' => 18, 'unit_price' => 55, 'stock_qty' => 40],
            ['name' => 'Faucet Install Kit', 'sku' => 'FIX-FAU-KIT', 'category' => 'plumbing', 'unit_cost' => 22, 'unit_price' => 0, 'stock_qty' => 25],
            ['name' => 'Drywall Patch Bundle', 'sku' => 'DW-PATCH-1', 'category' => 'supplies', 'unit_cost' => 12, 'unit_price' => 0, 'stock_qty' => 60],
            ['name' => 'Caulk Tube Assortment', 'sku' => 'CAULK-ASST', 'category' => 'supplies', 'unit_cost' => 8, 'unit_price' => 0, 'stock_qty' => 80],
            ['name' => 'Door Handle Set', 'sku' => 'DOOR-HDL-1', 'category' => 'hardware', 'unit_cost' => 28, 'unit_price' => 65, 'stock_qty' => 30],
            ['name' => 'TV Mount (tilting)', 'sku' => 'MT-TV-TILT', 'category' => 'hardware', 'unit_cost' => 35, 'unit_price' => 95, 'stock_qty' => 18],
            ['name' => 'Handyman Hour', 'sku' => 'SVC-HM-HR', 'category' => 'service', 'unit_cost' => 45, 'unit_price' => 95, 'stock_qty' => 999],
            ['name' => 'Punch List Visit', 'sku' => 'SVC-PUNCH', 'category' => 'service', 'unit_cost' => 120, 'unit_price' => 285, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Nina Alvarez', 'email' => 'nina@southaustinhomes.example', 'phone' => '(512) 555-6101', 'company' => 'South Austin Homes PM', 'city' => 'Austin', 'state' => 'TX', 'zip' => '78704', 'address' => '1800 S Lamar Blvd'],
            ['name' => 'Chris Patel', 'email' => 'chris.roundrock@example.com', 'phone' => '(512) 555-6110', 'company' => null, 'city' => 'Round Rock', 'state' => 'TX', 'zip' => '78664', 'address' => '301 E Main St'],
            ['name' => 'Harper Quinn', 'email' => 'harper@cedarparkflats.example', 'phone' => '(512) 555-6199', 'company' => 'Cedar Park Flats', 'city' => 'Cedar Park', 'state' => 'TX', 'zip' => '78613', 'address' => '600 E Whitestone Blvd'],
            ['name' => 'Omar Reyes', 'email' => 'omar@bartoncreek.example', 'phone' => '(512) 555-6188', 'company' => null, 'city' => 'Austin', 'state' => 'TX', 'zip' => '78746', 'address' => '2901 S Capital of Texas Hwy'],
            ['name' => 'Lily Chen', 'email' => 'lily@travisrentals.example', 'phone' => '(512) 555-6177', 'company' => 'Travis Rentals', 'city' => 'Austin', 'state' => 'TX', 'zip' => '78745', 'address' => '4210 S Congress Ave'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Unit 204 punch list — 11 items', 'service_type' => 'punch', 'status' => 'scheduled', 'sq_ft' => 11, 'quoted_amount' => 920],
            ['customer' => 1, 'title' => 'Kitchen faucet + disposal swap', 'service_type' => 'fixture', 'status' => 'in_progress', 'sq_ft' => 2, 'quoted_amount' => 380],
            ['customer' => 2, 'title' => 'Hallway drywall patches', 'service_type' => 'drywall', 'status' => 'quoted', 'sq_ft' => 4, 'quoted_amount' => 260],
            ['customer' => 3, 'title' => 'Front door hardware refresh', 'service_type' => 'doors', 'status' => 'completed', 'sq_ft' => 3, 'quoted_amount' => 410, 'final_amount' => 400],
            ['customer' => 4, 'title' => 'Living room TV mount', 'service_type' => 'mount', 'status' => 'invoiced', 'sq_ft' => 1, 'quoted_amount' => 225, 'final_amount' => 225],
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
                    'notes' => 'Seeded demo job for Latchline ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (8.25/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+8.25/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+8.25/100), 2) : 0,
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
            ['title' => 'Punch walk — South Austin Homes'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'walkthrough',
                'starts_at' => now()->addDays(1)->setTime(8, 0),
                'ends_at' => now()->addDays(1)->setTime(9, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Faucet install — Round Rock'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'install',
                'starts_at' => now()->addDays(2)->setTime(10, 0),
                'ends_at' => now()->addDays(2)->setTime(12, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'How We Scope a Punch List Visit',
                'excerpt' => 'Photos first, parts second.',
                'cover' => 'https://images.unsplash.com/photo-1581578731548-c64695cc6952?auto=format&fit=crop&w=1200&q=80',
                'body' => "Latchline photographs each item, groups by room, and pulls van stock before the tech arrives.",
            ],
            [
                'title' => 'When a Handyman Should Pause for a Licensed Trade',
                'excerpt' => 'Electrical and gas stay with specialists.',
                'cover' => 'https://images.unsplash.com/photo-1504148455328-c376907d081c?auto=format&fit=crop&w=1200&q=80',
                'body' => "We stop at panel work and gas lines, then hand off clean notes to your licensed contractor.",
            ],
            [
                'title' => 'Fixture Swaps That Survive Austin Hard Water',
                'excerpt' => 'Supply stops and aerators matter.',
                'cover' => 'https://images.unsplash.com/photo-1621905251189-08b45d6a269e?auto=format&fit=crop&w=1200&q=80',
                'body' => "New faucets get checked shutoffs and aerator cleaning so callbacks drop.",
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
            ['category' => 'issues', 'title' => 'Owner says the patch still shows', 'body' => "1. Recheck lighting angle.
2. Feather primer wider.
3. Match sheen.
4. Re-photo for approval."],
            ['category' => 'issues', 'title' => 'PM sent a 30-item list mid-week', 'body' => "Split critical vs cosmetic, schedule two windows, and lock parts before promising same-day."],
            ['category' => 'guides', 'title' => 'Van stock Monday checklist', 'body' => "1. Count caulk and patches.
2. Restock fasteners.
3. Test battery tools.
4. Sync open tickets."],
            ['category' => 'guides', 'title' => 'From quote to closeout', 'body' => "Scope.
Approve.
Parts.
Visit.
Photos.
Invoice."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add clients.
2. Create tickets.
3. Schedule visits.
4. Track inventory.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: jobs, inventory, invoices, scheduling.
Staff: ticket notes and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Inventory shows zero patch bundles', 'body' => "Restock van bins. Adjust after count. Check open punch tickets."],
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
