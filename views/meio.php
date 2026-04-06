<?php require_once __DIR__ . '/header.php' ?>
<link rel="stylesheet" href="../css/style.css" />
<link rel="stylesheet" href="../css/button.css">
<link rel="stylesheet" href="../css/msg_err.css">
</head>

<body>

    <?php require_once __DIR__ . '/mensagem.php'; ?>

    <main class="panel">
        <header class="panel-header">
            <div>
                <h1>Cadastro de Hóspedes</h1>
                <p class="muted">Registre check-ins e pagamentos — uso interno</p>
            </div>
            <div class="header-actions">
                <a class="btn-danger" onclick="sair()">Sair</a>
            </div>

            <div id="overlay" class="overlay">
                <div class="modal">
                    <p>Você deseja realmente sair?</p>
                    <button id="confirmar" class="btn-danger button_model">Sim</button>
                    <button id="cancelar" class="btn-danger button_model nao">Não</button>
                </div>
            </div>
        </header>

        <section class="form-section">
            <h2 class="section-title">Novo Hóspede</h2>

            <form method="post">
                <?php require_once __DIR__ . '/form.php'; ?>

                <div class="form-actions">
                    <input type="submit" class="btn-success" value="Cadastrar Hóspede">
                    <button type="reset" class="btn-secondary">Limpar</button>
                </div>
            </form>
        </section>

        <section class="lista-hospedes">
            <div class="section-header">
                <h2 class="section-title">Hóspedes Cadastrados</h2>
                <a href="/tabela" class="btn-link">Atualizar Lista</a>
            </div>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Nome</th>
                            <th>CPF</th>
                            <th>Telefone</th>
                            <th>Entrada</th>
                            <th>Saída</th>
                            <th>Quarto</th>
                            <th>Pessoas</th>
                            <th>Valor (R$)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($hospedes as $item): ?>
                            <?php if ($item->getPrimaryKey() == $_SESSION['id']): ?>
                                <tr>
                                    <td><?= htmlentities($item->getNome()) ?></td>
                                    <td><?= htmlentities($item->cpfFormat()) ?></td>
                                    <td><?= htmlentities($item->telefoneFormat()) ?></td>
                                    <td><?= htmlentities($item->getDataEntrada()) ?></td>
                                    <td><?= htmlentities($item->getDataSaida()) ?></td>
                                    <td><?= htmlentities($item->getNumQuarto()) ?></td>
                                    <td><?= htmlentities($item->getQdtPessoas()) ?></td>
                                    <td><?= htmlentities($item->getValorFormat()) ?></td>
                                </tr>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </main>
    <script src="../js/app.js"></script>
</body>

</html>