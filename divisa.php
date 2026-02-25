<?php
$url = "https://open.er-api.com/v6/latest/USD";
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 10);
$response = curl_exec($ch);
curl_close($ch);

$data = json_decode($response, true);
$valor = $data['rates']['MXN'] ?? 0;
$resultado = "";

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['cantidad'])) {
    $cantidad = floatval($_POST['cantidad']);
    $convertido = $cantidad * $valor;
    $resultado = "$" . number_format($cantidad, 2) . " USD = $" . number_format($convertido, 2) . " MXN";
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Conversor de Moneda | Chic Exchange</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;700&display=swap" rel="stylesheet">
</head>
<body>
    <div class="container">
        <div class="card">
            <h1>🌸 Conversor de divisas</h1>
            <p class="subtitle">Tipo de cambio actual: <strong>1 USD = <?php echo number_format($valor, 2); ?> MXN</strong></p>
            
            <form method="post">
                <div class="input-group">
                    <label for="cantidad">Cantidad en USD</label>
                    <input type="number" step="0.01" name="cantidad" id="cantidad" placeholder="0.00" required>
                </div>
                <button type="submit">Convertir a Pesos</button>
            </form>

            <?php if ($resultado): ?>
                <div class="result-box">
                    <h3>Resultado:</h3>
                    <p><?php echo $resultado; ?></p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>