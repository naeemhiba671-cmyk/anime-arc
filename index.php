<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content content="width=device-width, initial-scale=1.0">
    <title>Trend Blogger</title>

    <!-- Box-icon -->
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <div class="nav">
        <div class="logo">Anime Arc<span>.</span></div>
    </div>
</header>


  <section class="home" id="home">
        <div class="home-text container">
            <h2 class="home-title">Anime Blogs</h2>
            <span class="home-subtitle">Your source of latest updates</span>
        </div>
    </section>

    <section class="about container" id="about">
       <div class="contentBx">
    <h2 class="titleText">Catch up with the trending updates</h2>
    <p class="title-text">
        For real-time updates and news, anime news outlets and social media accounts, follow our page and stay tuned.<br>
        The anime landscape is continually evolving, with fresh content and announcements emerging regularly. <br>
        Staying connected with official sources and platforms will ensure you remain informed about the latest developments in the anime world.
    </p>
    
    <p class="title-text hidden-text">
        Hope you have a good time reading my blogs.
    </p>
    
    <a href="#" class="btn2" id="readMoreBtn" onclick="showNextParagraph()">Read more</a>
</div>

        <!-- about headings -->
        <div class="imgBx">
            <img src="images/about.jpg" alt="" class="fitBg">
        </div>
    </section>


    <div class="post-filter container">
        <span class="filter-item active-filter" data-filter="all">All</span>
        <span class="filter-item" data-filter="Anime">Anime</span>
        <span class="filter-item" data-filter="Upcoming">Upcoming</span>
        <span class="filter-item" data-filter="Trending">Trending</span>
    </div>

<div class="post container">
    <!-- Post 1 -->
    <a href="posts/post1.html" target="_blank" class="post-box Anime">
        <img src="images/img1.jpg" alt="" class="post-img">
        <h2 class="category">Anime</h2>
        <p class="post-title">Naruto vs. Sasuke (Final Battle)</p>
        <span class="post-date">28 Jan 2024</span>
        <p class="post-description">Years of buildup, breathtaking animation...</p>
        <div class="profile">
            <img src="images/testi1.jpg" alt="" class="profile-img">
            <span class="profile-name">jnx</span>
        </div>
    </a>
</div>


        <div class="post container">
    <!-- Post 2 -->
    <a href="posts/post2.html" target="_blank" class="post-box Anime">
        <img src="images/img2.jpg" alt="" class="post-img">
        <h2 class="category">Anime</h2>
        <p class="post-title">Eminence in Shadow Comedy & Action</p>
        <span class="post-date">12 April 2024</span>
        <p class="post-description">The Eminence in Shadow (Kage no Jitsuryokusha ni Naritakute!) is a popular anime that blends comedy, action...</p>
        <div class="profile">
            <img src="images/testi1.jpg" alt="" class="profile-img">
            <span class="profile-name">jnx</span>
        </div>
    </a>

    <!-- Post 3 -->
    <a href="posts/post3.html" target="_blank" class="post-box Upcoming">
        <img src="images/img3.jpg" alt="" class="post-img">
        <h2 class="category">Upcoming</h2>
        <p class="post-title">Demon Slayer – The Infinity Castle</p>
        <span class="post-date">25 Jan 2025</span>
        <p class="post-description">The Infinity Castle Arc in Demon Slayer (Kimetsu no Yaiba) is one of the most anticipated arcs...</p>
        <div class="profile">
            <img src="images/testi1.jpg" alt="" class="profile-img">
            <span class="profile-name">jnx</span>
        </div>
    </a>

    <!-- Post 4 -->
    <a href="posts/post4.html" target="_blank" class="post-box Trending">
        <img src="images/img4.jpg" alt="" class="post-img">
        <h2 class="category">Trending</h2>
        <p class="post-title">Latest Updates on Trending Anime</p>
        <span class="post-date">30 Dec 2024</span>
        <p class="post-description">Naruto, Dragon Ball Z, One Piece, Attack on Titan, My Hero Academia...</p>
        <div class="profile">
            <img src="images/testi1.jpg" alt="" class="profile-img">
            <span class="profile-name">jnx</span>
        </div>
    </a>

    <!-- Post 5 -->
    <a href="posts/post5.html" target="_blank" class="post-box Anime">
        <img src="images/img5.jpg" alt="" class="post-img">
        <h2 class="category">Anime</h2>
        <p class="post-title">Death Note</p>
        <span class="post-date">19 Sep 2020</span>
        <p class="post-description">Death Note is a highly influential anime that first aired in 2006...</p>
        <div class="profile">
            <img src="images/testi1.jpg" alt="" class="profile-img">
            <span class="profile-name">jnx</span>
        </div>
    </a>

    <!-- Post 6 -->
    <a href="posts/post6.html" target="_blank" class="post-box Upcoming">
        <img src="images/img6.jpg" alt="" class="post-img">
        <h2 class="category">Upcoming</h2>
        <p class="post-title">Wind Breaker: Season 2</p>
        <span class="post-date">23 April 2025</span>
        <p class="post-description">The second season is scheduled to premiere in April 2025...</p>
        <div class="profile">
            <img src="images/testi1.jpg" alt="" class="profile-img">
            <span class="profile-name">jnx</span>
        </div>
    </a>

    <!-- Post 7 -->
    <a href="posts/post7.html" target="_blank" class="post-box Upcoming">
        <img src="images/img7.jpg" alt="" class="post-img">
        <h2 class="category">Upcoming</h2>
        <p class="post-title">Jujutsu Kaisen: Hidden Inventory movie</p>
        <span class="post-date">Expected in 2025</span>
        <p class="post-description">Jujutsu Kaisen: Hidden Inventory is an upcoming movie set to explore the past...</p>
        <div class="profile">
            <img src="images/testi1.jpg" alt="" class="profile-img">
            <span class="profile-name">jnx</span>
        </div>
    </a>

    <!-- Post 8 -->
    <a href="posts/post8.html" target="_blank" class="post-box Trending">
        <img src="images/img8.jpg" alt="" class="post-img">
        <h2 class="category">Trending</h2>
        <p class="post-title">Top 10 Most Anticipated Anime of 2025</p>
        <span class="post-date">12 Feb 2022</span>
        <p class="post-description">Jujutsu Kaisen: Hidden Inventory, Attack on Titan: Final Season...</p>
        <div class="profile">
            <img src="images/testi1.jpg" alt="" class="profile-img">
            <span class="profile-name">jnx</span>
        </div>
    </a>

    <!-- Post 9 -->
    <a href="posts/post9.html" target="_blank" class="post-box Trending">
        <img src="images/img9.jpg" alt="" class="post-img">
        <h2 class="category">Trending</h2>
        <p class="post-title">Strongest Anime Characters of All Time – Ranked</p>
        <span class="post-date">28 July 2020</span>
        <p class="post-description">Strongest anime characters are subjective and often vary...</p>
        <div class="profile">
            <img src="images/testi1.jpg" alt="" class="profile-img">
            <span class="profile-name">jnx</span>
        </div>
    </a>
