<!DOCTYPE html>
<html lang="pt-br">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Gerador BSS - Modelo 2 (Duplo)</title>
  <link rel="stylesheet" href="css/style.css">
</head>

<body>

  <div class="cf-container" style="max-width: 900px;">
    <h2>BSS Duplo - 2 Etiquetas (2 Colunas por Etiqueta)</h2>

    <form method="POST" action="backend/gerador.php" target="_blank">
      <input type="hidden" name="cf_action" value="gerar_etiqueta_dupla_coluna">

      <div class="cf-double-grid">
        <?php for ($i = 1; $i <= 2; $i++): ?>
          <div class="box-dupla">
            <h4>Etiqueta <?= $i ?> (<?= $i == 1 ? 'Topo' : 'Fundo' ?>)</h4>

            <div class="f-row">
              <label>Esterilização / Validade</label>
              <div style="display:flex; gap:5px;">
                <input type="date" name="d<?= $i ?>_est" value="<?= date('Y-m-d') ?>" required>
                <input type="date" name="d<?= $i ?>_val" required>
              </div>
            </div>

            <div class="f-row">
              <label>Autoclave / Ciclo-Lote</label>
              <div style="display:flex; gap:5px;">
                <input type="text" name="d<?= $i ?>_aut" maxlength="10" placeholder="Máx 10 carac.">
                <input type="text" name="d<?= $i ?>_lot" maxlength="5" placeholder="Máx 5 carac.">
              </div>
            </div>

            <div class="f-row">
              <label>Material (Máx 15)</label>
              <input type="text" name="d<?= $i ?>_mat" maxlength="15">
            </div>

            <div class="f-row">
              <label>Operador (Máx 10)</label>
              <input type="text" name="d<?= $i ?>_op" maxlength="10">
            </div>
          </div>
        <?php endfor; ?>
      </div>

      <input type="hidden" name="qtd" value="1">

      <button type="submit" class="btn-submit" style="margin-top:20px;">
        IMPRIMIR MODELO DUPLO
      </button>
    </form>
  </div>

</body>

</html>