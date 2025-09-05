<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
</body>
</html>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Calculadora Simples</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 40px;
            background-color: #f0f0f0;
        }
        .calculadora {
            background-color: #fff;
            padding: 20px;
            border-radius: 6px;
            width: 300px;
            margin: auto;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        input, select {
            width: 100%;
            margin: 10px 0;
            padding: 8px;
        }
        .resultado {
            margin-top: 20px;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="calculadora">
        <h2>Calculadora</h2>
        <form method="POST">
            <label>Número 1:</label>
            <input type="number" name="num1" required step="any">

            <label>Operação:</label>
            <select name="operacao" required>
                <option value="+">Soma (+)</option>
                <option value="-">Subtração (-)</option>
                <option value="*">Multiplicação (*)</option>
                <option value="/">Divisão (/)</option>
            </select>

            <label>Número 2:</label>
            <input type="number" name="num2" required step="any">

            <input type="submit" value="Calcular">
        </form>

        <?php
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $num1 = $_POST["num1"];
            $num2 = $_POST["num2"];
            $operacao = $_POST["operacao"];
            $resultado = "";

            switch ($operacao) {
                case "+":
                    $resultado = $num1 + $num2;
                    break;
                case "-":
                    $resultado = $num1 - $num2;
                    break;
                case "*":
                    $resultado = $num1 * $num2;
                    break;
                case "/":
                    if ($num2 != 0) {
                        $resultado = $num1 / $num2;
                    } else {
                        $resultado = "Erro: divisão por zero.";
                    }
                    break;
                default:
                    $resultado = "Operação inválida.";
            }

            echo "<div class='resultado'>Resultado: $resultado</div>";
        }
        ?>
    </div>
</body>
</html>
