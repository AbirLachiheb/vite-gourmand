<?php
$title = 'Mot de passe oublié';

ob_start();
?>

<div class="row justify-content-center">

    <div class="col-md-6">

        <div class="card shadow-sm">

            <div class="card-body p-4">

                <h1 class="text-center mb-4">
                    Mot de passe oublié
                </h1>

                <?php if (isset($succes)) : ?>

                    <div class="alert alert-success">
                        <?= $succes; ?>
                    </div>

                <?php endif; ?>

                <form method="POST"
                      action="/vite-gourmand/public/mot-de-passe-oublie">

                    <div class="mb-4">

                        <label class="form-label">
                            Adresse email
                        </label>

                        <input
                            type="email"
                            name="email"
                            class="form-control"
                            required
                        >

                    </div>

                    <button
                        type="submit"
                        class="btn btn-primary w-100"
                    >

                        Envoyer le lien

                    </button>

                </form>

            </div>

        </div>

    </div>

</div>

<?php
$content = ob_get_clean();

require_once '../app/views/layouts/layout.php';
?>