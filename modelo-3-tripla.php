<!DOCTYPE html>
<html lang="pt-br">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Gerador BSS - Modelo 3 (Triplo)</title>
  <link rel="stylesheet" href="css/style.css">
</head>

<body>

  <div class="cf-container" style="max-width: 1100px;">
    <h2>BSS Triplo - 3 Etiquetas (2 Colunas por Etiqueta)</h2>

    <form method="POST" action="backend/gerador.php" target="_blank">
      <input type="hidden" name="cf_action" value="gerar_etiqueta_tripla">

      <div class="cf-triple-grid">
        <?php for ($i = 1; $i <= 3; $i++): ?>
          <div class="box-tripla">
            <h4>Etiqueta <?= $i ?></h4>
            <div class="f-row">
              <label>Esterilização / Validade</label>
              <div style="display:flex; gap:2px;">
                <input type="date" name="t<?= $i ?>_est" value="<?= date('Y-m-d') ?>" required>
                <input type="date" name="t<?= $i ?>_val" required>
              </div>
            </div>
            <div class="f-row">
              <label>Autoclave / Ciclo-Lote</label>
              <div style="display:flex; gap:2px;">
                <input type="text" name="t<?= $i ?>_aut" maxlength="10" placeholder="Autoclave">
                <input type="text" name="t<?= $i ?>_lot" maxlength="10" placeholder="Ciclo/Lote">
              </div>
            </div>
            <div class="f-row">
              <label>Material (Máx 10)</label>
              <input type="text" name="t<?= $i ?>_mat" maxlength="10">
            </div>
            <div class="f-row">
              <label>Operador (Máx 10)</label>
              <input type="text" name="t<?= $i ?>_op" maxlength="10">
            </div>
          </div>
        <?php endfor; ?>
      </div>

      <input type="hidden" name="qtd" value="1">

      <button type="submit" class="btn-submit" style="margin-top:15px;">IMPRIMIR MODELO TRIPLO</button>
    </form>
  </div>

</body>

</html>