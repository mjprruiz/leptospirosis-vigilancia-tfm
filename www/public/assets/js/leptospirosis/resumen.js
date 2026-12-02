(function waitForjQuery(cb) {
    if (typeof window.$ === 'function' && typeof window.jQuery === 'function') {
        cb();
    } else {
        setTimeout(function() {
            waitForjQuery(cb);
        }, 50);
    }
})(function() {
    $(function() {
        if (typeof feather !== 'undefined') {
            feather.replace();
        }

        const $diresa = $('#diresa');
        const $red    = $('#red');
        const $micro  = $('#microred');
        const $eess   = $('#establecimiento');

        function getGeoVal($el, name) {
            const v = $el.val();
            if (v) return v;
            const $hid = $('input[type="hidden"][name="' + name + '"]');
            return $hid.length ? $hid.val() : '';
        }

        function resetSelect($el, emptyLabel) {
            if ($el.attr('data-rbac-locked') === '1') return;
            $el.html('<option value="">' + emptyLabel + '</option>');
        }

        if ($diresa.length && $diresa.attr('data-rbac-locked') !== '1') {
            $diresa.on('change', function() {
                const codDiresa = $(this).val();
                resetSelect($red, 'Todas');
                resetSelect($micro, 'Todas');
                resetSelect($eess, 'Todos');
                if (!codDiresa) return;

                $.post(base_url + 'noti/cargarRedes', { codigo_diresa: codDiresa }, function(rows) {
                    (rows || []).forEach(function(r) {
                        $red.append(new Option(String(r.nombre || '').toUpperCase(), r.codigo));
                    });
                }, 'json');
            });
        }

        if ($red.length && $red.attr('data-rbac-locked') !== '1') {
            $red.on('change', function() {
                const codDiresa = getGeoVal($diresa, 'diresa');
                const codRed    = $(this).val();
                resetSelect($micro, 'Todas');
                resetSelect($eess, 'Todos');
                if (!codDiresa || !codRed) return;

                $.post(base_url + 'noti/cargarMicroredes', {
                    codigo_diresa: codDiresa,
                    codigo_red: codRed
                }, function(rows) {
                    (rows || []).forEach(function(m) {
                        $micro.append(new Option(String(m.nombre || '').toUpperCase(), m.codigo));
                    });
                }, 'json');
            });
        }

        if ($micro.length && $micro.attr('data-rbac-locked') !== '1') {
            $micro.on('change', function() {
                const codDiresa = getGeoVal($diresa, 'diresa');
                const codRed    = getGeoVal($red, 'red');
                const codMicro  = $(this).val();
                resetSelect($eess, 'Todos');
                if (!codDiresa || !codRed || !codMicro) return;

                $.post(base_url + 'noti/cargarEstablecimientos', {
                    codigo_diresa: codDiresa,
                    codigo_red: codRed,
                    codigo_microred: codMicro
                }, function(rows) {
                    (rows || []).forEach(function(e) {
                        $eess.append(new Option(String(e.raz_soc || '').toUpperCase(), e.cod_est));
                    });
                }, 'json');
            });
        }

        $('#formFiltros').on('submit', function(e) {
            e.preventDefault();
            filtrarTabla();
        });

        $(document).on('click', '.btnEditar', function() {
            var id = $(this).data('id');
            window.location.href = base_url + 'leptospirosis/editar/' + id;
        });

        filtrarTabla();
    });

    function filtrarTabla() {
        var formData = $('#formFiltros').serialize();

        $.ajax({
            url: base_url + 'leptospirosis/filtrar',
            type: 'POST',
            data: formData,
            beforeSend: function() {
                $('#tablaResultados').html(
                    '<div class="text-center py-4 text-muted small">Cargando fichas...</div>'
                );
            },
            success: function(response) {
                $('#tablaResultados').html(response);
                if (typeof feather !== 'undefined') {
                    feather.replace();
                }
            },
            error: function() {
                $('#tablaResultados').html(
                    '<div class="alert alert-danger">Error al cargar los datos</div>'
                );
            }
        });
    }

    window.limpiarFiltros = function() {
        $('#dni, #nombres, #apellido_paterno, #apellido_materno').val('');
        $('#tipo_documento').val('');
        $('#anio').val('');
        if ($('#diresa').attr('data-rbac-locked') !== '1') {
            $('#diresa').val('');
            $('#red').html('<option value="">Todas</option>');
            $('#microred').html('<option value="">Todas</option>');
            $('#establecimiento').html('<option value="">Todos</option>');
        } else {
            if ($('#red').attr('data-rbac-locked') !== '1') {
                $('#red').val('');
                if ($('#microred').attr('data-rbac-locked') !== '1') $('#microred').html('<option value="">Todas</option>');
                if ($('#establecimiento').attr('data-rbac-locked') !== '1') $('#establecimiento').html('<option value="">Todos</option>');
            } else if ($('#microred').attr('data-rbac-locked') !== '1') {
                $('#microred').val('');
                if ($('#establecimiento').attr('data-rbac-locked') !== '1') $('#establecimiento').html('<option value="">Todos</option>');
            } else if ($('#establecimiento').attr('data-rbac-locked') !== '1') {
                $('#establecimiento').val('');
            }
        }
        filtrarTabla();
    };
});
