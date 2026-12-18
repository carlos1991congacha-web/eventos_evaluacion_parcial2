<?php
declare(strict_types=1);
session_start();
require __DIR__ . '/config.php';
$pdo = db();
$page = $_GET['page'] ?? 'dashboard';
$action = $_GET['action'] ?? '';

try {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $form = $_POST['form'] ?? '';
        if ($form === 'evento') {
            $nombre = trim($_POST['nombre'] ?? ''); $descripcion = trim($_POST['descripcion'] ?? ''); $fecha = trim($_POST['fecha'] ?? ''); $ubicacion = trim($_POST['ubicacion'] ?? '');
            if ($nombre === '' || $fecha === '' || $ubicacion === '') throw new RuntimeException('Completa los campos obligatorios del evento.');
            $id = (int)($_POST['evento_id'] ?? 0);
            if ($id) { $s=$pdo->prepare('UPDATE eventos SET nombre=?, descripcion=?, fecha=?, ubicacion=? WHERE evento_id=?'); $s->execute([$nombre,$descripcion,$fecha,$ubicacion,$id]); flash('success','Evento actualizado correctamente.'); }
            else { $s=$pdo->prepare('INSERT INTO eventos (nombre, descripcion, fecha, ubicacion) VALUES (?,?,?,?)'); $s->execute([$nombre,$descripcion,$fecha,$ubicacion]); flash('success','Evento creado correctamente.'); }
            redirect('?page=eventos');
        }
        if ($form === 'cliente') {
            $nombre=trim($_POST['nombre']??''); $apellido=trim($_POST['apellido']??''); $email=trim($_POST['email']??''); $telefono=trim($_POST['telefono']??'');
            if ($nombre==='' || $apellido==='' || !filter_var($email,FILTER_VALIDATE_EMAIL)) throw new RuntimeException('Ingresa nombre, apellido y un correo válido.');
            $id=(int)($_POST['cliente_id']??0);
            if ($id) { $s=$pdo->prepare('UPDATE clientes SET nombre=?, apellido=?, email=?, telefono=? WHERE cliente_id=?'); $s->execute([$nombre,$apellido,$email,$telefono,$id]); flash('success','Cliente actualizado correctamente.'); }
            else { $s=$pdo->prepare('INSERT INTO clientes (nombre,apellido,email,telefono) VALUES (?,?,?,?)'); $s->execute([$nombre,$apellido,$email,$telefono]); flash('success','Cliente registrado correctamente.'); }
            redirect('?page=clientes');
        }
        if ($form === 'reservacion') {
            $evento=(int)($_POST['evento_id']??0); $cliente=(int)($_POST['cliente_id']??0);
            if (!$evento || !$cliente) throw new RuntimeException('Selecciona un evento y un cliente.');
            $s=$pdo->prepare('INSERT INTO reservaciones (evento_id,cliente_id) VALUES (?,?)'); $s->execute([$evento,$cliente]); flash('success','Reservación creada correctamente.'); redirect('?page=reservaciones');
        }
    }
    if ($action === 'delete_evento') { $s=$pdo->prepare('DELETE FROM eventos WHERE evento_id=?'); $s->execute([(int)$_GET['id']]); flash('success','Evento eliminado.'); redirect('?page=eventos'); }
    if ($action === 'delete_cliente') { $s=$pdo->prepare('DELETE FROM clientes WHERE cliente_id=?'); $s->execute([(int)$_GET['id']]); flash('success','Cliente eliminado.'); redirect('?page=clientes'); }
    if ($action === 'delete_reservacion') { $s=$pdo->prepare('DELETE FROM reservaciones WHERE reservacion_id=?'); $s->execute([(int)$_GET['id']]); flash('success','Reservación cancelada.'); redirect('?page=reservaciones'); }
} catch (PDOException $e) { flash('error', str_contains($e->getMessage(),'UNIQUE') ? 'El registro ya existe o la reservación está duplicada.' : 'No se pudo guardar la información.'); redirect('?page='.$page); }
catch (Throwable $e) { flash('error',$e->getMessage()); redirect('?page='.$page); }

