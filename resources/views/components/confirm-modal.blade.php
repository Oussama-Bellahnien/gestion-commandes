{{--
    Modale de confirmation partagee.
    Declenchee par tout bouton portant l'attribut data-confirm="..."
    (voir public/js/app.js). Le bouton doit se trouver dans le formulaire
    a soumettre.
--}}
<div class="modal fade" id="confirmModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-body">
                <div class="d-flex gap-3">
                    <span class="modal-icon modal-icon--danger">
                        <i class="bi bi-exclamation-triangle"></i>
                    </span>
                    <div>
                        <h5 class="mb-1" data-confirm-title>Confirmer la suppression</h5>
                        <p class="mb-0 text-muted" style="font-size:.88rem" data-confirm-text>
                            Cette action est irreversible.
                        </p>
                    </div>
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-ghost btn-sm" data-bs-dismiss="modal">
                    <i class="bi bi-x-lg"></i> Annuler
                </button>
                <button type="button" class="btn btn-danger btn-sm" data-confirm-ok>
                    Supprimer
                </button>
            </div>
        </div>
    </div>
</div>
