<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="Sistema de Vigilancia Epidemiológica de Leptospirosis - TFM">
    <link rel="shortcut icon" href="<?php echo base_url('public/assets/img/logo.jpg') ?>" />
    <title><?php echo ($titulo ?? 'Sistema') . ' - ' . ($title ?? ':: Leptospirosis ::'); ?></title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">

    <script src="<?php echo base_url('public/assets/js/jquery-3.3.1.js') ?>"></script>
    <link rel="stylesheet" href="<?php echo site_url('public/assets/js/jquery-ui.css'); ?>">
    <link href="<?php echo site_url('public/assets/css/font-awesome.min.css'); ?>" rel="stylesheet">
    <link href="<?php echo base_url('public/assets/js/dataTables/datatables.min.css'); ?>" rel="stylesheet" />
    <link href="<?php echo base_url('public/assets/css/light.css'); ?>" rel="stylesheet">
    <link href="<?php echo base_url('public/assets/css/General.css'); ?>" rel="stylesheet">
    <script src="<?php echo site_url('public/assets/js/jquery-ui.js'); ?>"></script>

    <link href="<?php echo site_url('public/assets/fileinput/css/fileinput.min.css'); ?>" rel="stylesheet">
    <script src="<?php echo site_url('public/assets/fileinput/js/fileinput.js'); ?>"></script>

    <script src="<?php echo base_url('public/assets/js/switchery/switchery.js') ?>"></script>
    <link href="<?php echo site_url('public/assets/js/switchery/switchery.css'); ?>" rel="stylesheet">
    <script src="<?php echo site_url('public/assets/highcharts2/highcharts.js'); ?>"></script>
</head>

<script type="text/javascript">
var base_url = "<?php print base_url(); ?>";
var site_url = "<?php print site_url(); ?>";
</script>

