<?php
// Conexão rápida com o banco local para puxar a lista de produtos
$host = 'localhost';
$dbname = 'erp_simulado';
$user = 'root';
$pass = '';
try {
  $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $pass);
  $produtos = $pdo->query("SELECT id, nome FROM produtos ORDER BY id ASC")->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
  die("Erro ao conectar no banco para listar produtos: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Gerador BSS - Integração ERP</title>
  <link rel="stylesheet" href="css/style.css">

  <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

  <style>
    .opcoes-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 15px;
      margin-top: 15px;
      background: #f9fafb;
      padding: 15px;
      border-radius: 8px;
      border: 1px solid #e5e7eb;
    }

    .checkbox-row {
      display: flex;
      align-items: center;
      gap: 8px;
      font-size: 13px;
      font-weight: bold;
      color: #444;
    }

    .checkbox-row input {
      width: 18px;
      height: 18px;
      cursor: pointer;
    }

    .select2-container .select2-selection--single {
      height: 40px;
      border: 1px solid #ccc;
      border-radius: 6px;
      padding-top: 5px;
    }
  </style>
</head>

<body>

  <div class="cf-container" style="max-width: 600px;">
    <h2>Emissão de Etiqueta (50x30mm)</h2>

    <form method="POST" action="backend/gerador.php" target="_blank">
      <input type="hidden" name="cf_action" value="gerar_etiqueta_erp">

      <div class="f-row">
        <label>Buscar Produto (ID ou Nome)</label>
        <select name="produto_id" id="busca_produto" class="form-control" required style="width: 100%;">
          <option value="">Selecione um produto...</option>
          <?php foreach ($produtos as $p): ?>
            <option value="<?= $p['id'] ?>">
              [ID: <?= str_pad($p['id'], 4, '0', STR_PAD_LEFT) ?>] - <?= htmlspecialchars($p['nome']) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="f-row" style="margin-top: 15px;">
        <label>Frase Adicional (Opcional - Máx 20 carac.)</label>
        <input type="text" name="frase_adicional" maxlength="20" placeholder="Ex: PROMOÇÃO LIMITADA">
      </div>

      <div class="opcoes-grid">
        <div class="checkbox-row">
          <input type="checkbox" name="mostrar_preco" value="1" checked id="ck_preco">
          <label for="ck_preco" style="margin:0; font-size:13px;">Imprimir Preço de Venda</label>
        </div>
        <div class="checkbox-row">
          <input type="checkbox" name="mostrar_codigo" value="1" checked id="ck_codigo">
          <label for="ck_codigo" style="margin:0; font-size:13px;">Imprimir Código de Barras</label>
        </div>
      </div>

      <div class="f-row" style="margin-top: 20px;">
        <label>Quantidade de Etiquetas</label>
        <input type="number" name="qtd" value="1" min="1" required style="width: 100px; text-align:center; font-size: 18px;">
      </div>

      <button type="submit" class="btn-submit" style="background: #2563eb;">GERAR ETIQUETA PERSONALIZADA</button>
    </form>
  </div>

  <script>
    // Inicia o Select2 para criar a barra de pesquisa
    $(document).ready(function() {
      $('#busca_produto').select2({
        placeholder: "Digite o ID ou Nome do produto...",
        allowClear: true
      });
    });
  </script>

</body>

</html>