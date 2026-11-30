<<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="titulo-boasvindas mb-0"><?= e($title ?? 'Refeições') ?></h3>
    <a href="<?= e(url('refeicao/create')) ?>" class="btn btn-success">Nova Refeição</a>
</div>

<div class="table-responsive">
    <table class="table table-striped table-bordered align-middle">
        <thead class="table-success">
            <tr>
                <th>Refeição</th>
                <th>Descrição</th>
                <th>Horário</th>
                <th>Usuário</th>
                <th class="text-center">Ações</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($refeicoes)): ?>
                <?php foreach ($refeicoes as $refeicao): ?>
                    <?php $horario = substr((string) ($refeicao['horario'] ?? ''), 0, 5); ?>
                    <tr>
                        <td><?= e($refeicao['nome_refeicao']) ?></td>
                        <td><?= e($refeicao['descricao']) ?></td>
                        <td><?= e($horario) ?></td>
                        <td><?= e($refeicao['nome_usuario'] ?? $refeicao['id_usuario']) ?></td>
                        <td class="text-center text-nowrap">
                            <a href="<?= e(url('refeicao/edit/' . $refeicao['id_refeicao'])) ?>" class="btn btn-sm btn-warning">Editar</a>
                            <form action="<?= e(url('refeicao/delete/' . $refeicao['id_refeicao'])) ?>" method="post" class="d-inline" onsubmit="return confirm('Tem certeza que deseja excluir esta refeição?');">
                                <button type="submit" class="btn btn-sm btn-danger">Excluir</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="5" class="text-center text-muted py-4">Nenhuma refeição cadastrada até o momento.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>