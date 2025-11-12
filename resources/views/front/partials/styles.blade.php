<!-- Google Web Fonts -->
<link rel="preconnect" href="https://fonts.gstatic.com" />
<link
    href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&display=swap"
    rel="stylesheet"
/>

<!-- Font Awesome -->
<link
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.0/css/all.min.css"
    rel="stylesheet"
/>

<!-- Libraries Stylesheet -->
<link href="{{ asset('front/lib/owlcarousel/assets/owl.carousel.min.css') }}" rel="stylesheet" />

<!-- Customized Bootstrap Stylesheet -->
<link href="{{ asset('front/css/style.css') }}" rel="stylesheet" />

<script type="text/javascript" src="https://platform-api.sharethis.com/js/sharethis.js#property=652908226c778e001992a60c&product=inline-share-buttons&source=platform" async="async"></script>

<!-- Moderne css style -->
<link href="{{ asset('front/css/modern.css') }}" rel="stylesheet" />
<style> body {
    background: linear-gradient(135deg, #6a5af9, #a75df2);
    background-attachment: fixed;
    background-size: 400% 400%;
    animation: gradientMove 10s ease infinite;
    color: #222;
}

@keyframes gradientMove {
    0% {
        background-position: 0% 50%;
    }
    50% {
        background-position: 100% 50%;
    }
    100% {
        background-position: 0% 50%;
    }
}

    color: #333;
    font-family: 'Inter', sans-serif;


section {
    background-color: #fff;
    border-radius: 20px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.05);
    max-width: 1100px;
    margin: 2rem auto;
    padding: 2rem;
}
/* Animation fluide pour le repli */
.collapsed {
    max-height: 0;
    overflow: hidden;
    transition: max-height 0.4s ease, opacity 0.4s ease;
    opacity: 0;
}

.bg-white {
    transition: max-height 0.4s ease, opacity 0.4s ease;
}

.section-title {
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.fold-btn {
    background: linear-gradient(90deg, #6a5af9, #f36ca4);
    border: none;
    color: white;
    font-weight: 600;
    padding: 5px 10px;
    border-radius: 6px;
    cursor: pointer;
    transition: transform 0.2s ease;
}

.fold-btn:hover {
    transform: scale(1.05);
}
.mouse-hover-underline {
    text-decoration: none; /* Pas de soulignement par défaut */
    transition: all 0.3s ease; /* Animation douce */
}

.mouse-hover-underline:hover {
    text-decoration: none; /* Souligné au survol */
    background: linear-gradient(90deg, #6a5af9, #f36ca4);
    cursor: pointer;
    transition: transform 0.2s ease;

}
.color-titre{
    color: linear-gradient(90deg, #6a5af9, #f36ca4);
}
hr.soft-hr {
    border: none !important;           /* Supprime la bordure par défaut */
    height: 1px !important;            /* Épaisseur de la ligne */
    background-color: rgba(0, 0, 0, 0.1) ; /* Noir très transparent */
    margin: 20px 0 !important;         /* Espacement vertical */
}
</style>