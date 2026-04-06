<?php require_once __DIR__ . '/header.php' ?>
<link rel="stylesheet" href="../css/tabela_update.css">
<link rel="stylesheet" href="../css/msg_err.css">
</head>

<body>

    <?php require_once __DIR__ . '/mensagem.php'; ?>

    <div class="container">
        <h2>Hóspedes Cadastrados</h2>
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
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($hospedesCadastrados as $item): ?>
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
                            <td class="actions">
                                <a href="/update?id=<?= $item->getId() ?>" class="btn btn-update">Atualizar Dados</a>
                                <a href="/excluir?id=<?= $item->getId() ?>" class="btn excluir">Excluir</a>
                                <a href="/recibo?id=<?= $item->getId() ?>" class="btn btn-pdf" target="_blank">Recibo</a>
                                <a href="/recibo_cliente?id=<?= $item->getId() ?>" class="btn btn-pdf" target="_blank">Recibo do cliente</a>
                            </td>
                        </tr>
                    <?php endif; ?>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <a href="/" class="btn btn-voltar">Voltar</a>
</body>

</html>