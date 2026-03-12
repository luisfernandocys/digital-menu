<?php

namespace App\Traits;

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;

trait LogsActivity
{
    // 1. IMPORTANTE: Declaramos la variable aquí.
    // Al ponerla pública, Laravel sabe que es una propiedad de la clase
    // y NO una columna de la base de datos.
    public $old_attributes_temp = [];

    protected static function bootLogsActivity()
    {
        // Evento CREAR
        static::created(function ($model) {
            self::logAction('CREAR', $model);
        });

        // Evento ACTUALIZANDO (Antes de guardar)
        static::updating(function ($model) {
            // Guardamos los datos viejos en la propiedad que declaramos arriba
            // Al estar declarada, ya no se mezcla con el SQL
            $model->old_attributes_temp = $model->getOriginal();
        });

        // Evento EDITAR (Ya guardado)
        static::updated(function ($model) {
            self::logAction('EDITAR', $model);
        });

        // Evento ELIMINAR
        static::deleted(function ($model) {
            self::logAction('ELIMINAR', $model);
        });
    }

    protected static function logAction($action, $model)
    {
        $user = Auth::user();
        $userId = $user ? $user->id : 'Sistema';
        $userName = $user ? $user->name : 'Anónimo';

        $message = "Usuario: [{$userId}] {$userName} | Acción: {$action} | Modelo: " . class_basename($model) . " | ID: {$model->id}";

        if ($action === 'EDITAR') {
            $changes = $model->getChanges();

            // Leemos de la variable segura
            $original = $model->old_attributes_temp ?? [];

            $detalles = [];

            foreach ($changes as $campo => $nuevoValor) {
                if ($campo === 'updated_at') continue;
                if ($campo === 'old_attributes_temp') continue;

                if ($campo === 'password' || $campo === 'remember_token') {
                    $valorAnterior = '********';
                    $nuevoValor    = '********';
                } else {
                    $valorAnterior = $original[$campo] ?? 'N/A';
                }

                // Convertir arrays a string para el log
                if (is_array($nuevoValor)) {
                    $nuevoValor = json_encode($nuevoValor, JSON_UNESCAPED_UNICODE);
                }
                if (is_array($valorAnterior)) {
                    $valorAnterior = json_encode($valorAnterior, JSON_UNESCAPED_UNICODE);
                }

                $detalles[$campo] = "Antes: '{$valorAnterior}' > Ahora: '{$nuevoValor}'";
            }

            $message .= " | Cambios: " . json_encode($detalles, JSON_UNESCAPED_UNICODE);
        }

        Log::channel('sistema')->info($message);
    }
}