</div>

<!-- Comment Section -->
<section class="comments-section container">
    <h3>Share Your Thoughts</h3>

    <!-- Comment Form -->
    <form action="submit_comment.php" method="POST" class="comment-form">
        <label for="name">Name:</label>
        <input type="text" id="name" name="name" required placeholder="Enter your name">

        <label for="comment">Comment:</label>
        <textarea id="comment" name="comment" rows="4" required placeholder="Write your comment here..."></textarea>

        <button type="submit" class="submit-btn">Submit Comment</button>
    </form>

    <h3>Previous Comments</h3>
    <div class="comments-list">
<?php
        // Include the script to display comments
        include 'display_comments.php';
?>
    </div>
</section>


 <footer>
    <div class="footer-container">
        <div class="sec aboutus">
            <h2>About Us</h2>
            <p>Our goal is to keep you informed and entertained, offering a space where anime fans can come together...</p>
            <div class="social-buttons">
                <button onclick="window.open('https://www.facebook.com', '_blank')" class="social-btn fb-btn">Facebook</button>
                <button onclick="window.open('https://www.instagram.com', '_blank')" class="social-btn insta-btn">Instagram</button>
                <button onclick="window.open('https://twitter.com', '_blank')" class="social-btn twitter-btn">Twitter</button>
                <button onclick="window.open('https://www.linkedin.com', '_blank')" class="social-btn linkedin-btn">LinkedIn</button>
            </div>
        </div>

        <div class="sec quicklinks">
            <h2>Quick Links</h2>
            <ul>
                <li><a href="#">Home</a></li>
                <li><a href="#">About</a></li>
            </ul>
        </div>

        <div class="sec contactBx">
            <h2>Contact Info</h2>
            <ul class="info">
                <li><span><i class='bx bxs-map'></i></span><span>6444 London street, Brighton PA 33445, UK</span></li>
                <li><span><i class='bx bx-envelope'></i></span><p><a href="mailto:Animeblogs23@gmail.com">Animeblogs23@gmail.com</a></p></li>
            </ul>
        </div>
    </div>
         
    </footer>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.1/jquery.min.js" integrity="sha512-aVKKRRi/Q/YV+4mjoKBsE4x3H+BkegoM/em46NNlCqNTmUYADjBbeNefNxYV7giUp0VxICtqdrbqU7iVaeZNXA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script src="main.js"></script>
</body>
</html>
    
  
