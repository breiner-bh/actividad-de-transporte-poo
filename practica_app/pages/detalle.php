<?php
/**
 * pages/detalle.php — Detalle de un tipo de vehículo
 *
 * TODO 29: Obtén el tipo del vehículo desde $_GET['tipo'].
 *   Crea UN objeto de ese tipo para mostrar su información detallada.
 *   Si el tipo no es válido, redirige a flota.php.
 *
 * TODO 30: Muestra en detalle:
 *   - Todos los datos del vehículo
 *   - El resultado de arrancar() y frenar()
 *   - Una tabla con el combustible para 100, 300, 500 y 1000 km
 *     (usa calcularCombustible() en un bucle)
 *   - Lo que devuelve echo $vehiculo; (magic method __toString)
 *   - Si es instanceof Auto: muestra las puertas
 *   - Si es instanceof Moto: muestra la cilindrada
 *   - Si es instanceof Camion: muestra capacidad de carga y ejes
 */

require_once __DIR__ . '/../includes/header.php';
// TODO 29-30: ???
require_once __DIR__ . '/../includes/footer.php';

$tipo = $_GET['tipo'] ?? 'auto';

$vehiculo = match($tipo) {
    'auto'   => new Auto('Toyota', 'Corolla', 2022, 75000000),
    'moto'   => new Moto('Honda',  'CB500',   2021, 25000000, 500),
    'camion' => new Camion('Kenworth','T680', 2020, 450000000),
    default  => null,
};

if (!$vehiculo) { header('Location: flota.php'); exit; }

// Tabla de combustible (polimórfica)
foreach ([100, 300, 500, 1000] as $km) {
    echo $km . ' km → ' . $vehiculo->calcularCombustible($km) . ' L';
}

// Propiedad específica por clase
if ($vehiculo instanceof Auto)   echo 'Puertas: '  . $vehiculo->getPuertas();
if ($vehiculo instanceof Moto)   echo 'Cilindrada: ' . $vehiculo->getCilindrada() . 'cc';
if ($vehiculo instanceof Camion) echo 'Carga: '    . $vehiculo->getCapacidadTon() . 'T';