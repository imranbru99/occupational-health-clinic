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
                'phone' => '(412) 555-0744',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@forgegateocc.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(412) 555-0744',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'clinic@forgegateocc.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(412) 555-0744',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Forgegate Occupational Health',
            'company_phone' => '(412) 555-0744',
            'company_email' => 'hello@forgegateocc.example',
            'whatsapp' => '14125550744',
            'service_area' => 'Pittsburgh, Cranberry, Monroeville & Allegheny County',
            'tax_rate' => '7.00',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'DOT Physical Visit', 'sku' => 'FG-DOT', 'category' => 'service', 'unit_cost' => 45, 'unit_price' => 125, 'stock_qty' => 999],
            ['name' => 'Pre-Employment Exam', 'sku' => 'FG-PRE', 'category' => 'service', 'unit_cost' => 40, 'unit_price' => 110, 'stock_qty' => 999],
            ['name' => 'Workplace Injury Visit', 'sku' => 'FG-INJ', 'category' => 'service', 'unit_cost' => 55, 'unit_price' => 165, 'stock_qty' => 999],
            ['name' => 'Urine Drug Screen', 'sku' => 'FG-UDS', 'category' => 'service', 'unit_cost' => 25, 'unit_price' => 65, 'stock_qty' => 999],
            ['name' => 'Fit-for-Duty Evaluation', 'sku' => 'FG-FIT', 'category' => 'service', 'unit_cost' => 60, 'unit_price' => 185, 'stock_qty' => 999],
            ['name' => 'On-Site Clinic Half-Day', 'sku' => 'FG-SITE', 'category' => 'service', 'unit_cost' => 220, 'unit_price' => 890, 'stock_qty' => 999],
            ['name' => 'Collection Cup Pack', 'sku' => 'FG-CUP', 'category' => 'supplies', 'unit_cost' => 3, 'unit_price' => 0, 'stock_qty' => 200],
            ['name' => 'On-Site Supply Kit', 'sku' => 'FG-KIT', 'category' => 'equipment', 'unit_cost' => 35, 'unit_price' => 0, 'stock_qty' => 15],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Maya Ortiz', 'email' => 'maya@example.com', 'phone' => '(412) 555-3301', 'company' => null, 'city' => 'Pittsburgh', 'state' => 'PA', 'zip' => '15219', 'address' => '600 Grant St'],
            ['name' => 'Jonah Blake', 'email' => 'jonah@steelhaul.example', 'phone' => '(412) 555-3310', 'company' => 'Steelhaul Logistics', 'city' => 'Cranberry', 'state' => 'PA', 'zip' => '16066', 'address' => '20111 Route 19'],
            ['name' => 'Priya Singh', 'email' => 'ops@monvalleyfab.org', 'phone' => '(412) 555-3399', 'company' => 'Mon Valley Fab', 'city' => 'Monroeville', 'state' => 'PA', 'zip' => '15146', 'address' => '400 Mall Blvd'],
            ['name' => 'Eli Navarro', 'email' => 'eli.navarro@example.com', 'phone' => '(412) 555-3188', 'company' => null, 'city' => 'Pittsburgh', 'state' => 'PA', 'zip' => '15222', 'address' => '200 Market St'],
            ['name' => 'Grace Kim', 'email' => 'grace@alleghenyhr.example', 'phone' => '(412) 555-3177', 'company' => 'Allegheny HR Co', 'city' => 'Pittsburgh', 'state' => 'PA', 'zip' => '15212', 'address' => '100 Art Rooney Ave'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'DOT physicals — Ortiz drivers', 'service_type' => 'dot', 'status' => 'scheduled', 'sq_ft' => 8, 'quoted_amount' => 1000],
            ['customer' => 1, 'title' => 'Injury care — Steelhaul', 'service_type' => 'injury', 'status' => 'in_progress', 'sq_ft' => 3, 'quoted_amount' => 495],
            ['customer' => 2, 'title' => 'On-site clinic — Mon Valley Fab', 'service_type' => 'onsite', 'status' => 'quoted', 'sq_ft' => 1, 'quoted_amount' => 890],
            ['customer' => 3, 'title' => 'Drug screens — Navarro hire class', 'service_type' => 'drug', 'status' => 'completed', 'sq_ft' => 12, 'quoted_amount' => 780, 'final_amount' => 780],
            ['customer' => 4, 'title' => 'Fit-for-duty — Allegheny HR', 'service_type' => 'fit', 'status' => 'invoiced', 'sq_ft' => 2, 'quoted_amount' => 370, 'final_amount' => 370],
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
                    'notes' => 'Seeded demo job for Forgegate ERP.',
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
            ['title' => 'DOT block — Ortiz'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'consult',
                'starts_at' => now()->addDays(1)->setTime(8, 0),
                'ends_at' => now()->addDays(1)->setTime(11, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Injury follow-up — Steelhaul'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'dispatch',
                'starts_at' => now()->addDays(2)->setTime(13, 0),
                'ends_at' => now()->addDays(2)->setTime(14, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'DOT Cards Without Spreadsheet Panic',
                'excerpt' => 'Expiration dates belong on the visit job.',
                'cover' => 'https://images.pexels.com/photos/1108572/pexels-photo-1108572.jpeg?auto=compress&cs=tinysrgb&w=1200',
                'body' => "Forgegate stores card dates and restrictions so employers see renewals before drivers go out of service.",
            ],
            [
                'title' => 'Return-to-Work Notes HR Can Use',
                'excerpt' => 'Vague rest language stalls payroll.',
                'cover' => 'https://images.pexels.com/photos/2760243/pexels-photo-2760243.jpeg?auto=compress&cs=tinysrgb&w=1200',
                'body' => "Injury visits attach clear work status and follow-up windows.",
            ],
            [
                'title' => 'On-Site Clinics That Bring the Right Kits',
                'excerpt' => 'A yard visit without cups is a wasted morning.',
                'cover' => 'https://images.pexels.com/photos/3861958/pexels-photo-3861958.jpeg?auto=compress&cs=tinysrgb&w=1200',
                'body' => "On-site jobs decrement supply kits and attach site access before departure.",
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
            ['category' => 'issues', 'title' => 'Driver DOT card expired mid-week', 'body' => "1. Pull card date from visit job.
2. Book renewal slot.
3. Notify employer.
4. Update restrictions if any."],
            ['category' => 'issues', 'title' => 'Collection cup stock shows zero', 'body' => "Check open drug-screen jobs holding supplies. Release completed collections. Reconcile after count."],
            ['category' => 'guides', 'title' => 'Employer injury visit checklist', 'body' => "1. Send worker with incident note.
2. List job demands.
3. Confirm billing account.
4. Expect RTW status same day when possible."],
            ['category' => 'guides', 'title' => 'From injury to clearance', 'body' => "Injury visit.
Restrictions.
Follow-up.
Fit-for-duty.
Clearance.
Invoice."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add employer accounts.
2. Create case jobs.
3. Schedule clinics.
4. Track cups and kits.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: cases, inventory, invoices, scheduling.
Staff: clinic-facing status updates."],
            ['category' => 'troubleshoot', 'title' => 'On-site kit stock shows zero', 'body' => "Check open onsite clinics still holding kits. Release completed days. Adjust after physical count."],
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
