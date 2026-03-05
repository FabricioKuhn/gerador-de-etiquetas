<?php

/**
 * Motor de Etiquetas - CodeForce Architect (Versão Local/Standalone)
 * Arquivo: backend/gerador.php
 */

// Verifica se o formulário foi enviado via POST
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['cf_action'])) {

  $acao = $_POST['cf_action'];
  $q = (int)($_POST['qtd'] ?? 1);
  $zpl_final = "";

  // ==========================================
  // ROTA MODELO 1: COLUNA ÚNICA
  // ==========================================
  if ($acao === 'gerar_etiqueta_bss') {

    $est = date('d/m/Y', strtotime($_POST['data_est']));
    $val = date('d/m/Y', strtotime($_POST['data_val']));
    $aut = mb_strtoupper(mb_substr($_POST['autoclave'] ?? '', 0, 15), 'UTF-8');
    $lot = mb_strtoupper(mb_substr($_POST['lote'] ?? '', 0, 15), 'UTF-8');
    $mat = mb_strtoupper(mb_substr($_POST['material'] ?? '', 0, 30), 'UTF-8');
    $op  = mb_strtoupper(mb_substr($_POST['operador'] ?? '', 0, 20), 'UTF-8');
    $obs = mb_strtoupper(mb_substr($_POST['obs'] ?? '', 0, 40), 'UTF-8');

    $zpl_corpo = "
^XA^CI28^PW560^LL280^MD15^LH0,0
^CF0,22,22
^FO80,30^FDDATA ESTERILIZACAO:^FS ^FO350,30^FD{$est}^FS ^FO345,52^GB160,1,1^FS
^FO80,65^FDDATA VALIDADE:^FS ^FO280,65^FD{$val}^FS ^FO275,87^GB230,1,1^FS
^FO80,100^FDAUTOCLAVE:^FS ^FO230,100^FD{$aut}^FS ^FO225,122^GB280,1,1^FS
^FO80,135^FDCICLO/LOTE:^FS ^FO240,135^FD{$lot}^FS ^FO235,157^GB270,1,1^FS
^FO80,170^FDMATERIAL:^FS ^FO215,170^FD{$mat}^FS ^FO210,192^GB295,1,1^FS
^FO80,205^FDOPERADOR:^FS ^FO225,205^FD{$op}^FS ^FO220,227^GB285,1,1^FS
^FO80,240^FDOBS.:^FS ^FO155,240^FD{$obs}^FS ^FO150,262^GB355,1,1^FS
^XZ";

    $zpl_final = str_repeat($zpl_corpo, $q);
  }

  // ==========================================
  // ROTA MODELO 2: DUPLO (2 Colunas)
  // ==========================================
  elseif ($acao === 'gerar_etiqueta_dupla_coluna') {

    $zpl_blocos = "";

    for ($i = 1; $i <= 2; $i++) {
      $est = date('d/m/y', strtotime($_POST["d{$i}_est"]));
      $val = date('d/m/y', strtotime($_POST["d{$i}_val"]));
      $aut = mb_strtoupper(mb_substr($_POST["d{$i}_aut"] ?? '', 0, 10), 'UTF-8');
      $lot = mb_strtoupper(mb_substr($_POST["d{$i}_lot"] ?? '', 0, 5), 'UTF-8');
      $mat = mb_strtoupper(mb_substr($_POST["d{$i}_mat"] ?? '', 0, 10), 'UTF-8');
      $op  = mb_strtoupper(mb_substr($_POST["d{$i}_op"] ?? '', 0, 10), 'UTF-8');

      $y = ($i - 1) * 140;

      $zpl_blocos .= "
^CF0,20,20
^FO80," . ($y + 20) . "^FDESTERILIZAÇÃO: {$est}^FS ^FO320," . ($y + 20) . "^FDVALIDADE: {$val}^FS
^FO80," . ($y + 55) . "^FDAUTOCLAVE: {$aut}^FS ^FO320," . ($y + 55) . "^FDCICLO/LOTE: {$lot}^FS
^FO80," . ($y + 90) . "^FDMATERIAL: {$mat}^FS ^FO320," . ($y + 90) . "^FDOPERADOR: {$op}^FS";

      if ($i == 1) {
        $zpl_blocos .= "^FO40,140^GB480,1,1,D,1^FS";
      }
    }

    $template_final = "^XA^CI28^PW560^LL280^MD15^LH0,0" . $zpl_blocos . "^XZ";
    $zpl_final = str_repeat($template_final, $q);
  }

  // ==========================================
  // ROTA MODELO 3: TRIPLO (2 Colunas)
  // ==========================================
  elseif ($acao === 'gerar_etiqueta_tripla') {

    $zpl_blocos = "";

    for ($i = 1; $i <= 3; $i++) {
      $est = date('d/m/y', strtotime($_POST["t{$i}_est"]));
      $val = date('d/m/y', strtotime($_POST["t{$i}_val"]));
      $aut = mb_strtoupper(mb_substr($_POST["t{$i}_aut"] ?? '', 0, 10), 'UTF-8');
      $lot = mb_strtoupper(mb_substr($_POST["t{$i}_lot"] ?? '', 0, 10), 'UTF-8');
      $mat = mb_strtoupper(mb_substr($_POST["t{$i}_mat"] ?? '', 0, 10), 'UTF-8');
      $op  = mb_strtoupper(mb_substr($_POST["t{$i}_op"] ?? '', 0, 10), 'UTF-8');

      $y = ($i - 1) * 93;

      $zpl_blocos .= "
^CF0,18,18
^FO80," . ($y + 15) . "^FDESTERILIZAÇÃO: {$est}^FS ^FO320," . ($y + 15) . "^FDVALIDADE: {$val}^FS
^FO80," . ($y + 42) . "^FDAUTOCLAVE: {$aut}^FS ^FO320," . ($y + 42) . "^FDCICLO/LOTE: {$lot}^FS
^FO80," . ($y + 69) . "^FDMATERIAL: {$mat}^FS ^FO320," . ($y + 69) . "^FDOPERADOR: {$op}^FS";

      if ($i < 3) {
        $zpl_blocos .= "^FO40," . ($y + 92) . "^GB480,1,1,D,1^FS";
      }
    }

    $template_final = "^XA^CI28^PW560^LL280^MD15^LH0,0" . $zpl_blocos . "^XZ";
    $zpl_final = str_repeat($template_final, $q);
  }

  // ==========================================
  // ROTA MODELO 4: INTEGRAÇÃO ERP (50x30mm)
  // ==========================================
  elseif ($acao === 'gerar_etiqueta_erp') {

    $produto_id = (int)($_POST['produto_id'] ?? 0);
    if ($produto_id <= 0) die("Erro: ID do produto inválido.");

    $produto = buscarDadosDoProdutoNoERP($produto_id);
    if (!$produto) die("Erro: Produto não encontrado no banco.");

    $has_preco   = isset($_POST['mostrar_preco']);
    $has_codigo  = isset($_POST['mostrar_codigo']);
    $frase       = mb_strtoupper($_POST['frase_adicional'] ?? '', 'UTF-8');
    $has_frase   = !empty($frase);

    $descricao = mb_strtoupper(mb_substr($produto['nome'], 0, 50), 'UTF-8');
    $preco_fmt = 'R$ ' . number_format($produto['preco'], 2, ',', '.');
    $codigo_barras = str_pad($produto['id'], 6, '0', STR_PAD_LEFT);

    // ---------------------------------------------------------
    // MOTOR DE EQUILÍBRIO VISUAL E CENTRALIZAÇÃO
    // ---------------------------------------------------------
    // Cenário 1: Tudo ativado (O mais apertado)
    $y_start = 30;
    $f_nome  = 28;
    $f_preco = 32;
    $h_bar   = 35;
    $gap     = 8;

    if ($has_codigo && $has_preco && !$has_frase) {
      $y_start = 20;
      $f_nome = 30;
      $f_preco = 45;
      $h_bar = 50;
      $gap = 15;
    } elseif (!$has_codigo && $has_preco && $has_frase) {
      $y_start = 20;
      $f_nome = 34;
      $f_preco = 50;
      $gap = 15;
    } elseif ($has_codigo && !$has_preco && $has_frase) {
      $y_start = 20;
      $f_nome = 32;
      $h_bar = 50;
      $gap = 15;
    } elseif (!$has_codigo && !$has_preco && $has_frase) {
      $y_start = 60;
      $f_nome = 38;
      $gap = 35;
    } elseif (!$has_codigo && $has_preco && !$has_frase) {
      $y_start = 40;
      $f_nome = 36;
      $f_preco = 70;
      $gap = 25;
    } elseif ($has_codigo && !$has_preco && !$has_frase) {
      $y_start = 35;
      $f_nome = 34;
      $h_bar = 70;
      $gap = 20;
    } elseif (!$has_codigo && !$has_preco && !$has_frase) {
      $y_start = 80;
      $f_nome = 42;
    }

    $zpl_blocos = "";
    $y = $y_start;

    // 1. NOME DO PRODUTO
    $zpl_blocos .= "^CF0,$f_nome,$f_nome\n";
    $zpl_blocos .= "^FO16,$y^FB368,3,0,C^FD{$descricao}^FS\n";

    $caracteres_por_linha = (int)(368 / ($f_nome * 0.6));
    $linhas_usadas = ceil(strlen($descricao) / $caracteres_por_linha);
    if ($linhas_usadas > 3) $linhas_usadas = 3;

    $y += ($f_nome * $linhas_usadas) + $gap;

    // 2. PREÇO
    if ($has_preco) {
      $zpl_blocos .= "^CF0,$f_preco,$f_preco\n";
      $zpl_blocos .= "^FO16,$y^FB368,1,0,C^FD{$preco_fmt}^FS\n";
      $y += $f_preco + $gap;
    }

    // 3. CÓDIGO DE BARRAS
    if ($has_codigo) {
      $zpl_blocos .= "^BY3,2,$h_bar\n";
      $zpl_blocos .= "^FO50,$y^BCN,$h_bar,Y,N,N^FD{$codigo_barras}^FS\n";

      // O PULO DO GATO: Aumentamos o respiro de 25 para 45 pontos 
      // para compensar os números gigantes do ^BY3
      $y += $h_bar + 45;
    }

    // 4. FRASE ADICIONAL
    if ($has_frase) {
      $zpl_blocos .= "^CF0,26,26\n";
      $zpl_blocos .= "^FO6,$y^FB400,1,0,C^FD{$frase}^FS\n";
    }

    $zpl_corpo = "^XA^CI28^PW400^LL240^MD15^LH0,0\n" . $zpl_blocos . "^XZ";
    $zpl_final = str_repeat($zpl_corpo, $q);
  }

  // ==========================================
  // DISPARO PARA A API LABELARY
  // ==========================================
  if (!empty($zpl_final)) {
    $url = "http://api.labelary.com/v1/printers/8dpmm/labels/2.75x1.38/0/";
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $zpl_final);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, ["Accept: application/pdf"]);
    $pdf = curl_exec($ch);
    $http_status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($http_status == 200 && $pdf) {
      header('Content-Type: application/pdf');
      header('Content-Disposition: inline; filename="etiquetas_codeforce.pdf"');
      echo $pdf;
      exit;
    } else {
      die("Erro ao gerar a etiqueta na API Labelary. Status HTTP: " . $http_status);
    }
  } else {
    die("Erro: Nenhuma ação de etiqueta reconhecida.");
  }
} else {
  // Bloqueia acesso direto à URL do arquivo sem enviar o formulário
  die("Acesso inválido. Use os formulários para gerar as etiquetas.");
}


// Função para simular a busca no banco do ERP
function buscarDadosDoProdutoNoERP($id)
{
  // Configurações padrão do XAMPP/Laragon (Ajuste se necessário)
  $host = 'localhost';
  $dbname = 'erp_simulado';
  $user = 'root';
  $pass = ''; // No XAMPP a senha padrão é vazia

  try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Busca o produto pelo ID
    $stmt = $pdo->prepare("SELECT id, nome, preco FROM produtos WHERE id = :id LIMIT 1");
    $stmt->execute(['id' => $id]);

    return $stmt->fetch(PDO::FETCH_ASSOC);
  } catch (PDOException $e) {
    die("Erro de conexão com o banco de dados: " . $e->getMessage());
  }
}
