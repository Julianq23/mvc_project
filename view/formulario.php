<div class="container">
  <div class="card">
<?php
$editing = isset($usuario);
?>
<h2><?php echo $editing ? '✏️ Editar usuario' : '➕ Nuevo usuario'; ?></h2>
<form method="POST" action="<?= BASE_URL ?>index.php?action=<?= $editing ? 'edit' : 'create' ?>">
  <?php if ($editing): ?>
    <input type="hidden" name="id" value="<?php echo (int)$usuario['id']; ?>">
  <?php endif; ?>
  <label>Nombre:</label>
  <input name="nombre" value="<?php echo $editing ? htmlspecialchars($usuario['nombre']) : ''; ?>" required>
  <button type="submit"><?php echo $editing ? 'Actualizar' : 'Crear'; ?></button>
</form>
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
    max-width: 600px;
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
  label {
    display: block;
    margin-bottom: 8px;
    font-weight: bold;
    color: #bbb;
  }
  input {
    width: 100%;
    padding: 10px;
    margin-bottom: 15px;
    border: 1px solid #444;
    border-radius: 6px;
    background: #2a2a2a;
    color: #fff;
  }
  input:focus {
    border-color: #007BFF;
    outline: none;
  }
  button {
    background-color: #007BFF;
    color: white;
    border: none;
    padding: 12px 15px;
    border-radius: 6px;
    cursor: pointer;
    font-weight: bold;
    width: 100%;
  }
  button:hover {
    background-color: #0056b3;
  }
  .btn {
    display: inline-block;
    background: #444;
    color: #fff;
    padding: 10px 15px;
    border-radius: 6px;
    margin-top: 15px;
    text-decoration: none;
    text-align: center;
    font-weight: bold;
    width: 100%;
  }
  .btn:hover {
    background: #666;
  }
</style>
