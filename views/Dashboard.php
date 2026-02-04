<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Crew Streamers</title>
    <link rel="stylesheet" href="css/common.css">
    <link rel="stylesheet" href="css/dashboard.css">
</head>
<body>
    <header>
        <div class="user-info">
            <h1>👋 ¡Hola, <?= isset($username) ? htmlspecialchars($username) : 'Usuario' ?>!</h1>
            <p>Bienvenido al dashboard de Crew Streamers</p>
        </div>
        <a href="index.php?controller=login&action=logout" class="logout-btn">🚪 Cerrar Sesión</a>
    </header>
    
    <div class="container">
        <!-- SECCIÓN STREAMER DESTACADO -->
        <?php if (isset($featuredStreamer) && $featuredStreamer): ?>
        <section class="featured-section">
            <h2>⭐ STREAMER DESTACADO</h2>
            <div class="featured-card">
                <img src="<?= htmlspecialchars($featuredStreamer['avatar'] ?? 'https://via.placeholder.com/80?text=STREAMER') ?>" 
                     alt="<?= htmlspecialchars($featuredStreamer['username'] ?? 'Streamer') ?>"
                     class="avatar">
                <div class="streamer-info">
                    <h3><?= htmlspecialchars($featuredStreamer['username'] ?? 'Sin nombre') ?></h3>
                    <p><strong>Nombre real:</strong> <?= htmlspecialchars($featuredStreamer['nombre_real'] ?? 'Desconocido') ?></p>
                    <p class="followers">👥 <?= number_format($featuredStreamer['followers'] ?? 0) ?> followers</p>
                </div>
            </div>
        </section>
        <?php endif; ?>
        
        <!-- SECCIÓN LISTA DE STREAMERS -->
        <section class="streamers-section">
            <h2>🎮 TODOS LOS STREAMERS</h2>
            
            <?php if (empty($streamers)): ?>
                <div class="no-streamers">
                    <p>No hay streamers registrados aún.</p>
                </div>
            <?php else: ?>
                <div class="streamer-list">
                    <?php foreach ($streamers as $streamer): ?>
                    <div class="streamer-card <?= $streamer['destacado'] ? 'featured' : '' ?>">
                        <?php if ($streamer['destacado']): ?>
                            <div class="featured-badge">⭐ DESTACADO</div>
                        <?php endif; ?>
                        
                        <div style="display: flex; align-items: center; gap: 15px; margin-bottom: 15px;">
                            <img src="<?= htmlspecialchars($streamer['avatar'] ?? 'https://via.placeholder.com/50?text=STREAMER') ?>" 
                                 alt="<?= htmlspecialchars($streamer['username']) ?>"
                                 style="width: 50px; height: 50px; border-radius: 50%;">
                            <div>
                                <h3><?= htmlspecialchars($streamer['username']) ?></h3>
                                <p style="color: #666; font-size: 0.9em;">@<?= htmlspecialchars($streamer['username']) ?></p>
                            </div>
                        </div>
                        
                        <p><strong>Nombre real:</strong> <?= htmlspecialchars($streamer['nombre_real']) ?></p>
                        <p class="followers">👥 <?= number_format($streamer['followers']) ?> followers</p>
                        
                        <?php if (!$streamer['destacado']): ?>
                            <form method="POST" action="index.php?controller=dashboard&action=feature">
                                <input type="hidden" name="streamer_id" value="<?= $streamer['id'] ?>">
                                <button type="submit" class="feature-btn">⭐ Destacar este streamer</button>
                            </form>
                        <?php else: ?>
                            <button class="feature-btn" disabled>⭐ Actualmente destacado</button>
                        <?php endif; ?>
                    </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </section>
    </div>
</body>
</html>