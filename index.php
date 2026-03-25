<?php
require 'users/users.php';
$users = getUsers();
include 'partials/header.php';
?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">

<style>
    :root {
        --primary:   #6c47ff;
        --success:   #22c55e;
        --warning:   #f59e0b;
        --danger:    #ef4444;
        --info:      #06b6d4;
        --dark:      #0f0f1a;
        --card-bg:   #ffffff;
        --surface:   #f4f4f8;
        --border:    #e2e2ee;
        --text:      #1a1a2e;
        --muted:     #7c7c9a;
    }

    body { background: var(--surface); font-family: 'DM Sans', sans-serif; color: var(--text); }

    .page-header {
        background: linear-gradient(135deg, #0f0f1a 0%, #1e1040 100%);
        padding: 32px 40px;
        margin-bottom: 32px;
        border-radius: 0 0 24px 24px;
        box-shadow: 0 8px 30px rgba(108,71,255,0.18);
    }
    .page-header h1 {
        font-family: 'Syne', sans-serif;
        font-size: 1.8rem;
        font-weight: 700;
        color: #fff;
        margin: 0;
        letter-spacing: -0.5px;
    }
    .page-header p { color: #a09fcc; margin: 4px 0 0; font-size: 0.9rem; }

    .btn-pill {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        border-radius: 50px;
        padding: 10px 22px;
        font-family: 'DM Sans', sans-serif;
        font-weight: 500;
        font-size: 0.88rem;
        border: none;
        cursor: pointer;
        transition: all 0.22s ease;
        text-decoration: none;
    }
    .btn-pill:hover { transform: translateY(-2px); filter: brightness(1.1); box-shadow: 0 6px 18px rgba(0,0,0,0.18); text-decoration: none; }
    .btn-pill:active { transform: translateY(0); }

    .btn-pill-sm {
        padding: 6px 14px;
        font-size: 0.80rem;
        gap: 5px;
    }

    .btn-primary-pill  { background: var(--primary); color: #fff; }
    .btn-success-pill  { background: var(--success);  color: #fff; }
    .btn-warning-pill  { background: var(--warning);  color: #fff; }
    .btn-danger-pill   { background: var(--danger);   color: #fff; }
    .btn-info-pill     { background: var(--info);     color: #fff; }

    .card-table {
        background: var(--card-bg);
        border-radius: 18px;
        box-shadow: 0 2px 20px rgba(0,0,0,0.06);
        overflow: hidden;
        border: 1px solid var(--border);
    }

    .card-table table { margin: 0; border-collapse: collapse; width: 100%; }
    .card-table thead th {
        background: var(--dark);
        color: #a09fcc;
        font-family: 'Syne', sans-serif;
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 1px;
        padding: 14px 18px;
        font-weight: 600;
        border: none;
    }
    .card-table tbody tr {
        border-bottom: 1px solid var(--border);
        transition: background 0.15s;
    }
    .card-table tbody tr:last-child { border-bottom: none; }
    .card-table tbody tr:hover { background: #f8f7ff; }
    .card-table td {
        padding: 12px 18px;
        vertical-align: middle;
        font-size: 0.88rem;
        color: var(--text);
    }

    .avatar {
        width: 44px;
        height: 44px;
        border-radius: 50%;
        object-fit: cover;
        border: 2px solid var(--border);
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }
    .avatar-placeholder {
        width: 44px;
        height: 44px;
        border-radius: 50%;
        background: linear-gradient(135deg, #6c47ff22, #06b6d422);
        border: 2px dashed var(--border);
        display: flex; align-items: center; justify-content: center;
        color: var(--muted); font-size: 1rem;
    }

    .actions-cell {
        display: flex;
        align-items: center;
        gap: 6px;
        flex-wrap: nowrap;
    }
    /* Resetear estilos del form para que no rompa el layout */
    .actions-cell form {
        margin: 0;
        padding: 0;
        display: inline-flex;
    }

    .badge-link {
        color: var(--primary);
        font-size: 0.82rem;
        text-decoration: none;
    }
    .badge-link:hover { text-decoration: underline; }

    .empty-state {
        text-align: center;
        padding: 60px 20px;
        color: var(--muted);
    }
    .empty-state i { font-size: 3rem; margin-bottom: 12px; opacity: 0.3; }
</style>

<div class="page-header">
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h1><i class="fa-solid fa-users me-2" style="color:#6c47ff"></i> Gestión de Usuarios</h1>
                <p>Administra los usuarios del sistema</p>
            </div>
            <a class="btn-pill btn-success-pill" href="create.php">
                <i class="fa-solid fa-user-plus"></i> Crear usuario
            </a>
        </div>
    </div>
</div>

<div class="container-fluid px-4">
    <div class="card-table">
        <table>
            <thead>
                <tr>
                    <th>Foto</th>
                    <th>Nombre</th>
                    <th>Usuario</th>
                    <th>Correo</th>
                    <th>Teléfono</th>
                    <th>Sitio web</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
            <?php if (empty($users)): ?>
                <tr>
                    <td colspan="7">
                        <div class="empty-state">
                            <i class="fa-solid fa-users-slash d-block"></i>
                            <p>No hay usuarios registrados aún.</p>
                        </div>
                    </td>
                </tr>
            <?php else: ?>
                <?php foreach ($users as $user): ?>
                <tr>
                    <td>
                        <?php if (isset($user['extension'])): ?>
                            <img class="avatar"
                                 src="<?php echo "users/images/{$user['id']}.{$user['extension']}" ?>"
                                 alt="<?php echo htmlspecialchars($user['name']) ?>">
                        <?php else: ?>
                            <div class="avatar-placeholder">
                                <i class="fa-solid fa-user"></i>
                            </div>
                        <?php endif; ?>
                    </td>
                    <td><strong><?php echo htmlspecialchars($user['name']) ?></strong></td>
                    <td><span style="color:var(--muted)">@</span><?php echo htmlspecialchars($user['username']) ?></td>
                    <td><?php echo htmlspecialchars($user['email']) ?></td>
                    <td><?php echo htmlspecialchars($user['phone']) ?></td>
                    <td>
                        <a class="badge-link" target="_blank"
                           href="http://<?php echo htmlspecialchars($user['website']) ?>">
                            <i class="fa-solid fa-arrow-up-right-from-square fa-xs"></i>
                            <?php echo htmlspecialchars($user['website']) ?>
                        </a>
                    </td>
                    <td>
                        <div class="actions-cell">
                            <a href="view.php?id=<?php echo $user['id'] ?>"
                               class="btn-pill btn-pill-sm btn-info-pill">
                                <i class="fa-solid fa-eye"></i> Ver
                            </a>
                            <a href="update.php?id=<?php echo $user['id'] ?>"
                               class="btn-pill btn-pill-sm btn-warning-pill">
                                <i class="fa-solid fa-pen"></i> Editar
                            </a>
                            <form method="POST" action="delete.php">
                                <input type="hidden" name="id" value="<?php echo $user['id'] ?>">
                                <button type="submit" class="btn-pill btn-pill-sm btn-danger-pill">
                                    <i class="fa-solid fa-trash"></i> Eliminar
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'partials/footer.php' ?>
