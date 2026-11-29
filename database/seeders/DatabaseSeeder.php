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
                'phone' => '(503) 555-0842',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@clearglenbx.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(503) 555-0842',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'ops@clearglenbx.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(503) 555-0842',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Clearglen Breast Biopsy',
            'company_phone' => '(503) 555-0842',
            'company_email' => 'hello@clearglenbx.example',
            'whatsapp' => '15035550842',
            'service_area' => 'Portland, Beaverton, Lake Oswego & Greater Portland',
            'tax_rate' => '0.00',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Stereotactic Core Biopsy', 'sku' => 'CG-STER', 'category' => 'service', 'unit_cost' => 780, 'unit_price' => 2400, 'stock_qty' => 999],
            ['name' => 'Ultrasound-Guided Biopsy', 'sku' => 'CG-US', 'category' => 'service', 'unit_cost' => 620, 'unit_price' => 1950, 'stock_qty' => 999],
            ['name' => 'MRI-Guided Biopsy', 'sku' => 'CG-MRI', 'category' => 'service', 'unit_cost' => 980, 'unit_price' => 3200, 'stock_qty' => 999],
            ['name' => 'Clip Placement Visit', 'sku' => 'CG-CLIP', 'category' => 'service', 'unit_cost' => 180, 'unit_price' => 540, 'stock_qty' => 999],
            ['name' => 'Cyst Aspiration Visit', 'sku' => 'CG-ASP', 'category' => 'service', 'unit_cost' => 140, 'unit_price' => 420, 'stock_qty' => 999],
            ['name' => 'Pathology Result Review', 'sku' => 'CG-REV', 'category' => 'service', 'unit_cost' => 90, 'unit_price' => 280, 'stock_qty' => 999],
            ['name' => 'Biopsy Needle Kit', 'sku' => 'CG-NEE', 'category' => 'supplies', 'unit_cost' => 55, 'unit_price' => 0, 'stock_qty' => 50],
            ['name' => 'Localization Clip Pack', 'sku' => 'CG-LOC', 'category' => 'supplies', 'unit_cost' => 38, 'unit_price' => 0, 'stock_qty' => 70],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Nora Blake', 'email' => 'nora@example.com', 'phone' => '(503) 555-7301', 'company' => null, 'city' => 'Portland', 'state' => 'OR', 'zip' => '97210', 'address' => '2200 NW Lovejoy St'],
            ['name' => 'Hannah Ortiz', 'email' => 'hannah@cascadebreast.example', 'phone' => '(503) 555-7310', 'company' => 'Cascade Breast Surgery', 'city' => 'Beaverton', 'state' => 'OR', 'zip' => '97006', 'address' => '15980 SW Millikan Way'],
            ['name' => 'Lila Chen', 'email' => 'ops@willametteimaging.org', 'phone' => '(503) 555-7399', 'company' => 'Willamette Imaging Group', 'city' => 'Lake Oswego', 'state' => 'OR', 'zip' => '97035', 'address' => '1235 SW Boones Ferry Rd'],
            ['name' => 'Grace Kim', 'email' => 'grace.kim@example.com', 'phone' => '(971) 555-4188', 'company' => null, 'city' => 'Portland', 'state' => 'OR', 'zip' => '97209', 'address' => '111 SW Columbia St'],
            ['name' => 'Sofia Alvarez', 'email' => 'sofia@rosewoodobgyn.example', 'phone' => '(503) 555-4177', 'company' => 'Rosewood OB/GYN', 'city' => 'Portland', 'state' => 'OR', 'zip' => '97214', 'address' => '2701 SE Hawthorne Blvd'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Stereotactic biopsy — Blake', 'service_type' => 'stereo', 'status' => 'scheduled', 'sq_ft' => 4, 'quoted_amount' => 2400],
            ['customer' => 1, 'title' => 'US-guided + clip — Cascade Breast', 'service_type' => 'us_guided', 'status' => 'in_progress', 'sq_ft' => 3, 'quoted_amount' => 2490],
            ['customer' => 2, 'title' => 'MRI-guided — Willamette Imaging', 'service_type' => 'mri', 'status' => 'quoted', 'sq_ft' => 2, 'quoted_amount' => 3200],
            ['customer' => 3, 'title' => 'Aspiration — Kim', 'service_type' => 'aspiration', 'status' => 'completed', 'sq_ft' => 1, 'quoted_amount' => 420, 'final_amount' => 420],
            ['customer' => 4, 'title' => 'Result review — Rosewood', 'service_type' => 'review', 'status' => 'invoiced', 'sq_ft' => 1, 'quoted_amount' => 280, 'final_amount' => 280],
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
                    'notes' => 'Seeded demo job for Clearglen ERP.',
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
            ['title' => 'Prep consult — Blake stereotactic'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'consult',
                'starts_at' => now()->addDays(1)->setTime(8, 0),
                'ends_at' => now()->addDays(1)->setTime(9, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'US biopsy — Cascade Breast'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'procedure',
                'starts_at' => now()->addDays(2)->setTime(10, 0),
                'ends_at' => now()->addDays(2)->setTime(11, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Why Clip Lot Numbers Belong on the Procedure Job',
                'excerpt' => 'Lost markers complicate surgery planning.',
                'cover' => 'https://images.unsplash.com/photo-1576091160550-2173dba999ef?auto=format&fit=crop&w=1200&q=80',
                'body' => "Clearglen decrements clip packs and stores lot numbers beside the biopsy file.",
            ],
            [
                'title' => 'Pathology Windows Patients Can Actually Follow',
                'excerpt' => 'Mystery waits raise anxiety.',
                'cover' => 'https://images.unsplash.com/photo-1516549655169-df83a0774514?auto=format&fit=crop&w=1200&q=80',
                'body' => "We publish same-week ETAs and callback slots on the pathway board.",
            ],
            [
                'title' => 'Stereotactic Prep Without Surprises',
                'excerpt' => 'Compression tolerance changes plans.',
                'cover' => 'https://images.unsplash.com/photo-1584820927498-cfe5211fd8bf?auto=format&fit=crop&w=1200&q=80',
                'body' => "Prep notes and anticoagulation flags live on the consult appointment.",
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
            ['category' => 'issues', 'title' => 'Patient on anticoagulants day of biopsy', 'body' => "1. Pause procedure.
2. Confirm hold protocol with referring MD.
3. Reschedule if unsafe.
4. Note on pathway job."],
            ['category' => 'issues', 'title' => 'Pathology courier delay', 'body' => "Confirm pickup from board, WhatsApp ETA, escalate if window slips."],
            ['category' => 'guides', 'title' => 'First breast biopsy visit checklist', 'body' => "1. Bring imaging discs.
2. Medication list.
3. Arrive 30 minutes early.
4. Confirm fasting if required."],
            ['category' => 'guides', 'title' => 'From referral to pathology review', 'body' => "Referral.
Consult.
Procedure.
Clip log.
Courier.
Result review.
Invoice close."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add patients/referrers.
2. Create pathway jobs.
3. Schedule procedures.
4. Track needles and clips.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: pathways, inventory, invoices, scheduling.
Staff: front-desk status updates."],
            ['category' => 'troubleshoot', 'title' => 'Clip stock shows zero', 'body' => "Check open pathways still holding packs. Return on completed cases. Adjust after count."],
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
