<?php
session_start();

if (!isset($_SESSION['id'])) {
    header("Location: index.php");
    exit;
}

include('conexao.php');

$sql_code = "SELECT * FROM produtos";
$sql_query = $mysqli->query($sql_code) or die("Erro ao buscar produtos: " . $mysqli->error);

$produtos = [];
if ($sql_query->num_rows > 0) {
    while ($row = $sql_query->fetch_assoc()) {
        $produtos[] = $row;
    }
}

function normaliza_categoria($string) {
    $sem_acento = iconv('UTF-8', 'ASCII//TRANSLIT', $string);
    return strtolower(preg_replace('/[^a-z]/', '', $sem_acento));
}

$categorias = ['mercearia', 'padaria', 'bebidas', 'hortifruti', 'frios', 'açougue', 'limpeza'];
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Painel de Produtos</title>
    <style>
        body {
            background-image: url('assets/mercad.webp');
            background-size: cover;
            background-repeat: no-repeat;
            background-attachment: fixed;
            margin: 0;
            font-family: Arial, Helvetica, sans-serif;
        }
        .barra-topo {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background-color: white;
            color: #343a40;
            border-bottom: 1px solid #ccc;
            padding: 10px 20px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }
        .barra-topo h1 {
            margin: 0;
            font-size: 24px;
        }
        .barra-topo .links {
            display: flex;
            gap: 15px;
        }
        .barra-topo a {
            text-decoration: none;
            color: white;
            font-size: 16px;
            padding: 10px 15px;
            border-radius: 5px;
        }
        .suporte {
            background-color:white;
            margin-right: 30px;
        }
        .sair {
            background-color: #dc3545;
        }
        .carrinho {
            background-color: white;
            padding: 10px 15px;
            border-radius: 5px;
            display: flex;
            align-items: center;
        }
        .carrinho span {
            margin-left: 2px;
            font-size: 18px;
        }
        .filtro-btn {
            background-color: #007bff;
            color: white;
            border: none;
            padding: 10px 16px;
            margin: 5px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 16px;
            transition: background-color 0.3s ease;
        }
        .filtro-btn:hover {
            background-color: #0056b3;
        }
        .container {
            padding: 20px;
        }
        .box {
            border: 1px solid #ccc;
            padding: 15px;
            width: 250px;
            text-align: center;
            border-radius: 10px;
            box-shadow: 2px 2px 10px rgba(0, 0, 0, 0.1);
            background-color: white;
        }
        .imagem-produto {
            height: 150px;
            background-color: white;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .comprar {
            background-color: #28a745;
            color: white;
            border: none;
            padding: 10px;
            cursor: pointer;
            border-radius: 5px;
        }
        .comprar:hover {
            background-color: #218838;
        }
        .rodape {
            background-color: #343a40;
            color: white;
            text-align: center;
            padding: 15px;
            position: relative;
            bottom: 0;
            width: 100%;
        }
        .search-box {
            text-align: center;
            margin: 20px 0;
        }
        .search-box input {
            width: 300px;
            padding: 10px;
            font-size: 16px;
            border-radius: 8px;
            border: 1px solid #ccc;
        }
    </style>
</head>
<body>
    <div class="barra-topo">
        <h1>Bem-vindo ao Painel</h1>
        <div class="links">
            <a href="carrinho.php" class="carrinho">
                <img src="assets/lolo.jpg" alt="Carrinho" style="width: 34px; height: 34px;">
                <span>
                    <?php 
                        $cart_count = 0;
                        if (isset($_SESSION['cart'])) {
                            foreach ($_SESSION['cart'] as $product) {
                                $cart_count += $product['quantity'];
                            }
                        }
                        echo $cart_count;
                    ?>
                </span>
            </a>
            <a href="#rodape" class="suporte"> <img src="assets/sup.jpg" alt="suporte" style="width: 34px; height: 34px;"></a>
            <a href="logout.php" class="sair">Sair</a>
        </div>
    </div>

    <div class="search-box">
        <input type="text" id="searchInput" placeholder="Buscar produtos..." onkeyup="buscarProduto()">
    </div>

    <div style="text-align: center; margin: 30px 0;">
        <button class="filtro-btn" onclick="filtrarCategoria('todos')">Todos</button>
        <button class="filtro-btn" onclick="filtrarCategoria('mercearia')">Mercearia</button>
        <button class="filtro-btn" onclick="filtrarCategoria('padaria')">Padaria</button>
        <button class="filtro-btn" onclick="filtrarCategoria('bebidas')">Bebidas</button>
        <button class="filtro-btn" onclick="filtrarCategoria('hortifruti')">Hortifruti</button>
        <button class="filtro-btn" onclick="filtrarCategoria('frios')">Frios</button>
        <button class="filtro-btn" onclick="filtrarCategoria('acougue')">Açougue</button>
        <button class="filtro-btn" onclick="filtrarCategoria('limpeza')">Limpeza</button>
    </div>

    <div class="container" id="produtosContainer">
        <?php
        foreach ($categorias as $categoria) {
            $cat_id = normaliza_categoria($categoria);
            echo "<div class='categoria-bloco' data-categoria='$cat_id'>";
            echo "<h2 style='width: 100%; text-align: center; margin-top: 40px; color: #fff; background-color: rgba(0,0,0,0.6); padding: 10px; border-radius: 8px;'>".ucfirst($categoria)."</h2>";
            echo "<div style='display: flex; flex-wrap: wrap; justify-content: center; gap: 20px;'>";

            foreach ($produtos as $produto) {
                if (normaliza_categoria($produto['categoria']) === $cat_id) {
                    echo "<div class='box' data-nome-produto='" . strtolower($produto['nome_produto']) . "'>";
                    echo "<div class='imagem-produto'>";
                    echo "<img src='{$produto['imagem']}' alt='Imagem do Produto' style='max-width: 60%; height: auto;'>";
                    echo "</div>";
                    echo "<h3>{$produto['nome_produto']}</h3>";
                    echo "<p><strong>Preço:</strong> R$ {$produto['preco']}</p>";
                    echo "<p><strong>Estoque:</strong> {$produto['quantidade']}</p>";
                    echo "<p>{$produto['descricao']}</p>";
                    echo "<a href='carrinho.php?add_to_cart={$produto['id']}' class='comprar'>Adicionar ao Carrinho</a>";
                    echo "</div>";
                }
            }

            echo "</div></div>";
        }
        ?>
    </div>

    <div class="rodape" id="rodape">
        <p>CNPJ: 00.000.000/0001-00</p>
        <p>Suporte: <a href="mailto:naturalvillesuporte@gmail.com" style="color: white;">naturalvillesuporte@gmail.com</a> | Telefone: (11) 99999-9999</p>
    </div>

    <script>
    function filtrarCategoria(categoria) {
        const blocos = document.querySelectorAll('.categoria-bloco');
        blocos.forEach(bloco => {
            const cat = bloco.getAttribute('data-categoria');
            if (categoria === 'todos' || cat === categoria) {
                bloco.style.display = 'block';
            } else {
                bloco.style.display = 'none';
            }
        });
    }

    function buscarProduto() {
        const input = document.getElementById('searchInput').value.toLowerCase();
        const boxes = document.querySelectorAll('.box');

        boxes.forEach(box => {
            const nomeProduto = box.getAttribute('data-nome-produto');
            if (nomeProduto.includes(input)) {
                box.style.display = 'block';
            } else {
                box.style.display = 'none';
            }
        });
    }
    </script>
</body>
</html>