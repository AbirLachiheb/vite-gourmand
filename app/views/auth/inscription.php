<?php
$title = 'Inscription';

ob_start();
?>

<div class="row justify-content-center">

    <div class="col-md-6">

        <div class="card">

            <div class="card-body p-4">

                <h1 class="text-center mb-4">
                    Inscription
                </h1>

                <?php if (isset($erreur)) : ?>

                    <div class="alert alert-danger">
                        <?= $erreur; ?>
                    </div>

                <?php endif; ?>

                <form method="POST"
                      action="/vite-gourmand/public/inscription">

                    <div class="mb-3">

                        <label class="form-label">
                            Prénom
                        </label>

                        <input type="text"
                               name="prenom"
                               class="form-control"
                               required>

                    </div>

                    <div class="mb-3">

                        <label class="form-label">
                            Nom
                        </label>

                        <input type="text"
                               name="nom"
                               class="form-control"
                               required>

                    </div>

                    <div class="mb-3">

                        <label class="form-label">
                            Email
                        </label>

                        <input type="email"
                               name="email"
                               class="form-control"
                               required>

                    </div>

                    <div class="mb-4">

                        <label class="form-label">
                            Mot de passe
                        </label>

                        <input type="password"
                               name="mot_de_passe"
                               class="form-control"
                               required>

                    </div>

                    <button type="submit"
                            class="btn btn-primary w-100">

                        S'inscrire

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