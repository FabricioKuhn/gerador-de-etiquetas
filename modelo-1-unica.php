<!DOCTYPE html>
<html lang="pt-br">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Gerador Etiqueta - Modelo 1</title>
  <link rel="stylesheet" href="css/style.css">
</head>

<body>

  <div class="cf-container">
    <h2>Etiqueta - Modelo 1</h2>

    <form method="POST" action="backend/gerador.php" target="_blank">
      <input type="hidden" name="cf_action" value="gerar_etiqueta_bss">

      <div class="f-grid">
        <div class="f-row">
          <label>Esterilização</label>
          <input type="date" name="data_est" value="<?= date('Y-m-d') ?>" required>
        </div>
        <div class="f-row">
          <label>Validade</label>
          <input type="date" name="data_val" required>
        </div>
        <div class="f-row">
          <label>Autoclave (Máx 25)</label>
          <input type="text" name="autoclave" maxlength="25" placeholder="Ex: 01">
        </div>
        <div class="f-row">
          <label>Ciclo/Lote (Máx 10)</label>
          <input type="text" name="lote" maxlength="10" placeholder="Ex: 123">
        </div>
        <div class="f-row">
          <label>Material (Máx 25)</label>
          <input type="text" name="material" maxlength="25">
        </div>
        <div class="f-row">
          <label>Operador (Máx 25)</label>
          <input type="text" name="operador" maxlength="25">
        </div>
      </div>

      <div class="f-row">
        <label>Observações (Máx 30)</label>
        <input type="text" name="obs" maxlength="30" placeholder="Informações adicionais">
      </div>

      <input type="hidden" name="qtd" value="1">

      <button type="submit" class="btn-submit">GERAR ETIQUETA ÚNICA</button>
    </form>
  </div>

</body>

</html>