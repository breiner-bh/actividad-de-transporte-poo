<?php
/**
 * index.php — Inicio de la app de flota vehicular
 *
 * TODO 20: Carga las 5 clases con require_once:
 *   - classes/Conducible.php
 *   - classes/Vehiculo.php
 *   - classes/Auto.php
 *   - classes/Moto.php
 *   - classes/Camion.php
 *
 * TODO 21: Crea al menos 2 instancias de cada clase:
 *   Autos:   new Auto('Toyota', 'Corolla', 2022, 75000000)
 *            new Auto('Ford',   'Mustang', 2023, 180000000, 2)
 *   Motos:   new Moto('Honda', 'CB500', 2021, 25000000, 500)
 *            new Moto('Yamaha','R1',    2023, 60000000, 1000)
 *   Camiones:new Camion('Kenworth', 'T680', 2020, 450000000, 30.0, 5)
 *
 * TODO 22: Guárdalos todos en un solo array $flota = [...];
 *
 * TODO 23: Muestra en la página:
 *   a) Total de vehículos: count($flota)
 *   b) Total creados (estático): Vehiculo::getContador()
 *   c) Cuántos son Autos, Motos y Camiones (usa instanceof)
 *   d) Botón "Ver flota completa" → pages/flota.php
 */

$titulo = 'Flota de Vehículos';

// TODO 20: ???
// TODO 21 y 22: ???

require_once __DIR__ . '/includes/header.php';
?>

<!-- TODO 23: Tu contenido aquí -->
<!-- ??? -->

<?php require_once __DIR__ . '/includes/footer.php'; ?>

<?php
// Crear el array polimórfico
$flota = [
    new Auto('Toyota', 'Corolla', 2022, 75000000),
    new Auto('Ford',   'Mustang', 2023, 180000000, 2),
    new Moto('Honda',  'CB500',   2021, 25000000, 500),
    new Moto('Yamaha', 'R1',      2023, 60000000, 1000),
    new Camion('Kenworth', 'T680', 2020, 450000000, 30.0, 5),
];

// Contar por tipo con instanceof
$autos   = count(array_filter($flota, fn($v) => $v instanceof Auto));
$motos   = count(array_filter($flota, fn($v) => $v instanceof Moto));
$camiones= count(array_filter($flota, fn($v) => $v instanceof Camion));

echo 'Total: ' . count($flota);
echo 'Contador estático: ' . Vehiculo::getContador();
?>