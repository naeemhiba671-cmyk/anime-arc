# ANIME ARC

**ANIME ARC** is an anime-focused blogging and content platform where anime enthusiasts can explore updates, discover blogs, read about trending and upcoming anime, interact through comments, and watch related videos.

## Features

- **Anime blogs and updates:** Explore content about upcoming and trending anime.
- **Interest-based browsing:** Find and read blogs based on your interests.
- **Interactive comments:** Submit comments and view discussions. Comments are stored in the database.
- **Related videos:** Watch blog-related videos directly on the website.
- **YouTube access:** Open related YouTube videos for additional content.
- **Social media links:** Access Instagram, Facebook, and Twitter.

## Technologies Used

- HTML
- CSS
- JavaScript
- PHP
- MySQL
- XAMPP (local development environment)

## Project Structure

```text
anime-arc/
├── .vscode/
├── css/
├── Images/
├── posts/
├── db.php
├── display_comments.php
├── index.php
├── main.js
├── submit_comment.php
└── README.md
```

### Main files and folders

| File/folder | Purpose |
|---|---|
| `index.php` | Main website page |
| `css/` | Website stylesheets |
| `Images/` | Images and visual assets |
| `posts/` | Individual blog pages/content |
| `main.js` | JavaScript functionality |
| `db.php` | Database connection |
| `display_comments.php` | Retrieves and displays comments |
| `submit_comment.php` | Handles comment submissions |
| `.vscode/` | Editor-specific settings, if needed |

## Run Locally with XAMPP

ANIME ARC uses PHP and MySQL, so run it through a local PHP server such as XAMPP rather than opening the PHP files directly in a browser.

1. Install and open **XAMPP**.
2. Start **Apache** and **MySQL** from the XAMPP Control Panel.
3. Copy the `anime-arc` project folder into XAMPP's `htdocs` directory.
4. Open `http://localhost/phpmyadmin/` in your browser.
5. Create the database expected by the project.
6. If you have a database export (`.sql` file), select the database in phpMyAdmin and import that file.
7. Check `db.php` and configure its database host, database name, username, and password to match your local MySQL setup.
8. Visit `http://localhost/anime-arc/` in your browser.

**Database note:** The repository should include a database export only if you have prepared one and it contains no private or sensitive data. Do not upload real passwords, secret keys, or private credentials. Use a safe example configuration or document the required settings instead.

## Deployment Note

GitHub is useful for storing and sharing the source code. However, **GitHub Pages does not run PHP or provide a MySQL database**. The PHP comment and database features will therefore not work on a GitHub Pages deployment.

To make the complete website functional online, use a hosting provider that supports PHP and MySQL, and configure the production database securely. You can still use GitHub to manage and showcase the project source code.

## Learning Outcomes

Building ANIME ARC provided practical experience in:

- Structuring web pages with HTML.
- Styling website layouts with CSS.
- Adding client-side functionality with JavaScript.
- Working with PHP for server-side functionality.
- Connecting a website to a MySQL database.
- Implementing database-backed comment functionality.

## Project Overview

ANIME ARC brings anime-related blogs, updates, video content, and community interaction together in one platform. It was developed as a web development project to practice front-end development and gain hands-on experience with PHP and database connectivity.

---

**Project:** ANIME ARC  
**Type:** Anime Blogging & Content Platform
