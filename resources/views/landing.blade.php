<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Luna Dresses | Elegant Everyday Dresses</title>
    <link rel="stylesheet" href="{{ asset('clothes.css') }}">
</head>
<body>
    <header class="hero">
        <nav class="top-nav">
            <a class="brand" href="{{ route('landing') }}">Luna Dresses</a>
            <div class="top-links">
                <a href="#collection">Collection</a>
                <a href="#about">About</a>
            </div>
        </nav>
        <div class="hero-content">
            <p class="eyebrow">New Spring Collection</p>
            <h1>Find the Dress That Feels Like You</h1>
            <p class="hero-copy">Timeless silhouettes, soft fabrics, and flattering cuts made for brunches, celebrations, and everything in between.</p>
            <a class="cta" href="#collection">Shop Dresses</a>
        </div>
    </header>

    <main>
        <section class="section" id="collection">
            <h2>Featured Dresses</h2>
            <div class="product-grid">
                <article class="card">
                    <div class="dress-preview rose"></div>
                    <h3>Rose Midi Wrap</h3>
                    <p>$89</p>
                    <a href="{{ route('products.rose-wrap') }}">View dress</a>
                </article>
                <article class="card">
                    <div class="dress-preview sky"></div>
                    <h3>Sky Pleated Maxi</h3>
                    <p>$109</p>
                    <a href="{{ route('products.sky-maxi') }}">View dress</a>
                </article>
                <article class="card">
                    <div class="dress-preview noir"></div>
                    <h3>Noir Evening Slip</h3>
                    <p>$129</p>
                    <a href="{{ route('products.noir-slip') }}">View dress</a>
                </article>
            </div>
        </section>

        <section class="section muted" id="about">
            <h2>Designed for confidence</h2>
            <p>Each Luna dress is made with breathable linings, tailored drape, and premium details so you can look polished and feel comfortable all day.</p>
        </section>
    </main>
</body>
</html>
