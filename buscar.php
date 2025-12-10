<?php
include 'includes/header.php';
include 'includes/db.php';
$q = isset($_GET['q']) ? trim($_GET['q']) : '';
$results = [];
$seen = [];

if ($q !== '') {
    // 1) Exact-ish matches using LIKE
    $like = "%" . $q . "%";
    $stmt = $conn->prepare("SELECT producto_id, nombre, descripcion, precio, imagen FROM Productos WHERE nombre LIKE ? OR descripcion LIKE ? LIMIT 50");
    if ($stmt) {
        $stmt->bind_param('ss', $like, $like);
        $stmt->execute();
        $res = $stmt->get_result();
        while ($row = $res->fetch_assoc()) {
            $row['score'] = 0; // best score for direct matches
            $results[] = $row;
            $seen[(int)$row['producto_id']] = true;
        }
        $stmt->close();
    }

    // 2) Fetch candidates for fuzzy matching (limitar para rendimiento)
    $candidates = [];
    $res2 = $conn->query("SELECT producto_id, nombre, descripcion, precio, imagen FROM Productos LIMIT 500");
    if ($res2) {
        while ($r = $res2->fetch_assoc()) {
            $id = (int)$r['producto_id'];
            if (isset($seen[$id])) continue; // skip already included
            $candidates[] = $r;
        }
        $res2->free();
    }

    // 3) Compute phonetic and edit distance scores
    $q_norm = mb_strtolower($q, 'UTF-8');
    foreach ($candidates as $c) {
        $name = mb_strtolower($c['nombre'], 'UTF-8');
        // Phonetic match using SOUNDEX (PHP soundex)
        $phonetic_match = (soundex($name) === soundex($q_norm));
        // Levenshtein distance (use ASCII-safe fallback)
        $dist = levenshtein($q_norm, $name);
        $len = max(1, mb_strlen($name, 'UTF-8'));
        // relative distance percentage
        $rel = $dist / $len;
        // Decide threshold: accept if phonetic match or relative distance small enough
        if ($phonetic_match || $rel <= 0.4 || $dist <= 3) {
            $c['score'] = ($phonetic_match ? 1 : 2) + (int)($dist);
            $results[] = $c;
            $seen[$c['producto_id']] = true;
        }
    }

    // 4) Sort results by score (lower = better) and limit
    usort($results, function($a, $b) {
        $sa = isset($a['score']) ? $a['score'] : 10;
        $sb = isset($b['score']) ? $b['score'] : 10;
        if ($sa === $sb) return strcmp($a['nombre'], $b['nombre']);
        return ($sa < $sb) ? -1 : 1;
    });

    // Limit to 50
    $results = array_slice($results, 0, 50);
}
?>

<main>
    <section class="busqueda-section">
        <h1 class="inline-style-11-14011386">Resultados de Busqueda</h1>
        
        <?php if ($q === ''): ?>
            <p class="sin-resultados">Introduce el nombre de un producto para buscar.</p>
        <?php else: ?>
            <p class="busqueda-termino">Buscando: <strong><?php echo htmlspecialchars($q, ENT_QUOTES, 'UTF-8'); ?></strong></p>
            
            <?php if (count($results) === 0): ?>
                <p class="sin-resultados">No se encontraron productos que coincidan. Prueba con palabras parecidas o revisa la ortografia.</p>
            <?php else: ?>
                <div class="pasteles-grid">
                    <?php foreach ($results as $p): ?>
                        <?php $imagen = !empty($p['imagen']) ? $p['imagen'] : 'img/placeholder_pastel.png'; ?>
                        <div class="pastel-item">
                            <div class="pastel-image" style="background-image: url('<?php echo htmlspecialchars($imagen, ENT_QUOTES, 'UTF-8'); ?>');"></div>
                            <div class="pastel-content">
                                <h2><?php echo htmlspecialchars($p['nombre'], ENT_QUOTES, 'UTF-8'); ?></h2>
                                <p><?php echo htmlspecialchars($p['descripcion'], ENT_QUOTES, 'UTF-8'); ?></p>
                                <p class="price">S/ <?php echo htmlspecialchars(number_format($p['precio'], 2), ENT_QUOTES, 'UTF-8'); ?></p>
                                
                                <form action="carrito.php" method="POST">
                                    <input type="hidden" name="action" value="add">
                                    <input type="hidden" name="product_id" value="<?php echo htmlspecialchars($p['producto_id'], ENT_QUOTES, 'UTF-8'); ?>">
                                    <input type="hidden" name="product_name" value="<?php echo htmlspecialchars($p['nombre'], ENT_QUOTES, 'UTF-8'); ?>">
                                    <input type="hidden" name="price" value="<?php echo htmlspecialchars($p['precio'], ENT_QUOTES, 'UTF-8'); ?>">
                                    <button type="submit" class="agregar-btn">🛒 AGREGAR AL CARRITO</button>
                                </form>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        <?php endif; ?>
    </section>
</main>

<?php include 'includes/footer.php'; ?>
