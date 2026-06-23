<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>JB Collection</title>

    <style>
        /* GLOBAL RESET & BASE */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
    font-family: Georgia, serif;
    background: #d8daf0;
    color: rgb(8, 8, 8); /* This will now only apply to my regular text/descriptions if left default */
}

.hero-content h1 {
    color: #0f0707; /* Change this to WHATEVER color I want for Justin Bieber's name only */
}

.hero-content p {
    color: rgb(42, 23, 38); /* Keeps my description text the original reddish color I have now */
}

        /* NAVIGATION */
        nav {
            background: rgb(45, 2, 47);
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 40px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        nav h2 {
            color: #f0dfdf;
            font-style: normal;
            font-size: x-large;
        }

        nav ul {
            display: flex;
            list-style: none;
            gap: 25px;
        }

        nav ul li a {
            text-decoration: none;
            color: #f7efea;
            font-weight: bold;
            cursor: pointer;
        }
        
        /* Highlight active menu item */
        nav ul li a.active-link {
            color: #db63ed;
            text-decoration: underline;
        }

        /* HERO SECTION */
        .hero {
            background: #dec2ec;
            padding: 40px;
            display: flex;
            gap: 40px;
            align-items: center;
        }

        .hero img {
            width: 400px;
            height: 380px;
            object-fit: cover;
            border-radius: 8px;
        }

        .hero-content h1 {
            margin-bottom: 20px;
            font-size: 40px;
        }

        .hero-content p {
            line-height: 1.8;
            max-width: 600px;
        }

        .hero button {
            margin-top: 15px;
            padding: 10px 20px;
            border: none;
            background: #100803;
            color: white;
            border-radius: 20px;
            cursor: pointer;
        }

        /* SECTION LAYOUT BASE */
        section {
            padding: 30px;
        }

        .featured-video-title, .albums-title, .merch-store-title, .location-title, .contact-title, .orders-title {
            border-left: 4px solid #100b07;
            padding-left: 10px;
            margin-bottom: 20px;
            color: rgb(18, 3, 3);
        }
   
        .home-title { color: rgb(10, 10, 10); }
        .merch-store-title { color: rgb(19, 18, 18); }
        .featured-video-title { color: rgb(10, 10, 10); }
        .location-title { color: rgb(10, 10, 10); }
        .contact-title { color: rgb(10, 10, 10); }
        .albums-title { color: rgb(10, 10, 10); }
        .orders-title { color: rgb(18, 17, 17); }
        /* MEDIA ELEMENTS */
        video {
            width: 100%;
            border-radius: 10px;
        }

        .song-card {
            background: rgb(37, 27, 41);
            border: 1px solid #ddd;
            border-radius: 10px;
            padding: 15px;
            margin-top: 10px;
            color: white;
        }

        audio {
            width: 100%;
        }

        /* TABLES */
        table {
            width: 100%;
            border-collapse: collapse;
            background: rgb(211, 230, 241);
            margin-bottom: 20px;
        }

        th {
            background: #300437;
            color: white;
            padding: 12px;
        }

        td {
            padding: 12px;
            border-bottom: 1px solid #ddd;
            vertical-align: middle;
        }

        td img {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 5px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        /* MERCH STYLING */
        .merch-container {
            margin-top: 15px;
        }

        .price {
            color: #0f0e0f;
            font-size: large;
            font-weight: bold;
            white-space: nowrap;
        }

        .buy-btn {
            padding: 8px 15px;
            background: #321831;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        .buy-btn:hover {
            background: #06832c;
        }

        /* ALBUM IMAGES & BUTTONS LAYOUT */
        .album-buttons {
            display: flex;
            gap: 20px;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }

        .album-card {
            background: rgba(3, 79, 71, 0.4);
            padding: 15px;
            border-radius: 10px;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 12px;
            width: calc(25% - 15px);
            min-width: 180px;
            box-shadow: 0 4px 6px rgba(119, 9, 9, 0.05);
        }

        .album-card img {
            width: 100%;
            aspect-ratio: 1 / 1;
            object-fit: cover;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.15);
        }

        .album-card button {
            width: 100%;
            padding: 10px 20px;
            border-radius: 20px;
            border: 1px solid #2b13e0;
            background: rgb(42, 33, 74);
            color: #ffeddc;
            cursor: pointer;
            font-weight: bold;
        }
        
        .album-card button:hover {
            background: #8c109f;
            color: white;
        }

        /* MAP */
        iframe {
            width: 100%;
            height: 350px;
            border: none;
            border-radius: 10px;
        }

        /* FORM */
        form {
            background: rgb(94, 96, 109);
            padding: 20px;
            border-radius: 10px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }

        input, select {
            padding: 12px;
            width: 100%;
            border-radius: 5px;
            border: 1px solid #ccc;
        }

        .submit-btn {
            background: #131eea;
            color: rgb(236, 226, 226);
            border: none;
            margin-top: 15px;
            padding: 12px;
            cursor: pointer;
            width: 100%;
            border-radius: 5px;
        }

        /* FOOTER */
        footer {
            background: #070109;
            color: white;
            text-align: center;
            padding: 20px;
            margin-top: 30px;
        }

        /* TAB SHOW/hides all my tabs by default */
        .tab-content {
            display: none;
        }
        .tab-content.active-section {
            display: block;
        }
    </style>
</head>
<body>

    <nav>
        <h2>JB Collection</h2>
        <ul>
            <li><a onclick="showTab('home')" id="link-home" class="active-link">Home</a></li>
            <li><a onclick="showTab('albums')" id="link-albums">Albums</a></li>
            <li><a onclick="showTab('merch')" id="link-merch">Merch</a></li>
            <li><a onclick="showTab('location')" id="link-location">Location</a></li>
            <li><a onclick="showTab('contact')" id="link-contact">Contact</a></li>
            <li><a onclick="showTab('orders')" id="link-orders">Orders</a></li>
        </ul>
    </nav>

    <div id="tab-home" class="tab-content active-section">
        <section class="hero">
            <img src="jb.jpg" alt="Justin Bieber">
            <div class="hero-content">
                <h1>Justin Bieber</h1>
                <p>Welcome to JB Collection! Discover the incredible musical journey of Justin Bieber, explore a timeless lineup of generation-defining albums, listen to your favorite tracks, and shop premium tour merch. Dive into the collection and experience the evolution of a global pop legend!</p>
                <button onclick="showInfo()">Learn More</button>
            </div>
        </section>

        <section>
            <h2 class="featured-video-title">Featured Video</h2>
            <video controls>
                <source src="badhoney.mp4" type="video/mp4">
            </video>
        </section>
    </div>

    <div id="tab-albums" class="tab-content">
        <section id="albums">
            <h2 class="albums-title">Albums & Tracklist</h2>
            <div class="album-buttons">
                <div class="album-card">
                    <img src="myworld.jpg" alt="My World">
                    <button>My World</button>
                    <div class="song-card" style="width: 100%; margin-top: 5px; padding: 8px;">
                        <span style="font-size: 15px;">Featured: Baby</span>
                        <audio controls><source src="baby.mp3" type="audio/mpeg"></audio>
                    </div>
                </div>
                <div class="album-card">
                    <img src="believe.jpg" alt="Believe">
                    <button>Believe</button>
                    <div class="song-card" style="width: 100%; margin-top: 5px; padding: 8px;">
                        <span style="font-size: 15px;">Featured: Boyfriend</span>
                        <audio controls><source src="boyfriend.mp3" type="audio/mpeg"></audio>
                    </div>
                </div>
                <div class="album-card">
                    <img src="purpose.jpg" alt="Purpose">
                    <button>Purpose</button>
                    <div class="song-card" style="width: 100%; margin-top: 5px; padding: 8px;">
                        <span style="font-size: 15px;">Featured: Sorry</span>
                        <audio controls><source src="sorry.mp3" type="audio/mpeg"></audio>
                    </div>
                </div>
                <div class="album-card">
                    <img src="justice.jpg" alt="Justice">
                    <button>Justice</button>
                    <div class="song-card" style="width: 100%; margin-top: 5px; padding: 8px;">
                        <span style="font-size: 15px;">Featured: Peaches</span>
                        <audio controls><source src="peaches.mp3" type="audio/mpeg"></audio>
                    </div>
                </div>
            </div>
        </section>
    </div>

    <div id="tab-merch" class="tab-content">
        <section id="merch">
            <h2 class="merch-store-title">Merch Store</h2>
            <div class="merch-container">
                <table>
                    <tr>
                        <th>Image</th><th>Product</th><th>Description</th><th>Price</th><th>Order</th>
                    </tr>
                    <tr>
                        <td><img src="j.webp" alt="Classic Tee"></td>
                        <td>Classic Tee</td><td>100% cotton, unisex fit with tour logo.</td><td class="price">₱850</td>
                        <td><button class="buy-btn" onclick="showTab('contact')">Buy</button></td>
                    </tr>
                    <tr>
                        <td><img src="jj.webp" alt="Purpose Tour Hoodie"></td>
                        <td>Purpose Tour Hoodie</td><td>Premium fleece hoodie with graphic print.</td><td class="price">₱2,450</td>
                        <td><button class="buy-btn" onclick="showTab('contact')">Buy</button></td>
                    </tr>
                    <tr>
                        <td><img src="v.jpg" alt="Justice Vinyl Record"></td>
                        <td>Justice Vinyl Record</td><td>Limited edition dual-sided colored vinyl disc.</td><td class="price">₱3,200</td>
                        <td><button class="buy-btn" onclick="showTab('contact')">Buy</button></td>
                    </tr>
                </table>
            </div>
        </section>
    </div>

    <div id="tab-location" class="tab-content">
        <section>
            <h2 class="location-title">Merch Store Location</h2>
            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d15682.018132073326!2d122.95167803764343!3d10.695513367720556!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x33aed1141837b763%3A0xa8fba7bd79fb8cd6!2sCityMall%20Mandalagan!5e0!3m2!1sen!2sph!4v1782047650893!5m2!1sen!2sph" loading="lazy"></iframe>
        </section>
    </div>

    <div id="tab-contact" class="tab-content">
        <section id="contact">
            <h2 class="contact-title">Order Merch / Contact Us</h2>
            <form action="contact.php" method="POST">
                <div class="form-grid">
                    <input type="text" name="fname" placeholder="First Name" required>
                    <input type="text" name="lname" placeholder="Last Name" required>
                    <input type="email" name="email" placeholder="Email Address" required>
                    <input type="text" name="phone" placeholder="Phone Number" required>
                </div>
                <br>
                <select name="item">
                    <option>Classic Tee</option>
                    <option>Purpose Tour Hoodie</option>
                    <option>Justice Vinyl Record</option>
                </select>
                <input type="submit" name="submit" value="Submit Order" class="submit-btn">
            </form>
        </section>
    </div>

    <div id="tab-orders" class="tab-content">
        <section id="orders">
            <h2 class="orders-title">Customer Orders Log</h2>
            <table>
                <tr>
                    <th>Customer Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Item Ordered</th>
                </tr>
                <?php
                if (file_exists("orders.txt")) {
                    $orders = file("orders.txt", FILE_IGNORE_NEW_LINES);
                    foreach ($orders as $order) {
                        $data = explode("|", $order);
                        if(count($data) == 4) {
                            echo "<tr>
                                    <td>" . htmlspecialchars($data[0]) . "</td>
                                    <td>" . htmlspecialchars($data[1]) . "</td>
                                    <td>" . htmlspecialchars($data[2]) . "</td>
                                    <td>" . htmlspecialchars($data[3]) . "</td>
                                  </tr>";
                        }
                    }
                } else {
                    echo "<tr><td colspan='4' style='text-align:center;'>No orders recorded yet.</td></tr>";
                }
                ?>
            </table>
        </section>
    </div>

    <footer>
        JB Collection | JD-made tribute site
    </footer>

    <script>
        function showTab(tabId) {
            const sections = document.querySelectorAll('.tab-content');
            sections.forEach(sec => sec.classList.remove('active-section'));

            const links = document.querySelectorAll('nav ul li a');
            links.forEach(link => link.classList.remove('active-link'));

            document.getElementById('tab-' + tabId).classList.add('active-section');
            document.getElementById('link-' + tabId).classList.add('active-link');
        }

        function showInfo() {
            window.open("https://en.wikipedia.org/wiki/Justin_Bieber", "_blank");
        }

        window.onload = function() {
            const urlParams = new URLSearchParams(window.location.search);
            const targetTab = urlParams.get('tab');
            
            if (targetTab) {
                showTab(targetTab);
            }
            
            <?php if (isset($_SESSION['order_success'])): ?>
                alert("<?php echo $_SESSION['order_success']; ?>");
                <?php unset($_SESSION['order_success']); ?>
            <?php endif; ?>
        };
    </script>
</body>
</html>