<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="titulo-boasvindas mb-0"><?= e($title ?? 'Medicamentos') ?></h3>
    <a href="<?= e(url('medicamento/create')) ?>" class="btn btn-success">Novo Medicamento</a>
</div>

<div class="table-responsive">
    <table class="table table-striped table-bordered align-middle">
        <thead class="table-success">
            <tr>
                <th>Medicamento</th>
                <th>Dosagem</th>
                <th>Horário</th>
                <th>Frequência</th>
                <th>Usuário</th>
                <th class="text-center">Ações</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($medicamentos)): ?>
                <?php foreach ($medicamentos as $medicamento): ?>
                    <?php $horario = substr((string) ($medicamento['horario'] ?? ''), 0, 5); ?>
                    <tr>
                        <td><?= e($medicamento['nome_medicamento']) ?></td>
                        <td><?= e($medicamento['dosagem']) ?></td>
                        <td><?= e($horario) ?></td>
                        <td><?= e($medicamento['frequencia']) ?></td>
                        <td><?= e($medicamento['nome_usuario'] ?? $medicamento['id_usuario']) ?></td>
                        <td class="text-center text-nowrap">
                            <a href="<?= e(url('medicamento/edit/' . $medicamento['id_medicamento'])) ?>" class="btn btn-sm btn-warning">Editar</a>
                            <form action="<?= e(url('medicamento/delete/' . $medicamento['id_medicamento'])) ?>" method="post" class="d-inline" onsubmit="return confirm('Tem certeza que deseja excluir este medicamento?');">
                                <button type="submit" class="btn btn-sm btn-danger">Excluir</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="6" class="text-center text-muted py-4">Nenhum medicamento cadastrado até o momento.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>