<h1 class="mb-3">Add Category</h1>

<div class="card">
    <div class="card-header">
        <h3 class="card-title">Category Information</h3>
    </div>

    <div class="card-body">
        <?= $this->Form->create($category) ?>

        <div class="mb-3">
            <?= $this->Form->control('name', [
                'label' => 'Category Name',
                'class' => 'form-control'
            ]) ?>
        </div>

        <div class="mb-3">
            <?= $this->Form->control('description', [
                'type' => 'textarea',
                'label' => 'Description',
                'class' => 'form-control'
            ]) ?>
        </div>

        <?= $this->Form->button('Save Category', [
            'class' => 'btn btn-primary'
        ]) ?>

        <?= $this->Form->end() ?>
    </div>
</div>