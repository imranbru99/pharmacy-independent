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
                'phone' => '(503) 555-0251',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@rivermarkapothecary.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(503) 555-0251',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'counter@rivermarkapothecary.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(503) 555-0251',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Rivermark Apothecary',
            'company_phone' => '(503) 555-0251',
            'company_email' => 'hello@rivermarkapothecary.example',
            'whatsapp' => '15035550251',
            'service_area' => 'Portland, Beaverton, Lake Oswego & Metro Oregon',
            'tax_rate' => '0.00',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Retail Rx Fill — Standard', 'sku' => 'RX-FILL', 'category' => 'service', 'unit_cost' => 4, 'unit_price' => 12, 'stock_qty' => 999],
            ['name' => 'Med Sync Enrollment', 'sku' => 'RX-SYNC', 'category' => 'service', 'unit_cost' => 8, 'unit_price' => 25, 'stock_qty' => 999],
            ['name' => 'Compound Capsule Batch', 'sku' => 'CMP-CAP', 'category' => 'service', 'unit_cost' => 18, 'unit_price' => 55, 'stock_qty' => 999],
            ['name' => 'Flu Vaccine Dose', 'sku' => 'VAX-FLU', 'category' => 'inventory', 'unit_cost' => 18, 'unit_price' => 45, 'stock_qty' => 120],
            ['name' => 'Shingles Vaccine Dose', 'sku' => 'VAX-SHZ', 'category' => 'inventory', 'unit_cost' => 145, 'unit_price' => 210, 'stock_qty' => 24],
            ['name' => 'Blister Pack Cards (100)', 'sku' => 'SUP-BLST', 'category' => 'supplies', 'unit_cost' => 22, 'unit_price' => 0, 'stock_qty' => 40],
            ['name' => 'Compound Base Cream 1kg', 'sku' => 'CMP-BASE', 'category' => 'supplies', 'unit_cost' => 48, 'unit_price' => 0, 'stock_qty' => 12],
            ['name' => 'BP Monitor — Home Kit', 'sku' => 'DME-BP', 'category' => 'dme', 'unit_cost' => 28, 'unit_price' => 69, 'stock_qty' => 18],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Elena Park', 'email' => 'elena@example.com', 'phone' => '(503) 555-3301', 'company' => null, 'city' => 'Portland', 'state' => 'OR', 'zip' => '97210', 'address' => '2200 NW Thurman'],
            ['name' => 'Marcus Wei', 'email' => 'marcus@hawthorneclinic.example', 'phone' => '(503) 555-3310', 'company' => 'Hawthorne Family Clinic', 'city' => 'Portland', 'state' => 'OR', 'zip' => '97214', 'address' => '1200 SE Hawthorne'],
            ['name' => 'Priya Shah', 'email' => 'ops@beavertoncare.org', 'phone' => '(503) 555-3399', 'company' => 'Beaverton Care Collective', 'city' => 'Beaverton', 'state' => 'OR', 'zip' => '97005', 'address' => '4500 SW Hall'],
            ['name' => 'Jonah Reed', 'email' => 'jonah.reed@example.com', 'phone' => '(503) 555-3188', 'company' => null, 'city' => 'Lake Oswego', 'state' => 'OR', 'zip' => '97034', 'address' => '380 A Ave'],
            ['name' => 'Sofia Alvarez', 'email' => 'sofia@oakgrovehomes.example', 'phone' => '(503) 555-3177', 'company' => 'Oak Grove Homes', 'city' => 'Milwaukie', 'state' => 'OR', 'zip' => '97222', 'address' => '11000 SE Main'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Med sync restart — Park household', 'service_type' => 'med_sync', 'status' => 'scheduled', 'sq_ft' => 8, 'quoted_amount' => 85],
            ['customer' => 1, 'title' => 'Clinic compound batch — Hawthorne', 'service_type' => 'compound', 'status' => 'in_progress', 'sq_ft' => 40, 'quoted_amount' => 620],
            ['customer' => 2, 'title' => 'Flu clinic block — Beaverton Care', 'service_type' => 'immunization', 'status' => 'quoted', 'sq_ft' => 60, 'quoted_amount' => 1800],
            ['customer' => 3, 'title' => 'MTM consult — Reed polypharmacy', 'service_type' => 'mtm', 'status' => 'completed', 'sq_ft' => 1, 'quoted_amount' => 95, 'final_amount' => 95],
            ['customer' => 4, 'title' => 'DME BP kit + coaching — Alvarez', 'service_type' => 'dme', 'status' => 'invoiced', 'sq_ft' => 1, 'quoted_amount' => 69, 'final_amount' => 69],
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
                    'notes' => 'Seeded demo job for Rivermark ERP.',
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
            ['title' => 'Med sync review — Elena Park'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'consult',
                'starts_at' => now()->addDays(1)->setTime(10, 0),
                'ends_at' => now()->addDays(1)->setTime(11, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Flu clinic — Beaverton Care'],
            [
                'customer_id' => $customers[2]->id,
                'project_id' => $projectModels[2]->id,
                'type' => 'immunization',
                'starts_at' => now()->addDays(2)->setTime(9, 0),
                'ends_at' => now()->addDays(2)->setTime(12, 0),
                'status' => 'confirmed',
                'location' => $customers[2]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Why Med Sync Beats Monthly Scramble',
                'excerpt' => 'One pickup day reduces missed chronic doses.',
                'cover' => 'https://images.unsplash.com/photo-1587854692152-cbe660dbde88?auto=format&fit=crop&w=1200&q=80',
                'body' => "Rivermark aligns therapies onto a shared calendar and flags mid-cycle changes before the next blister pack runs.",
            ],
            [
                'title' => 'Compounding Notes Patients Actually Need',
                'excerpt' => 'Beyond-use dates and storage matter as much as taste.',
                'cover' => 'https://images.unsplash.com/photo-1576602976047-174e57a47881?auto=format&fit=crop&w=1200&q=80',
                'body' => "We log formula, flavor, and counseling so caregivers know how long a suspension stays safe.",
            ],
            [
                'title' => 'Immunization Days Without Empty Fridges',
                'excerpt' => 'Vaccine clinics fail when stock and slots disagree.',
                'cover' => 'https://images.unsplash.com/photo-1471864190281-a93a3070b6de?auto=format&fit=crop&w=1200&q=80',
                'body' => "ERP inventory and appointment blocks stay linked so Portland clinics do not overbook empty vials.",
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
            ['category' => 'issues', 'title' => 'Refill delayed waiting on prior auth', 'body' => "1. Check payer status in the job notes.
2. Call clinic for chart support.
3. Offer a short bridge fill when allowed.
4. Update the patient WhatsApp when approved."],
            ['category' => 'issues', 'title' => 'Med sync pack missing one therapy', 'body' => "Pause the sync, add the new Rx line, rebuild the calendar, and counsel on the next pickup date."],
            ['category' => 'guides', 'title' => 'First week on a new compound', 'body' => "1. Confirm storage and shake instructions.
2. Note taste preferences for the next batch.
3. Log side effects for the pharmacist.
4. Book the refill window early."],
            ['category' => 'guides', 'title' => 'From walk-in fill to steady sync', 'body' => "Profile.
Insurance check.
Counsel.
Offer sync.
Schedule immunizations.
Invoice OTC/DME separately."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add patients.
2. Create script/order jobs.
3. Schedule consults and clinics.
4. Track vaccine and compound stock.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: scripts, inventory, invoices, scheduling.
Staff: counter-facing appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Vaccine stock shows zero mid-clinic', 'body' => "Check open immunization jobs still holding doses. Adjust stock after physical count. Close completed clinic blocks."],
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
