```php
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="titulo-boasvindas h3 mb-0"><?= e($title) ?></h1>
    <a href="<?= e(url('usuario/index')) ?>" class="btn btn-secondary">Voltar</a>
</div>

<form method="post" action="<?= url('usuario/update/' . (int) $usuario['id_usuario']) ?>" data-validate>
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
            <label for="senha" class="form-label">Senha (deixe em branco para manter a atual)</label>
            <input type="password" id="senha" name="senha" class="form-control">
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

        <div class="col-12 mt-4 acoes-form">
            <button type="submit" class="btn btn-success">Salvar alterações</button>
            <a class="btn btn-secondary" href="<?= url('usuario/index') ?>">Cancelar</a>
        </div>
    </div>
</form>