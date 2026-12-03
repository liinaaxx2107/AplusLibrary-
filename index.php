<?php

declare(strict_types=1);

session_start();

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';

$pageTitle = 'Home | A+ Library';

$isLoggedIn = isLoggedIn();

$categories = [];
$featuredBooks = [];

try {

    // Get book categories and their book counts
    $categoryQuery = $pdo->query(
        "SELECT
            c.CategoryID,
            c.CategoryDescription,
            COUNT(b.ISBN) AS BookCount
         FROM Categories c
         LEFT JOIN Books b
         ON c.CategoryID = b.CategoryID
         GROUP BY c.CategoryID, c.CategoryDescription
         ORDER BY c.CategoryDescription"
    );

    $categories = $categoryQuery->fetchAll();

    // Get three featured books
    $bookQuery = $pdo->query(
        "SELECT
            b.ISBN,
            b.BookTitle,
            b.Author,
            b.Reserved,
            c.CategoryDescription
         FROM Books b
         INNER JOIN Categories c
         ON b.CategoryID = c.CategoryID
         ORDER BY b.BookTitle ASC
         LIMIT 3"
    );

    $featuredBooks = $bookQuery->fetchAll();

} catch (PDOException $exception) {

    error_log($exception->getMessage());

}

require_once __DIR__ . '/includes/header.php';

?>

<main id="main-content">

    <!-- HERO SECTION -->

    <section class="home-hero">

        <div class="hero-content">

            <p class="hero-label">
                YOUR NEXT CHAPTER STARTS HERE
            </p>

            <?php if ($isLoggedIn): ?>

                <h1>
                    Welcome back,
                    <?= e($_SESSION['firstname'] ?? $_SESSION['username']) ?>!
                </h1>

                <p class="hero-description">
                    Your next favourite book is waiting.
                    Explore our collection and reserve your next read.
                </p>

            <?php else: ?>

                <h1>
                    Discover Your Next Favourite Book.
                </h1>

                <p class="hero-description">
                    Explore new worlds, discover inspiring stories
                    and find your next great read with A+ Library.
                </p>

            <?php endif; ?>

            <div class="hero-actions">

                <?php if ($isLoggedIn): ?>

                    <a href="books.php" class="button-primary">
                        Explore Books
                    </a>

                    <a href="my_reservations.php" class="button-secondary">
                        My Reservations
                    </a>

                <?php else: ?>

                    <a href="register.php" class="button-primary">
                        Create Account
                    </a>

                    <a href="login.php" class="button-secondary">
                        Login
                    </a>

                <?php endif; ?>

            </div>

        </div>

        <div class="hero-decoration" aria-hidden="true">
            <span>A+</span>
        </div>

    </section>


    <!-- SEARCH SECTION -->

    <section class="home-search">

        <div class="section-heading">

            <p class="section-label">FIND YOUR NEXT READ</p>

            <h2>What would you like to read?</h2>

            <p>
                Search our collection by book title or author.
            </p>

        </div>

        <?php if ($isLoggedIn): ?>

            <form action="books.php" method="GET" class="home-search-form">

                <label for="home-search">
                    Search for a book
                </label>

                <div class="search-controls">

                    <input
                        type="search"
                        id="home-search"
                        name="search"
                        placeholder="Enter a book title or author..."
                    >

                    <button type="submit">
                        Search Books
                    </button>

                </div>

            </form>

        <?php else: ?>

            <p>
                <a href="login.php">
                    Log in
                </a>
                to search and reserve books.
            </p>

        <?php endif; ?>

    </section>
    
    <!-- BOOKS DECORATIVE BANNER -->

    <section class="reading-banner">

        <img
            src="assets/images/homepage-book-banner.webp"
            alt="An open book surrounded by beautiful purple flowers"
            class="reading-banner-image"
        >

        <div class="reading-banner-overlay">
            <p class="reading-banner-label">A WORLD OF STORIES</p>

            <h2>Every Book Opens a New World.</h2>

            <p>
                Discover stories, explore ideas and let your imagination wander.
            </p>
        </div>

    </section>

    <!-- CATEGORIES SECTION -->

    <section class="home-categories">

        <div class="section-heading">

            <p class="section-label">EXPLORE THE COLLECTION</p>

            <h2>Browse by Category</h2>

            <p>
                Find something that matches your interests.
            </p>

        </div>

        <div class="category-grid">

            <?php foreach ($categories as $category): ?>

                <a
                    class="category-tile"
                    href="<?= $isLoggedIn
                        ? 'books.php?' . e(http_build_query([
                            'category' => $category['CategoryID']
                        ]))
                        : 'login.php' ?>"
                >

                    <span class="category-name">
                        <?= e($category['CategoryDescription']) ?>
                    </span>

                   <span class="category-count">
                     <?= (int)$category['BookCount'] ?>
                     <?= (int)$category['BookCount'] === 1 ? 'book' : 'books' ?>
                </span>

                </a>

            <?php endforeach; ?>

        </div>

    </section>


    <!-- FEATURED BOOKS SECTION -->
<section class="home-featured">

    <div class="section-heading">
        <p class="section-label">HANDPICKED FOR YOU</p>
        <h2>Featured Books</h2>
        <p>Take a look at some books from our collection.</p>
    </div>

    <?php if (!empty($featuredBooks)): ?>

        <div class="featured-grid">

            <?php foreach ($featuredBooks as $book): ?>

                <?php $coverImage = bookCoverFilename($book['BookTitle']); ?>

                <article class="featured-card">

                    <div class="featured-cover">

                        <?php if ($coverImage !== null): ?>

                            <img
                                src="assets/images/books/<?= e($coverImage) ?>"
                                alt="Cover of <?= e($book['BookTitle']) ?>"
                                loading="lazy"
                            >

                        <?php endif; ?>

                    </div>

                    <div class="featured-card-content">

                        <h3><?= e($book['BookTitle']) ?></h3>

                        <p><?= e($book['Author']) ?></p>

                        <span class="featured-category">
                            <?= e($book['CategoryDescription']) ?>
                        </span>

                        <p class="featured-availability">
                            <?php if ($book['Reserved'] === 'N'): ?>
                                <span>Available</span>
                            <?php else: ?>
                                <span>Currently reserved</span>
                            <?php endif; ?>
                        </p>

                    </div>

                </article>

            <?php endforeach; ?>

        </div>

    <?php else: ?>

        <p>No books are currently available in our catalogue.</p>

    <?php endif; ?>

    <?php if ($isLoggedIn): ?>

        <a href="books.php" class="button-primary">
            View All Books
        </a>

    <?php endif; ?>

</section>
   
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>