$stats=[]; foreach(['eventos','clientes','reservaciones'] as $table) { try { $stats[$table]=(int)$pdo->query("SELECT COUNT(*) FROM {$table}")->fetchColumn(); } catch(Throwable $e) {$stats[$table]=0;} }
$flash=$_SESSION['flash']??null; unset($_SESSION['flash']);
function pageTitle(string $page): string { return ['dashboard'=>'Resumen','eventos'=>'Eventos','clientes'=>'Clientes','reservaciones'=>'Reservaciones','nuevo_evento'=>'Nuevo evento','nuevo_cliente'=>'Nuevo cliente','nueva_reservacion'=>'Nueva reservación'][$page] ?? 'Panel'; }
?>
<!doctype html><html lang="es"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title><?=h(pageTitle($page))?> | Eventia</title><link rel="stylesheet" href="assets/styles.css"></head><body>
<div class="shell"><aside class="sidebar"><div class="brand"><span class="brand-mark">E</span><div><strong>EVENTIA</strong><small>Gestión de eventos</small></div></div><nav><a class="<?= $page==='dashboard'?'active':'' ?>" href="?page=dashboard">◈ <span>Resumen</span></a><a class="<?= $page==='eventos'?'active':'' ?>" href="?page=eventos">▣ <span>Eventos</span></a><a class="<?= $page==='clientes'?'active':'' ?>" href="?page=clientes">♙ <span>Clientes</span></a><a class="<?= $page==='reservaciones'?'active':'' ?>" href="?page=reservaciones">✓ <span>Reservaciones</span></a></nav><div class="side-note"><b>Organiza cada detalle.</b><p>EVENTOS CARLOS TITUAÑA.</p></div></aside>
<main class="main"><header class="topbar"><div><p class="eyebrow">PANEL ADMINISTRATIVO</p><h1><?=h(pageTitle($page))?></h1></div><div class="user-chip"><span class="avatar">AD</span><span>Administrador</span></div></header><?php if($flash): ?><div class="flash <?=h($flash[0])?>"><?=h($flash[1])?></div><?php endif; ?>
<?php if($page==='dashboard'): ?><section class="hero"><div><p class="eyebrow light">CONTROL CENTRALIZADO</p><h2>Las reservaciones de tu evento, bajo control.</h2><p>Consulta el estado de tu agenda y mantén actualizada la información de tus asistentes.</p><a class="btn btn-light" href="?page=nueva_reservacion">+ Nueva reservación</a></div><div class="hero-art"><span>EVENTS</span><b>2027</b></div></section><section class="stats"><div class="stat"><span class="stat-icon blue">▣</span><div><small>EVENTOS ACTIVOS</small><strong><?=$stats['eventos']?></strong></div></div><div class="stat"><span class="stat-icon sky">♙</span><div><small>CLIENTES REGISTRADOS</small><strong><?=$stats['clientes']?></strong></div></div><div class="stat"><span class="stat-icon green">✓</span><div><small>RESERVACIONES</small><strong><?=$stats['reservaciones']?></strong></div></div></section><div class="section-head"><div><p class="eyebrow">ACCESOS RÁPIDOS</p><h3>Gestiona tu operación</h3></div></div><div class="quick-grid"><a href="?page=eventos" class="quick"><b>▣</b><span><strong>Administrar eventos</strong><small>Crea, edita y consulta actividades.</small></span>→</a><a href="?page=clientes" class="quick"><b>♙</b><span><strong>Administrar clientes</strong><small>Ten tus contactos siempre actualizados.</small></span>→</a><a href="?page=reservaciones" class="quick"><b>✓</b><span><strong>Ver reservaciones</strong><small>Controla quién asistirá a cada evento.</small></span>→</a></div>
<?php elseif(in_array($page,['eventos','clientes','reservaciones'],true)): ?>
<div class="section-head"><div><p class="eyebrow">REGISTROS</p><h3><?=h(pageTitle($page))?> registrados</h3></div><a class="btn btn-primary" href="?page=nuevo_<?= $page==='reservaciones'?'reservacion':substr($page,0,-1) ?>">+ Nuevo <?= $page==='eventos'?'evento':($page==='clientes'?'cliente':'registro') ?></a></div>
<div class="table-card"><div class="table-wrap"><table><thead><tr><?php if($page==='eventos'): ?><th>Evento</th><th>Fecha</th><th>Ubicación</th><th>Descripción</th><th>Acciones</th><?php elseif($page==='clientes'): ?><th>Cliente</th><th>Correo</th><th>Teléfono</th><th>Acciones</th><?php else: ?><th>Evento</th><th>Cliente</th><th>Fecha de reserva</th><th>Acciones</th><?php endif; ?></tr></thead><tbody>
<?php if($page==='eventos'): $rows=$pdo->query('SELECT * FROM eventos ORDER BY fecha ASC')->fetchAll(); foreach($rows as $r): ?><tr><td><strong><?=h($r['nombre'])?></strong></td><td><?=h(date('d/m/Y H:i',strtotime($r['fecha'])))?></td><td><?=h($r['ubicacion'])?></td><td><?=h($r['descripcion'] ?: '—')?></td><td><a class="link danger" href="?page=eventos&action=delete_evento&id=<?=$r['evento_id']?>" onclick="return confirm('¿Eliminar este evento?')">Eliminar</a></td></tr><?php endforeach; endif; ?>
<?php if($page==='clientes'): $rows=$pdo->query('SELECT * FROM clientes ORDER BY apellido,nombre')->fetchAll(); foreach($rows as $r): ?><tr><td><strong><?=h($r['nombre'].' '.$r['apellido'])?></strong></td><td><?=h($r['email'])?></td><td><?=h($r['telefono'] ?: '—')?></td><td><a class="link danger" href="?page=clientes&action=delete_cliente&id=<?=$r['cliente_id']?>" onclick="return confirm('¿Eliminar este cliente?')">Eliminar</a></td></tr><?php endforeach; endif; ?>
<?php if($page==='reservaciones'): $rows=$pdo->query('SELECT r.*, e.nombre evento, c.nombre, c.apellido FROM reservaciones r JOIN eventos e ON e.evento_id=r.evento_id JOIN clientes c ON c.cliente_id=r.cliente_id ORDER BY r.fecha_reserva DESC')->fetchAll(); foreach($rows as $r): ?><tr><td><strong><?=h($r['evento'])?></strong></td><td><?=h($r['nombre'].' '.$r['apellido'])?></td><td><?=h(date('d/m/Y H:i',strtotime($r['fecha_reserva'])))?></td><td><a class="link danger" href="?page=reservaciones&action=delete_reservacion&id=<?=$r['reservacion_id']?>" onclick="return confirm('¿Cancelar esta reservación?')">Cancelar</a></td></tr><?php endforeach; endif; ?>
</tbody></table><?php if(empty($rows)): ?><div class="empty">Aún no hay registros. Usa el botón superior para agregar el primero.</div><?php endif; ?></div></div>
<?php elseif($page==='nuevo_evento' || $page==='nuevo_cliente' || $page==='nueva_reservacion'): ?><div class="form-card"><p class="eyebrow">NUEVO REGISTRO</p><h3><?=h(pageTitle($page))?></h3><form method="post">
<?php if($page==='nuevo_evento'): ?><input type="hidden" name="form" value="evento"><label>Nombre del evento<input required name="nombre" placeholder="Ej. Conferencia anual"></label><label>Descripción<textarea name="descripcion" rows="4" placeholder="Describe brevemente la actividad"></textarea></label><div class="form-grid"><label>Fecha y hora<input required type="datetime-local" name="fecha"></label><label>Ubicación<input required name="ubicacion" placeholder="Ej. Auditorio Central"></label></div>
<?php elseif($page==='nuevo_cliente'): ?><input type="hidden" name="form" value="cliente"><div class="form-grid"><label>Nombre<input required name="nombre"></label><label>Apellido<input required name="apellido"></label></div><label>Correo electrónico<input required type="email" name="email"></label><label>Teléfono<input name="telefono"></label>
<?php else: ?><input type="hidden" name="form" value="reservacion"><label>Evento<select required name="evento_id"><option value="">Selecciona un evento</option><?php foreach($pdo->query('SELECT * FROM eventos ORDER BY fecha')->fetchAll() as $e): ?><option value="<?=$e['evento_id']?>"><?=h($e['nombre'].' — '.date('d/m/Y',strtotime($e['fecha'])))?></option><?php endforeach; ?></select></label><label>Cliente<select required name="cliente_id"><option value="">Selecciona un cliente</option><?php foreach($pdo->query('SELECT * FROM clientes ORDER BY apellido')->fetchAll() as $c): ?><option value="<?=$c['cliente_id']?>"><?=h($c['nombre'].' '.$c['apellido'].' — '.$c['email'])?></option><?php endforeach; ?></select></label><?php endif; ?><div class="form-actions"><a class="btn btn-ghost" href="?page=<?= $page==='nuevo_evento'?'eventos':($page==='nuevo_cliente'?'clientes':'reservaciones') ?>">Cancelar</a><button class="btn btn-primary" type="submit">Guardar registro</button></div></form></div><?php endif; ?></main></div></body></html>
