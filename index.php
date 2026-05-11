<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Meu Projeto PHP</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            background-color: #f0f4f8;
        }
        .container {
            background: white;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 4px 16px rgba(0,0,0,0.1);
            text-align: center;
            max-width: 500px;
            width: 90%;
        }
        h1 {
            color: #4a5568;
            margin-bottom: 10px;
        }
        p {
            color: #718096;
            line-height: 1.6;
        }
        .info {
            background: #ebf8ff;
            border-left: 4px solid #4299e1;
            padding: 12px 16px;
            margin-top: 20px;
            border-radius: 4px;
            text-align: left;
            font-size: 14px;
            color: #2b6cb0;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Bem-vindo ao PHP!</h1>
        <p>Seu servidor Apache com PHP está funcionando corretamente.</p>
        <div class="info">
            <strong>Versão do PHP:</strong> <?php echo phpversion(); ?><br>
            <strong>Data/Hora:</strong> <?php echo date('d/m/Y H:i:s'); ?><br>
            <strong>Servidor:</strong> <?php echo $_SERVER['SERVER_SOFTWARE'] ?? 'Apache'; ?>
        </div>
    </div>
</body>
</html>
