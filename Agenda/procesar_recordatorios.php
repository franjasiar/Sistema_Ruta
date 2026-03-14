<?php
// procesar_recordatorios.php
require_once 'functions.php';

// Este script se puede ejecutar automáticamente con cron job
// Ejemplo de cron: 0 9 * * * php /ruta/procesar_recordatorios.php

$citaManager = new CitaManager();
$enviados = $citaManager->procesarRecordatorios();

echo "Recordatorios procesados: $enviados emails enviados.\n";

// Guardar en log
$log = date('Y-m-d H:i:s') . " | Recordatorios enviados: $enviados\n";
file_put_contents('logs/cron.log', $log, FILE_APPEND);
?>