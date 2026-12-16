<div class="login-box">
    <div class="card card-outline card-primary shadow">
        <div class="card-header text-center">
            <h3 class="mb-0">Product Management Login</h3>
        </div>

        <div class="card-body">
            <p class="login-box-msg">Sign in to start your session</p>

            <?= $this->Flash->render() ?>

            <?= $this->Form->create(null, ['class' => 'login-form']) ?>

            <div class="mb-3">
                <?= $this->Form->control('username', [
                    'type' => 'text',
                    'label' => false,
                    'placeholder' => 'Username',
                    'class' => 'form-control',
                    'required' => true,
                    'templates' => [
                        'inputContainer' => '{{content}}',
                    ],
                ]) ?>
            </div>

            <div class="mb-3">
                <?= $this->Form->control('password', [
                    'label' => false,
                    'placeholder' => 'Password',
                    'class' => 'form-control',
                    'required' => true,
                    'templates' => [
                        'inputContainer' => '{{content}}',
                    ],
                ]) ?>
            </div>

            <div class="d-grid">
                <?= $this->Form->button('Sign In', [
                    'class' => 'btn btn-primary',
                ]) ?>
            </div>

            <?= $this->Form->end() ?>
        </div>
    </div>
</div>
