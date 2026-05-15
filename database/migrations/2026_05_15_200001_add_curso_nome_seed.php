<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        // Seed opcional: só insere se a tabela existir e estiver vazia.
        if (!DB::connection()->getSchemaBuilder()->hasTable('cursos')) {
            return;
        }

        $count = DB::table('cursos')->count();
        if ($count > 0) {
            return;
        }

        DB::table('cursos')->insert([
            ['nome' => 'Eletrotécnica', 'ativo' => true, 'created_at' => now(), 'updated_at' => now()],
            ['nome' => 'Mecânica', 'ativo' => true, 'created_at' => now(), 'updated_at' => now()],
            ['nome' => 'TI', 'ativo' => true, 'created_at' => now(), 'updated_at' => now()],
            ['nome' => 'Seg. Trabalho', 'ativo' => true, 'created_at' => now(), 'updated_at' => now()],
            ['nome' => 'Administração', 'ativo' => true, 'created_at' => now(), 'updated_at' => now()],
            ['nome' => 'Logística', 'ativo' => true, 'created_at' => now(), 'updated_at' => now()],
            ['nome' => 'Outro', 'ativo' => true, 'created_at' => now(), 'updated_at' => now()],
        ]);
    }

    public function down(): void
    {
        if (DB::connection()->getSchemaBuilder()->hasTable('cursos')) {
            DB::table('cursos')
                ->whereIn('nome', ['Eletrotécnica', 'Mecânica', 'TI', 'Seg. Trabalho', 'Administração', 'Logística', 'Outro'])
                ->delete();
        }
    }
};


