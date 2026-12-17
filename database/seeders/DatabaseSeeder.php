<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Comment;
use App\Models\ListModel;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Datos de demostración: dos usuarios y una lista compartida entre ellos,
     * para que la demo pública se pueda probar sin registrarse.
     */
    public function run(): void
    {
        $demo = User::query()->updateOrCreate(
            ['email' => 'demo@listas.test'],
            ['name' => 'Demo', 'password' => Hash::make('demo1234'), 'email_verified_at' => now()],
        );

        $ana = User::query()->updateOrCreate(
            ['email' => 'ana@listas.test'],
            ['name' => 'Ana', 'password' => Hash::make('demo1234'), 'email_verified_at' => now()],
        );

        if ($demo->lists()->exists()) {
            return; // Ya sembrado
        }

        $list = ListModel::create(['id_user' => $demo->id, 'name' => 'Compra semanal']);
        $list->members()->attach($ana->id, ['role' => 'editor']);

        $items = [
            'Fruta y verdura' => [['Plátanos', '1 kg', true], ['Tomates', 'Para ensalada', false], ['Aguacates', null, false]],
            'Lácteos' => [['Leche', '6 bricks semidesnatada', true], ['Yogures naturales', null, false]],
            'Despensa' => [['Pasta', 'Espaguetis', false], ['Aceite de oliva', '1 L', false], ['Café', null, false]],
        ];

        foreach ($items as $categoryName => $products) {
            $category = Category::create(['name' => $categoryName]);
            $list->categories()->attach($category->id_category);

            foreach ($products as [$name, $details, $completed]) {
                $product = Product::create([
                    'id_category' => $category->id_category,
                    'name' => $name,
                    'details' => $details,
                    'completed' => $completed,
                ]);
                $list->products()->attach($product->id_product);
            }
        }

        Comment::create(['id_list' => $list->id, 'id_user' => $ana->id, 'content' => 'Si pasas por el mercado, coge también pan.']);

        $party = ListModel::create(['id_user' => $ana->id, 'name' => 'Cena del sábado']);
        $party->members()->attach($demo->id, ['role' => 'editor']);
        $category = Category::create(['name' => 'Bebidas']);
        $party->categories()->attach($category->id_category);
        foreach (['Agua con gas', 'Zumo de naranja'] as $name) {
            $product = Product::create(['id_category' => $category->id_category, 'name' => $name, 'completed' => false]);
            $party->products()->attach($product->id_product);
        }
    }
}
