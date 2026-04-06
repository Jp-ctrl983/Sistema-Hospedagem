<?php require_once __DIR__ . '/header.php' ?>
<link rel="stylesheet" href="../css/style.css" />
<link rel="stylesheet" href="../css/msg_err.css">
</head>

<body>
    <?php require_once __DIR__ . '/mensagem.php'; ?>
    
    <div class="login-container">
        <div class="login-box">
            <h2>Gerenciamento do Hotel</h2>
            <p class="subtitle">Acesso restrito ao gerente</p>

            <form method="post">
                <input type="email" name="email" placeholder="email" required>
                <input type="password" name="senha" placeholder="Senha" required>
                <button type="submit" class="btn-primary">Entrar</button>
            </form>
        </div>
    </div>
</body>

</html>