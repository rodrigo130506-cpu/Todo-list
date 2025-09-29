<?php
require_once 'db.php';
?>
<!doctype html>
<html lang="pt-br">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Lista de Tarefas - PHP + MySQL + Ajax</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <style>
    /* Pequeno visual inspirado em AdminLTE */
    body { background:#f4f6f9; padding-top:32px; }
    .card { box-shadow: 0 2px 6px rgba(0,0,0,0.08); }
    .completed { text-decoration: line-through; opacity: 0.7; }
  </style>
</head>
<body>
<div class="container">
  <div class="row justify-content-center">
    <div class="col-md-8">
      <div class="card mb-3">
        <div class="card-header bg-primary text-white">
          <h5 class="mb-0">Lista de Tarefas</h5>
        </div>
        <div class="card-body">
          <form id="taskForm">
            <div class="mb-3">
              <label for="title" class="form-label">Título</label>
              <input type="text" class="form-control" id="title" name="title" required>
            </div>
            <div class="mb-3">
              <label for="description" class="form-label">Descrição</label>
              <textarea class="form-control" id="description" name="description" rows="3"></textarea>
            </div>
            <button class="btn btn-success" type="submit">Adicionar tarefa</button>
          </form>
        </div>
      </div>

      <div class="card">
        <div class="card-header">
          <strong>Tarefas cadastradas</strong>
        </div>
        <div class="card-body p-0">
          <table class="table table-hover mb-0" id="tasksTable">
            <thead class="table-light">
              <tr>
                <th style="width:40px"></th>
                <th>Título</th>
                <th>Descrição</th>
                <th style="width:150px">Ações</th>
              </tr>
            </thead>
            <tbody></tbody>
          </table>
        </div>
        <div class="card-footer text-muted" id="footerInfo">
          Carregando...
        </div>
      </div>

    </div>
  </div>
</div>

<script>
function loadTasks() {
  $.getJSON('api.php', { action: 'list' }, function(res) {
    const tbody = $('#tasksTable tbody').empty();
    if (!res.success) { $('#footerInfo').text('Erro ao carregar tarefas'); return; }
    const tasks = res.data;
    if (tasks.length === 0) {
      $('#footerInfo').text('Nenhuma tarefa cadastrada.');
      return;
    }
    tasks.forEach(t => {
      const tr = $('<tr>').toggleClass('table-success', t.completed==1);
      const chk = $('<input type="checkbox">').prop('checked', t.completed==1).on('change', function(){
        $.post('api.php', { action: 'toggle', id: t.id }, function(resp){
          loadTasks();
        }, 'json');
      });
      const titleTd = $('<td>').text(t.title);
      if (t.completed==1) titleTd.addClass('completed');
      tbody.append(
        $('<tr>').append(
          $('<td>').append(chk),
          $('<td>').append(titleTd),
          $('<td>').text(t.description),
          $('<td>').append(
            $('<button class="btn btn-sm btn-danger ms-1">Excluir</button>').on('click', function(){
              if (!confirm('Excluir esta tarefa?')) return;
              $.post('api.php', { action: 'delete', id: t.id }, function(r){
                loadTasks();
              }, 'json');
            })
          )
        )
      );
    });
    $('#footerInfo').text(tasks.length + ' tarefa(s). Última atualização: ' + new Date().toLocaleString());
  });
}

$(function(){
  loadTasks();

  $('#taskForm').on('submit', function(e){
    e.preventDefault();
    const data = $(this).serialize() + '&action=add';
    $.post('api.php', data, function(res){
      if (res.success) {
        $('#taskForm')[0].reset();
        loadTasks();
      } else {
        alert('Erro: ' + (res.message || 'Não foi possível adicionar.'));
      }
    }, 'json');
  });
});
</script>
</body>
</html>
