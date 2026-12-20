<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>ART</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Noticia+Text:ital,wght@0,400;0,700;1,400&display=swap">
    <link rel="stylesheet" href="{{ template_asset('css/art.css') }}?v=3">
</head>
<body class="Art">
    <header class="site-header">
        <div class="wrap">
            <a class="wordmark" href="#top">ART</a>
            <nav class="nav" id="primary-nav" aria-label="Primary">
                <button class="nav-close" type="button" aria-label="Close menu">×</button>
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
                    <a href="https://facebook.com/" aria-label="Facebook"><svg viewBox="0 0 24 24" width="24" height="24" aria-hidden="true"><path fill="currentColor" d="M12 2.04C6.5 2.04 2 6.53 2 12.06C2 17.06 5.66 21.21 10.44 21.96V14.96H7.9V12.06H10.44V9.85C10.44 7.34 11.93 5.96 14.22 5.96C15.31 5.96 16.45 6.15 16.45 6.15V8.62H15.19C13.95 8.62 13.56 9.39 13.56 10.18V12.06H16.34L15.89 14.96H13.56V21.96A10 10 0 0 0 22 12.06C22 6.53 17.5 2.04 12 2.04Z"/></svg></a>
                    <a href="https://twitter.com/" aria-label="Twitter"><svg viewBox="0 0 24 24" width="24" height="24" aria-hidden="true"><path fill="currentColor" d="M22.46,6C21.69,6.35 20.86,6.58 20,6.69C20.88,6.16 21.56,5.32 21.88,4.31C21.05,4.81 20.13,5.16 19.16,5.36C18.37,4.5 17.26,4 16,4C13.65,4 11.73,5.92 11.73,8.29C11.73,8.63 11.77,8.96 11.84,9.27C8.28,9.09 5.11,7.38 3,4.79C2.63,5.42 2.42,6.16 2.42,6.94C2.42,8.43 3.17,9.75 4.33,10.5C3.62,10.5 2.96,10.3 2.38,10C2.38,10 2.38,10 2.38,10.03C2.38,12.11 3.86,13.85 5.82,14.24C5.46,14.34 5.08,14.39 4.69,14.39C4.42,14.39 4.15,14.36 3.89,14.31C4.43,16 6,17.26 7.89,17.29C6.43,18.45 4.58,19.13 2.56,19.13C2.22,19.13 1.88,19.11 1.54,19.07C3.44,20.29 5.7,21 8.12,21C16,21 20.33,14.46 20.33,8.79C20.33,8.6 20.33,8.42 20.32,8.23C21.16,7.63 21.88,6.87 22.46,6Z"/></svg></a>
                    <a href="https://linkedin.com/" aria-label="LinkedIn"><svg viewBox="0 0 24 24" width="24" height="24" aria-hidden="true"><path fill="currentColor" d="M19 3A2 2 0 0 1 21 5V19A2 2 0 0 1 19 21H5A2 2 0 0 1 3 19V5A2 2 0 0 1 5 3H19M18.5 18.5V13.2A3.26 3.26 0 0 0 15.24 9.94C14.39 9.94 13.4 10.46 12.92 11.24V10.13H10.13V18.5H12.92V13.57C12.92 12.8 13.54 12.17 14.31 12.17A1.4 1.4 0 0 1 15.71 13.57V18.5H18.5M6.88 8.56A1.68 1.68 0 0 0 8.56 6.88C8.56 5.95 7.81 5.19 6.88 5.19A1.69 1.69 0 0 0 5.19 6.88C5.19 7.81 5.95 8.56 6.88 8.56M8.27 18.5V10.13H5.5V18.5H8.27Z"/></svg></a>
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
                <a class="explore" href="#artists">Explore more</a>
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
            <div class="foot-hours">
                <h2>ART</h2>
                <h3>Opening Hours:</h3>
                <p>Monday - Sunday 9am - 5pm</p>
                <ul>
                    <li><a href="#exhibitions">Exhibitions</a></li>
                    <li><a href="#artists">Artists</a></li>
                    <li><a href="#gallery">Gallery</a></li>
                </ul>
            </div>
            <div class="foot-mid">
                <h3>Phone</h3>
                <p>123-456-7890</p>
                <h3>Email</h3>
                <p><a class="mail" href="mailto:mail@yourcompany.com">mail@yourcompany.com</a></p>
                <h3>Social</h3>
                <p class="social">
                    <a href="https://facebook.com/" aria-label="Facebook"><svg viewBox="0 0 24 24" width="24" height="24" aria-hidden="true"><path fill="currentColor" d="M12 2.04C6.5 2.04 2 6.53 2 12.06C2 17.06 5.66 21.21 10.44 21.96V14.96H7.9V12.06H10.44V9.85C10.44 7.34 11.93 5.96 14.22 5.96C15.31 5.96 16.45 6.15 16.45 6.15V8.62H15.19C13.95 8.62 13.56 9.39 13.56 10.18V12.06H16.34L15.89 14.96H13.56V21.96A10 10 0 0 0 22 12.06C22 6.53 17.5 2.04 12 2.04Z"/></svg></a>
                    <a href="https://twitter.com/" aria-label="Twitter"><svg viewBox="0 0 24 24" width="24" height="24" aria-hidden="true"><path fill="currentColor" d="M22.46,6C21.69,6.35 20.86,6.58 20,6.69C20.88,6.16 21.56,5.32 21.88,4.31C21.05,4.81 20.13,5.16 19.16,5.36C18.37,4.5 17.26,4 16,4C13.65,4 11.73,5.92 11.73,8.29C11.73,8.63 11.77,8.96 11.84,9.27C8.28,9.09 5.11,7.38 3,4.79C2.63,5.42 2.42,6.16 2.42,6.94C2.42,8.43 3.17,9.75 4.33,10.5C3.62,10.5 2.96,10.3 2.38,10C2.38,10 2.38,10 2.38,10.03C2.38,12.11 3.86,13.85 5.82,14.24C5.46,14.34 5.08,14.39 4.69,14.39C4.42,14.39 4.15,14.36 3.89,14.31C4.43,16 6,17.26 7.89,17.29C6.43,18.45 4.58,19.13 2.56,19.13C2.22,19.13 1.88,19.11 1.54,19.07C3.44,20.29 5.7,21 8.12,21C16,21 20.33,14.46 20.33,8.79C20.33,8.6 20.33,8.42 20.32,8.23C21.16,7.63 21.88,6.87 22.46,6Z"/></svg></a>
                    <a href="https://linkedin.com/" aria-label="LinkedIn"><svg viewBox="0 0 24 24" width="24" height="24" aria-hidden="true"><path fill="currentColor" d="M19 3A2 2 0 0 1 21 5V19A2 2 0 0 1 19 21H5A2 2 0 0 1 3 19V5A2 2 0 0 1 5 3H19M18.5 18.5V13.2A3.26 3.26 0 0 0 15.24 9.94C14.39 9.94 13.4 10.46 12.92 11.24V10.13H10.13V18.5H12.92V13.57C12.92 12.8 13.54 12.17 14.31 12.17A1.4 1.4 0 0 1 15.71 13.57V18.5H18.5M6.88 8.56A1.68 1.68 0 0 0 8.56 6.88C8.56 5.95 7.81 5.19 6.88 5.19A1.69 1.69 0 0 0 5.19 6.88C5.19 7.81 5.95 8.56 6.88 8.56M8.27 18.5V10.13H5.5V18.5H8.27Z"/></svg></a>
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
            function setOpen(open) {
                button.setAttribute('aria-expanded', open ? 'true' : 'false');
                button.setAttribute('aria-label', open ? 'Close menu' : 'Menu');
                nav.classList.toggle('is-open', open);
                if (overlay) overlay.classList.toggle('is-on', open);
            }
            button.addEventListener('click', function () {
                setOpen(button.getAttribute('aria-expanded') !== 'true');
            });
            nav.addEventListener('click', function (event) {
                if (event.target.closest('a') || event.target.closest('.nav-close')) setOpen(false);
            });
            if (overlay) overlay.addEventListener('click', function () { setOpen(false); });
            document.addEventListener('keydown', function (event) {
                if (event.key === 'Escape') setOpen(false);
            });
        }());
    </script>
</body>
</html>
