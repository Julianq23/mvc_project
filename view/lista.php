<div class="container">
  <div class="card">
    <h2>Lista de usuarios</h2>
    <?php
    if (isset($_SESSION['mensaje'])) {
        echo '<div class="message">' . htmlspecialchars($_SESSION['mensaje']) . '</div>';
        unset($_SESSION['mensaje']);
    }
    ?>
    <a href="<?= BASE_URL ?>index.php?action=create" class="btn">➕ Nuevo usuario</a>
    <ul>
      <?php foreach ($usuarios as $u): ?>
        <li>
          <span><?php echo htmlspecialchars($u['nombre']); ?></span>
          <div>
            <a class="link" href="<?= BASE_URL ?>index.php?action=edit&id=<?php echo (int)$u['id']; ?>">✏️ Editar</a>
            <a class="link delete" href="<?= BASE_URL ?>index.php?action=delete&id=<?php echo (int)$u['id']; ?>" onclick="return confirm('¿Eliminar este usuario?')">🗑 Eliminar</a>
          </div>
        </li>
      <?php endforeach; ?>
    </ul>
    <a href="<?= BASE_URL ?>index.php?action=index" class="btn secondary">⬅ Volver al inicio</a>
  </div>
</div>

<style>
  body {
    background: #121212;
    color: #e0e0e0;
    font-family: 'Inter', sans-serif;
    margin: 0;
    padding: 0;
  }
  .container {
    max-width: 700px;
    margin: 40px auto;
    padding: 20px;
  }
  .card {
    background: #1e1e1e;
    border-radius: 10px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.6);
    padding: 25px;
  }
  h2 {
    margin-bottom: 20px;
    color: #ffffff;
    border-bottom: 2px solid #333;
    padding-bottom: 10px;
  }
  ul {
    list-style-type: none;
    padding: 0;
  }
  li {
    background: #2a2a2a;
    margin-bottom: 10px;
    padding: 12px;
    border-radius: 6px;
    display: flex;
    justify-content: space-between;
    align-items: center;
  }
  .message {
    background-color: #1b5e20;
    color: #a5d6a7;
    padding: 12px;
    border-radius: 6px;
    margin-bottom: 15px;
  }
  .btn {
    display: inline-block;
    background: #007BFF;
    color: #fff;
    padding: 10px 15px;
    border-radius: 6px;
    margin-top: 15px;
    text-decoration: none;
    font-weight: bold;
    transition: background 0.3s;
  }
  .btn:hover {
    background: #0056b3;
  }
  .btn.secondary {
    background: #444;
  }
  .btn.secondary:hover {
    background: #666;
  }
  .link {
    color: #4da6ff;
    text-decoration: none;
    margin: 0 5px;
  }
  .link:hover {
    text-decoration: underline;
  }
  .delete {
    color: #ff6666;
  }
  .delete:hover {
    color: #ff3333;
  }
</style>
