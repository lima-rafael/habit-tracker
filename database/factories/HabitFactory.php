<?php

declare(strict_types = 1);

namespace Database\Factories;

use App\Models\Habit;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Habit>
 */
class HabitFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $habits = [
            "Acordar em horário consistente",
            "Beber água ao acordar",
            "Fazer atividade física regularmente",
            "Ler alguns minutos por dia",
            "Dormir pelo menos 7 a 8 horas",
            "Manter uma alimentação equilibrada",
            "Planejar as tarefas do dia",
            "Evitar uso excessivo do celular",
            "Organizar o ambiente de trabalho",
            "Praticar gratidão",
            "Estudar algo novo diariamente",
            "Fazer pausas durante o trabalho",
            "Economizar dinheiro regularmente",
            "Meditar ou praticar atenção plena",
            "Limitar tempo em redes sociais",
            "Cuidar da higiene pessoal",
            "Manter contato com família e amigos",
            "Evitar procrastinação",
            "Revisar metas semanalmente",
            "Desligar telas antes de dormir",
        ];

        return [
            'user_id' => User::factory(),
            'uuid'    => fake()->uuid(),
            'title'   => fake()->randomElement($habits),
        ];
    }
}
