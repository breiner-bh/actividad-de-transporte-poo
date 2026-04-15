<?php
/**
 * pages/flota.php — Lista todos los vehículos de la flota
 *
 * TODO 24: Carga todas las clases (igual que en index.php).
 *
 * TODO 25: Crea el mismo array $flota con todos los vehículos.
 *
 * TODO 26: Muestra una tabla o grid de tarjetas (tipo Bootstrap card).
 *   Cada tarjeta/fila debe mostrar:
 *     - Tipo de vehículo con su ícono (getTipo(), getIcono())
 *     - Marca y modelo
 *     - Año
 *     - Precio formateado (getPrecioFormateado())
 *     - Consumo por 100 km (consumoPor100km())
 *     - Combustible para 300 km (calcularCombustible(300))
 *     - Mensaje de arrancar() ← del contrato Conducible
 *     - Un enlace "Detalle" → detalle.php?tipo=auto (o moto, camion)
 *
 *   REGLA: usa htmlspecialchars() en todos los valores de texto.
 *   POLIMORFISMO: llama a los mismos métodos para todos sin importar la clase.
 *
 * BONUS TODO: Agrega un filtro por tipo de vehículo ($_GET['tipo']).
 */

require_once __DIR__ . '/../includes/header.php';
// TODO 24-26: ???
require_once __DIR__ . '/../includes/footer.php';
// POLIMORFISMO: el mismo bucle funciona con todos los tipos
foreach ($flota as $v):  // $v puede ser Auto, Moto o Camion
?>
<div class="card" style="border-top:3px solid <?= htmlspecialchars($v->getColor()) ?>">
    <i class="<?= htmlspecialchars($v->getIcono()) ?>"></i>
    <h5><?= htmlspecialchars($v->getMarca() . ' ' . $v->getModelo()) ?></h5>
    <p>Precio: <?= htmlspecialchars($v->getPrecioFormateado()) ?></p>
    <p>Combustible 300km: <?= $v->calcularCombustible(300) ?> L</p>
    <p><?= htmlspecialchars($v->arrancar()) ?></p>
</div>
<?php endforeach; ?>