<body>
    <?php
    $formatNombre = function($raw) {
        if (empty($raw)) return 'Usuario';
        if (strpos($raw, 'Ã') !== false) {
            $fixed = @mb_convert_encoding($raw, 'ISO-8859-1', 'UTF-8');
            if ($fixed && mb_check_encoding($fixed, 'UTF-8')) {
                $raw = $fixed;
            }
        }
        if ($raw === mb_strtoupper($raw, 'UTF-8')) {
            $raw = mb_convert_case($raw, MB_CASE_TITLE, 'UTF-8');
        }
        $raw = str_ireplace(['C.s.', 'Cdc'], ['C.S.', 'CDC'], $raw);
        return htmlspecialchars($raw, ENT_QUOTES, 'UTF-8');
    };
    ?>
    <div class="wrapper">
        <nav id="sidebar" class="sidebar js-sidebar">
            <div class="sidebar-content js-simplebar">
                <a class="sidebar-brand d-flex align-items-center" href="<?php echo site_url('leptospirosis/resumen') ?>">
                    <span class="align-middle" style="font-size: 20px;">
                        <span class="text-primary fw-bold">LEPTO</span>-VIGILANCIA
                    </span>
                </a>

                <div class="sidebar-user p-3 border-bottom text-muted small" style="background: rgba(255,255,255,0.03);">
                    <div class="fw-bold text-white"><?php echo $formatNombre(session("nombres")); ?></div>
                    <div class="text-info"><?php echo session('nivelUsuario') ?: 'Nivel Central'; ?></div>
                </div>

                <ul class="sidebar-nav pt-2">
                    <li class="sidebar-header text-uppercase" style="font-size: 11px; letter-spacing: 0.5px;">
                        Módulo de Leptospirosis
                    </li>

                    <li class="sidebar-item">
                        <a class="sidebar-link" href="<?php echo site_url('leptospirosis/resumen') ?>">
                            <i class="align-middle" data-feather="list"></i> 
                            <span class="align-middle">Bandeja de Fichas</span>
                        </a>
                    </li>

                    <li class="sidebar-item">
                        <a class="sidebar-link" href="<?php echo site_url('noti/casosNotificados') ?>">
                            <i class="align-middle" data-feather="user-plus"></i> 
                            <span class="align-middle">Casos Notificados (NotiWeb)</span>
                        </a>
                    </li>

                    <?php if (tienePermiso('descargar')): ?>
                    <li class="sidebar-item">
                        <a class="sidebar-link" href="<?php echo site_url('leptospirosis/descargas') ?>">
                            <i class="align-middle" data-feather="download-cloud"></i> 
                            <span class="align-middle">Descarga de Base de Datos</span>
                        </a>
                    </li>
                    <?php endif; ?>

                    <?php if ((int) session('nivel') === 1): ?>
                    <li class="sidebar-header text-uppercase mt-3" style="font-size: 11px; letter-spacing: 0.5px;">
                        Administración
                    </li>

                    <li class="sidebar-item">
                        <a class="sidebar-link" href="<?php echo site_url('leptospirosis/mapper') ?>">
                            <i class="align-middle" data-feather="sliders"></i> 
                            <span class="align-middle">Mapeador Ficha PDF</span>
                        </a>
                    </li>
                    <?php endif; ?>

                    <li class="sidebar-header text-uppercase mt-3" style="font-size: 11px; letter-spacing: 0.5px;">
                        Sesión y Sistema
                    </li>

                    <li class="sidebar-item">
                        <a class="sidebar-link text-danger" href="<?php echo site_url('login/logout') ?>" id="logout2">
                            <i class="align-middle text-danger" data-feather="log-out"></i> 
                            <span class="align-middle">Cerrar Sesión</span>
                        </a>
                    </li>
                </ul>
            </div>
        </nav>

        <div class="main">
            <nav class="navbar navbar-expand navbar-light navbar-bg py-2">
                <a class="sidebar-toggle js-sidebar-toggle">
                    <i class="hamburger align-self-center"></i>
                </a>

                <div class="d-none d-md-flex align-items-center ms-3 px-3 py-1 rounded-pill" style="background:#eef4ff; border:1px solid #cfe0ff; font-size:0.8rem;">
                    <i data-feather="shield" class="text-primary me-2" style="width:14px;height:14px;"></i>
                    <span class="text-muted fw-semibold me-1">ÁMBITO:</span>
                    <span class="text-primary fw-bold"><?php echo session('nivelUsuario') ?: 'Nivel Central'; ?></span>
                    <?php if (session('diresa')): ?>
                        <span class="text-muted ms-2 ps-2 border-start">DIRESA <strong><?= session('diresa'); ?></strong></span>
                    <?php endif; ?>
                    <?php if (session('establec')): ?>
                        <span class="text-muted ms-2 ps-2 border-start">EESS <strong><?= session('establec'); ?></strong></span>
                    <?php endif; ?>
                </div>

                <div class="navbar-collapse collapse">
                    <ul class="navbar-nav navbar-align">
                        <li class="nav-item dropdown">
                            <a class="nav-icon dropdown-toggle d-inline-block d-sm-none" href="#" data-bs-toggle="dropdown">
                                <i class="align-middle" data-feather="settings"></i>
                            </a>

                            <a class="nav-link dropdown-toggle d-none d-sm-inline-block" href="#" data-bs-toggle="dropdown">
                                <img src="<?php echo base_url('public/assets/img/avatars/user2.png'); ?>"
                                    class="avatar img-fluid rounded me-1" alt="Usuario" /> 
                                <span class="text-dark fw-bold"><?php echo $formatNombre(session("nombres")); ?></span>
                            </a>
                            <div class="dropdown-menu dropdown-menu-end shadow">
                                <div class="dropdown-header text-muted small">
                                    Rol: <strong><?php echo session('nivelUsuario') ?: 'Administrador'; ?></strong>
                                </div>
                                <div class="dropdown-divider"></div>
                                <a class="dropdown-item text-danger" href="<?php echo site_url('login/logout') ?>" id="logout">
                                    <i class="align-middle me-1 text-danger" data-feather="power"></i> Cerrar Sesión
                                </a>
                            </div>
                        </li>
                    </ul>
                </div>
            </nav>

            <main class="content" style="padding: 1rem 1.5rem 1.25rem;">
                <div class="container-fluid p-0">
                    <?php include $page_name; ?>
                </div>
            </main>

            <footer class="footer py-2">
                <div class="container-fluid">
                    <div class="row text-muted">
                        <div class="col-12 text-start">
                            <p class="mb-0 small">
                                <strong>Vigilancia Epidemiológica de Leptospirosis</strong> &copy; <?= date('Y'); ?>
                            </p>
                        </div>
                    </div>
                </div>
            </footer>
        </div>
    </div>

    <script type="text/javascript" src="<?php echo base_url('public/assets/js/sweetalert2.all.min.js') ?>"></script>
    <script type="text/javascript" src="<?php echo base_url('public/assets/js/dataTables/datatables.min.js') ?>"></script>
    <script src="<?php echo base_url('public/assets/js/app.js'); ?>"></script>
    <script src="<?php echo base_url('public/assets/js/canvas2image.js') ?>"></script>
    <script src="<?php echo base_url('public/assets/js/html2canvas.min.js') ?>"></script>

    <?php
    if (session('success') != '') {
        $mensaje = session('success');
        echo "<script>Swal.fire({icon: 'success', title: 'Éxito', text: " . json_encode($mensaje) . "});</script>";
    }
    if (session('error') != '') {
        $mensaje = session('error');
        echo "<script>Swal.fire({icon: 'error', title: 'Error', text: " . json_encode($mensaje) . "});</script>";
    }
    ?>

    <script>
    document.addEventListener("DOMContentLoaded", function() {
        document.querySelectorAll('.sidebar-item').forEach(li => li.classList.remove('active'));
        const options = document.querySelectorAll(".sidebar-link");
        const currentHref = window.location.href.split('?')[0].replace(/\/$/, '');
        let bestMatch = null;
        let bestLen = 0;

        for (const option of options) {
            const href = option.getAttribute("href");
            if (!href || href === '#') continue;
            const cleanHref = href.split('?')[0].replace(/\/$/, '');
            if (currentHref === cleanHref || currentHref.startsWith(cleanHref + '/')) {
                if (cleanHref.length > bestLen) {
                    bestLen = cleanHref.length;
                    bestMatch = option;
                }
            }
        }
        if (bestMatch) {
            $(bestMatch).parents('li').addClass("active");
        }
    });
    </script>
</body>
</html>
