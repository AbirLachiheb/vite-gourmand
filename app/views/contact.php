<?php
$title = 'Contact';

ob_start();
?>

<h1 class="mb-5">
    Contact 📞
</h1>

<div class="row">

    <div class="col-md-6">

        <div class="card shadow-sm">

            <div class="card-body">

                <h3 class="mb-4">
                    Informations de contact
                </h3>

                <p>
                    <strong>Entreprise :</strong>
                    Vite & Gourmand
                </p>

                <p>
                    <strong>Adresse :</strong>
                    Bordeaux, France
                </p>

                <p>
                    <strong>Téléphone :</strong>
                    05 00 00 00 00
                </p>

                <p>
                    <strong>Email :</strong>
                    contact@vite-gourmand.fr
                </p>

            </div>

        </div>

    </div>

    <div class="col-md-6">

        <div class="card shadow-sm">

            <div class="card-body">

                <h3 class="mb-4">
                    Formulaire de contact
                </h3>

                <?php if (isset($erreur)) : ?>

                    <div class="alert alert-danger">
                        <?= $erreur; ?>
                    </div>

                <?php endif; ?>

                <?php if (isset($succes)) : ?>

                    <div class="alert alert-success">
                        <?= $succes; ?>
                    </div>

                <?php endif; ?>

                <form method="POST"
                      action="/vite-gourmand/public/contact">

                    <div class="mb-3">

                        <label class="form-label">
                            Titre
                        </label>

                        <input type="text"
                               name="titre"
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

                    <div class="mb-3">

                        <label class="form-label">
                            Message
                        </label>

                        <textarea
                            name="message"
                            class="form-control"
                            rows="5"
                            required
                        ></textarea>

                    </div>

                    <button type="submit"
                            class="btn btn-primary w-100">

                        Envoyer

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