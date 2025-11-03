<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultado da Tabuada</title>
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
            margin-top: 20px;
            padding: 20px;
            background-color: #f9f9f9;
            border: 2px solid #007bff;
            border-radius: 8px;
            text-align: left;
        }
        .resultado h3 {
            color: #007bff;
            margin-bottom: 15px;
            text-align: center;
        }
        .resultado p {
            font-size: 1.1em;
            margin: 8px 0;
            padding: 8px;
            background-color: #fff;
            border-left: 3px solid #007bff;
            color: #333;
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
        <h2>Gerador de Tabuada</h2>

        <?php
        // 1. Receber o número digitado pelo usuário no formulário
        $numero = $_POST['numero_tabuada'];

        echo '<div class="resultado">';
        echo '<h3>Tabuada do ' . $numero . '</h3>';

        // 2. Utilizar laço de repetição FOR para calcular e exibir a tabuada do 1 ao 10
        for ($i = 1; $i <= 10; $i++) {
            $resultado = $numero * $i;
            
            // 3. Exibir cada linha da tabuada de forma clara
            echo '<p>' . $numero . ' x ' . $i . ' = ' . $resultado . '</p>';
        }

        echo '</div>';
        ?>
    //
        <a href="Tabuada.html" class="btn-voltar">Gerar Outra Tabuada</a>
    </div>
</body>
</html>