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
                'phone' => '(480) 555-0133',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@scrubtrailstaffing.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(480) 555-0133',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'recruiting@scrubtrailstaffing.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(480) 555-0133',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Scrubtrail Vet Staffing',
            'company_phone' => '(480) 555-0133',
            'company_email' => 'hello@scrubtrailstaffing.example',
            'whatsapp' => '14805550133',
            'service_area' => 'Phoenix, Scottsdale, Tempe, Mesa, Chandler & East Valley',
            'tax_rate' => '8.60',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Relief Tech Hour', 'sku' => 'VT-REL', 'category' => 'service', 'unit_cost' => 28, 'unit_price' => 55, 'stock_qty' => 999],
            ['name' => 'Temp-to-Hire Placement Fee', 'sku' => 'VT-TTH', 'category' => 'service', 'unit_cost' => 400, 'unit_price' => 1800, 'stock_qty' => 999],
            ['name' => 'Weekend Surge Day', 'sku' => 'VT-WKND', 'category' => 'service', 'unit_cost' => 220, 'unit_price' => 520, 'stock_qty' => 999],
            ['name' => 'Skills Assessment Visit', 'sku' => 'VT-SKL', 'category' => 'service', 'unit_cost' => 60, 'unit_price' => 180, 'stock_qty' => 999],
            ['name' => 'Credential Audit Pack', 'sku' => 'SUP-CRD', 'category' => 'supplies', 'unit_cost' => 8, 'unit_price' => 35, 'stock_qty' => 120],
            ['name' => 'Onboarding Binder Kit', 'sku' => 'SUP-ONB', 'category' => 'supplies', 'unit_cost' => 12, 'unit_price' => 40, 'stock_qty' => 80],
            ['name' => 'Workforce Planning Session', 'sku' => 'VT-PLAN', 'category' => 'service', 'unit_cost' => 120, 'unit_price' => 450, 'stock_qty' => 999],
            ['name' => 'Urgent Same-Day Fill Fee', 'sku' => 'VT-URG', 'category' => 'service', 'unit_cost' => 75, 'unit_price' => 150, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Dr. Harper Quinn', 'email' => 'harper@desertviewvet.example', 'phone' => '(480) 555-3301', 'company' => 'Desert View Vet', 'city' => 'Phoenix', 'state' => 'AZ', 'zip' => '85016', 'address' => '4000 E Camelback'],
            ['name' => 'Miles Orth', 'email' => 'miles@scottsdaleanimal.com', 'phone' => '(480) 555-3310', 'company' => 'Scottsdale Animal Hospital', 'city' => 'Scottsdale', 'state' => 'AZ', 'zip' => '85251', 'address' => '7000 E Indian School'],
            ['name' => 'Ivy Dane', 'email' => 'ops@tempvetgroup.com', 'phone' => '(480) 555-3399', 'company' => 'Tempe Vet Group', 'city' => 'Tempe', 'state' => 'AZ', 'zip' => '85281', 'address' => '1000 E University'],
            ['name' => 'Cole Byrne', 'email' => 'cole@mesapaws.com', 'phone' => '(480) 555-3188', 'company' => 'Mesa Paws Clinic', 'city' => 'Mesa', 'state' => 'AZ', 'zip' => '85201', 'address' => '200 W Main'],
            ['name' => 'Jade Moss', 'email' => 'jade@chandlerpetcare.com', 'phone' => '(480) 555-3177', 'company' => 'Chandler Pet Care', 'city' => 'Chandler', 'state' => 'AZ', 'zip' => '85224', 'address' => '500 N Arizona Ave'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Relief — Desert View surgery week', 'service_type' => 'relief', 'status' => 'scheduled', 'sq_ft' => 40, 'quoted_amount' => 2200],
            ['customer' => 1, 'title' => 'Temp-to-hire — Scottsdale dentistry', 'service_type' => 'temp_hire', 'status' => 'in_progress', 'sq_ft' => 80, 'quoted_amount' => 1800],
            ['customer' => 2, 'title' => 'Weekend surge — Tempe', 'service_type' => 'weekend', 'status' => 'quoted', 'sq_ft' => 16, 'quoted_amount' => 520],
            ['customer' => 3, 'title' => 'Skills assessment — Mesa Paws', 'service_type' => 'skills', 'status' => 'completed', 'sq_ft' => 4, 'quoted_amount' => 180, 'final_amount' => 180],
            ['customer' => 4, 'title' => 'Credential audit — Chandler roster', 'service_type' => 'credential', 'status' => 'invoiced', 'sq_ft' => 12, 'quoted_amount' => 420, 'final_amount' => 410],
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
                    'notes' => 'Seeded demo job for Scrubtrail ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (8.60/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+8.60/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+8.60/100), 2) : 0,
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
            ['title' => 'Intake — Desert View needs'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'intake',
                'starts_at' => now()->addDays(1)->setTime(9, 0),
                'ends_at' => now()->addDays(1)->setTime(10, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Skills review — Scottsdale candidate'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'skills',
                'starts_at' => now()->addDays(2)->setTime(13, 0),
                'ends_at' => now()->addDays(2)->setTime(14, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Why Skill Matrices Beat Blind Shift Fills',
                'excerpt' => 'Anesthesia comfort is not interchangeable.',
                'cover' => 'https://images.unsplash.com/photo-1628009368231-7bb7cfcb0def?auto=format&fit=crop&w=1200&q=80',
                'body' => "Scrubtrail documents what each tech can own before the first clock-in.",
            ],
            [
                'title' => 'Credential Expiry Is a Morning Problem',
                'excerpt' => 'License and vaccine dates belong on the talent file.',
                'cover' => 'https://images.unsplash.com/photo-1576091160399-112ba8d25d1d?auto=format&fit=crop&w=1200&q=80',
                'body' => "We audit credentials so clinics are not discovering gaps at 6:45am.",
            ],
            [
                'title' => 'Temp-to-Hire Without the Guessing',
                'excerpt' => 'Feedback checkpoints make conversion fair.',
                'cover' => 'https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?auto=format&fit=crop&w=1200&q=80',
                'body' => "Trial placements include structured notes so both sides decide with data.",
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
            ['category' => 'issues', 'title' => 'Tech no-show for AM surgery', 'body' => "1. Activate backup roster.
2. Confirm credentials.
3. Update the shift job.
4. Invoice adjusted hours."],
            ['category' => 'issues', 'title' => 'License expired mid-assignment', 'body' => "Pull the tech, open credential audit, and fill from verified roster."],
            ['category' => 'guides', 'title' => 'Clinic prep for a relief tech day', 'body' => "1. Share treatment board norms.
2. Confirm parking and login.
3. Assign a buddy.
4. List must-have skills."],
            ['category' => 'guides', 'title' => 'From request to filled shift', 'body' => "Request.
Skills match.
Credential check.
Confirm.
Work.
Invoice."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add clinic clients.
2. Create a placement job.
3. Schedule intakes.
4. Track credential packs.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: placements, inventory, invoices, scheduling.
Staff: recruiter-facing records."],
            ['category' => 'troubleshoot', 'title' => 'Active tech count mismatches roster', 'body' => "Close completed placements, update talent status, and refresh the dashboard widgets."],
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
