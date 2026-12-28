<!doctype html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Our story | ShopEase</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link
    href="https://fonts.googleapis.com/css2?family=Lora:wght@600;700&family=Poppins:wght@400;500;600;700&display=swap"
    rel="stylesheet" />
  <link rel="stylesheet" href="style.css" />
  <script src="script.js" defer></script>
</head>

<body>
  <header class="site-header">
    <a class="brand" href="index.php"><span class="brand-mark">s.</span><span>shop<span
          class="brand-light">ease</span></span></a><button class="menu-toggle" aria-label="Open navigation"
      aria-expanded="false">
      ☰
    </button>
    <nav class="nav-links">
      <a href="index.php">Home</a><a href="products.php">Shop</a><a class="active" href="about.php">Our Story</a><a
        href="contact.php">Contact</a>
    </nav>
    <div class="header-actions">
      <a class="cart-link" href="products.php#cart-area">Bag <span class="cart-count">0</span></a><button
        class="theme-toggle" aria-label="Toggle dark mode" title="Toggle dark mode">
        ☾
      </button>
    </div>
  </header>
  <main class="page-main">
    <section class="page-intro">
      <p class="eyebrow">A LITTLE ABOUT US</p>
      <h1>Small things. <em>Good feelings.</em></h1>
      <p>
        ShopEase is a student-made concept store built around one simple idea:
        shopping online should feel easy, clear, and a little fun.
      </p>
    </section>
    <section class="story-layout">
      <div class="story-image">
        <img src="https://images.unsplash.com/photo-1441986300917-64674bd600d8?auto=format&fit=crop&w=1000&q=85"
          alt="A bright, carefully arranged clothing store" /><span class="image-caption">A place for everyday
          favourites ✳</span>
      </div>
      <div class="story-copy">
        <p class="eyebrow">THE IDEA BEHIND SHOEASE</p>
        <h2>Less scrolling.<br /><em>More discovering.</em></h2>
        <p>
          We imagined a small online shop where the good stuff is easy to
          find. From useful tech to accessories and comfy everyday pieces, the
          collection is designed to feel friendly rather than overwhelming.
        </p>
        <p>
          This website is a front-end mini project made with HTML, CSS, and
          basic JavaScript. Product details and prices are sample content for
          demonstration only.
        </p>
        <a class="button button-dark" href="products.php">Explore the collection ↗</a>
      </div>
    </section>
    <section class="values-grid">
      <article class="value-card">
        <span>01</span>
        <h3>Our mission</h3>
        <p>
          Make browsing simple and enjoyable with a tidy collection of
          everyday products.
        </p>
      </article>
      <article class="value-card">
        <span>02</span>
        <h3>Our vision</h3>
        <p>
          Create a welcoming little corner of the internet that feels clear,
          useful, and human.
        </p>
      </article>
      <article class="value-card">
        <span>03</span>
        <h3>Our promise</h3>
        <p>
          Keep the experience straightforward, from product details to the
          demo shopping bag.
        </p>
      </article>
    </section>
    <section class="quote-band">
      <p>“A good find doesn’t need to be complicated.”</p>
      <span>— The ShopEase idea</span>
    </section>
  </main>
  <footer class="site-footer">
    <div class="footer-top">
      <a class="brand brand-footer" href="index.php"><span class="brand-mark">s.</span><span>shop<span
            class="brand-light">ease</span></span></a>
      <p>Little finds for everyday life.</p>
      <div class="social-links">
        <a href="#footer">ig</a><a href="#footer">p</a><a href="#footer">f</a>
      </div>
    </div>
    <div class="footer-bottom">
      <span>© 2026 ShopEase student project</span><span>Made with care & a little CSS ✳</span>
      <div>
        <a href="about.php">Our story</a><a href="contact.php">Say hello</a>
      </div>
    </div>
  </footer>
  <div id="toast" class="toast" role="status" aria-live="polite"></div>
</body>

</html>