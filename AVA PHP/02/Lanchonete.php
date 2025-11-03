<?php


function sanitize($v) {
    return htmlspecialchars(trim($v));
}

// Definição de arrays dos produtos e preços
$cardapio = [
    'salgados' => [
        'coxinha' => ['nome' => 'Coxinha', 'preco' => 6.00],
        'risole' => ['nome' => 'Risole', 'preco' => 5.50],
        'esfiha' => ['nome' => 'Esfiha', 'preco' => 7.00]
    ],
    'hamburgueres' => [
        'hamburguer_simples' => ['nome' => 'Hambúrguer Simples', 'preco' => 15.00],
        'x_bacon' => ['nome' => 'X-Bacon', 'preco' => 18.00],
        'x_tudo' => ['nome' => 'X-Tudo', 'preco' => 22.00]
    ],
    'pizzas' => [
        'pizza_calabresa' => ['nome' => 'Pizza Calabresa (Fatia)', 'preco' => 10.00],
        'pizza_frango' => ['nome' => 'Pizza Frango (Fatia)', 'preco' => 11.00],
        'pizza_portuguesa' => ['nome' => 'Pizza Portuguesa (Fatia)', 'preco' => 12.00]
    ],
    'bebidas' => [
        'refrigerante' => ['nome' => 'Refrigerante', 'preco' => 8.00],
        'suco' => ['nome' => 'Suco', 'preco' => 7.50],
        'agua' => ['nome' => 'Água', 'preco' => 4.00]
    ]
];

// Arrays para armazenar os itens do pedido por categoria
$pedido = [];
$subtotais = [
    'Salgados' => 0,
    'Hambúrgueres' => 0,
    'Pizzas' => 0,
    'Bebidas' => 0
];

// Processar Salgados
foreach ($cardapio['salgados'] as $key => $item) {
    $qtd = isset($_POST[$key]) ? intval($_POST[$key]) : 0;
    if ($qtd > 0) {
        $subtotal = $qtd * $item['preco'];
        $pedido['Salgados'][] = [
            'nome' => $item['nome'],
            'quantidade' => $qtd,
            'preco_unitario' => $item['preco'],
            'subtotal' => $subtotal
        ];
        $subtotais['Salgados'] += $subtotal;
    }
}

// Processar Hambúrgueres
foreach ($cardapio['hamburgueres'] as $key => $item) {
    $qtd = isset($_POST[$key]) ? intval($_POST[$key]) : 0;
    if ($qtd > 0) {
        $subtotal = $qtd * $item['preco'];
        $pedido['Hambúrgueres'][] = [
            'nome' => $item['nome'],
            'quantidade' => $qtd,
            'preco_unitario' => $item['preco'],
            'subtotal' => $subtotal
        ];
        $subtotais['Hambúrgueres'] += $subtotal;
    }
}

// Processar Pizzas
foreach ($cardapio['pizzas'] as $key => $item) {
    $qtd = isset($_POST[$key]) ? intval($_POST[$key]) : 0;
    if ($qtd > 0) {
        $subtotal = $qtd * $item['preco'];
        $pedido['Pizzas'][] = [
            'nome' => $item['nome'],
            'quantidade' => $qtd,
            'preco_unitario' => $item['preco'],
            'subtotal' => $subtotal
        ];
        $subtotais['Pizzas'] += $subtotal;
    }
}

// Processar Bebidas
foreach ($cardapio['bebidas'] as $key => $item) {
    $qtd = isset($_POST[$key]) ? intval($_POST[$key]) : 0;
    if ($qtd > 0) {
        $subtotal = $qtd * $item['preco'];
        $pedido['Bebidas'][] = [
            'nome' => $item['nome'],
            'quantidade' => $qtd,
            'preco_unitario' => $item['preco'],
            'subtotal' => $subtotal
        ];
        $subtotais['Bebidas'] += $subtotal;
    }
}

// Calcular valor total
$valorTotal = array_sum($subtotais);

// Verificar se há itens no pedido
$temPedido = false;
foreach ($pedido as $categoria => $itens) {
    if (!empty($itens)) {
        $temPedido = true;
        break;
    }
}

?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resumo do Pedido</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            padding: 20px;
        }
        .container {
            background-color: #fff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 700px;
        }
        h1 {
            color: #28a745;
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #28a745;
            padding-bottom: 15px;
        }
        .categoria {
            margin-bottom: 25px;
            border: 1px solid #eee;
            padding: 15px;
            border-radius: 6px;
            background-color: #fcfcfc;
        }
        .categoria h2 {
            color: #007bff;
            margin-top: 0;
            margin-bottom: 15px;
            font-size: 20px;
            border-bottom: 1px solid #eee;
            padding-bottom: 8px;
        }
        .item {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
            border-bottom: 1px solid #f0f0f0;
        }
        .item:last-child {
            border-bottom: none;
        }
        .item-nome {
            flex: 2;
            color: #555;
        }
        .item-qtd {
            flex: 1;
            text-align: center;
            color: #666;
        }
        .item-preco {
            flex: 1;
            text-align: right;
            color: #333;
            font-weight: 500;
        }
        .subtotal-categoria {
            margin-top: 10px;
            padding-top: 10px;
            border-top: 2px solid #ddd;
            font-weight: bold;
            color: #007bff;
            text-align: right;
        }
        .total-final {
            margin-top: 30px;
            padding: 20px;
            background-color: #28a745;
            color: white;
            border-radius: 6px;
            text-align: center;
        }
        .total-final h2 {
            margin: 0;
            font-size: 28px;
        }
        .botoes {
            margin-top: 25px;
            text-align: center;
        }
        .botao {
            display: inline-block;
            padding: 12px 30px;
            background-color: #007bff;
            color: white;
            text-decoration: none;
            border-radius: 4px;
            transition: background-color 0.3s ease;
        }
        .botao:hover {
            background-color: #0056b3;
        }
        .vazio {
            text-align: center;
            padding: 40px;
            color: #999;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>📋 Resumo do Pedido</h1>
        
        <?php if ($temPedido): ?>
            
            <?php foreach ($pedido as $categoria => $itens): ?>
                <?php if (!empty($itens)): ?>
                    <div class="categoria">
                        <h2><?php echo $categoria; ?></h2>
                        <?php foreach ($itens as $item): ?>
                            <div class="item">
                                <div class="item-nome"><?php echo $item['nome']; ?></div>
                                <div class="item-qtd"><?php echo $item['quantidade']; ?>x R$ <?php echo number_format($item['preco_unitario'], 2, ',', '.'); ?></div>
                                <div class="item-preco">R$ <?php echo number_format($item['subtotal'], 2, ',', '.'); ?></div>
                            </div>
                        <?php endforeach; ?>
                        <div class="subtotal-categoria">
                            Subtotal <?php echo $categoria; ?>: R$ <?php echo number_format($subtotais[$categoria], 2, ',', '.'); ?>
                        </div>
                    </div>
                <?php endif; ?>
            <?php endforeach; ?>
            
            <div class="total-final">
                <h2>Valor Total: R$ <?php echo number_format($valorTotal, 2, ',', '.'); ?></h2>
            </div>
            
        <?php else: ?>
            <div class="vazio">
                <h2>⚠️ Nenhum item foi selecionado!</h2>
                <p>Por favor, selecione ao menos um item para fazer seu pedido.</p>
            </div>
        <?php endif; ?>
        
        <div class="botoes">
            <a href="Lanchonete.html" class="botao">🔙 Fazer Novo Pedido</a>
        </div>
    </div>
</body>
</html>