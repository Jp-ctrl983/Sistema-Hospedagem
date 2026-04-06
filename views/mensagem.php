<?php if (isset($_SESSION['mensagem'])): ?>
    <div id="msg" class="container_erro">
        <div class="flash_msg">
            <img src="../img/verificar.png" class="img_verificar">
            <p style="margin: 10px;"><?= $_SESSION['mensagem'] ?></p>
            <?php unset($_SESSION['mensagem']); ?>
        </div>
    </div>
<?php endif; ?>

<?php if (isset($_SESSION['mensagem_erro'])): ?>
    <div id="msg" class="container_erro">
        <div class="flash_msg">
            <img src="../img/excluir.png" class="img_verificar">
            <p style="margin: 10px;"><?= $_SESSION['mensagem_erro'] ?></p>
            <?php unset($_SESSION['mensagem_erro']); ?>
        </div>
    </div>
<?php endif; ?>

<script>
    setTimeout(() => {
        document.getElementById('msg').style.display = 'none';
    }, 1500);
</script>