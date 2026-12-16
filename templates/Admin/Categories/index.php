<div class="table-responsive">
    <table class="table table-bordered table-striped">

        <h2>categories</h2>
        <br>
        <div class="mb-3">
            <?= $this->Html->link(
                'Add Category',
                ['action' => 'add'],
                ['class' => 'btn btn-primary']
            ) ?>
        </div>

        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Description</th>
                <th>Created</th>
            </tr>
        </thead>

        <tbody>
            <?php foreach ($categories as $category): ?>
                <tr>
                    <td><?= $category->id ?></td>
                    <td><?= h($category->name) ?></td>
                    <td><?= h($category->description ?? '') ?></td>
                    <td><?= h($category->created) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>

    </table>
</div>