<?php

namespace App\Events;

use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Queue\SerializesModels;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Support\Facades\Log;

class ObservacionRecibida implements ShouldBroadcast
{
    use InteractsWithSockets, SerializesModels;

    public $target_id;      // Puede ser el user_id o el dependencia_id
    public $tipo;           // 'personal' o 'dependencia'
    public $cont_observados;   // Opcional: por si quieres actualizar el contador de la bandeja

    public function __construct($target_id, $tipo, $cont_observados = 0)
    {
        $this->target_id = $target_id;
        $this->tipo = $tipo;
        $this->cont_observados = $cont_observados;
    }

    public function broadcastOn()
    {
        Log::info('Enviando evento de observación al target: ' . $this->target_id . ' | Tipo: ' . $this->tipo. ' | cont: ' . $this->cont_observados);
        if ($this->tipo === 'personal') {
            return new PrivateChannel('App.Models.User.' . $this->target_id);
        }

        return new PrivateChannel('dependencia.' . $this->target_id);
    }

    public function broadcastAs()
    {
        return 'observacionesRecibido';
    }

    public function broadcastWith()
    {
        return [
            'message' => 'Tienes un documento con observaciones. Debes corregirlo.',
            'target_id' => $this->target_id,
            'cont_observados' => $this->cont_observados,
        ];
    }
}
