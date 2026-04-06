<div class="grid">
    <div class="form-group">
        <label for="nome">Nome completo</label>
        <input id="nome" name="nome" type="text" value="<?= $clientes?->getNome() ?>" required placeholder="Nome">
    </div>

    <div class="form-group">
        <label for="cpf">CPF</label>
        <input id="cpf" name="cpf" type="text" required value="<?= $clientes?->getCpf() ?>" placeholder="CPF">
    </div>

    <div class="form-group">
        <label for="telefone">Telefone</label>
        <input id="telefone" name="telefone" type="text" required value="<?= $clientes?->getTelefone() ?>" placeholder="Telefone">
    </div>

    <div class="form-group">
        <label for="entrada">Data de entrada</label>
        <input id="entrada" name="entrada" type="date" required value="<?= $clientes?->getDataEntrada() ?>">
    </div>

    <div class="form-group">
        <label for="saida">Data de saída</label>
        <input id="saida" name="saida" type="date" required value="<?= $clientes?->getDataSaida() ?>">
    </div>

    <div class="form-group">
        <label for="quarto">Número do quarto</label>
        <input id="quarto" name="quarto" type="number" required value="<?= $clientes?->getNumQuarto() ?>" placeholder="0">
    </div>

    <div class="form-group">
        <label for="pessoas">Quantidade de pessoas</label>
        <input id="pessoas" name="pessoas" type="number" min="1" step="1" value="1" required value="<?= $clientes?->getQdtPessoas() ?>" placeholder="0">
    </div>

    <div class="form-group">
        <label for="valor">Valor pago (R$)</label>
        <input id="valor" name="valor" type="number" min="0" step="0.01" required value="<?= $clientes?->getValorPago() ?>" placeholder="0,0">
    </div>
</div>