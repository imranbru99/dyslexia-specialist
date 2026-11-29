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
                'phone' => '(503) 555-0168',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@decodewiselab.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(503) 555-0168',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'specialists@decodewiselab.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(503) 555-0168',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Decodewise Literacy Lab',
            'company_phone' => '(503) 555-0168',
            'company_email' => 'hello@decodewiselab.example',
            'whatsapp' => '15035550168',
            'service_area' => 'Portland, Beaverton, Lake Oswego, Hillsboro & Metro Oregon',
            'tax_rate' => '0.00',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Intervention Session (50m)', 'sku' => 'DX-SESS', 'category' => 'service', 'unit_cost' => 60, 'unit_price' => 125, 'stock_qty' => 999],
            ['name' => 'Literacy Assessment', 'sku' => 'DX-ASSESS', 'category' => 'service', 'unit_cost' => 140, 'unit_price' => 320, 'stock_qty' => 999],
            ['name' => 'Family Coaching Hour', 'sku' => 'DX-FAM', 'category' => 'service', 'unit_cost' => 55, 'unit_price' => 115, 'stock_qty' => 999],
            ['name' => 'Decodable Reader Set', 'sku' => 'SUP-DEC', 'category' => 'supplies', 'unit_cost' => 28, 'unit_price' => 64, 'stock_qty' => 30],
            ['name' => 'Phoneme Card Kit', 'sku' => 'SUP-PHON', 'category' => 'supplies', 'unit_cost' => 14, 'unit_price' => 36, 'stock_qty' => 45],
            ['name' => 'Sand Tray Loaner', 'sku' => 'EQ-SAND', 'category' => 'equipment', 'unit_cost' => 20, 'unit_price' => 0, 'stock_qty' => 12],
            ['name' => 'Progress Graph Pack', 'sku' => 'DOC-GRAPH', 'category' => 'supplies', 'unit_cost' => 5, 'unit_price' => 0, 'stock_qty' => 150],
            ['name' => 'Home Drill Folder', 'sku' => 'SUP-HOME', 'category' => 'supplies', 'unit_cost' => 9, 'unit_price' => 22, 'stock_qty' => 70],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Elena Park', 'email' => 'elena@example.com', 'phone' => '(503) 555-3301', 'company' => null, 'city' => 'Portland', 'state' => 'OR', 'zip' => '97209', 'address' => '1000 NW 11th Ave'],
            ['name' => 'Marcus Webb', 'email' => 'marcus@beavertonfamilies.org', 'phone' => '(503) 555-3310', 'company' => 'Beaverton Families Hub', 'city' => 'Beaverton', 'state' => 'OR', 'zip' => '97005', 'address' => '4755 SW Griffith Dr'],
            ['name' => 'Sofia Nguyen', 'email' => 'ops@lakeoswegoliteracy.org', 'phone' => '(503) 555-3399', 'company' => 'Lake Oswego Literacy Circle', 'city' => 'Lake Oswego', 'state' => 'OR', 'zip' => '97034', 'address' => '380 A Ave'],
            ['name' => 'Theo Brooks', 'email' => 'theo.brooks@example.com', 'phone' => '(503) 555-3188', 'company' => null, 'city' => 'Hillsboro', 'state' => 'OR', 'zip' => '97123', 'address' => '150 E Main St'],
            ['name' => 'Priya Das', 'email' => 'priya@portlandreading.org', 'phone' => '(503) 555-3177', 'company' => 'Portland Reading Allies', 'city' => 'Portland', 'state' => 'OR', 'zip' => '97214', 'address' => '2200 SE Belmont St'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Assessment — Park decoding baseline', 'service_type' => 'assess', 'status' => 'scheduled', 'sq_ft' => 1, 'quoted_amount' => 320],
            ['customer' => 1, 'title' => 'OG intervention — Beaverton referral', 'service_type' => 'og', 'status' => 'in_progress', 'sq_ft' => 24, 'quoted_amount' => 3000],
            ['customer' => 2, 'title' => 'Fluency lab — Lake Oswego', 'service_type' => 'fluency', 'status' => 'quoted', 'sq_ft' => 12, 'quoted_amount' => 1500],
            ['customer' => 3, 'title' => 'Family coaching — Brooks', 'service_type' => 'family', 'status' => 'completed', 'sq_ft' => 6, 'quoted_amount' => 690, 'final_amount' => 660],
            ['customer' => 4, 'title' => 'School packet — Das case', 'service_type' => 'school', 'status' => 'invoiced', 'sq_ft' => 1, 'quoted_amount' => 180, 'final_amount' => 180],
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
                    'notes' => 'Seeded demo job for Decodewise ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (0.00/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+0.00/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+0.00/100), 2) : 0,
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
            ['title' => 'Assessment — Elena Park'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'assessment',
                'starts_at' => now()->addDays(1)->setTime(9, 0),
                'ends_at' => now()->addDays(1)->setTime(11, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Intervention — Beaverton OG block'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'session',
                'starts_at' => now()->addDays(2)->setTime(14, 0),
                'ends_at' => now()->addDays(2)->setTime(15, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Why Guessing Strategies Fail Dyslexic Readers',
                'excerpt' => 'Context clues are not a decoding plan.',
                'cover' => 'https://images.unsplash.com/photo-1456513087100-4dae35bfdb9d?auto=format&fit=crop&w=1200&q=80',
                'body' => "Decodewise teaches sound-symbol mapping so students are not stranded when pictures disappear.",
            ],
            [
                'title' => 'Home Practice That Takes Twelve Minutes',
                'excerpt' => 'Short loops beat weekend marathons.',
                'cover' => 'https://images.unsplash.com/photo-1481627834876-b7833e8f5570?auto=format&fit=crop&w=1200&q=80',
                'body' => "Families leave with drills that fit weeknights and still move mastery.",
            ],
            [
                'title' => 'Reading Fluency Without Shame Timers',
                'excerpt' => 'Rate matters after accuracy, not before.',
                'cover' => 'https://images.unsplash.com/photo-1512820790803-83ca734da794?auto=format&fit=crop&w=1200&q=80',
                'body' => "Fluency labs track both so confidence is built on real automaticity.",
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
            ['category' => 'issues', 'title' => 'Home drills keep getting skipped', 'body' => "1. Shrink the drill to 8–12 minutes.
2. Anchor it to a fixed evening cue.
3. Use the home folder checklist.
4. Book a family coaching tune-up."],
            ['category' => 'issues', 'title' => 'Fluency rate stalled for two weeks', 'body' => "Confirm accuracy is stable before pushing speed. Review the last three mastery checks with your specialist."],
            ['category' => 'guides', 'title' => 'Prep for a Decodewise literacy assessment', 'body' => "1. Bring prior evaluations if available.
2. Note school reading concerns.
3. Skip cramming the night before.
4. Plan quiet arrival time."],
            ['category' => 'guides', 'title' => 'From assessment to intervention block', 'body' => "Assessment.
Recommendations.
Intervention start.
Mastery checks.
Fluency lab.
School packet (optional)."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add learners.
2. Create an intervention case.
3. Schedule assessments and sessions.
4. Track kits.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: cases, inventory, invoices, scheduling.
Staff: session notes and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Sand tray still checked out', 'body' => "Return equipment on completed cases. Adjust stock. Close open holds."],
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
