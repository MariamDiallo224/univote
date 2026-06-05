<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Sondage;
use App\Models\Option;
use App\Models\Vote;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ---- Administrateur ----
        $admin = User::create([
            'nom'      => 'Administrateur',
            'email'    => 'admin@univote.com',
            'password' => Hash::make('Admin@1234'),
            'role'     => 'admin',
        ]);

        // ---- Utilisateurs de test ----
        $user1 = User::create([
            'nom'      => 'Mariama Diallo',
            'email'    => 'mariama@univote.com',
            'password' => Hash::make('User@1234'),
            'role'     => 'user',
        ]);

        $user2 = User::create([
            'nom'      => 'Amadou Barry',
            'email'    => 'amadou@univote.com',
            'password' => Hash::make('User@1234'),
            'role'     => 'user',
        ]);

        $user3 = User::create([
            'nom'      => 'Fatoumata Camara',
            'email'    => 'fatoumata@univote.com',
            'password' => Hash::make('User@1234'),
            'role'     => 'user',
        ]);

        // ---- Sondage 1 (actif) ----
        $sondage1 = Sondage::create([
            'titre'      => 'Choix du projet de fin d\'année',
            'description'=> 'Votez pour le thème du projet de fin d\'année 2025-2026.',
            'question'   => 'Quel thème préférez-vous pour le projet de fin d\'année ?',
            'date_debut' => now()->subDays(2),
            'date_fin'   => now()->addDays(7),
            'statut'     => 'actif',
            'user_id'    => $admin->id,
        ]);

        $options1 = [];
        foreach (['Application mobile', 'Plateforme e-commerce', 'Système de gestion scolaire', 'Réseau social local'] as $i => $opt) {
            $options1[] = Option::create(['texte_option' => $opt, 'ordre' => $i + 1, 'sondage_id' => $sondage1->id]);
        }
        Vote::create(['user_id' => $user1->id, 'sondage_id' => $sondage1->id, 'option_id' => $options1[0]->id, 'date_vote' => now()]);
        Vote::create(['user_id' => $user2->id, 'sondage_id' => $sondage1->id, 'option_id' => $options1[2]->id, 'date_vote' => now()]);

        // ---- Sondage 2 (actif) ----
        $sondage2 = Sondage::create([
            'titre'      => 'Satisfaction de la formation',
            'description'=> 'Donnez votre avis sur la qualité de la formation.',
            'question'   => 'Êtes-vous satisfait(e) de votre formation ?',
            'date_debut' => now()->subDays(3),
            'date_fin'   => now()->addDays(4),
            'statut'     => 'actif',
            'user_id'    => $user1->id,
        ]);

        $options2 = [];
        foreach (['Très satisfait(e)', 'Satisfait(e)', 'Peu satisfait(e)', 'Pas satisfait(e)'] as $i => $opt) {
            $options2[] = Option::create(['texte_option' => $opt, 'ordre' => $i + 1, 'sondage_id' => $sondage2->id]);
        }
        Vote::create(['user_id' => $admin->id, 'sondage_id' => $sondage2->id, 'option_id' => $options2[0]->id, 'date_vote' => now()]);
        Vote::create(['user_id' => $user2->id, 'sondage_id' => $sondage2->id, 'option_id' => $options2[1]->id, 'date_vote' => now()]);
        Vote::create(['user_id' => $user3->id, 'sondage_id' => $sondage2->id, 'option_id' => $options2[0]->id, 'date_vote' => now()]);

        // ---- Sondage 3 (clos) ----
        $sondage3 = Sondage::create([
            'titre'      => 'Meilleur langage de programmation',
            'description'=> 'Quel langage préférez-vous pour vos projets ?',
            'question'   => 'Quel est votre langage de programmation préféré ?',
            'date_debut' => now()->subDays(10),
            'date_fin'   => now()->subDays(1),
            'statut'     => 'clos',
            'user_id'    => $user2->id,
        ]);

        $options3 = [];
        foreach (['PHP', 'Python', 'JavaScript', 'Java'] as $i => $opt) {
            $options3[] = Option::create(['texte_option' => $opt, 'ordre' => $i + 1, 'sondage_id' => $sondage3->id]);
        }
        Vote::create(['user_id' => $admin->id, 'sondage_id' => $sondage3->id, 'option_id' => $options3[0]->id, 'date_vote' => now()]);
        Vote::create(['user_id' => $user1->id, 'sondage_id' => $sondage3->id, 'option_id' => $options3[1]->id, 'date_vote' => now()]);
        Vote::create(['user_id' => $user3->id, 'sondage_id' => $sondage3->id, 'option_id' => $options3[0]->id, 'date_vote' => now()]);

        $this->command->info('✅ Données de test créées avec succès !');
        $this->command->info('👤 Admin   : admin@univote.com     / Admin@1234');
        $this->command->info('👤 User 1  : mariama@univote.com   / User@1234');
        $this->command->info('👤 User 2  : amadou@univote.com    / User@1234');
        $this->command->info('👤 User 3  : fatoumata@univote.com / User@1234');
    }
}
