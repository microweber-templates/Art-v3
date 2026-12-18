<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>ART</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Noticia+Text:ital,wght@0,400;0,700;1,400&display=swap">
    <link rel="stylesheet" href="{{ template_asset('css/art.css') }}">
</head>
<body class="Art">
    <header class="site-header">
        <div class="wrap">
            <a class="wordmark" href="#top">ART</a>
            <nav class="nav" id="primary-nav" aria-label="Primary">
                <a href="#top">Home</a>
                <a href="#exhibitions">Exhibitions</a>
                <a href="#artists">Artists</a>
                <a href="#blog">Blog</a>
                <a href="#gallery">Gallery</a>
                <a href="#contacts">Contacts</a>
            </nav>
            <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="primary-nav" aria-label="Menu">
                <span></span><span></span><span></span>
            </button>
        </div>
    </header>
    <div class="nav-overlay" id="nav-overlay"></div>

    <main id="top">
        <section class="hero" style="background-image:url('{{ template_asset('img/gallery/hero.jpg') }}')">
            <div class="wrap">
                <div class="hero-copy">
                    <h1><span class="line">Living art does not</span><span class="line">reproduce the past,</span><span class="line">it continues it. <span class="by">- Auguste Rodin</span></span></h1>
                    <p class="dates">01 May 2022 - 26 Jun 2022</p>
                    <a class="btn" href="#exhibitions">Explore</a>
                </div>
            </div>
        </section>

        <section class="facts" id="exhibitions">
            <div class="wrap fact-row">
                <article class="fact">
                    <div class="icon" aria-hidden="true">
                        <svg viewBox="0 0 64 64" width="50" height="50"><circle cx="32" cy="36" r="16" fill="none" stroke="currentColor" stroke-width="3"/><path d="M32 36V26M32 36l8 5" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round"/><path d="M18 18l6 6M46 18l-6 6M22 14h6M36 14h6" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round"/><path d="M24 54h6M34 54h6" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round"/></svg>
                    </div>
                    <h2>Museum Hours</h2>
                    <p>9:30–6:00, Monday Until 8:00</p>
                </article>
                <article class="fact">
                    <div class="icon" aria-hidden="true">
                        <svg viewBox="0 0 64 64" width="50" height="50"><circle cx="32" cy="36" r="16" fill="none" stroke="currentColor" stroke-width="3"/><path d="M32 36V26M32 36l8 5" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round"/><path d="M18 18l6 6M46 18l-6 6M22 14h6M36 14h6" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round"/><path d="M24 54h6M34 54h6" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round"/></svg>
                    </div>
                    <h2>Museum Location</h2>
                    <p>6100 Hackett Plain Suite 705, London</p>
                </article>
                <article class="fact">
                    <div class="icon" aria-hidden="true">
                        <svg viewBox="0 0 64 64" width="50" height="50"><circle cx="32" cy="36" r="16" fill="none" stroke="currentColor" stroke-width="3"/><path d="M32 36V26M32 36l8 5" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round"/><path d="M18 18l6 6M46 18l-6 6M22 14h6M36 14h6" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round"/><path d="M24 54h6M34 54h6" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round"/></svg>
                    </div>
                    <h2>For Information</h2>
                    <p>+1 234 567 890</p>
                </article>
            </div>
            <div class="wrap preserve">
                <p>Collecting beautiful and significant things goes back a long way in history.<br>Museums not only display but also preserve these works of art for future generations.</p>
                <div class="fact-social">
                    <a href="https://facebook.com/" aria-label="Facebook"><svg viewBox="0 0 24 24" width="24" height="22" aria-hidden="true"><path fill="currentColor" d="M14 9h3V6h-3c-2.2 0-4 1.8-4 4v2H8v3h2v7h3v-7h2.6l.4-3H13v-2c0-.6.4-1 1-1z"/></svg></a>
                    <a href="https://twitter.com/" aria-label="Twitter"><svg viewBox="0 0 24 24" width="24" height="22" aria-hidden="true"><path fill="currentColor" d="M20 7.4c-.6.3-1.2.4-1.9.5.7-.4 1.2-1 1.4-1.8-.6.4-1.3.7-2.1.8A3.2 3.2 0 0 0 12 9.3c0 .3 0 .5.1.8-2.7-.1-5.1-1.4-6.7-3.4-.3.5-.4 1-.4 1.6 0 1.1.6 2.1 1.4 2.7-.5 0-1-.2-1.5-.4 0 1.6 1.1 2.9 2.6 3.2-.3.1-.6.1-.9.1-.2 0-.4 0-.6-.1.4 1.3 1.6 2.2 3 2.3A6.5 6.5 0 0 1 4 17.6 9.1 9.1 0 0 0 9 19c6 0 9.3-5 9.3-9.3v-.4c.6-.5 1.2-1.1 1.7-1.8z"/></svg></a>
                    <a href="https://linkedin.com/" aria-label="LinkedIn"><svg viewBox="0 0 24 24" width="24" height="22" aria-hidden="true"><path fill="currentColor" d="M6.5 9H4V20h2.5V9zM5.2 4C4.4 4 3.8 4.6 3.8 5.4s.6 1.4 1.4 1.4 1.5-.6 1.5-1.4S6 4 5.2 4zM20 20h-2.5v-5.6c0-1.6-.6-2.6-2-2.6-1 0-1.6.7-1.9 1.4-.1.2-.1.6-.1.9V20H11V9h2.4v1.5c.4-.7 1.3-1.7 3.2-1.7 2.3 0 4 1.5 4 4.8V20z"/></svg></a>
                </div>
            </div>
        </section>

        <section class="guest">
            <div class="wrap">
                <article class="guest-card">
                    <h2>Special Guess This Week</h2>
                    <img class="guest-photo" src="{{ template_asset('img/gallery/guest.jpg') }}" alt="">
                    <div class="person">
                        <img src="{{ template_asset('img/gallery/eleanor.jpg') }}" alt="">
                        <div>
                            <strong>Eleanor Paul</strong>
                            <p>From the moment you begin to take your love of astronomy seriously, the thing that is on your mind is what kind of telescope will you get.</p>
                        </div>
                    </div>
                </article>
            </div>
        </section>

        <section class="thoughts" id="blog">
            <div class="wrap">
                <h2>Thoughts &amp; Experiments</h2>
                <div class="posts">
                    <article class="post">
                        <img src="{{ template_asset('img/gallery/post-gallery.jpg') }}" alt="">
                        <time>04/01/2022 12:03 pm</time>
                        <h3>Beauty in Colors: The Spark of Life</h3>
                        <p>It is a long established fact that a reader will be distracted by the readable content of a page when looking at its layout.</p>
                    </article>
                    <article class="post">
                        <img src="{{ template_asset('img/gallery/post-forest.jpg') }}" alt="">
                        <time>04/01/2022 12:02 pm</time>
                        <h3>Pre-Raphaelites at the National Gallery</h3>
                        <p>There are many variations of passages of Lorem Ipsum available, but the majority have suffered alteration in some form.</p>
                    </article>
                    <article class="post">
                        <img src="{{ template_asset('img/gallery/post-hands.jpg') }}" alt="">
                        <time>04/01/2022 12:00 pm</time>
                        <h3>Modern Exhibition: Part One</h3>
                        <p>It is a long established fact that a reader will be distracted by the readable content of a page when looking at its layout.</p>
                    </article>
                </div>
                <nav class="pager" aria-label="Thoughts pages">
                    <a href="#blog">1</a>
                    <a href="#blog">2</a>
                </nav>
            </div>
        </section>

        <section class="artists-sec" id="artists">
            <div class="wrap">
                <h2>Our Artists &amp; Special Guests</h2>
                <div class="artists">
                    <article class="artist">
                        <img src="{{ template_asset('img/gallery/jana.jpg') }}" alt="">
                        <h3>Jana Darker and his abstract art</h3>
                        <p>There are many variations of passages of Lorem Ipsum available, but the majority have suffered alteration in some form.</p>
                    </article>
                    <article class="artist">
                        <img src="{{ template_asset('img/gallery/linda.jpg') }}" alt="">
                        <h3>Linda Grover on the stage</h3>
                        <p>It is a long established fact that a reader will be distracted by the readable content of a page when looking at its layout.</p>
                    </article>
                    <article class="artist">
                        <img src="{{ template_asset('img/gallery/pedro.jpg') }}" alt="">
                        <h3>Pedro Giovanni shows his sculptures</h3>
                        <p>There are many variations of passages of Lorem Ipsum available, but the majority have suffered alteration in some form.</p>
                    </article>
                </div>
            </div>
        </section>

        <section class="band" id="gallery">
            <div class="wrap">
                <h2>VISUAL ARTS</h2>
                <p>Our Passion leads to design, design leads to performance, performance leads to success.<br>We believe that apps and websites should not only be eye catching but actually<br>provide a great user experience that users will remember.</p>
            </div>
        </section>

        <section class="room" style="background-image:url('{{ template_asset('img/gallery/room-red.jpg') }}')">
            <div class="caption">
                <p>Lorem Ipsum has been the industry's standard dummy text</p>
                <span>Author, 13.4.1345</span><br>
                <a href="#contacts">Learn more</a>
            </div>
        </section>
        <section class="room" style="background-image:url('{{ template_asset('img/gallery/room-bronze.jpg') }}')">
            <div class="caption">
                <p>Lorem Ipsum has been the industry's standard dummy text</p>
                <span>Author, 13.4.1345</span><br>
                <a href="#contacts">Learn more</a>
            </div>
        </section>
        <section class="room" style="background-image:url('{{ template_asset('img/gallery/room-viewer.jpg') }}')">
            <div class="caption">
                <p>Lorem Ipsum has been the industry's standard dummy text</p>
                <span>Author, 13.4.1345</span><br>
                <a href="#contacts">Learn more</a>
            </div>
        </section>
        <section class="room" style="background-image:url('{{ template_asset('img/gallery/room-salon.jpg') }}')">
            <div class="caption">
                <p>Lorem Ipsum has been the industry's standard dummy text</p>
                <span>Author, 13.4.1345</span><br>
                <a href="#contacts">Learn more</a>
            </div>
        </section>
        <section class="room" style="background-image:url('{{ template_asset('img/gallery/room-crimson.jpg') }}')">
            <div class="caption">
                <p>Lorem Ipsum has been the industry's standard dummy text</p>
                <span>Author, 13.4.1345</span><br>
                <a href="#contacts">Learn more</a>
            </div>
        </section>

        <section class="about" id="contacts">
            <div class="wrap">
                <h2>About us</h2>
                <p class="kicker">Stu unger rise and fall of a Artist genius</p>
                <img class="about-photo" src="{{ template_asset('img/gallery/about.jpg') }}" alt="">
                <p class="copy">Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged.</p>
                <a class="text-link" href="#top">Learn more</a>
            </div>
        </section>
    </main>

    <footer class="site-footer">
        <div class="wrap foot-grid">
            <div>
                <h2>ART</h2>
                <h3>Opening Hours:</h3>
                <p>Monday - Sunday 9am - 5pm</p>
            </div>
            <div>
                <ul>
                    <li><a href="#exhibitions">Exhibitions</a></li>
                    <li><a href="#artists">Artists</a></li>
                    <li><a href="#gallery">Gallery</a></li>
                </ul>
            </div>
            <div>
                <h3>Phone</h3>
                <p>123-456-7890</p>
                <h3>Email</h3>
                <p><a class="mail" href="mailto:mail@yourcompany.com">mail@yourcompany.com</a></p>
                <h3>Social</h3>
                <p class="social">
                    <a href="https://facebook.com/" aria-label="Facebook"><svg viewBox="0 0 24 24" width="24" height="24" aria-hidden="true"><path fill="currentColor" d="M14 9h3V6h-3c-2.2 0-4 1.8-4 4v2H8v3h2v7h3v-7h2.6l.4-3H13v-2c0-.6.4-1 1-1z"/></svg></a>
                    <a href="https://twitter.com/" aria-label="Twitter"><svg viewBox="0 0 24 24" width="24" height="24" aria-hidden="true"><path fill="currentColor" d="M20 7.4c-.6.3-1.2.4-1.9.5.7-.4 1.2-1 1.4-1.8-.6.4-1.3.7-2.1.8A3.2 3.2 0 0 0 12 9.3c0 .3 0 .5.1.8-2.7-.1-5.1-1.4-6.7-3.4-.3.5-.4 1-.4 1.6 0 1.1.6 2.1 1.4 2.7-.5 0-1-.2-1.5-.4 0 1.6 1.1 2.9 2.6 3.2-.3.1-.6.1-.9.1-.2 0-.4 0-.6-.1.4 1.3 1.6 2.2 3 2.3A6.5 6.5 0 0 1 4 17.6 9.1 9.1 0 0 0 9 19c6 0 9.3-5 9.3-9.3v-.4c.6-.5 1.2-1.1 1.7-1.8z"/></svg></a>
                    <a href="https://linkedin.com/" aria-label="LinkedIn"><svg viewBox="0 0 24 24" width="24" height="24" aria-hidden="true"><path fill="currentColor" d="M6.5 9H4V20h2.5V9zM5.2 4C4.4 4 3.8 4.6 3.8 5.4s.6 1.4 1.4 1.4 1.5-.6 1.5-1.4S6 4 5.2 4zM20 20h-2.5v-5.6c0-1.6-.6-2.6-2-2.6-1 0-1.6.7-1.9 1.4-.1.2-.1.6-.1.9V20H11V9h2.4v1.5c.4-.7 1.3-1.7 3.2-1.7 2.3 0 4 1.5 4 4.8V20z"/></svg></a>
                </p>
            </div>
            <div class="addr">
                <h3>California</h3>
                <p>21 Lebsack Harbor Apt. 276<br> Palo Alto, CA</p>
                <h3>New York</h3>
                <p>74 Howell Islands Suite 834<br> Rochester, NY</p>
            </div>
        </div>
        <div class="wrap legal">© All Rights Reserved.</div>
    </footer>
    <script>
        (function () {
            var button = document.querySelector('.nav-toggle');
            var nav = document.getElementById('primary-nav');
            var overlay = document.getElementById('nav-overlay');
            if (!button || !nav) return;
            button.addEventListener('click', function () {
                var open = button.getAttribute('aria-expanded') === 'true';
                button.setAttribute('aria-expanded', open ? 'false' : 'true');
                nav.classList.toggle('is-open', !open);
                if (overlay) overlay.classList.toggle('is-on', !open);
            });
        }());
    </script>
</body>
</html>
