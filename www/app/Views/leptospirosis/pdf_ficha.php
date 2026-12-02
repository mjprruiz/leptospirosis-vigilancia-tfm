<?php
$s = static fn($v) => htmlspecialchars(trim((string)($v ?? '')), ENT_QUOTES, 'UTF-8');
$fecha = static function ($v) {
    if (!$v || $v === '0000-00-00' || str_starts_with((string)$v, '0000')) return '';
    $t = strtotime((string)$v);
    return $t ? date('d/m/Y', $t) : '';
};
$siNo = static function ($v) {
    if ($v === 1 || $v === '1' || $v === true || strtoupper((string)$v) === 'SI') return 'Sí';
    if ($v === 0 || $v === '0' || $v === false || strtoupper((string)$v) === 'NO') return 'No';
    return '';
};
$resultado = static function ($v) {
    $map = ['I'=>'Indeterminado','R'=>'Reactivo','NR'=>'No reactivo','P'=>'Positivo','N'=>'Negativo','PR'=>'Pendiente de resultado'];
    return $map[strtoupper(trim((string)$v))] ?? trim((string)$v);
};
$clasificacion = static function ($v) {
    $map = ['P'=>'Probable','C'=>'Confirmado','D'=>'Descartado','1'=>'Probable','2'=>'Confirmado','3'=>'Descartado'];
    return $map[strtoupper(trim((string)$v))] ?? trim((string)$v);
};
$checkClas = static function ($valorGuardado, $opcion) {
    $val = strtoupper(trim((string)($valorGuardado ?? '')));
    if ($opcion === 'P' && ($val === 'P' || $val === '1' || $val === 'PROBABLE')) return '✓';
    if ($opcion === 'C' && ($val === 'C' || $val === '2' || $val === 'CONFIRMADO')) return '✓';
    if ($opcion === 'D' && ($val === 'D' || $val === '3' || $val === 'DESCARTADO')) return '✓';
    return '';
};
$lista = static fn($items, $campo = 'descripcion') => implode(', ', array_values(array_filter(array_map(
    static fn($item) => trim((string)($item[$campo] ?? '')), $items
))));
$f = $ficha;
$nombresSintoma = [
    1=>'Fiebre > 38 °C',44=>'Cefalea leve',45=>'Dolor de pantorrillas leve',46=>'Dolor lumbar leve',
    47=>'Dolor abdominal leve',19=>'Vómitos',16=>'Diarrea',4=>'Astenia',11=>'Tos',7=>'Escalofríos',
    38=>'Inyección conjuntival',39=>'Fotofobia',37=>'Otros',48=>'Cefalea intensa',49=>'Dolor de pantorrillas intensa',
    50=>'Dolor lumbar intenso',51=>'Dolor abdominal intenso',30=>'Ictericia',12=>'Dificultad respiratoria',
    52=>'Tos con rasgos de sangre',40=>'Dolor torácico',41=>'Hipotensión',28=>'Alteración cardiaca',
    42=>'Signos de shock',43=>'Hemorragia',27=>'Oliguria o anuria',36=>'Trastorno del sensorio',35=>'Rigidez de nuca'
];
$listaSintomas = static function ($items) use ($nombresSintoma) {
    return implode(', ', array_map(static fn($x) => $nombresSintoma[(int)($x['id_sintoma'] ?? 0)] ?? ($x['descripcion'] ?? ''), $items));
};
$idsClinicos = [1,44,45,46,47,19,16,4,11,7,38,39,37];
$idsAlarma = [48,49,50,51,30,12,52,40,41,28,42,43,27,36,35];
$sintomasClinicos = array_values(array_filter($sintomas ?? [], static fn($x) => !empty($x['eval_1']) && in_array((int)($x['id_sintoma'] ?? 0), $idsClinicos, true)));
$signosAlarma = array_values(array_filter($sintomas ?? [], static fn($x) => !empty($x['eval_1']) && in_array((int)($x['id_sintoma'] ?? 0), $idsAlarma, true)));
$sintomasMarcados = [];
foreach (($sintomas ?? []) as $sintoma) {
    if (!empty($sintoma['eval_1'])) $sintomasMarcados[(int)($sintoma['id_sintoma'] ?? 0)] = true;
}
$otrosSintomas = $lista(array_values(array_filter($sintomas ?? [], static fn($x) => !empty($x['otro_sintoma']))), 'otro_sintoma');
$resultadosNumero = [];
foreach (($resultados ?? []) as $r) $resultadosNumero[(int)($r['nro_muestra'] ?? 0)] = $r;
$r1 = $resultadosNumero[1] ?? [];
$r2 = $resultadosNumero[2] ?? [];
$fechaMuestraGeneral = $muestras[0]['fecha_muestra'] ?? '';
$institucion = $f['nom_institucion'] ?? '';
$subsistemas = ['1'=>'Definición de caso probable','2'=>'Vigilancia de febriles','A'=>'Definición de caso probable','B'=>'Vigilancia de febriles'];
?>
<!doctype html>
<html lang="es">
<head>
<meta charset="utf-8">
<title>Ficha de Leptospirosis - <?= $s($f['nro_documento'] ?? '') ?></title>
<style>
*{box-sizing:border-box}html,body{margin:0;padding:0}body{font-family:Arial,Helvetica,sans-serif;font-size:8.4pt;color:#111;background:#e7e7e7}.barra{position:sticky;top:0;z-index:20;background:#fff;border-bottom:1px solid #ddd;box-shadow:0 2px 8px #0002;padding:12px}.barra-in,.ficha{width:210mm;margin:auto}.barra-in{display:flex;justify-content:space-between;align-items:center}.titulo-ui{font-size:12pt;font-weight:700}.sub-ui{font-size:8pt;color:#64748b}.acciones{display:flex;gap:8px}.btn{border:0;border-radius:7px;padding:9px 15px;font-weight:700;cursor:pointer}.cerrar{background:#edf2f7;color:#475569}.imprimir{background:#197149;color:white}.ficha{background:#fff;min-height:297mm;margin-top:12px;margin-bottom:18px;padding:7mm 9mm;border:1px solid #ccc}.encabezado{display:flex;align-items:center;border:1px solid #000;min-height:16mm}.marca{width:43mm;padding:4px 6px;border-right:1px solid #000;font-size:7pt;line-height:1.2}.marca strong{font-size:8pt}.titulo{flex:1;text-align:center;font-size:10pt;font-weight:700;padding:4px}.sec{border:1px solid #000;border-top:0;background:#bfc3c7;font-size:8pt;font-weight:700;padding:3px 4px;text-transform:uppercase;-webkit-print-color-adjust:exact;print-color-adjust:exact}.sec.primera{border-top:1px solid #000;margin-top:3px}.fila{display:flex;border:1px solid #000;border-top:0;min-height:17px}.campo{flex:1;min-width:0;padding:2px 4px;border-right:1px solid #000;overflow-wrap:anywhere}.campo:last-child{border-right:0}.etq{font-weight:700;font-size:7.7pt}.valor{text-transform:uppercase}.nota{font-size:7pt;color:#444}.opciones{display:flex;gap:10px;flex-wrap:wrap}.tabla{width:100%;border-collapse:collapse;table-layout:fixed}.tabla th,.tabla td{border:1px solid #000;padding:2px 3px;font-size:7.5pt;overflow-wrap:anywhere}.tabla th{background:#eee}.mat-tabla td{height:20px;vertical-align:middle}.sin-borde-top{border-top:0}.bloque{break-inside:auto}.mini{font-size:7pt}.dos{display:grid;grid-template-columns:1fr 1fr;border:1px solid #000;border-top:0}.dos>div{padding:4px;border-right:1px solid #000;min-width:0}.dos>div:last-child{border-right:0}.lista-casillas{display:grid;grid-template-columns:1fr 1fr;gap:2px 8px;margin-top:3px}.casilla-item{display:flex;align-items:flex-start;gap:3px;font-size:7.5pt}.casilla{display:inline-block;width:10px;height:10px;line-height:9px;border:1px solid #000;text-align:center;font-weight:bold;font-size:8pt;flex:0 0 10px}.resultado-linea{display:grid;grid-template-columns:1fr 1fr;gap:3px;margin-top:2px}.pie{font-size:6.5pt;margin-top:5px;text-align:justify}.firma{height:17mm}.obs{min-height:18mm}.texto-largo{white-space:normal;text-transform:none}.w2{flex:2}.w3{flex:3}
@media print{body{background:#fff;-webkit-print-color-adjust:exact;print-color-adjust:exact}.barra{display:none!important}.ficha{margin:0;border:0;padding:6mm 9mm;width:210mm;min-height:0}@page{size:A4 portrait;margin:0}.sec{break-after:avoid}.fila,.tabla tr{break-inside:avoid}.salto{display:none!important}}
</style>
</head>
<body>
<div class="barra"><div class="barra-in"><div><div class="titulo-ui">Impresión de Ficha de Leptospirosis</div><div class="sub-ui">Paciente: <?= $s(trim(($f['nombres'] ?? '').' '.($f['apellido_paterno'] ?? ''))) ?> · DNI: <?= $s($f['nro_documento'] ?? '') ?></div></div><div class="acciones"><button class="btn cerrar" onclick="window.close()">Cerrar</button><button class="btn imprimir" onclick="window.print()">Imprimir / Guardar PDF</button></div></div></div>
<main class="ficha">
  <header class="encabezado"><div class="marca"><strong>MINSA · CDC PERÚ</strong><br>Centro Nacional de Epidemiología, Prevención y Control de Enfermedades</div><div class="titulo">FICHA DE INVESTIGACIÓN CLÍNICO-EPIDEMIOLÓGICA DE LEPTOSPIROSIS HUMANA</div></header>

  <div class="sec primera">I. Subsistema de vigilancia (elegir la que corresponda)</div>
  <div class="fila"><div class="campo"><span class="etq">Subsistema:</span> <span class="valor"><?= $s($subsistemas[strtoupper((string)($f['subsistema_vigilancia'] ?? ''))] ?? ($f['subsistema_vigilancia'] ?? '')) ?></span></div></div>

  <div class="sec">II. Datos generales</div>
  <div class="fila"><div class="campo"><span class="etq">1. Fecha de atención:</span> <?= $s($fecha($f['fecha_investigacion'] ?? '')) ?></div><div class="campo"><span class="etq">2. Fecha de notificación:</span> <?= $s($fecha($f['fecha_notificacion'] ?? '')) ?></div><div class="campo"><span class="etq">3. GERESA/DIRESA/DIRIS:</span> <?= $s($f['nom_diresa'] ?? '') ?></div></div>
  <div class="fila"><div class="campo"><span class="etq">4. Red/RIS:</span> <?= $s($f['nom_red'] ?? '') ?></div><div class="campo"><span class="etq">5. Micro Red:</span> <?= $s($f['nom_microred'] ?? '') ?></div><div class="campo"><span class="etq">6. EESS notificante:</span> <?= $s($f['nom_eess'] ?? '') ?></div></div>
  <div class="fila"><div class="campo"><span class="etq">7. Institución de salud:</span> <?= $s($institucion) ?></div></div>

  <div class="sec">III. Datos del paciente</div>
  <div class="fila"><div class="campo"><span class="etq">8. Apellido paterno:</span> <?= $s($f['apellido_paterno'] ?? '') ?></div><div class="campo"><span class="etq">9. Apellido materno:</span> <?= $s($f['apellido_materno'] ?? '') ?></div><div class="campo"><span class="etq">10. Nombres:</span> <?= $s($f['nombres'] ?? '') ?></div></div>
  <div class="fila"><div class="campo"><span class="etq">11. Fecha de nacimiento:</span> <?= $s($fecha($f['fecha_nacimiento'] ?? '')) ?></div><div class="campo"><span class="etq">12. Edad:</span> <?= $s(($f['edad'] ?? '').' '.($f['tipo_edad'] ?? '')) ?></div><div class="campo"><span class="etq">13. Sexo:</span> <?= ($f['sexo'] ?? '') === 'M' ? 'Masculino' : ((($f['sexo'] ?? '') === 'F') ? 'Femenino' : '') ?></div><div class="campo"><span class="etq">14. Teléfono/Celular:</span> <?= $s($f['telefono'] ?? '') ?></div><div class="campo"><span class="etq">15. Historia clínica N°:</span> <?= $s($f['historia_clinica'] ?? '') ?></div></div>
  <div class="fila"><div class="campo"><span class="etq">16. Nacionalidad:</span> <?= $s($f['nom_nacionalidad'] ?? '') ?></div><div class="campo"><span class="etq">17. Documento de identidad:</span> <?= $s($f['nom_tipo_documento'] ?? '') ?> · <?= $s($f['nro_documento'] ?? '') ?></div></div>
  <div class="fila"><div class="campo"><span class="etq">18. Gestante:</span> <?= $s($siNo($f['gestante'] ?? null)) ?></div><div class="campo"><span class="etq">19. Ocupación:</span> <?= $s($f['ocupacion'] ?? '') ?></div><div class="campo"><span class="etq">20. Tiene comorbilidad:</span> <?= $s($siNo($f['tiene_comorbilidad'] ?? null)) ?> <?= $s($f['comorbilidad_especificar'] ?? '') ?></div></div>
  <div class="fila"><div class="campo"><span class="etq">21. Etnia o raza:</span> <?= $s($f['nom_etnia'] ?? '') ?></div></div>
  <div class="fila"><div class="campo w2"><span class="etq">22. Si es menor de edad, nombre del padre, madre o tutor:</span> <?= $s($f['nombre_apoderado'] ?? '') ?></div><div class="campo"><span class="etq">23. Vínculo:</span> <?= $s($f['vinculo_apoderado'] ?? '') ?></div><div class="campo"><span class="etq">24. Celular:</span> <?= $s($f['celular_apoderado'] ?? '') ?></div></div>
  <div class="fila"><div class="campo"><strong>Dirección de residencia actual</strong></div></div>
  <div class="fila"><div class="campo"><span class="etq">25. Departamento:</span> <?= $s($f['nom_departamento'] ?? '') ?></div><div class="campo"><span class="etq">26. Provincia:</span> <?= $s($f['nom_provincia'] ?? '') ?></div><div class="campo"><span class="etq">27. Distrito:</span> <?= $s($f['nom_distrito'] ?? '') ?></div><div class="campo"><span class="etq">28. Localidad:</span> <?= $s($f['nom_localidad'] ?? ($f['localidad_residencia'] ?? '')) ?></div></div>
  <div class="fila"><div class="campo w3"><span class="etq">29. Dirección:</span> <?= $s($f['direccion'] ?? trim(($f['nom_tipo_via'] ?? '').' '.($f['nombre_via'] ?? ''))) ?></div><div class="campo"><span class="etq">30. Zona de residencia:</span> <?= ($f['zona_residencia'] ?? '') === 'U' ? 'Urbano' : ((($f['zona_residencia'] ?? '') === 'R') ? 'Rural' : $s($f['zona_residencia'] ?? '')) ?></div></div>
  <div class="fila"><div class="campo"><span class="etq">31. Tipo de vía:</span> <?= $s($f['nom_tipo_via'] ?? '') ?></div><div class="campo w2"><span class="etq">32. Nombre de vía:</span> <?= $s($f['nombre_via'] ?? '') ?></div></div>
  <div class="fila"><div class="campo"><span class="etq">33. Manzana:</span> <?= $s($f['manzana'] ?? '') ?></div><div class="campo"><span class="etq">34. Lote:</span> <?= $s($f['lote'] ?? '') ?></div><div class="campo"><span class="etq">35. Número de puerta:</span> <?= $s($f['num_puerta'] ?? '') ?></div><div class="campo"><span class="etq">36. Interior:</span> <?= $s($f['interior'] ?? '') ?></div><div class="campo"><span class="etq">37. Block:</span> <?= $s($f['block'] ?? '') ?></div><div class="campo"><span class="etq">38. Kilómetro:</span> <?= $s($f['kilometro'] ?? '') ?></div></div>
  <div class="fila"><div class="campo"><span class="etq">39. Agrupamiento humano:</span> <?= $s($f['nom_agrupamiento'] ?? '') ?></div><div class="campo"><span class="etq">40. Nombre del agrupamiento urbano/rural:</span> <?= $s($f['agrupamiento'] ?? '') ?></div><div class="campo"><span class="etq">41. Referencia:</span> <?= $s($f['referencia'] ?? '') ?></div></div>
  <div class="fila"><div class="campo"><span class="etq">42. Residentes de otros países:</span> <?= $s($siNo($f['ingreso_otro_pais'] ?? null)) ?> · País de origen: <?= $s($f['nom_pais_origen'] ?? '') ?> · Fecha de ingreso: <?= $s($fecha($f['fecha_ingreso_pais'] ?? '')) ?></div></div>

<?php
$formaInicioMap = [
    'I' => 'Insidioso',
    'B' => 'Brusco',
    'INSIDIOSO' => 'Insidioso',
    'BRUSCO' => 'Brusco'
];
$clasClinicaMap = [
    'LEVE' => 'Leve',
    'MODERADA_SEVERA' => 'Grave',
    'SEVERA' => 'Grave',
    'MODERADA' => 'Grave'
];
$txtFormaInicio = $formaInicioMap[strtoupper(trim((string)($f['forma_inicio'] ?? '')))] ?? ($f['forma_inicio'] ?? '');
$txtClasClinica = $clasClinicaMap[strtoupper(trim((string)($f['clasificacion_clinica'] ?? '')))] ?? ($f['clasificacion_clinica'] ?? '');
$teRaw = trim((string)($f['tiempo_enfermedad'] ?? ''));
$txtTiempoEnfermedad = $teRaw !== '' ? $teRaw . ((int)$teRaw === 1 ? ' día' : ' días') : '';
?>
  <div class="sec">IV. Datos clínicos</div>
  <div class="fila"><div class="campo"><span class="etq">43. Fecha de inicio de síntomas:</span> <?= $s($fecha($f['fecha_inicio_sintomas'] ?? '')) ?></div><div class="campo"><span class="etq">44. Tiempo de enfermedad:</span> <?= $s($txtTiempoEnfermedad) ?></div><div class="campo"><span class="etq">45. Forma de inicio:</span> <?= $s($txtFormaInicio) ?></div></div>
  <div class="dos"><div><div class="etq">46. Signos y síntomas</div><div class="lista-casillas"><?php foreach ($idsClinicos as $idSintoma): ?><div class="casilla-item"><span class="casilla"><?= !empty($sintomasMarcados[$idSintoma]) ? '✓' : '' ?></span><span><?= $s($nombresSintoma[$idSintoma] ?? '') ?><?= $idSintoma===37 && $otrosSintomas ? ': '.$s($otrosSintomas) : '' ?></span></div><?php endforeach; ?></div></div><div><div class="etq">Signos de alarma</div><div class="lista-casillas"><?php foreach ($idsAlarma as $idSintoma): ?><div class="casilla-item"><span class="casilla"><?= !empty($sintomasMarcados[$idSintoma]) ? '✓' : '' ?></span><span><?= $s($nombresSintoma[$idSintoma] ?? '') ?></span></div><?php endforeach; ?></div><div style="margin-top:5px;"><span class="etq">Especificar signo de shock:</span> <?= $s($f['signo_alarma_especificar_1'] ?? '') ?></div><div><span class="etq">Especificar signo de hemorragia:</span> <?= $s($f['signo_alarma_especificar_2'] ?? '') ?></div><div class="etq" style="margin-top:8px; border-top:1px solid #ccc; padding-top:4px;">Clasificación clínica</div><div style="font-weight:bold; font-size:8.5pt; color:#111; margin-top:2px;"><?= $s($txtClasClinica) ?></div></div></div>

  <div class="sec">V. Antecedentes epidemiológicos (últimas 3-4 semanas antes de enfermar)</div>
  <div class="fila"><div class="campo"><span class="etq">47. ¿Tuvo leptospirosis anteriormente?</span> <?= $s($siNo($f['tuvo_leptospirosis_anteriormente'] ?? null)) ?></div><div class="campo"><span class="etq">48. Año:</span> <?= $s($f['tuvo_leptospirosis_ano'] ?? '') ?></div><div class="campo"><span class="etq">49. Vacuna contra dengue:</span> <?= $s($siNo($f['vacuna_dengue'] ?? null)) ?></div><div class="campo"><span class="etq">50. Vacuna contra fiebre amarilla:</span> <?= $s($siNo($f['vacuna_fiebre_amarilla'] ?? null)) ?></div></div>
  <div class="fila"><div class="campo"><span class="etq">51. ¿Realizó algún viaje en el último mes?</span> <?= $s($siNo($f['realizo_viaje'] ?? null)) ?></div></div>
  <table class="tabla sin-borde-top"><thead><tr><th>País</th><th>Departamento</th><th>Provincia</th><th>Distrito</th><th>Localidad</th><th>Fecha</th></tr></thead><tbody><?php if ($antecedentes): foreach ($antecedentes as $a): ?><tr><td><?= $s($a['nom_pais'] ?? '') ?></td><td><?= $s($a['nom_departamento'] ?? '') ?></td><td><?= $s($a['nom_provincia'] ?? '') ?></td><td><?= $s($a['nom_distrito'] ?? '') ?></td><td><?= $s($a['nom_localidad'] ?? ($a['localidad'] ?? '')) ?></td><td><?= $s($fecha($a['fecha'] ?? '')) ?></td></tr><?php endforeach; else: ?><tr><td>&nbsp;</td><td></td><td></td><td></td><td></td><td></td></tr><?php endif; ?></tbody></table>
  <div class="fila"><div class="campo"><span class="etq">52. Contacto con agua estancada:</span> <?= $s($siNo($f['contacto_agua_estancada'] ?? null)) ?></div><div class="campo"><span class="etq">53. Indique:</span> <?= $s(implode(', ', array_filter([!empty($f['agua_inundaciones'])?'Inundaciones':'',!empty($f['agua_letrina'])?'Letrina/desagüe':'',!empty($f['agua_otro'])?'Otro: '.($f['agua_otro_especificar'] ?? ''):'']))) ?></div></div>
  <div class="fila"><div class="campo"><span class="etq">54. Actividades recreativas/ocupacionales:</span> <?= $s($siNo($f['actividades_recreativas'] ?? null)) ?></div></div>
  <div class="fila"><div class="campo"><span class="etq">55. Indique:</span> <?= $s(implode(', ', array_filter([!empty($f['actividad_rio'])?'Río':'',!empty($f['actividad_lago'])?'Lago/laguna':'',!empty($f['actividad_piscina'])?'Piscina':'',!empty($f['actividad_canales'])?'Canales/acequias':'',!empty($f['actividad_charco'])?'Charco/barro':'',!empty($f['actividad_corral'])?'Corral de animales':'',!empty($f['actividad_otros'])?'Otros: '.($f['actividad_otros_especificar'] ?? ''):'']))) ?></div></div>
  <div class="fila"><div class="campo"><span class="etq">56. ¿Ha visto ratas o rastros de roedores?</span> <?= $s($siNo($f['visto_roedores'] ?? null)) ?> · Obs.: <?= $s($f['visto_roedores_observacion'] ?? '') ?></div></div>
  <div class="fila"><div class="campo"><span class="etq">57. ¿Cría o trabaja con animales?</span> <?= $s($siNo($f['cria_animales'] ?? null)) ?></div><div class="campo"><span class="etq">58. Indique:</span> <?= $s(implode(', ', array_filter([!empty($f['animal_perro'])?'Perro':'',!empty($f['animal_gatos'])?'Gatos':'',!empty($f['animal_bovinos'])?'Bovinos':'',!empty($f['animal_porcinos'])?'Porcinos':'',!empty($f['animal_equinos'])?'Equinos':'',!empty($f['animal_otro'])?'Otro: '.($f['animal_otro_especificar'] ?? ''):'']))) ?></div></div>

  <div class="sec">VI. Laboratorio</div>
  <div class="fila"><div class="campo"><span class="etq">59. Hemograma:</span> <?= $s($f['hemograma'] ?? '') ?></div><div class="campo"><span class="etq">60. Hematocrito:</span> <?= $s($f['hto'] ?? '') ?></div><div class="campo"><span class="etq">61. Recuento de plaquetas:</span> <?= $s($f['recuento_plaquetas'] ?? '') ?></div><div class="campo"><span class="etq">62. Proteínas en orina:</span> <?= $s($f['proteinas_orina'] ?? '') ?></div></div>
  <div class="fila"><div class="campo"><span class="etq">63. Muestras obtenidas:</span> <?= $s($lista($muestras)) ?> · Fecha: <?= $s($fecha($fechaMuestraGeneral)) ?><?php if (!empty($f['otras_pruebas_muestra'])): ?> · Otros: <?= $s($f['otras_pruebas_muestra']) ?><?php endif; ?></div></div>
  <div class="fila"><div class="campo"><span class="etq">64. Pruebas solicitadas:</span> <?= $s($lista($pruebas)) ?><?php if (!empty($f['otras_pruebas_laboratorio'])): ?> · Otros: <?= $s($f['otras_pruebas_laboratorio']) ?><?php endif; ?></div></div>

  <div class="sec">VII. Tratamiento</div>
  <div class="fila"><div class="campo"><span class="etq">65. Tratamiento:</span> <?= $s($siNo($f['recibio_tratamiento'] ?? null)) ?></div><div class="campo"><span class="etq">66. Antibiótico:</span> <?= $tratamientos ? 'Sí' : '' ?></div><div class="campo"><span class="etq">67. Diálisis:</span> <?= $s($siNo($f['requirio_dialisis'] ?? null)) ?><?php if (!empty($f['dialisis_dias'])): ?> · <?= $s($f['dialisis_dias']) ?> días<?php endif; ?><?php if (!empty($f['dialisis_fecha_inicio'])): ?> · Inicio: <?= $s($fecha($f['dialisis_fecha_inicio'])) ?><?php endif; ?></div></div>
  <table class="tabla sin-borde-top"><thead><tr><th style="width:7%">N°</th><th>Antibiótico / tratamiento</th><th style="width:16%">N° días</th><th style="width:22%">Fecha de inicio</th></tr></thead><tbody><?php for ($i=0;$i<3;$i++): $t=$tratamientos[$i]??[]; ?><tr><td><?= $i+1 ?></td><td><?= $s($t['descripcion'] ?? '') ?></td><td><?= $s($t['dias'] ?? '') ?></td><td><?= $s($fecha($t['fecha_inicio'] ?? '')) ?></td></tr><?php endfor; ?></tbody></table>

  <div class="sec">VIII. Resultados de laboratorio - seguimiento</div>
  <div class="dos">
    <?php foreach ([[68,$r1,$f['fecha_muestra_1'] ?: $fechaMuestraGeneral],[69,$r2,$f['fecha_muestra_2'] ?? '']] as [$numero,$r,$fr]): ?>
    <div><div class="etq"><?= $numero ?>. Resultados <?= $numero===68?'primera':'segunda' ?> muestra · Fecha: <?= $s($fecha($fr)) ?></div>
      <div class="resultado-linea"><span>ELISA IgM: <strong><?= $s($resultado($r['elisa_igm'] ?? '')) ?></strong></span><span>MAT: <strong><?= $s($resultado($r['mat'] ?? '')) ?></strong></span><span>PCR: <strong><?= $s($resultado($r['pcr'] ?? '')) ?></strong></span><span>Cultivo: <strong><?= $s($resultado($r['unidad_lepto'] ?? '')) ?></strong></span></div>
      <table class="tabla mat-tabla" style="margin-top:3px">
        <tr><?php foreach ([1=>'1.er',2=>'2.do',3=>'3.er'] as $n=>$ordinal): ?><td><span class="etq"><?= $ordinal ?> serovar:</span> <?= $s($r['serovar'.$n] ?? '') ?></td><?php endforeach; ?></tr>
        <tr><?php for($n=1;$n<=3;$n++): ?><td><span class="etq">Título:</span> <?= $s($r['titulo_serovar'.$n] ?? '') ?></td><?php endfor; ?></tr>
      </table>
    </div><?php endforeach; ?>
  </div>

  <div class="sec">IX. Condición del caso y egreso</div>
  <table class="tabla sin-borde-top"><tr><th>Condición</th><th>Fecha</th><th>Lugar (IPRESS u otros)</th><th>Detalle</th></tr><tr><td>70. Hospitalizado: <?= $s($siNo($f['hospitalizado'] ?? null)) ?></td><td><?= $s($fecha($f['fecha_hospitalizacion'] ?? '')) ?></td><td><?= $s($f['nom_lugar_hospitalizacion'] ?? '') ?></td><td></td></tr><tr><td>71. Referido: <?= $s($siNo($f['referido'] ?? null)) ?></td><td><?= $s($fecha($f['fecha_referencia'] ?? '')) ?></td><td><?= $s($f['nom_lugar_referencia'] ?? '') ?></td><td></td></tr><tr><td>72. Ingresó a UCI: <?= $s($siNo($f['ingreso_uci'] ?? null)) ?></td><td><?= $s($fecha($f['fecha_ingreso_uci'] ?? '')) ?></td><td><?= $s($f['nom_lugar_uci'] ?? '') ?></td><td></td></tr><tr><td>73. Alta: <?= $s($siNo($f['alta'] ?? null)) ?></td><td><?= $s($fecha($f['fecha_alta'] ?? '')) ?></td><td><?= $s($f['nom_lugar_alta'] ?? '') ?></td><td></td></tr><tr><td>74. Fallecido: <?= $s($siNo($f['fallecido'] ?? null)) ?></td><td><?= $s($fecha($f['fecha_defuncion'] ?? '')) ?></td><td><?= $s($f['nom_lugar_defuncion'] ?? '') ?></td><td>Causa: <?= $s($f['causa_muerte'] ?? '') ?></td></tr></table>

  <div class="sec">X. Clasificación de acuerdo a definición de caso</div>
  <div class="dos" style="border-top:0;">
    <div style="padding:0;">
      <table class="tabla" style="border:0;">
        <thead>
          <tr>
            <th>Enfermedad</th>
            <th style="width:20%;text-align:center;">Probable</th>
            <th style="width:22%;text-align:center;">Confirmado</th>
            <th style="width:20%;text-align:center;">Descartado</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td>75. Leptospirosis</td>
            <td style="text-align:center;"><span class="casilla"><?= $checkClas($f['clas_leptospirosis'] ?? '', 'P') ?></span></td>
            <td style="text-align:center;"><span class="casilla"><?= $checkClas($f['clas_leptospirosis'] ?? '', 'C') ?></span></td>
            <td style="text-align:center;"><span class="casilla"><?= $checkClas($f['clas_leptospirosis'] ?? '', 'D') ?></span></td>
          </tr>
          <tr>
            <td>76. Dengue sin signos de alarma</td>
            <td style="text-align:center;"><span class="casilla"><?= $checkClas($f['clas_dengue_sin_alarma'] ?? '', 'P') ?></span></td>
            <td style="text-align:center;"><span class="casilla"><?= $checkClas($f['clas_dengue_sin_alarma'] ?? '', 'C') ?></span></td>
            <td style="text-align:center;"><span class="casilla"><?= $checkClas($f['clas_dengue_sin_alarma'] ?? '', 'D') ?></span></td>
          </tr>
          <tr>
            <td>77. Dengue con signos de alarma</td>
            <td style="text-align:center;"><span class="casilla"><?= $checkClas($f['clas_dengue_con_alarma'] ?? '', 'P') ?></span></td>
            <td style="text-align:center;"><span class="casilla"><?= $checkClas($f['clas_dengue_con_alarma'] ?? '', 'C') ?></span></td>
            <td style="text-align:center;"><span class="casilla"><?= $checkClas($f['clas_dengue_con_alarma'] ?? '', 'D') ?></span></td>
          </tr>
          <tr>
            <td>78. Dengue grave</td>
            <td style="text-align:center;"><span class="casilla"><?= $checkClas($f['clas_dengue_grave'] ?? '', 'P') ?></span></td>
            <td style="text-align:center;"><span class="casilla"><?= $checkClas($f['clas_dengue_grave'] ?? '', 'C') ?></span></td>
            <td style="text-align:center;"><span class="casilla"><?= $checkClas($f['clas_dengue_grave'] ?? '', 'D') ?></span></td>
          </tr>
        </tbody>
      </table>
    </div>
    <div style="padding:0;">
      <table class="tabla" style="border:0;">
        <thead>
          <tr>
            <th>Enfermedad</th>
            <th style="width:20%;text-align:center;">Probable</th>
            <th style="width:22%;text-align:center;">Confirmado</th>
            <th style="width:20%;text-align:center;">Descartado</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td>79. Fiebre amarilla</td>
            <td style="text-align:center;"><span class="casilla"><?= $checkClas($f['clas_fiebre_amarilla'] ?? '', 'P') ?></span></td>
            <td style="text-align:center;"><span class="casilla"><?= $checkClas($f['clas_fiebre_amarilla'] ?? '', 'C') ?></span></td>
            <td style="text-align:center;"><span class="casilla"><?= $checkClas($f['clas_fiebre_amarilla'] ?? '', 'D') ?></span></td>
          </tr>
          <tr>
            <td>80. Malaria</td>
            <td style="text-align:center;"><span class="casilla"><?= $checkClas($f['clas_malaria'] ?? '', 'P') ?></span></td>
            <td style="text-align:center;"><span class="casilla"><?= $checkClas($f['clas_malaria'] ?? '', 'C') ?></span></td>
            <td style="text-align:center;"><span class="casilla"><?= $checkClas($f['clas_malaria'] ?? '', 'D') ?></span></td>
          </tr>
          <tr>
            <td>81. Otro. Esp. <?= $s($f['clas_otro_especificar'] ?? '') ?></td>
            <td style="text-align:center;"><span class="casilla"><?= $checkClas($f['clas_otro'] ?? '', 'P') ?></span></td>
            <td style="text-align:center;"><span class="casilla"><?= $checkClas($f['clas_otro'] ?? '', 'C') ?></span></td>
            <td style="text-align:center;"><span class="casilla"><?= $checkClas($f['clas_otro'] ?? '', 'D') ?></span></td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>

  <div class="sec">XI. Observaciones</div><div class="fila obs"><div class="campo texto-largo"><?= nl2br($s($f['observaciones'] ?? '')) ?></div></div>
  <div class="sec">XII. Responsable de la investigación</div><div class="fila firma"><div class="campo"><span class="etq">82. Nombre y apellidos:</span> <?= $s($f['responsable_nombre'] ?? '') ?></div><div class="campo"><span class="etq">83. Cargo:</span> <?= $s($f['responsable_cargo'] ?? '') ?></div><div class="campo"><span class="etq">84. Celular:</span> <?= $s($f['responsable_celular'] ?? '') ?></div><div class="campo" style="text-align:center">Firma y sello</div></div>
</main>
</body>
</html>
