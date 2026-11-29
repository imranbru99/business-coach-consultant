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
                'phone' => '(312) 555-0263',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@pivotlanecoaching.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(312) 555-0263',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'desk@pivotlanecoaching.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(312) 555-0263',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Pivotlane Coaching',
            'company_phone' => '(312) 555-0263',
            'company_email' => 'hello@pivotlanecoaching.example',
            'whatsapp' => '13125550263',
            'service_area' => 'Chicago, Evanston, Naperville & remote US clients',
            'tax_rate' => '10.25',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Founder Retainer — Monthly', 'sku' => 'BC-FOUND', 'category' => 'service', 'unit_cost' => 400, 'unit_price' => 2500, 'stock_qty' => 999],
            ['name' => 'Operator Scorecard Setup', 'sku' => 'BC-SCORE', 'category' => 'service', 'unit_cost' => 250, 'unit_price' => 1200, 'stock_qty' => 999],
            ['name' => 'Leadership Intensive (2-day)', 'sku' => 'BC-LEAD', 'category' => 'service', 'unit_cost' => 1800, 'unit_price' => 8500, 'stock_qty' => 999],
            ['name' => 'Workshop Facilitation Day', 'sku' => 'BC-WS', 'category' => 'service', 'unit_cost' => 900, 'unit_price' => 4200, 'stock_qty' => 999],
            ['name' => 'Growth Diagnostic Sprint', 'sku' => 'BC-DIAG', 'category' => 'service', 'unit_cost' => 600, 'unit_price' => 2800, 'stock_qty' => 999],
            ['name' => 'Fractional Advisory Block', 'sku' => 'BC-FRAC', 'category' => 'service', 'unit_cost' => 350, 'unit_price' => 1800, 'stock_qty' => 999],
            ['name' => 'Workbook Print Pack', 'sku' => 'SUP-WB', 'category' => 'supplies', 'unit_cost' => 45, 'unit_price' => 0, 'stock_qty' => 40],
            ['name' => 'Whiteboard Kit', 'sku' => 'SUP-WBK', 'category' => 'supplies', 'unit_cost' => 80, 'unit_price' => 0, 'stock_qty' => 12],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Riley Quinn', 'email' => 'riley@example.com', 'phone' => '(312) 555-3601', 'company' => null, 'city' => 'Chicago', 'state' => 'IL', 'zip' => '60614', 'address' => '2200 N Lincoln'],
            ['name' => 'Sam Okonkwo', 'email' => 'sam@loopops.example', 'phone' => '(312) 555-3610', 'company' => 'Loop Ops Co', 'city' => 'Chicago', 'state' => 'IL', 'zip' => '60601', 'address' => '150 N Michigan'],
            ['name' => 'Harper Lee', 'email' => 'ops@napervillegrow.org', 'phone' => '(312) 555-3699', 'company' => 'Naperville Grow Guild', 'city' => 'Naperville', 'state' => 'IL', 'zip' => '60540', 'address' => '200 E 5th Ave'],
            ['name' => 'Morgan Ellis', 'email' => 'morgan.ellis@example.com', 'phone' => '(312) 555-3188', 'company' => null, 'city' => 'Evanston', 'state' => 'IL', 'zip' => '60201', 'address' => '1600 Chicago Ave'],
            ['name' => 'Jordan Kim', 'email' => 'jordan@lakefrontmfg.example', 'phone' => '(312) 555-3177', 'company' => 'Lakefront MFG', 'city' => 'Chicago', 'state' => 'IL', 'zip' => '60608', 'address' => '2400 S Ashland'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Founder retainer — Riley Quinn', 'service_type' => 'founder', 'status' => 'scheduled', 'sq_ft' => 4, 'quoted_amount' => 2500],
            ['customer' => 1, 'title' => 'Scorecard setup — Loop Ops', 'service_type' => 'scorecard', 'status' => 'in_progress', 'sq_ft' => 1, 'quoted_amount' => 1200],
            ['customer' => 2, 'title' => 'Workshop day — Naperville Grow', 'service_type' => 'workshop', 'status' => 'quoted', 'sq_ft' => 1, 'quoted_amount' => 4200],
            ['customer' => 3, 'title' => 'Growth diagnostic — Morgan Ellis', 'service_type' => 'diagnostic', 'status' => 'completed', 'sq_ft' => 1, 'quoted_amount' => 2800, 'final_amount' => 2800],
            ['customer' => 4, 'title' => 'Fractional block — Lakefront MFG', 'service_type' => 'fractional', 'status' => 'invoiced', 'sq_ft' => 8, 'quoted_amount' => 1800, 'final_amount' => 1800],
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
                    'notes' => 'Seeded demo job for Pivotlane ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (10.25/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+10.25/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+10.25/100), 2) : 0,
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
            ['title' => 'Discovery — Riley Quinn'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'consult',
                'starts_at' => now()->addDays(1)->setTime(9, 0),
                'ends_at' => now()->addDays(1)->setTime(10, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Scorecard review — Loop Ops'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'scorecard',
                'starts_at' => now()->addDays(2)->setTime(15, 0),
                'ends_at' => now()->addDays(2)->setTime(16, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Scorecards Beat Vague Ambition',
                'excerpt' => 'If it is not measured, it will not stick.',
                'cover' => 'https://images.unsplash.com/photo-1552664730-d307ca884978?auto=format&fit=crop&w=1200&q=80',
                'body' => "Pivotlane attaches weekly metrics to the engagement so Chicago operators see drift early.",
            ],
            [
                'title' => 'Session Notes That Survive the Week',
                'excerpt' => 'Insight without owners is entertainment.',
                'cover' => 'https://images.unsplash.com/photo-1519389950473-47ba0277781c?auto=format&fit=crop&w=1200&q=80',
                'body' => "Decision logs capture who owns what before the call ends.",
            ],
            [
                'title' => 'Workshops With Outputs You Can Find Later',
                'excerpt' => 'Sticky notes are not a system of record.',
                'cover' => 'https://images.unsplash.com/photo-1600880292203-757bb62b4baf?auto=format&fit=crop&w=1200&q=80',
                'body' => "Facilitation notes and action owners live on the workshop job in the ERP.",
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
            ['category' => 'issues', 'title' => 'Client skipped two sessions', 'body' => "1. Check calendar conflicts.
2. Offer a shorter catch-up.
3. Reset scorecard targets.
4. Log attendance on the engagement."],
            ['category' => 'issues', 'title' => 'Workshop agenda bloated', 'body' => "Cut to three outcomes, assign timeboxes, and move parking-lot items to a follow-up job."],
            ['category' => 'guides', 'title' => 'First month with Pivotlane', 'body' => "1. Discovery call.
2. Scorecard baseline.
3. Two coaching sessions.
4. Review decisions and owners."],
            ['category' => 'guides', 'title' => 'From diagnostic to retainer', 'body' => "Diagnostic.
Prioritized actions.
Retainer proposal.
Kickoff.
Weekly scorecard.
Invoice cadence."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add clients.
2. Create engagement jobs.
3. Schedule sessions and workshops.
4. Track workbooks and kits.
5. Invoice retainers.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: engagements, inventory, invoices, scheduling.
Staff: session and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Retainer hours overage mid-month', 'body' => "Log extra hours on the engagement, confirm with the client, and invoice the overflow block."],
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

        $this->call(BusinessOpsSeeder::class);
    }
}
