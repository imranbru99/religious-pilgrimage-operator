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
                'phone' => '(505) 555-2004',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@votivewakepilgrim.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(505) 555-2004',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'journeys@votivewakepilgrim.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(505) 555-2004',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Votivewake Pilgrimage Paths',
            'company_phone' => '(505) 555-2004',
            'company_email' => 'hello@votivewakepilgrim.example',
            'whatsapp' => '15055552004',
            'service_area' => 'Santa Fe, Chimayo & Northern New Mexico pilgrimage corridors',
            'tax_rate' => '8.1875',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Shrine Brief', 'sku' => 'VW-BRIEF', 'category' => 'service', 'unit_cost' => 26, 'unit_price' => 210, 'stock_qty' => 999],
            ['name' => 'Chaplain Match Desk', 'sku' => 'VW-CHAP', 'category' => 'service', 'unit_cost' => 18, 'unit_price' => 380, 'stock_qty' => 999],
            ['name' => 'Sanctuary Stack', 'sku' => 'VW-SANC', 'category' => 'service', 'unit_cost' => 32, 'unit_price' => 175, 'stock_qty' => 999],
            ['name' => 'Kit Routing', 'sku' => 'VW-KIT', 'category' => 'service', 'unit_cost' => 40, 'unit_price' => 65, 'stock_qty' => 999],
            ['name' => 'Lodging Logistics', 'sku' => 'VW-LODGE', 'category' => 'service', 'unit_cost' => 20, 'unit_price' => 140, 'stock_qty' => 999],
            ['name' => 'Prayer Credit Pack', 'sku' => 'VW-PRAY', 'category' => 'supplies', 'unit_cost' => 75, 'unit_price' => 0, 'stock_qty' => 45],
            ['name' => 'Private Chaplain Add-On', 'sku' => 'VW-PRIV', 'category' => 'service', 'unit_cost' => 12, 'unit_price' => 185, 'stock_qty' => 999],
            ['name' => 'Journey-Week Support Day', 'sku' => 'VW-SUP', 'category' => 'service', 'unit_cost' => 12, 'unit_price' => 85, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Rosa Delgado', 'email' => 'rosa@example.com', 'phone' => '(505) 555-3401', 'company' => null, 'city' => 'Santa Fe', 'state' => 'NM', 'zip' => '87501', 'address' => '228 E Palace Ave'],
            ['name' => 'Father James Cole', 'email' => 'james@shrineclub.example', 'phone' => '(505) 555-3410', 'company' => 'Shrine Club Pilgrims', 'city' => 'Chimayo', 'state' => 'NM', 'zip' => '87522', 'address' => '15 Santuario Rd'],
            ['name' => 'Elena Marsh', 'email' => 'ops@canyonfaith.example', 'phone' => '(505) 555-3499', 'company' => 'Canyon Faith Collective', 'city' => 'Albuquerque', 'state' => 'NM', 'zip' => '87102', 'address' => '400 Central Ave SW'],
            ['name' => 'Thomas Nguyen', 'email' => 'thomas.nguyen@example.com', 'phone' => '(505) 555-3188', 'company' => null, 'city' => 'Taos', 'state' => 'NM', 'zip' => '87571', 'address' => '120 Bent St'],
            ['name' => 'Grace Kim', 'email' => 'grace@sanctuarynet.example', 'phone' => '(505) 555-3177', 'company' => 'Sanctuary Network', 'city' => 'Santa Fe', 'state' => 'NM', 'zip' => '87505', 'address' => '1600 St Michaels Dr'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Brief - Delgado', 'service_type' => 'brief', 'status' => 'scheduled', 'sq_ft' => 4, 'quoted_amount' => 210],
            ['customer' => 1, 'title' => 'Chaplain - Shrine Club', 'service_type' => 'chaplain', 'status' => 'in_progress', 'sq_ft' => 5, 'quoted_amount' => 380],
            ['customer' => 2, 'title' => 'Sanctuary - Canyon Faith', 'service_type' => 'sanctuary', 'status' => 'quoted', 'sq_ft' => 5, 'quoted_amount' => 175],
            ['customer' => 3, 'title' => 'Kit - Nguyen', 'service_type' => 'kit', 'status' => 'completed', 'sq_ft' => 2, 'quoted_amount' => 65, 'final_amount' => 65],
            ['customer' => 4, 'title' => 'Lodge - Sanctuary Net', 'service_type' => 'lodge', 'status' => 'invoiced', 'sq_ft' => 3, 'quoted_amount' => 140, 'final_amount' => 140],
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
                    'notes' => 'Seeded demo job for Votivewake ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (8.1875/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+8.1875/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+8.1875/100), 2) : 0,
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
            ['title' => 'Brief - Delgado'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'brief',
                'starts_at' => now()->addDays(1)->setTime(9, 0),
                'ends_at' => now()->addDays(1)->setTime(10, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Chaplain - Shrine Club'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'chaplain',
                'starts_at' => now()->addDays(2)->setTime(13, 0),
                'ends_at' => now()->addDays(2)->setTime(14, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Why Shrine Briefs Need Chaplain Windows on Day One',
                'excerpt' => 'A vague site list creates remakes.',
                'cover' => 'https://images.unsplash.com/photo-1482514194978-15c8c9594585?auto=format&fit=crop&w=1200&q=80',
                'body' => "Votivewake keeps sanctuary holds and kit counts on one Santa Fe board.",
            ],
            [
                'title' => 'Sanctuary Stacks Fail Without Backup Chapels',
                'excerpt' => 'A shrine name alone is not a journey plan.',
                'cover' => 'https://images.unsplash.com/photo-1498243691581-b145c3f54a5a?auto=format&fit=crop&w=1200&q=80',
                'body' => "Sanctuary jobs attach hours notes before tickets lock.",
            ],
            [
                'title' => 'Kit Routing Needs Inventory Credits',
                'excerpt' => 'Group chats lose prayer kit sizes.',
                'cover' => 'https://images.unsplash.com/photo-1484406566174-9da000fda645?auto=format&fit=crop&w=1200&q=80',
                'body' => "Kit jobs publish credits per journey.",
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
            ['category' => 'issues', 'title' => 'Chaplain cancelled after rooms locked', 'body' => "Open the chaplain desk, hold lodging, then update the journey with alternate chaplains."],
            ['category' => 'issues', 'title' => 'Prayer kit short mid-journey', 'body' => "Pull the kit board, reissue kit notes, then confirm with the shrine desk."],
            ['category' => 'guides', 'title' => 'First pilgrimage brief checklist', 'body' => "1. List sites and dates.
2. Note pilgrim count.
3. Share chaplain windows.
4. Flag kit budget band."],
            ['category' => 'guides', 'title' => 'From brief to last sanctuary stop', 'body' => "Brief.
Chaplain match.
Sanctuary stack.
Kit routing.
Lodging logistics.
Journey-week support.
Invoice close."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add pilgrims.
2. Create pilgrimages.
3. Schedule briefs.
4. Track kit packs.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: journeys, inventory, invoices, scheduling.
Staff: booking status and pilgrim updates."],
            ['category' => 'troubleshoot', 'title' => 'Kit inventory shows zero mid-journey', 'body' => "Reconcile issued packs against open journeys, restock, and pause add-ons until counts match."],
            ['category' => 'troubleshoot', 'title' => 'Chatbot giving demo answers only', 'body' => "Demo mode is expected without API keys. Add OPENAI_API_KEY or GEMINI_API_KEY to .env, then clear config cache."],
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
    }
}
