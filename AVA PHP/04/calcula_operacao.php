<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultado da Calculadora</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }
        .container {
            background-color: #fff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 400px;
            text-align: center;
        }
        h2 {
            color: #333;
            margin-bottom: 25px;
        }
        .resultado {
            background-color: #f9f9f9;
            border: 2px solid #007bff;
            padding: 20px;
            border-radius: 8px;
            margin: 20px 0;
        }
        .resultado p {
            font-size: 18px;
            color: #333;
            margin: 10px 0;
        }
        .resultado .valor-final {
            font-size: 24px;
            font-weight: bold;
            color: #007bff;
            margin-top: 15px;
        }
        .erro {
            background-color: #f8d7da;
            border: 2px solid #dc3545;
            color: #721c24;
            padding: 15px;
            border-radius: 8px;
            margin: 20px 0;
        }
        .btn-voltar {
            display: inline-block;
            margin-top: 20px;
            padding: 12px 30px;
            background-color: #007bff;
            color: white;
            text-decoration: none;
            border-radius: 4px;
            transition: background-color 0.3s ease;
        }
        .btn-voltar:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Resultado da Calculadora</h2>

        <?php
        // 1. Receber os dois números e a operação do formulário
        $numero1 = $_POST['numero1'];
        $numero2 = $_POST['numero2'];
        $operacao = $_POST['operacao'];

        $resultado = 0;
        $operacaoTexto = "";
        $erro = false;

        // 2. Utilizar estrutura switch para identificar a operação
        switch ($operacao) {
            case 'somar':
                // 3. Realizar o cálculo correspondente
                $resultado = $numero1 + $numero2;
                $operacaoTexto = "Soma (+)";
                break;

            case 'subtrair':
                $resultado = $numero1 - $numero2;
                $operacaoTexto = "Subtração (-)";
                break;

            case 'multiplicar':
                $resultado = $numero1 * $numero2;
                $operacaoTexto = "Multiplicação (*)";
                break;

            case 'dividir':
                // 5. Validação: verificar divisão por zero
                if ($numero2 == 0) {
                    $erro = true;
                } else {
                    $resultado = $numero1 / $numero2;
                    $operacaoTexto = "Divisão (/)";
                }
                break;

            default:
                $erro = true;
                break;
        }

        // 4. Exibir o resultado na tela
        if ($erro && $operacao == 'dividir' && $numero2 == 0) {
            echo '<div class="erro">';
            echo '<p><strong>Erro:</strong> Não é possível dividir por zero!</p>';
            echo '</div>';
        } elseif ($erro) {
            echo '<div class="erro">';
            echo '<p><strong>Erro:</strong> Operação inválida!</p>';
            echo '</div>';
        } else {
            echo '<div class="resultado">';
            echo '<p><strong>Operação:</strong> ' . $operacaoTexto . '</p>';
            echo '<p><strong>Primeiro Número:</strong> ' . $numero1 . '</p>';
            echo '<p><strong>Segundo Número:</strong> ' . $numero2 . '</p>';
            echo '<p class="valor-final"><strong>Resultado:</strong> ' . number_format($resultado, 2, ',', '.') . '</p>';
            echo '</div>';
        }
        ?>

        <a href="Calculadora.html" class="btn-voltar">Nova Operação</a>
    </div>
</body>
</html>