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
                'phone' => '(312) 555-0246',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@hooklane.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(312) 555-0246',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'coach@hooklane.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(312) 555-0246',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Hooklane Boxing Gym',
            'company_phone' => '(312) 555-0246',
            'company_email' => 'hello@hooklane.example',
            'whatsapp' => '13125550246',
            'service_area' => 'Chicago, Evanston, Oak Park & North Side',
            'tax_rate' => '10.25',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Monthly Membership', 'sku' => 'BX-MEM-M', 'category' => 'membership', 'unit_cost' => 60, 'unit_price' => 129, 'stock_qty' => 210],
            ['name' => 'Beginner Pathway (4 wk)', 'sku' => 'BX-BEG-4', 'category' => 'package', 'unit_cost' => 80, 'unit_price' => 199, 'stock_qty' => 40],
            ['name' => 'Private Coaching Hour', 'sku' => 'BX-PRIV-HR', 'category' => 'service', 'unit_cost' => 45, 'unit_price' => 95, 'stock_qty' => 999],
            ['name' => 'Loaner Glove Pair', 'sku' => 'BX-GLV-1', 'category' => 'rental', 'unit_cost' => 5, 'unit_price' => 0, 'stock_qty' => 64],
            ['name' => 'Hand Wrap Pair', 'sku' => 'RTL-WRAP-1', 'category' => 'retail', 'unit_cost' => 3, 'unit_price' => 12, 'stock_qty' => 150],
            ['name' => 'Hooklane Gym Hoodie', 'sku' => 'RTL-HOOD-1', 'category' => 'retail', 'unit_cost' => 18, 'unit_price' => 55, 'stock_qty' => 70],
            ['name' => 'Sparring Clinic Seat', 'sku' => 'BX-SPR-1', 'category' => 'service', 'unit_cost' => 15, 'unit_price' => 35, 'stock_qty' => 999],
            ['name' => 'Pad Session Block (4)', 'sku' => 'BX-PAD-4', 'category' => 'package', 'unit_cost' => 70, 'unit_price' => 160, 'stock_qty' => 50],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Jordan Lee', 'email' => 'jordan@lincolnparkbox.example', 'phone' => '(312) 555-3701', 'company' => 'Lincoln Park Box Club', 'city' => 'Chicago', 'state' => 'IL', 'zip' => '60614', 'address' => '2100 N Clark'],
            ['name' => 'Maya Ortiz', 'email' => 'maya.ortiz@example.com', 'phone' => '(312) 555-3710', 'company' => null, 'city' => 'Chicago', 'state' => 'IL', 'zip' => '60654', 'address' => '400 N Wells'],
            ['name' => 'Dev Patel', 'email' => 'dev@evanstonwell.example', 'phone' => '(847) 555-3799', 'company' => 'Evanston Well', 'city' => 'Evanston', 'state' => 'IL', 'zip' => '60201', 'address' => '1900 Sheridan'],
            ['name' => 'Sofia Alvarez', 'email' => 'sofia@oakparkhr.example', 'phone' => '(708) 555-3788', 'company' => 'Oak Park HR', 'city' => 'Oak Park', 'state' => 'IL', 'zip' => '60302', 'address' => '100 N Marion'],
            ['name' => 'Theo Grant', 'email' => 'theo.grant@northside.example', 'phone' => '(312) 555-3777', 'company' => 'Northside Athletics', 'city' => 'Chicago', 'state' => 'IL', 'zip' => '60657', 'address' => '3200 N Broadway'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Membership — Lincoln Park Box', 'service_type' => 'membership', 'status' => 'scheduled', 'sq_ft' => 12, 'quoted_amount' => 129],
            ['customer' => 1, 'title' => 'Beginner pathway — Ortiz', 'service_type' => 'beginner', 'status' => 'in_progress', 'sq_ft' => 4, 'quoted_amount' => 199],
            ['customer' => 2, 'title' => 'Pad block — Evanston Well', 'service_type' => 'pads', 'status' => 'quoted', 'sq_ft' => 4, 'quoted_amount' => 160],
            ['customer' => 3, 'title' => 'Sparring clinic — Oak Park HR', 'service_type' => 'sparring', 'status' => 'completed', 'sq_ft' => 1, 'quoted_amount' => 35, 'final_amount' => 35],
            ['customer' => 4, 'title' => 'Private coaching — Northside', 'service_type' => 'private', 'status' => 'invoiced', 'sq_ft' => 6, 'quoted_amount' => 570, 'final_amount' => 570],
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
                    'notes' => 'Seeded demo job for Hooklane ERP.',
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
            ['title' => 'Bagwork — Jordan Lee'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'class',
                'starts_at' => now()->addDays(1)->setTime(18, 0),
                'ends_at' => now()->addDays(1)->setTime(19, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Beginner pathway — Maya Ortiz'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'pathway',
                'starts_at' => now()->addDays(2)->setTime(10, 0),
                'ends_at' => now()->addDays(2)->setTime(11, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Fitness Boxer to Sparring: Our Pathway',
                'excerpt' => 'Clearance beats ego.',
                'cover' => 'https://images.unsplash.com/photo-1549719386-91ced36ddc6e?auto=format&fit=crop&w=1200&q=80',
                'body' => "Hooklane stores progression notes before clinic eligibility.",
            ],
            [
                'title' => 'Why Glove Inventory Matters',
                'excerpt' => 'Loaners are stock.',
                'cover' => 'https://images.unsplash.com/photo-1552072092-7f9b1d441c9b?auto=format&fit=crop&w=1200&q=80',
                'body' => "We scan pairs against class size every session.",
            ],
            [
                'title' => 'Membership Freezes Without Drama',
                'excerpt' => 'Windows belong on the file.',
                'cover' => 'https://images.unsplash.com/photo-1517438328217-8e998e5e6f2b?auto=format&fit=crop&w=1200&q=80',
                'body' => "Freeze rules live next to dues on the membership job.",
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
            ['category' => 'issues', 'title' => 'Member shows without wraps', 'body' => "1. Offer retail wrap.
2. Loan temporary pair.
3. Log incident.
4. Restock wraps."],
            ['category' => 'issues', 'title' => 'Sparring clinic overbooked', 'body' => "Enforce clearance list, move overflow to pads, adjust capacity."],
            ['category' => 'guides', 'title' => 'Prep checklist before class open', 'body' => "1. Confirm coach.
2. Stage glove loaners.
3. Check membership status.
4. Print roster."],
            ['category' => 'guides', 'title' => 'From intro to sparring clinic', 'body' => "Intro.
Beginner pathway.
Bagwork consistency.
Coach clearance.
Sparring clinic."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add members.
2. Create a membership job.
3. Schedule classes.
4. Track gloves and retail.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: members, inventory, invoices, scheduling.
Staff: class notes and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Glove inventory shows zero pairs', 'body' => "Return loaners from completed classes. Adjust after physical count. Check open pad sessions."],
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
