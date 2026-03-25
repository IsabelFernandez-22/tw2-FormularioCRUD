<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">

<style>
    :root {
        --primary:  #6c47ff;
        --success:  #22c55e;
        --dark:     #0f0f1a;
        --surface:  #f4f4f8;
        --border:   #e2e2ee;
        --text:     #1a1a2e;
        --muted:    #7c7c9a;
        --error:    #ef4444;
    }
    body { background: var(--surface); font-family: 'DM Sans', sans-serif; }

    .form-wrapper {
        max-width: 640px;
        margin: 40px auto;
        padding: 0 16px;
    }

    .form-card {
        background: #fff;
        border-radius: 20px;
        box-shadow: 0 4px 30px rgba(108,71,255,0.10);
        overflow: hidden;
        border: 1px solid var(--border);
    }

    .form-card-header {
        background: linear-gradient(135deg, #0f0f1a 0%, #1e1040 100%);
        padding: 24px 32px;
    }
    .form-card-header h3 {
        font-family: 'Syne', sans-serif;
        font-size: 1.3rem;
        font-weight: 700;
        color: #fff;
        margin: 0;
        letter-spacing: -0.3px;
    }
    .form-card-header h3 i { color: #6c47ff; margin-right: 8px; }

    .form-card-body { padding: 32px; }

    .field-group {
        margin-bottom: 20px;
    }
    .field-group label {
        display: flex;
        align-items: center;
        gap: 7px;
        font-size: 0.82rem;
        font-weight: 600;
        color: var(--muted);
        text-transform: uppercase;
        letter-spacing: 0.7px;
        margin-bottom: 7px;
    }
    .field-group label i { color: var(--primary); font-size: 0.85rem; }

    .field-group input[type="text"],
    .field-group input[type="email"],
    .field-group input[type="tel"],
    .field-group input[type="url"],
    .field-group input:not([type="file"]) {
        width: 100%;
        padding: 11px 16px;
        border: 1.5px solid var(--border);
        border-radius: 10px;
        font-family: 'DM Sans', sans-serif;
        font-size: 0.92rem;
        color: var(--text);
        background: #fafafa;
        transition: border-color 0.2s, box-shadow 0.2s;
        outline: none;
        box-sizing: border-box;
    }
    .field-group input:not([type="file"]):focus {
        border-color: var(--primary);
        box-shadow: 0 0 0 3px rgba(108,71,255,0.12);
        background: #fff;
    }
    .field-group input.is-invalid {
        border-color: var(--error) !important;
        box-shadow: 0 0 0 3px rgba(239,68,68,0.10) !important;
    }
    .field-error {
        color: var(--error);
        font-size: 0.78rem;
        margin-top: 5px;
        display: flex;
        align-items: center;
        gap: 4px;
    }

    .file-input-wrapper {
        position: relative;
    }
    .file-input-wrapper input[type="file"] {
        padding: 9px 14px;
        border: 1.5px dashed var(--border);
        border-radius: 10px;
        width: 100%;
        background: #fafafa;
        font-family: 'DM Sans', sans-serif;
        font-size: 0.88rem;
        color: var(--muted);
        cursor: pointer;
        box-sizing: border-box;
    }
    .file-input-wrapper input[type="file"]:hover {
        border-color: var(--primary);
        background: #f0eeff;
    }

    .form-divider {
        height: 1px;
        background: var(--border);
        margin: 24px 0;
    }

    .btn-submit {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: linear-gradient(135deg, #6c47ff, #9b72ff);
        color: #fff;
        border: none;
        border-radius: 50px;
        padding: 12px 32px;
        font-family: 'Syne', sans-serif;
        font-size: 0.95rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.22s ease;
        box-shadow: 0 4px 16px rgba(108,71,255,0.35);
        letter-spacing: 0.3px;
    }
    .btn-submit:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 24px rgba(108,71,255,0.45);
    }
    .btn-submit:active { transform: translateY(0); }

    .btn-back {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        background: transparent;
        color: var(--muted);
        border: 1.5px solid var(--border);
        border-radius: 50px;
        padding: 11px 22px;
        font-family: 'DM Sans', sans-serif;
        font-size: 0.88rem;
        font-weight: 500;
        cursor: pointer;
        text-decoration: none;
        transition: all 0.2s;
        margin-right: 10px;
    }
    .btn-back:hover {
        border-color: var(--muted);
        color: var(--text);
        text-decoration: none;
    }
</style>

<div class="form-wrapper">
    <div class="form-card">
        <div class="form-card-header">
            <h3>
                <?php if ($user['id']): ?>
                    <i class="fa-solid fa-user-pen"></i> Editar usuario — <?php echo htmlspecialchars($user['name']) ?>
                <?php else: ?>
                    <i class="fa-solid fa-user-plus"></i> Crear nuevo usuario
                <?php endif ?>
            </h3>
        </div>
        <div class="form-card-body">
            <form method="POST" enctype="multipart/form-data" action="">

                <div class="field-group">
                    <label><i class="fa-solid fa-id-card"></i> Nombre completo</label>
                    <input name="name" value="<?php echo htmlspecialchars($user['name']) ?>"
                           class="<?php echo $errors['name'] ? 'is-invalid' : '' ?>"
                           placeholder="Ej: María García">
                    <?php if ($errors['name']): ?>
                        <div class="field-error"><i class="fa-solid fa-circle-exclamation"></i> <?php echo $errors['name'] ?></div>
                    <?php endif ?>
                </div>

                <div class="field-group">
                    <label><i class="fa-solid fa-at"></i> Usuario</label>
                    <input name="username" value="<?php echo htmlspecialchars($user['username']) ?>"
                           class="<?php echo $errors['username'] ? 'is-invalid' : '' ?>"
                           placeholder="Ej: mgarcia">
                    <?php if ($errors['username']): ?>
                        <div class="field-error"><i class="fa-solid fa-circle-exclamation"></i> <?php echo $errors['username'] ?></div>
                    <?php endif ?>
                </div>

                <div class="field-group">
                    <label><i class="fa-solid fa-envelope"></i> Correo electrónico</label>
                    <input name="email" value="<?php echo htmlspecialchars($user['email']) ?>"
                           class="<?php echo $errors['email'] ? 'is-invalid' : '' ?>"
                           placeholder="correo@ejemplo.com">
                    <?php if ($errors['email']): ?>
                        <div class="field-error"><i class="fa-solid fa-circle-exclamation"></i> <?php echo $errors['email'] ?></div>
                    <?php endif ?>
                </div>

                <div class="field-group">
                    <label><i class="fa-solid fa-phone"></i> Teléfono</label>
                    <input name="phone" value="<?php echo htmlspecialchars($user['phone']) ?>"
                           class="<?php echo $errors['phone'] ? 'is-invalid' : '' ?>"
                           placeholder="+591 70000000">
                    <?php if ($errors['phone']): ?>
                        <div class="field-error"><i class="fa-solid fa-circle-exclamation"></i> <?php echo $errors['phone'] ?></div>
                    <?php endif ?>
                </div>

                <div class="field-group">
                    <label><i class="fa-solid fa-globe"></i> Sitio web</label>
                    <input name="website" value="<?php echo htmlspecialchars($user['website']) ?>"
                           class="<?php echo $errors['website'] ? 'is-invalid' : '' ?>"
                           placeholder="www.ejemplo.com">
                    <?php if ($errors['website']): ?>
                        <div class="field-error"><i class="fa-solid fa-circle-exclamation"></i> <?php echo $errors['website'] ?></div>
                    <?php endif ?>
                </div>

                <div class="field-group">
                    <label><i class="fa-solid fa-image"></i> Foto de perfil</label>
                    <div class="file-input-wrapper">
                        <input name="picture" type="file" accept="image/*">
                    </div>
                </div>

                <div class="form-divider"></div>

                <div>
                    <a class="btn-back" href="index.php">
                        <i class="fa-solid fa-arrow-left"></i> Cancelar
                    </a>
                    <button type="submit" class="btn-submit">
                        <i class="fa-solid fa-floppy-disk"></i> Guardar cambios
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>
