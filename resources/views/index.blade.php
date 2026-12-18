<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>ART</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Libre+Baskerville&family=Manrope:wght@400;600;700;800&display=swap">
    <link rel="stylesheet" href="{{ template_asset('css/art.css') }}">
</head>
<body class="Art">
    <header class="site-header">
        <div class="wrap">
            <a class="wordmark" href="#top">ART</a>
            <nav class="nav" aria-label="Primary">
                <a href="#top">Home</a>
                <a href="#exhibitions">Exhibitions</a>
                <a href="#artists">Artists</a>
                <a href="#blog">Blog</a>
                <a href="#gallery">Gallery</a>
                <a href="#contacts">Contacts</a>
            </nav>
            <div class="dots" aria-hidden="true"><span></span><span></span><span></span></div>
        </div>
    </header>

    <main id="top">
        <section class="hero" style="background-image:url('{{ template_asset('img/gallery/hero.jpg') }}')">
            <div class="wrap">
                <div class="hero-copy">
                    <h1>Living art does not reproduce the past, it continues it.</h1>
                    <p class="by">- Auguste Rodin</p>
                    <p class="dates">01 May 2022 - 26 Jun 2022</p>
                    <a class="btn" href="#exhibitions">Explore</a>
                </div>
            </div>
        </section>

        <section class="facts" id="exhibitions">
            <div class="wrap fact-row">
                <article class="fact">
                    <div class="icon" aria-hidden="true">⌂</div>
                    <h2>Museum Hours</h2>
                    <p>9:30–6:00, Monday Until 8:00</p>
                </article>
                <article class="fact">
                    <div class="icon" aria-hidden="true">⌖</div>
                    <h2>Museum Location</h2>
                    <p>6100 Hackett Plain Suite 705, London</p>
                </article>
                <article class="fact">
                    <div class="icon" aria-hidden="true">☎</div>
                    <h2>For Information</h2>
                    <p>+1 234 567 890</p>
                </article>
            </div>
            <div class="wrap preserve">
                <p>Collecting beautiful and significant things goes back a long way in history. Museums not only display but also preserve these works of art for future generations.</p>
            </div>
        </section>

        <section class="guest">
            <div class="wrap">
                <article class="guest-card">
                    <h2>Special Guess This Week</h2>
                    <img src="{{ template_asset('img/gallery/guest.jpg') }}" alt="">
                    <div class="person">
                        <img src="{{ template_asset('img/gallery/jana.jpg') }}" alt="">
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
                <p>Our Passion leads to design, design leads to performance, performance leads to success. We believe that apps and websites should not only be eye catching but actually provide a great user experience that users will remember.</p>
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
                <a class="btn" href="#top">Learn more</a>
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
                <h3>Exhibitions</h3>
                <ul>
                    <li><a href="#exhibitions">Artists</a></li>
                    <li><a href="#gallery">Gallery</a></li>
                </ul>
            </div>
            <div>
                <h3>Phone</h3>
                <p>123-456-7890</p>
                <h3>Email</h3>
                <p>mail@yourcompany.com</p>
            </div>
            <div>
                <h3>California</h3>
                <p>21 Lebsack Harbor Apt. 276<br>Palo Alto, CA</p>
                <h3>New York</h3>
                <p>74 Howell Islands Suite 834<br>Rochester, NY</p>
            </div>
        </div>
        <div class="wrap legal">© All Rights Reserved.</div>
    </footer>
</body>
</html>
