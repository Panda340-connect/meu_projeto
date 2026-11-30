<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="titulo-boasvindas h3 mb-0"><?= e($title) ?></h1>
    <a href="<?= e(url('usuario/index')) ?>" class="btn btn-secondary">Voltar</a>
</div>

<form method="post" action="<?= url('usuario/store') ?>" data-validate>
    <input type="hidden" name="csrf" value="<?= e($csrf) ?>">

    <div class="row g-3">
        <div class="col-md-6">
            <label for="nome" class="form-label">Nome</label>
            <input type="text" id="nome" name="nome" class="form-control" value="<?= e($old['nome'] ?? '') ?>">
            <?php if (isset($errors['nome'])): ?>
                <p class="erro text-danger small mt-1 mb-0"><?= e($errors['nome']) ?></p>
            <?php endif; ?>
        </div>

        <div class="col-md-6">
            <label for="email" class="form-label">E-mail</label>
            <input type="email" id="email" name="email" class="form-control" value="<?= e($old['email'] ?? '') ?>">
            <?php if (isset($errors['email'])): ?>
                <p class="erro text-danger small mt-1 mb-0"><?= e($errors['email']) ?></p>
            <?php endif; ?>
        </div>

        <div class="col-md-6">
            <label for="senha" class="form-label">Senha</label>
             <div class="input-group">
                <input type="password" id="senha" name="senha" class="form-control">
                <button class="btn btn-outline-secondary" type="button" id="toggleSenha" aria-label="Mostrar ou ocultar senha">
                    <svg id="iconeOlho" xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" viewBox="0 0 16 16">
                        <path d="M16 8s-3-5.5-8-5.5S0 8 0 8s3 5.5 8 5.5S16 8 16 8M1.173 8a13 13 0 0 1 1.66-2.043C4.12 4.668 5.88 3.5 8 3.5s3.879 1.168 5.168 2.457A13 13 0 0 1 14.828 8q-.086.13-.195.288c-.335.48-.83 1.12-1.465 1.755C11.879 11.332 10.119 12.5 8 12.5s-3.879-1.168-5.168-2.457A13 13 0 0 1 1.172 8z"/>
                        <path d="M8 5.5a2.5 2.5 0 1 0 0 5 2.5 2.5 0 0 0 0-5M4.5 8a3.5 3.5 0 1 1 7 0 3.5 3.5 0 0 1-7 0"/>
                    </svg>
                </button>
            </div>
            <?php if (isset($errors['senha'])): ?>
                <p class="erro text-danger small mt-1 mb-0"><?= e($errors['senha']) ?></p>
            <?php endif; ?>
        </div>

        <div class="col-md-6">
            <label for="telefone" class="form-label">Telefone</label>
            <input type="text" id="telefone" name="telefone" class="form-control" placeholder="(00) 00000-0000" value="<?= e($old['telefone'] ?? '') ?>">
            <?php if (isset($errors['telefone'])): ?>
                <p class="erro text-danger small mt-1 mb-0"><?= e($errors['telefone']) ?></p>
            <?php endif; ?>
        </div>

        <div class="col-md-6">
            <label for="tipo_usuario" class="form-label">Tipo de Usuário</label>
            <?php $tipoAtual = $old['tipo_usuario'] ?? 'Idoso'; ?>
            <select id="tipo_usuario" name="tipo_usuario" class="form-select">
                <option value="Idoso" <?= $tipoAtual === 'Idoso' ? 'selected' : '' ?>>Idoso</option>
                <option value="Cuidador" <?= $tipoAtual === 'Cuidador' ? 'selected' : '' ?>>Cuidador</option>
                <option value="Familiar" <?= $tipoAtual === 'Familiar' ? 'selected' : '' ?>>Familiar</option>
                <option value="Administrador" <?= $tipoAtual === 'Administrador' ? 'selected' : '' ?>>Administrador</option>
            </select>
            <?php if (isset($errors['tipo_usuario'])): ?>
                <p class="erro text-danger small mt-1 mb-0"><?= e($errors['tipo_usuario']) ?></p>
            <?php endif; ?>
        </div>

        <div class="col-12 mt-4">
            <button type="submit" class="btn btn-success">Salvar</button>
        </div>
    </div>
</form>
<script>
    document.getElementById('toggleSenha').addEventListener('click', function () {
        const inputSenha = document.getElementById('senha');
        const icone = document.getElementById('iconeOlho');
        const mostrando = inputSenha.type === 'text';

        inputSenha.type = mostrando ? 'password' : 'text';
        icone.innerHTML = mostrando
            ? '<path d="M16 8s-3-5.5-8-5.5S0 8 0 8s3 5.5 8 5.5S16 8 16 8M1.173 8a13 13 0 0 1 1.66-2.043C4.12 4.668 5.88 3.5 8 3.5s3.879 1.168 5.168 2.457A13 13 0 0 1 14.828 8q-.086.13-.195.288c-.335.48-.83 1.12-1.465 1.755C11.879 11.332 10.119 12.5 8 12.5s-3.879-1.168-5.168-2.457A13 13 0 0 1 1.172 8z"/><path d="M8 5.5a2.5 2.5 0 1 0 0 5 2.5 2.5 0 0 0 0-5M4.5 8a3.5 3.5 0 1 1 7 0 3.5 3.5 0 0 1-7 0"/>'
            : '<path d="m10.79 12.912-1.614-1.615a3.5 3.5 0 0 1-4.474-4.474l-2.06-2.06C.938 6.278 0 8 0 8s3 5.5 8 5.5a7 7 0 0 0 2.79-.588M5.21 3.088A7 7 0 0 1 8 2.5c5 0 8 5.5 8 5.5s-.939 1.721-2.641 3.238l-2.062-2.062a3.5 3.5 0 0 0-4.474-4.474z"/><path d="M5.525 7.646a2.5 2.5 0 0 0 2.829 2.829zm4.95.708-2.829-2.83a2.5 2.5 0 0 1 2.829 2.829zm3.171 6-12-12 .708-.708 12 12z"/>';
    });
</script>