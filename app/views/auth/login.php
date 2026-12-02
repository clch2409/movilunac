<div class="login-contenedor">
    <div class="login-tarjeta">
        <div class="login-cabecera">
            <img class="login-imagen" src="<?= BASE_URL ?>/img/logo.png" alt="Logo"/>
        </div>

        <div class="login-cuerpo">
            <?php if (!empty($_SESSION['mensaje_error'])): ?>
                <div class="login-alerta-error">
                    <?= htmlspecialchars($_SESSION['mensaje_error']) ?>
                </div>
            <?php endif; ?>
            <form action="<?= BASE_URL ?>/index.php?c=auth&a=validar" method="POST" autocomplete="off">
                <div class="login-grupo">
                    <label for="email" class="login-etiqueta">Correo electrónico</label>
                    <input
                        type="email"
                        id="email"
                        name="nombreUsuario"
                        class="login-input"
                        placeholder="usuario@movilunac.pe"
                        value="<?= htmlspecialchars($nombreUsuario ?? '') ?>"
                        required
                        autofocus
                    >
                </div>

                <div class="login-grupo">
                    <label for="password" class="login-etiqueta">Contraseña</label>
                    <input
                        type="password"
                        id="password"
                        name="contrasena"
                        class="login-input"
                        placeholder="••••••••"
                        required
                    >
                </div>

                <button type="submit" class="login-boton">Iniciar sesión</button>
            </form>
        </div>
    </div>
</div>