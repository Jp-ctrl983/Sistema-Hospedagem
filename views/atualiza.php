<?php require_once __DIR__ . '/header.php' ?>
<link rel="stylesheet" href="../css/form_update.css">
<link rel="stylesheet" href="../css/msg_err.css">
</head>

<body>

    <?php require_once __DIR__ . '/mensagem.php'; ?>

    <div class="container">
        <h2>Atualizar Dados do Hóspede</h2>
        <form method="post">
            <?php require_once __DIR__ . '/form.php'; ?>

            <input type="submit" class="btn-submit" value="Salvar Alterações">
            <a href="/tabela" class="btn-voltar">Voltar</a>
        </form>
    </div>
</body>

</html>