<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Compras - Resultado</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            display: flex;
            justify-content: center;
            align-items: flex-start;
            min-height: 100vh;
            margin: 20px;
        }
        .container {
            background-color: #fff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 500px;
        }
        h2 {
            color: #333;
            text-align: center;
            margin-bottom: 25px;
        }
        .lista-exibicao {
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #eee;
        }
        .lista-exibicao h3 {
            color: #333;
            margin-bottom: 15px;
        }
        .lista-exibicao ul {
            list-style-type: disc;
            padding-left: 25px;
        }
        .lista-exibicao li {
            background-color: #f9f9f9;
            border: 1px solid #eee;
            padding: 10px;
            margin-bottom: 8px;
            border-radius: 4px;
            color: #333;
        }
        .btn-voltar {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 20px;
            background-color: #007bff;
            color: white;
            text-decoration: none;
            border-radius: 4px;
            text-align: center;
            transition: background-color 0.3s ease;
        }
        .btn-voltar:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Minha Lista de Compras</h2>

        <?php
        // 1. Receber o novo item do formulário usando $_POST
        $novoItem = $_POST['item_compra'];

        // 2. Criar array com itens pré-definidos
        $listaCompras = array("Pão", "Leite", "Café");

        // 3. Adicionar o item recebido do formulário à array
        $listaCompras[] = $novoItem;

        // 4. Exibir todos os itens usando foreach em uma lista formatada
        ?>

        <div class="lista-exibicao">
            <h3>Itens da Lista:</h3>
            <ul>
                <?php
                foreach ($listaCompras as $item) {
                    echo "<li>" . htmlspecialchars($item) . "</li>";
                }
                ?>
            </ul>
        </div>

        <a href="Lista_compras.html" class="btn-voltar">Adicionar Outro Item</a>
    </div>
</body>