<?php
require 'includes/funciones.php';
require 'config/db.php';

$temas = $pdo->query('SELECT id, nombre FROM temas ORDER BY nombre')->fetchAll();

$buscar = parametro($_GET, 'buscar');
$filtroTema = (int) parametro($_GET, 'tema');
$filtroNivel = parametro($_GET, 'nivel');
$filtroTipo = parametro($_GET, 'tipo');

$condiciones = [];
$valores = [];

if ($buscar !== '') {
    $condiciones[] = 'r.titulo LIKE ?';
    $valores[] = '%' . addcslashes($buscar, '%_\\') . '%';
}
if ($filtroTema > 0) {
    $condiciones[] = 'r.tema_id = ?';
    $valores[] = $filtroTema;
}
if (array_key_exists($filtroNivel, NIVELES)) {
    $condiciones[] = 'r.nivel = ?';
    $valores[] = $filtroNivel;
}
if (array_key_exists($filtroTipo, TIPOS)) {
    $condiciones[] = 'r.tipo = ?';
    $valores[] = $filtroTipo;
}

$sql = 'SELECT r.id, r.titulo, r.tipo, r.tema_id, r.nivel, r.enlace, r.valoracion, t.nombre AS tema
        FROM recursos r
        INNER JOIN temas t ON t.id = r.tema_id';

if (count($condiciones) > 0) {
    $sql .= ' WHERE ' . implode(' AND ', $condiciones);
}
$sql .= ' ORDER BY r.valoracion DESC, r.titulo';

$consulta = $pdo->prepare($sql);
$consulta->execute($valores);

$recursos = [];
while ($fila = $consulta->fetch()) {
    $recursos[] = $fila;
}

$anterior = tomarSesion('anterior');
$errores = tomarSesion('errores');

$tituloPagina = 'Catálogo';
require 'includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">Catálogo</h1>
    <?php if (haySesion()): ?>
        <button type="button" class="btn btn-principal" id="btnNuevo">Agregar recurso</button>
    <?php endif; ?>
</div>

<form id="filtros" action="index.php" method="get" class="row g-2 mb-3">
    <div class="col-12 col-md-4">
        <input type="search" name="buscar" class="form-control" placeholder="Buscar por título" aria-label="Buscar por título" value="<?= limpiar($buscar) ?>">
    </div>
    <div class="col-6 col-md-3">
        <select name="tema" class="form-select" aria-label="Tema">
            <option value="">Todos los temas</option>
            <?php foreach ($temas as $tema): ?>
                <option value="<?= $tema['id'] ?>" <?= $filtroTema === (int) $tema['id'] ? 'selected' : '' ?>><?= limpiar($tema['nombre']) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="col-6 col-md-2">
        <select name="nivel" class="form-select" aria-label="Nivel">
            <option value="">Todos los niveles</option>
            <?php foreach (NIVELES as $valor => $texto): ?>
                <option value="<?= $valor ?>" <?= $filtroNivel === $valor ? 'selected' : '' ?>><?= $texto ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="col-6 col-md-2">
        <select name="tipo" class="form-select" aria-label="Tipo">
            <option value="">Todos los tipos</option>
            <?php foreach (TIPOS as $valor => $texto): ?>
                <option value="<?= $valor ?>" <?= $filtroTipo === $valor ? 'selected' : '' ?>><?= $texto ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="col-6 col-md-1">
        <button type="button" class="btn btn-outline-secondary w-100" id="btnLimpiar">Limpiar</button>
    </div>
    <noscript>
        <div class="col-12"><button type="submit" class="btn btn-principal">Buscar</button></div>
    </noscript>
</form>

