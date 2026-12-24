/* ==========================================================================
   app.js — interactions communes aux deux espaces
   Aucune dependance autre que Bootstrap 5 (deja charge dans les layouts).
   ========================================================================== */

(function () {
    'use strict';

    /* ---------------------------------------------------------------------
     | 1. Notifications : fermeture manuelle et disparition automatique
     * -------------------------------------------------------------------*/

    function dismissFlash(flash) {
        if (!flash || flash.classList.contains('is-leaving')) return;
        flash.classList.add('is-leaving');
        setTimeout(function () { flash.remove(); }, 260);
    }

    function initFlashes() {
        document.querySelectorAll('.flash').forEach(function (flash) {
            var close = flash.querySelector('.flash__close');
            if (close) {
                close.addEventListener('click', function () { dismissFlash(flash); });
            }

            // Les messages d'erreur restent affiches plus longtemps.
            var delay = flash.classList.contains('flash--error') ? 9000 : 5500;
            var timer = setTimeout(function () { dismissFlash(flash); }, delay);

            // La disparition est suspendue tant que la souris survole le message.
            flash.addEventListener('mouseenter', function () { clearTimeout(timer); });
            flash.addEventListener('mouseleave', function () {
                timer = setTimeout(function () { dismissFlash(flash); }, 2500);
            });
        });
    }

    /* ---------------------------------------------------------------------
     | 2. Barre laterale de l'administration (mobile)
     * -------------------------------------------------------------------*/

    function initSidebar() {
        var sidebar = document.querySelector('.admin-sidebar');
        var burger = document.querySelector('.admin-burger');
        var backdrop = document.querySelector('.sidebar-backdrop');

        if (!sidebar || !burger) return;

        function open() {
            sidebar.classList.add('is-open');
            if (backdrop) backdrop.classList.add('is-open');
            document.body.style.overflow = 'hidden';
        }

        function close() {
            sidebar.classList.remove('is-open');
            if (backdrop) backdrop.classList.remove('is-open');
            document.body.style.overflow = '';
        }

        burger.addEventListener('click', function () {
            sidebar.classList.contains('is-open') ? close() : open();
        });

        if (backdrop) backdrop.addEventListener('click', close);

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') close();
        });

        // Referme la barre laterale au retour en mode bureau.
        window.addEventListener('resize', function () {
            if (window.innerWidth >= 992) close();
        });
    }

    /* ---------------------------------------------------------------------
     | 3. Modale de confirmation de suppression
     |
     |    Utilisation : sur le bouton, placer
     |      data-confirm="Message affiche"
     |      data-confirm-title="Titre"           (facultatif)
     |      data-confirm-action="Libelle bouton" (facultatif)
     |    Le bouton doit se trouver dans le formulaire a soumettre.
     * -------------------------------------------------------------------*/

    function initConfirm() {
        var modalEl = document.getElementById('confirmModal');
        if (!modalEl || typeof bootstrap === 'undefined') return;

        var modal = new bootstrap.Modal(modalEl);
        var pendingForm = null;

        var titleEl = modalEl.querySelector('[data-confirm-title]');
        var textEl = modalEl.querySelector('[data-confirm-text]');
        var okBtn = modalEl.querySelector('[data-confirm-ok]');

        document.addEventListener('click', function (e) {
            var trigger = e.target.closest('[data-confirm]');
            if (!trigger) return;

            e.preventDefault();

            pendingForm = trigger.closest('form');
            if (!pendingForm) return;

            if (titleEl) titleEl.textContent = trigger.dataset.confirmTitle || 'Confirmer la suppression';
            if (textEl) textEl.textContent = trigger.dataset.confirm;
            if (okBtn) okBtn.textContent = trigger.dataset.confirmAction || 'Supprimer';

            modal.show();
        });

        if (okBtn) {
            okBtn.addEventListener('click', function () {
                if (!pendingForm) return;
                okBtn.disabled = true;
                okBtn.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Suppression...';
                pendingForm.submit();
            });
        }

        modalEl.addEventListener('hidden.bs.modal', function () {
            pendingForm = null;
            if (okBtn) {
                okBtn.disabled = false;
                okBtn.textContent = 'Supprimer';
            }
        });
    }

    /* ---------------------------------------------------------------------
     | 4. Selecteur de quantite (+ / -)
     * -------------------------------------------------------------------*/

    function initQty() {
        document.querySelectorAll('[data-qty]').forEach(function (widget) {
            var input = widget.querySelector('.qty__input');
            var minus = widget.querySelector('[data-qty-minus]');
            var plus = widget.querySelector('[data-qty-plus]');
            if (!input) return;

            function clamp() {
                var min = parseInt(input.min || '1', 10);
                var max = parseInt(input.max || '999999', 10);
                var val = parseInt(input.value || min, 10);

                if (isNaN(val)) val = min;
                val = Math.max(min, Math.min(max, val));
                input.value = val;

                if (minus) minus.disabled = val <= min;
                if (plus) plus.disabled = val >= max;

                // Previent la ligne du panier qu'elle doit afficher "Mettre a jour".
                widget.dispatchEvent(new CustomEvent('qty:change', { bubbles: true, detail: { value: val } }));
            }

            if (minus) minus.addEventListener('click', function () {
                input.value = parseInt(input.value || '1', 10) - 1;
                clamp();
            });

            if (plus) plus.addEventListener('click', function () {
                input.value = parseInt(input.value || '0', 10) + 1;
                clamp();
            });

            input.addEventListener('change', clamp);
            input.addEventListener('blur', clamp);

            clamp();
        });
    }

    /* ---------------------------------------------------------------------
     | 5. Lignes du panier : le bouton "Mettre a jour" n'apparait
     |    que si la quantite a reellement change.
     * -------------------------------------------------------------------*/

    function initCartLines() {
        document.querySelectorAll('[data-cart-line]').forEach(function (line) {
            var input = line.querySelector('.qty__input');
            var button = line.querySelector('[data-cart-update]');
            if (!input || !button) return;

            var initial = input.value;

            function sync() {
                var changed = input.value !== initial;
                button.classList.toggle('d-none', !changed);
            }

            line.addEventListener('qty:change', sync);
            input.addEventListener('input', sync);
            sync();
        });
    }

    /* ---------------------------------------------------------------------
     | 6. Televersement d'image : apercu immediat et glisser-deposer
     * -------------------------------------------------------------------*/

    function initImageUpload() {
        document.querySelectorAll('[data-image-upload]').forEach(function (zone) {
            var input = zone.querySelector('input[type="file"]');
            var preview = document.querySelector(zone.dataset.imageUpload);
            var nameEl = zone.querySelector('[data-image-name]');
            if (!input) return;

            function show(file) {
                if (!file || !file.type.startsWith('image/')) return;

                if (nameEl) {
                    nameEl.textContent = file.name + ' (' + Math.round(file.size / 1024) + ' Ko)';
                }

                if (preview) {
                    var reader = new FileReader();
                    reader.onload = function (e) {
                        preview.src = e.target.result;
                        preview.classList.remove('d-none');
                    };
                    reader.readAsDataURL(file);
                }
            }

            zone.addEventListener('click', function (e) {
                if (e.target !== input) input.click();
            });

            input.addEventListener('change', function () { show(input.files[0]); });

            ['dragenter', 'dragover'].forEach(function (evt) {
                zone.addEventListener(evt, function (e) {
                    e.preventDefault();
                    zone.classList.add('is-dragover');
                });
            });

            ['dragleave', 'drop'].forEach(function (evt) {
                zone.addEventListener(evt, function (e) {
                    e.preventDefault();
                    zone.classList.remove('is-dragover');
                });
            });

            zone.addEventListener('drop', function (e) {
                var file = e.dataTransfer.files[0];
                if (!file) return;
                input.files = e.dataTransfer.files;
                show(file);
            });
        });
    }

    /* ---------------------------------------------------------------------
     | 7. Filtres : envoi automatique du formulaire au changement
     * -------------------------------------------------------------------*/

    function initAutoFilters() {
        document.querySelectorAll('[data-auto-submit]').forEach(function (el) {
            el.addEventListener('change', function () {
                el.form && el.form.submit();
            });
        });

        // Recherche : envoi differe apres la frappe.
        document.querySelectorAll('[data-search-debounce]').forEach(function (input) {
            var timer = null;
            input.addEventListener('input', function () {
                clearTimeout(timer);
                timer = setTimeout(function () {
                    input.form && input.form.submit();
                }, 550);
            });
        });
    }

    /* ---------------------------------------------------------------------
     | 8. Protection contre le double envoi des formulaires
     * -------------------------------------------------------------------*/

    function initSubmitGuard() {
        document.querySelectorAll('form[data-guard]').forEach(function (form) {
            form.addEventListener('submit', function () {
                var btn = form.querySelector('[type="submit"]');
                if (!btn || btn.dataset.busy) return;

                btn.dataset.busy = '1';
                btn.disabled = true;
                var label = btn.dataset.busyLabel || 'Traitement...';
                btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>' + label;

                // Securite : si la page ne change pas, le bouton redevient actif.
                setTimeout(function () {
                    btn.disabled = false;
                    delete btn.dataset.busy;
                }, 8000);
            });
        });
    }

    /* ---------------------------------------------------------------------
     | 9. Pre-remplissage des comptes de demonstration (page de connexion)
     * -------------------------------------------------------------------*/

    function initDemoFill() {
        document.querySelectorAll('[data-demo-fill]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var email = document.getElementById('email');
                var password = document.getElementById('password');
                if (email) email.value = btn.dataset.demoEmail || '';
                if (password) password.value = btn.dataset.demoPassword || '';
                if (email) email.focus();
            });
        });
    }

    /* ---------------------------------------------------------------------
     | 10. Infobulles Bootstrap
     * -------------------------------------------------------------------*/

    function initTooltips() {
        if (typeof bootstrap === 'undefined') return;
        document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(function (el) {
            new bootstrap.Tooltip(el);
        });
    }

    /* ---------------------------------------------------------------------
     | Demarrage
     * -------------------------------------------------------------------*/

    document.addEventListener('DOMContentLoaded', function () {
        initFlashes();
        initSidebar();
        initConfirm();
        initQty();
        initCartLines();
        initImageUpload();
        initAutoFilters();
        initSubmitGuard();
        initDemoFill();
        initTooltips();
    });
})();
