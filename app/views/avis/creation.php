<?php
$title = 'Laisser un avis';

ob_start();
?>

<h1 class="mb-5">
    Laisser un avis ⭐
</h1>

<div class="row justify-content-center">

    <div class="col-md-6">

        <div class="card shadow-sm">

            <div class="card-body">

                <form
                    method="POST"
                    action="/vite-gourmand/public/avis/creation"
                >

                    <div class="mb-3">

                        <label class="form-label">
                            Nom du menu
                        </label>

                        <input
                            type="text"
                            name="menu"
                            class="form-control"
                            placeholder="Nom du menu"
                            required
                        >

                    </div>

                    <div class="mb-3">

                        <label class="form-label">
                            Note
                        </label>

                        <input
                            type="number"
                            name="note"
                            min="1"
                            max="5"
                            class="form-control"
                            placeholder="Note /5"
                            required
                        >

                    </div>

                    <div class="mb-4">

                        <label class="form-label">
                            Votre avis
                        </label>

                        <textarea
                            name="commentaire"
                            class="form-control"
                            rows="5"
                            placeholder="Votre avis"
                            required
                        ></textarea>

                    </div>

                    <button
                        type="submit"
                        class="btn btn-primary w-100"
                    >

                        Envoyer l'avis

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