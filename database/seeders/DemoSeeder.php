<?php

namespace Database\Seeders;

use App\Models\Claim;
use App\Models\Comment;
use App\Models\Item;
use App\Models\ItemStatusLog;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class DemoSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::query()->where('email', 'admin@utfpr.br')->firstOrFail();
        $user = User::query()->where('email', 'usuario@utfpr.br')->firstOrFail();

        $placeholderPath = 'seed/placeholder.png';
        if (!Storage::disk('public')->exists($placeholderPath)) {
            Storage::disk('public')->put(
                $placeholderPath,
                base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO5+2iQAAAAASUVORK5CYII='),
            );
        }

        $makeItem = function (array $attrs) use ($placeholderPath): Item {
            return Item::query()->create([
                'user_id' => $attrs['user_id'],
                'type' => $attrs['type'],
                'title' => $attrs['title'],
                'description' => $attrs['description'],
                'category' => $attrs['category'],
                'location_text' => $attrs['location_text'] ?? null,
                'latitude' => $attrs['latitude'] ?? null,
                'longitude' => $attrs['longitude'] ?? null,
                'photo_path' => $placeholderPath,
                'status' => $attrs['status'],
            ]);
        };

        // 1) Perdido (status: perdido)
        $item1 = $makeItem([
            'user_id' => $user->id,
            'type' => 'lost',
            'title' => 'Carteira preta',
            'description' => 'Carteira de couro com documentos. Possível perda no bloco A.',
            'category' => 'Documentos',
            'location_text' => 'Bloco A (corredor)',
            'status' => 'perdido',
        ]);
        ItemStatusLog::query()->create([
            'item_id' => $item1->id,
            'actor_user_id' => $user->id,
            'from_status' => null,
            'to_status' => 'perdido',
            'note' => 'Status inicial',
        ]);

        // 2) Encontrado (status: em_verificacao) com comentários
        $item2 = $makeItem([
            'user_id' => $user->id,
            'type' => 'found',
            'title' => 'Pendrive 16GB',
            'description' => 'Pendrive encontrado no laboratório. Sem etiqueta.',
            'category' => 'Eletrônicos',
            'location_text' => 'Laboratório (informática)',
            'status' => 'em_verificacao',
        ]);
        ItemStatusLog::query()->create([
            'item_id' => $item2->id,
            'actor_user_id' => $user->id,
            'from_status' => null,
            'to_status' => 'em_verificacao',
            'note' => 'Status inicial',
        ]);
        Comment::query()->create([
            'item_id' => $item2->id,
            'user_id' => $admin->id,
            'body' => 'Você lembra o dia e horário aproximado em que encontrou?',
        ]);
        Comment::query()->create([
            'item_id' => $item2->id,
            'user_id' => $user->id,
            'body' => 'Encontrei hoje por volta das 10:20, na bancada perto da porta.',
        ]);

        // 3) Encontrado -> devolvido (após aprovação de reivindicação)
        $item3 = $makeItem([
            'user_id' => $user->id,
            'type' => 'found',
            'title' => 'Chaveiro com chave pequena',
            'description' => 'Chave pequena com chaveiro azul.',
            'category' => 'Outros',
            'location_text' => 'Biblioteca',
            'status' => 'em_verificacao',
        ]);
        ItemStatusLog::query()->create([
            'item_id' => $item3->id,
            'actor_user_id' => $user->id,
            'from_status' => null,
            'to_status' => 'em_verificacao',
            'note' => 'Status inicial',
        ]);
        $claim3 = Claim::query()->create([
            'item_id' => $item3->id,
            'user_id' => $admin->id,
            'proof_text' => 'Meu chaveiro tem um adesivo branco na parte de trás (não aparece na foto).',
            'proof_image_path' => null,
            'status' => 'Aprovada ',
        ]);
        $item3->status = 'devolvido';
        $item3->save();
        ItemStatusLog::query()->create([
            'item_id' => $item3->id,
            'actor_user_id' => $admin->id,
            'from_status' => 'em_verificacao',
            'to_status' => 'devolvido',
            'note' => 'Reivindicação aprovada',
        ]);

        // 4) Perdido -> encontrado (alteração admin)
        $item4 = $makeItem([
            'user_id' => $user->id,
            'type' => 'lost',
            'title' => 'Crachá UTFPR',
            'description' => 'Crachá com nome e foto (não publicar dados sensíveis).',
            'category' => 'Documentos',
            'location_text' => 'Cantina',
            'status' => 'perdido',
        ]);
        ItemStatusLog::query()->create([
            'item_id' => $item4->id,
            'actor_user_id' => $user->id,
            'from_status' => null,
            'to_status' => 'perdido',
            'note' => 'Status inicial',
        ]);
        $item4->status = 'encontrado';
        $item4->save();
        ItemStatusLog::query()->create([
            'item_id' => $item4->id,
            'actor_user_id' => $admin->id,
            'from_status' => 'perdido',
            'to_status' => 'encontrado',
            'note' => 'Atualização manual (admin)',
        ]);

        // 5) Encontrado (em_verificacao) com reivindicação pendente
        $item5 = $makeItem([
            'user_id' => $user->id,
            'type' => 'found',
            'title' => 'Mochila cinza',
            'description' => 'Mochila cinza com um chaveiro verde no zíper.',
            'category' => 'Vestuário',
            'location_text' => 'Sala 203',
            'status' => 'em_verificacao',
        ]);
        ItemStatusLog::query()->create([
            'item_id' => $item5->id,
            'actor_user_id' => $user->id,
            'from_status' => null,
            'to_status' => 'em_verificacao',
            'note' => 'Status inicial',
        ]);
        Claim::query()->create([
            'item_id' => $item5->id,
            'user_id' => $admin->id,
            'proof_text' => 'Dentro tem um caderno com capa vermelha e meu nome na primeira página.',
            'proof_image_path' => null,
            'status' => 'pending',
        ]);

        // 6) Perdido (perdido)
        $item6 = $makeItem([
            'user_id' => $admin->id,
            'type' => 'lost',
            'title' => 'Guarda-chuva preto',
            'description' => 'Guarda-chuva preto com cabo curvo.',
            'category' => 'Outros',
            'location_text' => 'Entrada principal',
            'status' => 'perdido',
        ]);
        ItemStatusLog::query()->create([
            'item_id' => $item6->id,
            'actor_user_id' => $admin->id,
            'from_status' => null,
            'to_status' => 'perdido',
            'note' => 'Status inicial',
        ]);

        // 7) Encontrado -> devolvido (sem reivindicação seed)
        $item7 = $makeItem([
            'user_id' => $admin->id,
            'type' => 'found',
            'title' => 'Óculos de grau',
            'description' => 'Óculos com armação preta.',
            'category' => 'Outros',
            'location_text' => 'Auditório',
            'status' => 'em_verificacao',
        ]);
        ItemStatusLog::query()->create([
            'item_id' => $item7->id,
            'actor_user_id' => $admin->id,
            'from_status' => null,
            'to_status' => 'em_verificacao',
            'note' => 'Status inicial',
        ]);
        $item7->status = 'devolvido';
        $item7->save();
        ItemStatusLog::query()->create([
            'item_id' => $item7->id,
            'actor_user_id' => $admin->id,
            'from_status' => 'em_verificacao',
            'to_status' => 'devolvido',
            'note' => 'Entrega registrada (seed)',
        ]);

        // 8) Perdido (perdido) em outra categoria
        $item8 = $makeItem([
            'user_id' => $user->id,
            'type' => 'lost',
            'title' => 'Cartão de transporte',
            'description' => 'Cartão perdido próximo ao estacionamento.',
            'category' => 'Documentos',
            'location_text' => 'Estacionamento',
            'status' => 'perdido',
        ]);
        ItemStatusLog::query()->create([
            'item_id' => $item8->id,
            'actor_user_id' => $user->id,
            'from_status' => null,
            'to_status' => 'perdido',
            'note' => 'Status inicial',
        ]);
    }
}

