<section class="bienvenida" data-testid="bienvenida">
    <h1 class="bienvenida__titulo">¡Bienvenido a {{ config('app.name', 'Laravel') }}!</h1>
    <p class="bienvenida__texto">Nos alegra mucho tenerte por aquí</p>
</section>

<style>
    .bienvenida {
        --arcoiris: #ff0000, #ff7f00, #ffff00, #00ff00, #0000ff, #4b0082, #8f00ff, #ff0000;
        position: relative;
        width: 100%;
        max-width: 56rem;
        margin: 0 auto 1.5rem;
        padding: 2.5rem 1.5rem;
        border-radius: 1rem;
        text-align: center;
        background: linear-gradient(120deg, var(--arcoiris));
        background-size: 300% 300%;
        animation: bienvenida-fondo 8s ease infinite;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
        overflow: hidden;
    }

    .bienvenida::before {
        content: "";
        position: absolute;
        inset: 6px;
        border-radius: calc(1rem - 6px);
        background: rgba(255, 255, 255, 0.88);
    }

    .bienvenida > * {
        position: relative;
    }

    .bienvenida__titulo {
        margin: 0;
        font-size: clamp(2rem, 6vw, 3.5rem);
        font-weight: 800;
        line-height: 1.1;
        background: linear-gradient(90deg, var(--arcoiris));
        background-size: 200% auto;
        -webkit-background-clip: text;
        background-clip: text;
        color: transparent;
        animation: bienvenida-texto 4s linear infinite, bienvenida-rebote 2.5s ease-in-out infinite;
    }

    .bienvenida__texto {
        margin: 0.75rem 0 0;
        font-size: 1.125rem;
        font-weight: 600;
        background: linear-gradient(90deg, var(--arcoiris));
        background-size: 200% auto;
        -webkit-background-clip: text;
        background-clip: text;
        color: transparent;
        animation: bienvenida-texto 6s linear infinite reverse;
    }

    @keyframes bienvenida-fondo {
        0% { background-position: 0% 50%; }
        50% { background-position: 100% 50%; }
        100% { background-position: 0% 50%; }
    }

    @keyframes bienvenida-texto {
        to { background-position: 200% center; }
    }

    @keyframes bienvenida-rebote {
        0%, 100% { transform: translateY(0) scale(1); }
        50% { transform: translateY(-6px) scale(1.03); }
    }

    @media (prefers-color-scheme: dark) {
        .bienvenida::before { background: rgba(10, 10, 10, 0.88); }
    }

    @media (prefers-reduced-motion: reduce) {
        .bienvenida,
        .bienvenida__titulo,
        .bienvenida__texto { animation: none; }
    }
</style>
