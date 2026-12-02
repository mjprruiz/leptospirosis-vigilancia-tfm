<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Leptospirosis - Iniciar Sesión</title>
    <link rel="shortcut icon" href="<?= base_url('public/assets/img/logo.jpg') ?>" />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="<?= base_url('public/assets/css/light.css'); ?>" rel="stylesheet">
    <link href="<?= base_url('public/assets/css/font-awesome.min.css'); ?>" rel="stylesheet">
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            background-color: #f3f4f6;
            color: #1f2937;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            overflow-x: hidden;
        }

        /* Banner superior MODO TEST idéntico al institucional */
        .top-test-banner {
            width: 100%;
            flex-shrink: 0;
            background: repeating-linear-gradient(
                -45deg,
                #f24b2e,
                #f24b2e 14px,
                #db3619 14px,
                #db3619 28px
            );
            color: #ffffff;
            font-weight: 800;
            font-size: 13px;
            letter-spacing: 1.5px;
            text-align: center;
            padding: 7px 0;
            text-transform: uppercase;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            z-index: 100;
        }

        /* Contenedor principal dividido en dos columnas */
        .login-wrapper {
            display: flex;
            flex: 1;
            min-height: calc(100vh - 35px);
        }

        /* Columna Izquierda: Azul institucional con ilustración */
        .panel-left {
            flex: 1;
            background: linear-gradient(145deg, #1d61f2 0%, #154ec5 100%);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 40px;
            text-align: center;
            color: #ffffff;
            position: relative;
        }
        .panel-left::before {
            content: "";
            position: absolute;
            top: 40px;
            left: 40px;
            width: 120px;
            height: 120px;
            border: 2px solid rgba(255, 255, 255, 0.1);
            border-radius: 8px;
            pointer-events: none;
        }
        .panel-left .hero-img {
            max-width: 250px;
            width: 80%;
            height: auto;
            margin-bottom: 25px;
            filter: drop-shadow(0 12px 24px rgba(0, 0, 0, 0.15));
        }
        .panel-left h1 {
            font-size: 32px;
            font-weight: 700;
            margin-bottom: 14px;
            letter-spacing: -0.5px;
            color: #ffffff;
        }
        .panel-left p {
            font-size: 14px;
            line-height: 1.6;
            max-width: 400px;
            opacity: 0.92;
            margin: 0 auto;
        }
        .panel-left .version-tag {
            position: absolute;
            bottom: 20px;
            font-size: 11px;
            opacity: 0.45;
            letter-spacing: 0.5px;
        }

        /* Columna Derecha: Formulario de inicio de sesión */
        .panel-right {
            flex: 1.15;
            background: #ffffff;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 20px 48px;
            position: relative;
        }

        .header-logos {
            display: flex;
            justify-content: flex-end;
            align-items: center;
            width: 100%;
        }
        .header-logos img {
            height: 34px;
            object-fit: contain;
        }

        .form-container {
            width: 100%;
            max-width: 400px;
            margin: auto;
            padding: 8px 0;
        }

        .form-title {
            font-size: 30px;
            font-weight: 700;
            color: #111827;
            text-align: center;
            margin-bottom: 4px;
            letter-spacing: -0.5px;
        }
        .form-subtitle {
            font-size: 14px;
            color: #6b7280;
            text-align: center;
            margin-bottom: 18px;
        }

        .form-group {
            margin-bottom: 14px;
        }
        .form-label {
            display: block;
            font-size: 13px;
            font-weight: 500;
            color: #374151;
            margin-bottom: 7px;
        }
        .form-control-custom {
            width: 100%;
            height: 44px;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            padding: 10px 14px;
            font-size: 14px;
            color: #111827;
            background-color: #ffffff;
            transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
        }
        .form-control-custom:focus {
            outline: none;
            border-color: #1d61f2;
            box-shadow: 0 0 0 3px rgba(29, 97, 242, 0.15);
        }

        .input-password-wrapper {
            position: relative;
            display: flex;
        }
        .input-password-wrapper .form-control-custom {
            padding-right: 44px;
        }
        .btn-toggle-pwd {
            position: absolute;
            right: 0;
            top: 0;
            height: 100%;
            width: 44px;
            background: transparent;
            border: none;
            color: #9ca3af;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 15px;
        }
        .btn-toggle-pwd:hover {
            color: #4b5563;
        }

        .btn-submit {
            width: 100%;
            height: 44px;
            background: #1d61f2;
            color: #ffffff;
            border: none;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.15s ease-in-out;
            margin-top: 8px;
        }
        .btn-submit:hover {
            background: #154ec5;
        }

        .links-container {
            margin-top: 14px;
            text-align: center;
            font-size: 13px;
            line-height: 1.65;
            color: #4b5563;
        }
        .links-container a {
            color: #1d61f2;
            text-decoration: none;
            font-weight: 500;
        }
        .links-container a:hover {
            text-decoration: underline;
        }

        /* Selector compacto de cuentas de prueba para todos los niveles */
        .test-accounts-panel {
            background: #f9fafb;
            border: 1px dashed #d1d5db;
            border-radius: 8px;
            padding: 10px 12px;
            margin-top: 14px;
            font-size: 12px;
        }
        .test-accounts-label {
            display: flex;
            align-items: center;
            gap: 6px;
            font-weight: 600;
            color: #374151;
            margin-bottom: 6px;
        }
        .demo-account-select {
            width: 100%;
            padding: 8px 10px;
            font-size: 12.5px;
            color: #1f2937;
            background-color: #ffffff;
            border: 1px solid #d1d5db;
            border-radius: 6px;
            outline: none;
            cursor: pointer;
            transition: border-color 0.2s, box-shadow 0.2s;
        }
        .demo-account-select:focus {
            border-color: #1d61f2;
            box-shadow: 0 0 0 3px rgba(29, 97, 242, 0.12);
        }

        @media (max-width: 860px) {
            .login-wrapper {
                flex-direction: column;
            }
            .panel-left {
                padding: 40px 20px;
            }
            .panel-right {
                padding: 30px 20px;
            }
        }
    </style>
</head>
<body>

    <!-- Barra superior Modo Test -->
    <div class="top-test-banner">
        MODO TEST
    </div>

    <!-- Contenedor general en dos paneles -->
    <div class="login-wrapper">

        <!-- Panel Izquierdo Azul -->
        <div class="panel-left">
            <img class="hero-img" src="<?= base_url('public/iconos/login.png') ?>" alt="Ilustración Leptospirosis">
            <h1>Bienvenido</h1>
            <p>Accede seguro y fácilmente a todas tus aplicaciones con un solo inicio de sesión y protege tus datos con nuestra sólida seguridad.</p>
            <div class="version-tag">v 2.8.0</div>
        </div>

        <!-- Panel Derecho Blanco -->
        <div class="panel-right">
            <!-- Logos institucionales MINSA / CDC -->
            <div class="header-logos">
                <img src="<?= base_url('public/assets/img/logo.jpg') ?>" alt="Gobierno del Perú - MINSA - CDC">
            </div>

            <!-- Formulario Centrado -->
            <div class="form-container">
                <h2 class="form-title">Leptospirosis</h2>
                <p class="form-subtitle">Inicia sesión con tus credenciales</p>

                <?php if (session()->getFlashdata('error')): ?>
                    <div class="alert alert-danger py-2 px-3 mb-3 small" style="border-radius: 8px;">
                        <i class="fa fa-exclamation-circle me-1"></i> <?= session()->getFlashdata('error'); ?>
                    </div>
                <?php endif; ?>

                <form id="loginForm" action="<?= site_url('login/autenticar'); ?>" method="post">
                    <div class="form-group">
                        <label for="usuario" class="form-label">Usuario</label>
                        <input type="text" class="form-control-custom" id="usuario" name="usuario" placeholder="" value="admin" required autofocus autocomplete="username">
                    </div>

                    <div class="form-group">
                        <label for="password" class="form-label">Contraseña</label>
                        <div class="input-password-wrapper">
                            <input type="password" class="form-control-custom" id="password" name="password" placeholder="" value="123456" required autocomplete="current-password">
                            <button type="button" class="btn-toggle-pwd" id="togglePasswordBtn" title="Mostrar / ocultar contraseña">
                                <i class="fa fa-eye" id="togglePasswordIcon"></i>
                            </button>
                        </div>
                    </div>

                    <button type="submit" class="btn-submit">
                        Ingresar
                    </button>
                </form>

                <div class="links-container">
                    <div>¿Olvidaste tu contraseña? <a href="javascript:void(0)" onclick="alert('Contacte con el administrador del sistema.')">Click aquí</a></div>
                    <div>¿Aún no tienes cuenta? <a href="javascript:void(0)" onclick="alert('El registro de usuarios lo gestiona epidemiología central.')">Registrarse aquí</a></div>
                </div>

                <!-- Selector rápido de cuentas de prueba por nivel de vigilancia -->
                <div class="test-accounts-panel">
                    <label for="demoAccountSelect" class="test-accounts-label">
                        <i class="fa fa-users text-primary"></i>
                        <span>Perfil de prueba (Contraseña: <strong>123456</strong>)</span>
                    </label>
                    <select id="demoAccountSelect" class="demo-account-select" aria-label="Seleccionar perfil de prueba">
                        <option value="admin" selected>Nivel Central / Nacional — admin</option>
                        <option value="nacional">Nivel Central Alterno — nacional</option>
                        <option value="diresa">GERESA Loreto (Región 08) — diresa</option>
                        <option value="red">Red Maynas (Red 01) — red</option>
                        <option value="microred">Microred Iquitos Sur (MR 01) — microred</option>
                        <option value="belen">C.S. Belén (Establecimiento - 3 casos) — belen</option>
                    </select>
                </div>

            </div>

            <!-- Espacio inferior vacío para mantener el formulario perfectamente centrado -->
            <div></div>
        </div>

    </div>

    <script>
        // Alternar visibilidad de contraseña
        const toggleBtn = document.getElementById('togglePasswordBtn');
        const pwdInput = document.getElementById('password');
        const pwdIcon = document.getElementById('togglePasswordIcon');

        toggleBtn.addEventListener('click', function () {
            if (pwdInput.type === 'password') {
                pwdInput.type = 'text';
                pwdIcon.classList.remove('fa-eye');
                pwdIcon.classList.add('fa-eye-slash');
            } else {
                pwdInput.type = 'password';
                pwdIcon.classList.remove('fa-eye-slash');
                pwdIcon.classList.add('fa-eye');
            }
        });

        // Relleno automático de credenciales al seleccionar un perfil de prueba
        document.getElementById('demoAccountSelect').addEventListener('change', function () {
            if (!this.value) {
                return;
            }
            document.getElementById('usuario').value = this.value;
            document.getElementById('password').value = '123456';
        });
    </script>
</body>
</html>