<div id="resultados">
    <p class="text-muted small">Recursos encontrados: <?= count($recursos) ?></p>

    <?php if (count($recursos) === 0): ?>
        <div class="alert alert-secondary">No hay recursos con esos filtros.</div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>Título</th>
                        <th>Tipo</th>
                        <th>Tema</th>
                        <th>Nivel</th>
                        <th>Valoración</th>
                        <th class="text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($recursos as $recurso): ?>
                        <tr>
                            <td class="titulo"><?= limpiar($recurso['titulo']) ?></td>
                            <td><?= TIPOS[$recurso['tipo']] ?></td>
                            <td><?= limpiar($recurso['tema']) ?></td>
                            <td><span class="badge text-bg-<?= colorNivel($recurso['nivel']) ?>"><?= NIVELES[$recurso['nivel']] ?></span></td>
                            <td class="estrellas" title="<?= $recurso['valoracion'] ?> de 5"><?= estrellas($recurso['valoracion']) ?></td>
                            <td class="text-end text-nowrap">
                                <a href="<?= limpiar($recurso['enlace']) ?>" class="btn btn-sm btn-outline-secondary" target="_blank" rel="noopener noreferrer">Abrir</a>
                                <?php if (haySesion()): ?>
                                    <button type="button" class="btn btn-sm btn-outline-primary btn-editar" data-recurso="<?= limpiar(json_encode($recurso)) ?>">Editar</button>
                                    <button type="button" class="btn btn-sm btn-outline-danger btn-eliminar" data-id="<?= $recurso['id'] ?>" data-titulo="<?= limpiar($recurso['titulo']) ?>">Eliminar</button>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<?php if (haySesion()): ?>
<div class="modal fade" id="modalRecurso" tabindex="-1" aria-labelledby="tituloModal" aria-hidden="true">
    <div class="modal-dialog">
        <form action="guardar.php" method="post" class="modal-content" id="formRecurso" <?= $anterior ? 'data-anterior="' . limpiar(json_encode($anterior)) . '"' : '' ?>>
            <div class="modal-header">
                <h2 class="modal-title h5" id="tituloModal">Agregar recurso</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body">
                <?php if ($errores): ?>
                    <div class="alert alert-danger" id="erroresServidor">
                        <ul class="mb-0">
                            <?php foreach ($errores as $error): ?>
                                <li><?= limpiar($error) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>
                <input type="hidden" name="token" value="<?= token() ?>">
                <input type="hidden" name="id" id="id">
                <div class="mb-3">
                    <label for="titulo" class="form-label">Título</label>
                    <input type="text" class="form-control" name="titulo" id="titulo" minlength="3" maxlength="150" required>
                </div>
                <div class="row">
                    <div class="col-sm-6 mb-3">
                        <label for="tipo" class="form-label">Tipo</label>
                        <select class="form-select" name="tipo" id="tipo" required>
                            <option value="">Selecciona</option>
                            <?php foreach (TIPOS as $valor => $texto): ?>
                                <option value="<?= $valor ?>"><?= $texto ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-sm-6 mb-3">
                        <label for="tema_id" class="form-label">Tema</label>
                        <select class="form-select" name="tema_id" id="tema_id" required>
                            <option value="">Selecciona</option>
                            <?php foreach ($temas as $tema): ?>
                                <option value="<?= $tema['id'] ?>"><?= limpiar($tema['nombre']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-sm-6 mb-3">
                        <label for="nivel" class="form-label">Nivel</label>
                        <select class="form-select" name="nivel" id="nivel" required>
                            <option value="">Selecciona</option>
                            <?php foreach (NIVELES as $valor => $texto): ?>
                                <option value="<?= $valor ?>"><?= $texto ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-sm-6 mb-3">
                        <label for="valoracion" class="form-label">Valoración (1 a 5)</label>
                        <input type="number" class="form-control" name="valoracion" id="valoracion" min="1" max="5" required>
                    </div>
                </div>
                <div>
                    <label for="enlace" class="form-label">Enlace</label>
                    <input type="url" class="form-control" name="enlace" id="enlace" maxlength="255" placeholder="https://" required>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="submit" class="btn btn-principal">Guardar</button>
            </div>
        </form>
    </div>
</div>

<div class="modal fade" id="modalEliminar" tabindex="-1" aria-labelledby="tituloEliminar" aria-hidden="true">
    <div class="modal-dialog">
        <form action="eliminar.php" method="post" class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title h5" id="tituloEliminar">Eliminar recurso</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" name="token" value="<?= token() ?>">
                <input type="hidden" name="id" id="idEliminar">
                <p class="mb-0">¿Seguro que quieres eliminar <strong id="nombreEliminar"></strong>? Esta acción no se puede deshacer.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="submit" class="btn btn-danger">Eliminar</button>
            </div>
        </form>
    </div>
</div>
<?php endif; ?>

<?php require 'includes/footer.php'; ?>
