<script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('front/lib/easing/easing.min.js') }}"></script>
<script src="{{ asset('front/lib/owlcarousel/owl.carousel.min.js') }}"></script>

<!-- Template Javascript -->
<script src="{{ asset('front/js/main.js') }}"></script>
<script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
<script>
  AOS.init({ duration: 1000, once: true });
document.addEventListener("DOMContentLoaded", function () {
    // Sélectionner tous les boutons
    const foldButtons = document.querySelectorAll(".fold-btn");

    foldButtons.forEach((btn) => {
        // Trouver le contenu associé (le div suivant)
        const content = btn.closest(".section-title").nextElementSibling;

        // 🟣 Par défaut, on plie le contenu
        content.classList.add("collapsed");
        btn.textContent = "Déplier";

        // 🟢 Ajout de l'événement de clic
        btn.addEventListener("click", function () {
            if (content.classList.contains("collapsed")) {
                content.classList.remove("collapsed");
                btn.textContent = "Plier";
            } else {
                content.classList.add("collapsed");
                btn.textContent = "Déplier";
            }
        });
    });
});


</script>

