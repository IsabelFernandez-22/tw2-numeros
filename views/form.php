<!-- views/form.php -->
<?php 
$errors = isset($data['errors']) ? $data['errors'] : [];
$previous = isset($data['previous_input']) ? $data['previous_input'] : [];

$n = isset($previous['n']) ? htmlspecialchars($previous['n'], ENT_QUOTES, 'UTF-8') : '';
$min = isset($previous['min']) ? htmlspecialchars($previous['min'], ENT_QUOTES, 'UTF-8') : '';
$max = isset($previous['max']) ? htmlspecialchars($previous['max'], ENT_QUOTES, 'UTF-8') : '';
?>

<div class="container d-flex justify-content-center align-items-center min-vh-100">

    <div class="card shadow-lg border-0 rounded-4 w-100" style="max-width: 480px;">

        <div class="card-header bg-success text-white text-center py-3 rounded-top-4">
            <h4 class="mb-0" style="font-family: 'Poppins', sans-serif;">Generador de Números</h4>
            <small class="text-light">Configuración de parámetros</small>
        </div>

        <div class="card-body p-4">

            <form method="POST" action="./index.php">

                <!-- Cantidad -->
                <div class="mb-4">
                    <label for="n" class="form-label fw-semibold">
                        Cantidad de números
                    </label>

                    <input type="number" 
                           class="form-control form-control-lg rounded-3"
                           id="n" 
                           name="n" 
                           value="<?php echo $n; ?>" 
                           required 
                           min="1" 
                           max="1000"
                           placeholder="Ingrese un valor">

                    <?php if (isset($errors['n'])): ?>
                        <div class="text-danger mt-2 small">
                            <?php echo htmlspecialchars($errors['n'], ENT_QUOTES, 'UTF-8'); ?>
                        </div>
                    <?php endif; ?>

                    <div class="form-text">Rango permitido: 1 a 1000</div>
                </div>

                <!-- Rango -->
                <div class="row g-3">

                    <div class="col-md-6">
                        <label for="min" class="form-label fw-semibold">
                            Valor mínimo
                        </label>

                        <input type="number" 
                               class="form-control rounded-3"
                               id="min" 
                               name="min" 
                               value="<?php echo $min; ?>" 
                               placeholder="Por defecto: 1">
                    </div>

                    <div class="col-md-6">
                        <label for="max" class="form-label fw-semibold">
                            Valor máximo
                        </label>

                        <input type="number" 
                               class="form-control rounded-3"
                               id="max" 
                               name="max" 
                               value="<?php echo $max; ?>" 
                               placeholder="Por defecto: 10000">

                        <?php if (isset($errors['range'])): ?>
                            <div class="text-danger mt-2 small">
                                <?php echo htmlspecialchars($errors['range'], ENT_QUOTES, 'UTF-8'); ?>
                            </div>
                        <?php endif; ?>
                    </div>

                </div>

                <!-- Botón -->
                <div class="d-grid mt-4">
                    <button type="submit" 
                            class="btn btn-success btn-lg rounded-3">
                        Generar
                    </button>
                </div>

            </form>

        </div>

        <div class="card-footer text-center text-muted small">
            Sistema de generación de números aleatorios
        </div>

    </div>

</div>