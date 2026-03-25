<!-- views/results.php -->
<?php
$index = 1;
?>

<div class="container mt-5">

    <div class="card shadow-lg border-0 rounded-4">

        <div class="card-header bg-success text-white text-center py-3 rounded-top-4">
            <h4 class="mb-0">Resultados Generados</h4>
            <small class="text-light">Listado y resumen estadístico</small>
        </div>

        <div class="card-body p-4">

            <div class="table-responsive">

                <table class="table table-hover align-middle text-center">

                    <thead class="table-success">
                        <tr>
                            <th style="width: 80px;">#</th>
                            <th>Número Aleatorio</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php foreach ($numbers as $num): ?>
                        <tr>
                            <td class="fw-bold text-success">
                                <?php echo htmlspecialchars((string)$index, ENT_QUOTES, 'UTF-8'); ?>
                            </td>
                            <td class="fw-semibold">
                                <?php echo htmlspecialchars((string)$num, ENT_QUOTES, 'UTF-8'); ?>
                            </td>
                        </tr>
                        <?php 
                        $index++;
                        endforeach; 
                        ?>
                    </tbody>

                </table>

            </div>

            <!-- Estadísticas -->
            <div class="row mt-4 g-3 text-center">

                <div class="col-md-3">
                    <div class="card border-0 shadow-sm rounded-3">
                        <div class="card-body">
                            <h6 class="text-muted">Suma</h6>
                            <h5 class="fw-bold text-success">
                                <?php echo htmlspecialchars((string)$stats['sum'], ENT_QUOTES, 'UTF-8'); ?>
                            </h5>
                        </div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="card border-0 shadow-sm rounded-3">
                        <div class="card-body">
                            <h6 class="text-muted">Promedio</h6>
                            <h5 class="fw-bold text-success">
                                <?php echo htmlspecialchars(number_format($stats['average'], 2), ENT_QUOTES, 'UTF-8'); ?>
                            </h5>
                        </div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="card border-0 shadow-sm rounded-3">
                        <div class="card-body">
                            <h6 class="text-muted">Mínimo</h6>
                            <h5 class="fw-bold text-success">
                                <?php echo htmlspecialchars((string)$stats['min'], ENT_QUOTES, 'UTF-8'); ?>
                            </h5>
                        </div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="card border-0 shadow-sm rounded-3">
                        <div class="card-body">
                            <h6 class="text-muted">Máximo</h6>
                            <h5 class="fw-bold text-success">
                                <?php echo htmlspecialchars((string)$stats['max'], ENT_QUOTES, 'UTF-8'); ?>
                            </h5>
                        </div>
                    </div>
                </div>

            </div>

        </div>

        <div class="card-footer text-center text-muted small">
            Resultados procesados correctamente
        </div>

    </div>

</div>