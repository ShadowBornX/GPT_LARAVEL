<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Conversacion;

class LimpiarConversacionesAntiguas extends Command
{
    protected $signature = 'conversaciones:limpiar {--dias=7 : Días de antigüedad}';
    protected $description = 'Limpiar conversaciones antiguas de la base de datos';

    public function handle()
    {
        $dias = $this->option('dias');

        $eliminadas = Conversacion::where('created_at', '<', now()->subDays($dias))->delete();

        $this->info("✅ Se eliminaron {$eliminadas} conversaciones con más de {$dias} días de antigüedad.");

        return Command::SUCCESS;
    }
}
