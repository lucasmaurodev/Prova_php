<?php
 
function sanitize($v) {
    return htmlspecialchars(trim($v));
}
//declaração de atributos em variaveis
$peso = isset($_POST['peso']) ? sanitize($_POST['peso']) : null;
$altura = isset($_POST['altura']) ? sanitize($_POST['altura']) : null;
$genero = isset($_POST['genero']) ? sanitize($_POST['genero']) : null;

$erros = [];

// validações básicas
if ($peso === null || $peso === '' || !is_numeric($peso) || floatval($peso) <= 0) {
    $erros[] = "Peso inválido. Informe um número maior que zero.";
}
if ($altura === null || $altura === '' || !is_numeric($altura) || floatval($altura) <= 0) {
    $erros[] = "Altura inválida. Informe um número maior que zero (em metros).";
}
if ($genero === null || !in_array($genero, ['M','F'])) {
    $erros[] = "Gênero inválido. Selecione Masculino ou Feminino.";
}

if (!empty($erros)) {
    echo "<h2>Erros</h2><ul>";
    foreach ($erros as $e) {
        echo "<li>" . $e . "</li>";
    }
    echo "</ul><p><a href=\"imc_form.html\">Voltar ao formulário</a></p>";
    exit;
}

$peso = floatval($peso);
$altura = floatval($altura);


$imc = $peso / ($altura * $altura);
$imc_formatado = number_format($imc, 2, ',', '.');

// tabela de classificação
// array definir classificações dos generos
$classificacoes = [
    'M' => [
        ['min'=>0,     'max'=>18.49, 'label'=>"Abaixo do peso"],
        ['min'=>18.5,  'max'=>24.99, 'label'=>"Peso normal"],
        ['min'=>25.0,  'max'=>29.99, 'label'=>"Sobrepeso (pré-obesidade)"],
        ['min'=>30.0,  'max'=>34.99, 'label'=>"Obesidade grau I"],
        ['min'=>35.0,  'max'=>39.99, 'label'=>"Obesidade grau II"],
        ['min'=>40.0,  'max'=>999,   'label'=>"Obesidade grau III"]
    ],
    'F' => [
        ['min'=>0,     'max'=>18.49, 'label'=>"Abaixo do peso"],
        ['min'=>18.5,  'max'=>24.99, 'label'=>"Peso normal"],
        ['min'=>25.0,  'max'=>29.99, 'label'=>"Sobrepeso (pré-obesidade)"],
        ['min'=>30.0,  'max'=>34.99, 'label'=>"Obesidade grau I"],
        ['min'=>35.0,  'max'=>39.99, 'label'=>"Obesidade grau II"],
        ['min'=>40.0,  'max'=>999,   'label'=>"Obesidade grau III"]
    ]
];
// função para definir classificação dentro da tabela IMC 
function classificarIMC($imc, $genero, $classificacoes) {
    if (!isset($classificacoes[$genero])) return "Classificação não disponível para este gênero.";
    foreach ($classificacoes[$genero] as $faixa) {
        if ($imc >= $faixa['min'] && $imc <= $faixa['max']) {
            return $faixa['label'];
        }
    }
    return "Classificação não encontrada.";
}

$classificacao = classificarIMC($imc, $genero, $classificacoes);
$generoTexto = ($genero === 'M') ? 'Masculino' : 'Feminino';

// Pagina em html para mostrar resultado final
?>
<!doctype html>
<html lang="pt-br">
<head>
  <meta charset="utf-8"/>
  <meta name="viewport" content="width=device-width,initial-scale=1"/>
  <title>Resultado IMC</title>
  <style>
    body { font-family: Arial, sans-serif; max-width:700px; margin:40px auto; padding:10px; }
    .card { border:1px solid #ddd; padding:18px; border-radius:6px; }
    dt { font-weight:600; }
  </style>
</head>
<body>
  <h1>Resultado do Cálculo de IMC</h1>
  <div class="card">
    <dl>
      <dt>Peso informado:</dt>
      <dd><?php echo number_format($peso, 2, ',', '.'); ?> kg</dd>

      <dt>Altura informada:</dt>
      <dd><?php echo number_format($altura, 2, ',', '.'); ?> m</dd>

      <dt>Gênero:</dt>
      <dd><?php echo $generoTexto; ?></dd>

      <dt>IMC calculado:</dt>
      <dd><?php echo $imc_formatado; ?></dd>

      <dt>Classificação:</dt>
      <dd><strong><?php echo $classificacao; ?></strong></dd>
    </dl>
  </div>

  <p><a href="IMC_form.html">Calcular novamente</a></p>

  <hr />
  <small>Nota: as faixas de classificação estão definidas no código (array $classificacoes). Caso sua
  apostila/atividade traga uma tabela diferente por gênero, edite esse array para refletir as faixas corretas.</small>
</body>
</html>