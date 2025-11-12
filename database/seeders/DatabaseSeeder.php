<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Category;
use App\Models\Article;
use App\Models\Settings;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Créer un utilisateur si aucun n'existe
        $user = User::first();
        if (!$user) {
            $user = User::create([
                'name' => 'Admin',
                'email' => 'admin@example.com',
                'password' => bcrypt('password123'), // tu peux changer le mot de passe
            ]);
        }

        // 2. Créer une catégorie si aucune n'existe
        $category = Category::first();
        if (!$category) {
            $category = Category::create([
                'name' => 'Actualités',
                'isActive' => 1
            ]);
        }

        // 3. Créer un article si aucun n'existe
        $article = Article::first();
        if (!$article) {
            Article::create([
                'title' => 'Mon Premier Article',
                'description' => 'Ceci est le contenu de mon premier article. Il peut contenir du texte détaillé sur le sujet choisi.',
                'image' => 'images/articles/default.jpg',
                'isActive' => 1,
                'isComment' => 1,
                'isSharable' => 1,
                'category_id' => $category->id,
                'author_id' => $user->id
            ]);
        }

        // 4. Créer les settings si aucun n'existe
        $settings = Settings::first();
        if (!$settings) {
            Settings::create([
                'web_site_name' => 'Mon Site Laravel',
                'logo' => null,
                'address' => '123 Rue Exemple, Abidjan',
                'phone' => '+225 01 23 45 67',
                'email' => 'contact@example.com',
                'about' => 'Ceci est un site de démonstration créé avec Laravel.',
            ]);
        }

        $this->command->info('Seed completed successfully!');
    }
}
