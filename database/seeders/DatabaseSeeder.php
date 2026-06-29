<?php

namespace Database\Seeders;

use App\Models\Client;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\Payment;
use App\Models\Product;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Les rôles d'abord (référencés par tout le reste).
        $this->call(RoleSeeder::class);

        $adminRole = Role::where('slug', Role::ADMIN)->first();
        $accountantRole = Role::where('slug', Role::ACCOUNTANT)->first();
        $clientRole = Role::where('slug', Role::CLIENT)->first();

        // 2. Administrateur par défaut.
        $admin = User::updateOrCreate(
            ['email' => 'admin@ubm-sarl.cm'],
            [
                'name' => 'Administrateur UBM',
                'password' => Hash::make('password'),
                'role_id' => $adminRole->id,
                'is_active' => true,
                'email_verified_at' => now(),
                'phone' => '699000000',
            ]
        );

        // 3. Deux comptables.
        $comptable1 = User::updateOrCreate(
            ['email' => 'comptable@ubm-sarl.cm'],
            [
                'name' => 'Awono Léonie',
                'password' => Hash::make('password'),
                'role_id' => $accountantRole->id,
                'is_active' => true,
                'email_verified_at' => now(),
                'phone' => '699111111',
            ]
        );

        $comptable2 = User::updateOrCreate(
            ['email' => 'comptable2@ubm-sarl.cm'],
            [
                'name' => 'Mbarga Serge',
                'password' => Hash::make('password'),
                'role_id' => $accountantRole->id,
                'is_active' => true,
                'email_verified_at' => now(),
                'phone' => '699222222',
            ]
        );

        $comptables = [$comptable1, $comptable2];

        // 4. Catalogue de produits réparti entre les comptables.
        $produitsBase = [
            ['Développement application web', 'jour', 150000],
            ['Maintenance informatique', 'mois', 75000],
            ['Hébergement et nom de domaine', 'forfait', 120000],
            ['Audit et conseil comptable', 'jour', 100000],
            ['Formation bureautique', 'jour', 60000],
            ['Création de site vitrine', 'forfait', 450000],
            ['Support technique prioritaire', 'mois', 50000],
            ['Licence logiciel de gestion', 'unité', 300000],
        ];

        $produits = collect();
        foreach ($produitsBase as $i => [$nom, $unite, $prix]) {
            $produits->push(Product::updateOrCreate(
                ['reference' => 'PRD-'.str_pad((string) ($i + 1), 4, '0', STR_PAD_LEFT)],
                [
                    'accountant_id' => $comptables[$i % 2]->id,
                    'name' => $nom,
                    'description' => 'Prestation « '.$nom.' » facturée par UBM SARL.',
                    'unit_price' => $prix,
                    'default_vat_rate' => 19.25,
                    'unit' => $unite,
                    'is_active' => true,
                ]
            ));
        }

        // 5. Un client démo avec accès au portail.
        $clientUser = User::updateOrCreate(
            ['email' => 'client@example.cm'],
            [
                'name' => 'Société Étoile du Sud',
                'password' => Hash::make('password'),
                'role_id' => $clientRole->id,
                'is_active' => true,
                'email_verified_at' => now(),
                'phone' => '655000000',
            ]
        );

        $clientDemo = Client::updateOrCreate(
            ['email' => 'client@example.cm'],
            [
                'user_id' => $clientUser->id,
                'accountant_id' => $comptable1->id,
                'company_name' => 'Étoile du Sud SARL',
                'contact_name' => 'Nkolo Patrick',
                'phone' => '655000000',
                'address' => 'Akwa, Boulevard de la Liberté',
                'city' => 'Douala',
                'country' => 'Cameroun',
                'tax_number' => 'M071900000001A',
                'is_active' => true,
            ]
        );

        // 6. Une dizaine d'autres clients sans portail.
        $autresClients = Client::factory(9)->make()->each(function (Client $c) use ($comptables) {
            $c->accountant_id = $comptables[array_rand($comptables)]->id;
            $c->save();
        });

        $tousClients = collect([$clientDemo])->merge($autresClients);

        // 7. Génère des factures réalistes pour chaque client.
        $statutsCycle = [
            Invoice::PAID, Invoice::PAID, Invoice::SENT,
            Invoice::UNPAID, Invoice::OVERDUE, Invoice::DRAFT,
        ];

        foreach ($tousClients as $client) {
            $nbFactures = random_int(2, 5);

            for ($f = 0; $f < $nbFactures; $f++) {
                $comptable = $comptables[array_rand($comptables)];
                $status = $statutsCycle[array_rand($statutsCycle)];

                $invoice = Invoice::factory()
                    ->for($client)
                    ->create([
                        'created_by' => $comptable->id,
                        'status' => $status,
                    ]);

                // 1 à 4 lignes, certaines reliées à un vrai produit.
                $nbLignes = random_int(1, 4);
                for ($l = 0; $l < $nbLignes; $l++) {
                    if (random_int(0, 1) === 1) {
                        $produit = $produits->random();
                        InvoiceItem::factory()
                            ->forProduct($produit)
                            ->create([
                                'invoice_id' => $invoice->id,
                                'quantity' => random_int(1, 6),
                            ]);
                    } else {
                        InvoiceItem::factory()->create(['invoice_id' => $invoice->id]);
                    }
                }

                // Recalcule les totaux à partir des lignes réellement créées.
                $invoice->load('items');
                $invoice->recalculateTotals();

                if (in_array($status, [Invoice::SENT, Invoice::UNPAID, Invoice::OVERDUE, Invoice::PAID], true)) {
                    $invoice->sent_at = $invoice->issue_date;
                }
                if ($status === Invoice::PAID) {
                    $invoice->paid_at = $invoice->due_date;
                }
                $invoice->save();

                // 8. Paiement pour les factures payées.
                if ($status === Invoice::PAID) {
                    Payment::create([
                        'invoice_id' => $invoice->id,
                        'recorded_by' => $comptable->id,
                        'amount' => $invoice->total,
                        'paid_at' => $invoice->due_date,
                        'method' => array_rand(Payment::METHODS),
                        'reference' => 'TRX-'.now()->timestamp.random_int(100, 999),
                        'notes' => 'Règlement intégral.',
                    ]);
                }
            }
        }
    }
}
