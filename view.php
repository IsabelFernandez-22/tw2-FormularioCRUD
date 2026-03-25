<?php
include 'partials/header.php';
require __DIR__ . '/users/users.php';

if (!isset($_GET['id'])) {
    include "partials/not_found.php";
    exit;
}
$userId = $_GET['id'];
$user = getUserById($userId);
if (!$user) {
    include "partials/not_found.php";
    exit;
}
?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">

<style>
    :root {
        --primary:  #6c47ff;
        --warning:  #f59e0b;
        --danger:   #ef4444;
        --dark:     #0f0f1a;
        --surface:  #f4f4f8;
        --border:   #e2e2ee;
        --text:     #1a1a2e;
        --muted:    #7c7c9a;
    }
    body { background: var(--surface); font-family: 'DM Sans', sans-serif; }

    .view-wrapper {
        max-width: 600px;
        margin: 40px auto;
        padding: 0 16px;
    }

    .view-card {
        background: #fff;
        border-radius: 20px;
        box-shadow: 0 4px 30px rgba(108,71,255,0.10);
        overflow: hidden;
        border: 1px solid var(--border);
    }

    .view-header {
        background: linear-gradient(135deg, #0f0f1a 0%, #1e1040 100%);
        padding: 28px 32px;
        display: flex;
        align-items: center;
        gap: 18px;
    }
    .view-avatar {
        width: 64px;
        height: 64px;
        border-radius: 50%;
        object-fit: cover;
        border: 3px solid rgba(108,71,255,0.6);
        box-shadow: 0 4px 14px rgba(0,0,0,0.3);
        flex-shrink: 0;
    }
    .view-avatar-placeholder {
        width: 64px;
        height: 64px;
        border-radius: 50%;
        background: rgba(108,71,255,0.2);
        border: 3px solid rgba(108,71,255,0.4);
        display: flex; align-items: center; justify-content: center;
        color: #9b72ff; font-size: 1.5rem;
        flex-shrink: 0;
    }
    .view-header h3 {
        font-family: 'Syne', sans-serif;
        font-size: 1.3rem;
        font-weight: 700;
        color: #fff;
        margin: 0 0 2px;
    }
    .view-header p { color: #a09fcc; margin: 0; font-size: 0.85rem; }

    .view-actions {
        padding: 18px 32px;
        background: #fafafa;
        border-bottom: 1px solid var(--border);
        display: flex;
        gap: 10px;
        align-items: center;
    }

    /* Botones de acción */
    .btn-action {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        border-radius: 50px;
        padding: 9px 20px;
        font-family: 'DM Sans', sans-serif;
        font-weight: 500;
        font-size: 0.875rem;
        border: none;
        cursor: pointer;
        transition: all 0.22s ease;
        text-decoration: none;
        line-height: 1;
    }
    .btn-action:hover { transform: translateY(-2px); filter: brightness(1.08); box-shadow: 0 5px 16px rgba(0,0,0,0.16); text-decoration: none; }
    .btn-action:active { transform: translateY(0); }

    .btn-edit    { background: var(--warning); color: #fff; }
    .btn-delete  { background: var(--danger);  color: #fff; }
    .btn-back-sm {
        background: transparent;
        color: var(--muted);
        border: 1.5px solid var(--border);
    }
    .btn-back-sm:hover { color: var(--text); border-color: var(--muted); }

    /* Reseteo del form para que no cambie el layout */
    .view-actions form {
        margin: 0;
        padding: 0;
        display: inline-flex;
    }

    .info-table { width: 100%; border-collapse: collapse; }
    .info-table tr { border-bottom: 1px solid var(--border); }
    .info-table tr:last-child { border-bottom: none; }
    .info-table th {
        padding: 14px 32px;
        width: 40%;
        font-size: 0.78rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.7px;
        color: var(--muted);
        background: #fafafa;
        border-right: 1px solid var(--border);
    }
    .info-table th i { margin-right: 6px; color: var(--primary); }
    .info-table td {
        padding: 14px 24px;
        font-size: 0.9rem;
        color: var(--text);
    }
    .info-table td a {
        color: var(--primary);
        text-decoration: none;
    }
    .info-table td a:hover { text-decoration: underline; }
</style>

<div class="view-wrapper">
    <div class="view-card">

        <div class="view-header">
            <?php if (isset($user['extension'])): ?>
                <img class="view-avatar"
                     src="users/images/<?php echo $user['id'] ?>.<?php echo $user['extension'] ?>"
                     alt="<?php echo htmlspecialchars($user['name']) ?>">
            <?php else: ?>
                <div class="view-avatar-placeholder">
                    <i class="fa-solid fa-user"></i>
                </div>
            <?php endif; ?>
            <div>
                <h3><?php echo htmlspecialchars($user['name']) ?></h3>
                <p><i class="fa-solid fa-at fa-xs"></i> <?php echo htmlspecialchars($user['username']) ?></p>
            </div>
        </div>

        <div class="view-actions">
            <a class="btn-action btn-back-sm" href="index.php">
                <i class="fa-solid fa-arrow-left"></i> Volver
            </a>
            <a class="btn-action btn-edit"
               href="update.php?id=<?php echo $user['id'] ?>">
                <i class="fa-solid fa-pen"></i> Editar
            </a>
            <form method="POST" action="delete.php">
                <input type="hidden" name="id" value="<?php echo $user['id'] ?>">
                <button type="submit" class="btn-action btn-delete">
                    <i class="fa-solid fa-trash"></i> Eliminar
                </button>
            </form>
        </div>

        <table class="info-table">
            <tbody>
            <tr>
                <th><i class="fa-solid fa-id-card"></i> Nombre</th>
                <td><?php echo htmlspecialchars($user['name']) ?></td>
            </tr>
            <tr>
                <th><i class="fa-solid fa-at"></i> Usuario</th>
                <td><?php echo htmlspecialchars($user['username']) ?></td>
            </tr>
            <tr>
                <th><i class="fa-solid fa-envelope"></i> Correo</th>
                <td><?php echo htmlspecialchars($user['email']) ?></td>
            </tr>
            <tr>
                <th><i class="fa-solid fa-phone"></i> Teléfono</th>
                <td><?php echo htmlspecialchars($user['phone']) ?></td>
            </tr>
            <tr>
                <th><i class="fa-solid fa-globe"></i> Sitio web</th>
                <td>
                    <a target="_blank" href="http://<?php echo htmlspecialchars($user['website']) ?>">
                        <i class="fa-solid fa-arrow-up-right-from-square fa-xs"></i>
                        <?php echo htmlspecialchars($user['website']) ?>
                    </a>
                </td>
            </tr>
            </tbody>
        </table>

    </div>
</div>

<?php include 'partials/footer.php' ?>
