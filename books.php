<?php

declare(strict_types=1);

session_start();

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';

// Only logged-in users can browse the library
if (!isLoggedIn()) {
    header('Location: login.php');
    exit;
}

$pageTitle = 'Browse Books | A+ Library';

// Get search and filter values
$search = isset($_GET['search']) && is_string($_GET['search'])
    ? trim($_GET['search'])
    : '';

$categoryFilter = isset($_GET['category']) && is_string($_GET['category'])
    ? trim($_GET['category'])
    : '';

// Pagination settings
$booksPerPage = 5;

$pageInput = $_GET['page'] ?? '1';

$page = is_scalar($pageInput)
    ? filter_var((string)$pageInput, FILTER_VALIDATE_INT)
    : false;

$page = ($page !== false && $page > 0) ? $page : 1;

$categories = [];
$books = [];
$totalBooks = 0;
$errorMessage = '';

try {

    // Retrieve categories from database
    $categoryQuery = $pdo->query(
        "SELECT CategoryID, CategoryDescription
         FROM Categories
         ORDER BY CategoryDescription ASC"
    );

    $categories = $categoryQuery->fetchAll();

    // Validate selected category
    $categoryIDs = array_column($categories, 'CategoryID');

    if (!in_array($categoryFilter, $categoryIDs, true)) {
        $categoryFilter = '';
    }

    // Build search conditions
    $conditions = [];
    $parameters = [];

    // Search by title or author
    if ($search !== '') {

        $conditions[] = "(b.BookTitle LIKE :title
                          OR b.Author LIKE :author)";

        $parameters[':title'] = '%' . $search . '%';
        $parameters[':author'] = '%' . $search . '%';
    }

    // Filter by category
    if ($categoryFilter !== '') {

        $conditions[] = "b.CategoryID = :category";

        $parameters[':category'] = $categoryFilter;
    }

    // Build WHERE clause
    $whereSQL = '';

    if (!empty($conditions)) {
        $whereSQL = ' WHERE ' . implode(' AND ', $conditions);
    }

    // Count total matching books
    $countSQL = "SELECT COUNT(*)
                 FROM Books b
                 INNER JOIN Categories c
                 ON b.CategoryID = c.CategoryID"
                 . $whereSQL;

    $countStatement = $pdo->prepare($countSQL);
    $countStatement->execute($parameters);

    $totalBooks = (int)$countStatement->fetchColumn();

    // Calculate pagination
    $totalPages = max(
        1,
        (int)ceil($totalBooks / $booksPerPage)
    );

    if ($page > $totalPages) {
        $page = $totalPages;
    }

    $offset = ($page - 1) * $booksPerPage;

    // Retrieve books with their category descriptions
    $sql = "SELECT
                b.ISBN,
                b.BookTitle,
                b.Author,
                b.Edition,
                b.`Year` AS PublicationYear,
                b.Reserved,
                c.CategoryDescription

            FROM Books b

            INNER JOIN Categories c
            ON b.CategoryID = c.CategoryID"

            . $whereSQL .

            " ORDER BY b.BookTitle ASC
              LIMIT :limit OFFSET :offset";

    $statement = $pdo->prepare($sql);

    // Bind search parameters
    foreach ($parameters as $key => $value) {
        $statement->bindValue($key, $value, PDO::PARAM_STR);
    }

    // Bind pagination values as integers
    $statement->bindValue(':limit', $booksPerPage, PDO::PARAM_INT);
    $statement->bindValue(':offset', $offset, PDO::PARAM_INT);

    $statement->execute();

    $books = $statement->fetchAll();

} catch (PDOException $exception) {

    error_log($exception->getMessage());

    $errorMessage = 'Unable to load books. Please try again later.';
}

require_once __DIR__ . '/includes/header.php';

?>

<main id="main-content">

    <?php if (isset($_SESSION['reservation_message'])): ?>

    <p role="status" style="background-color: #00C896 !important; color: #05012D !important;">
        <?= e($_SESSION['reservation_message']) ?>
    </p>

    <?php unset($_SESSION['reservation_message']); ?>

<?php endif; ?>

    <h1>Explore Our Book Collection</h1>

    <p>
        Discover your next favourite book
        from our library collection.
    </p>

    <?php if ($errorMessage !== ''): ?>

        <p role="alert">
            <?= e($errorMessage) ?>
        </p>

    <?php else: ?>

        <!-- Search and category filtering -->

        <form method="GET" action="books.php">

            <div>

                <label for="search">Search by title or author</label>

                <input
                    type="search"
                    id="search"
                    name="search"
                    placeholder="Enter book title or author..."
                    value="<?= e($search) ?>"
                >

            </div>

            <div>

                <label for="category">Book category</label>

                <select id="category" name="category">

                    <option value="">All Categories</option>

                    <?php foreach ($categories as $category): ?>

                        <option
                            value="<?= e($category['CategoryID']) ?>"
                            <?= $categoryFilter === $category['CategoryID']
                                ? 'selected'
                                : '' ?>
                        >
                            <?= e($category['CategoryDescription']) ?>
                        </option>

                    <?php endforeach; ?>

                </select>

            </div>

            <button type="submit">Search Books</button>

            <a href="books.php">Clear Filters</a>

        </form>

        <hr>

        <!-- Search results information -->

        <h2>Our Books</h2>

        <p aria-live="polite">
            <?php if ($totalBooks > 0): ?>

                Showing <?= $offset + 1 ?>–<?= min(
                    $offset + count($books),
                    $totalBooks
                ) ?> of <?= $totalBooks ?> books.

            <?php else: ?>

                No books found.

            <?php endif; ?>
        </p>

        <!-- Display books -->

        <?php if (!empty($books)): ?>

        <div class="book-grid">

        <?php foreach ($books as $book): ?>

    <?php $coverImage = bookCoverFilename($book['BookTitle']); ?>

    <article class="book-card">

        <div class="book-cover">
            <?php if ($coverImage !== null): ?>
                <img
                    src="assets/images/books/<?= e($coverImage) ?>"
                    alt="Cover of <?= e($book['BookTitle']) ?>"
                    loading="lazy"
                >
            <?php endif; ?>
        </div>

        <div class="book-card-content">

                    <h2><?= e($book['BookTitle']) ?></h2>

                    <p>
                        <strong>Author:</strong>
                        <?= e($book['Author']) ?>
                    </p>

                    <p>
                        <strong>Category:</strong>
                        <?= e($book['CategoryDescription']) ?>
                    </p>

                    <p>
                        <strong>Edition:</strong>
                        <?= e((string)$book['Edition']) ?>
                    </p>

                    <p>
                        <strong>Publication Year:</strong>
                        <?= e((string)$book['PublicationYear']) ?>
                    </p>

                    <p>
                        <strong>ISBN:</strong>
                        <?= e($book['ISBN']) ?>
                    </p>

                    <p>

                <strong>Availability:</strong>

                <?php if ($book['Reserved'] === 'N'): ?>

                    <span class="availability-badge available">
                            Available
                </span>

                <?php else: ?>

                    <span class="availability-badge reserved">
                        Reserved
                </span>

                <?php endif; ?>
            </p>

            <?php if ($book['Reserved'] === 'N'): ?>

                <form method="POST" action="reserve.php">

                    <input
                        type="hidden"
                        name="isbn"
                        value="<?= e($book['ISBN']) ?>"
                    >

                    <input
                        type="hidden"
                        name="csrf_token"
                        value="<?= e(csrfToken()) ?>"
                    >

                    <button
                        type="submit"
                        aria-label="Reserve <?= e($book['BookTitle']) ?>"
                    >
                        Reserve This Book
                    </button>

                </form>

            <?php endif; ?>

                       <hr>

        </div> <!-- Close book-card-content -->

    </article>

    <?php endforeach; ?>

    </div>

<?php endif; ?>

        <!-- Pagination -->

        <?php if ($totalPages > 1): ?>

            <nav aria-label="Book results pages">

                <h2>Pages</h2>

                <?php if ($page > 1): ?>

                    <a href="?<?= e(http_build_query([
                        'search' => $search,
                        'category' => $categoryFilter,
                        'page' => $page - 1
                    ])) ?>">
                        Previous
                    </a>

                <?php endif; ?>

                <?php for ($i = 1; $i <= $totalPages; $i++): ?>

                    <?php if ($i === $page): ?>

                        <span aria-current="page">
                            <?= $i ?>
                        </span>

                    <?php else: ?>

                        <a href="?<?= e(http_build_query([
                            'search' => $search,
                            'category' => $categoryFilter,
                            'page' => $i
                        ])) ?>"
                        aria-label="Page <?= $i ?>">
                            <?= $i ?>
                        </a>

                    <?php endif; ?>

                <?php endfor; ?>

                <?php if ($page < $totalPages): ?>

                    <a href="?<?= e(http_build_query([
                        'search' => $search,
                        'category' => $categoryFilter,
                        'page' => $page + 1
                    ])) ?>">
                        Next
                    </a>

                <?php endif; ?>

            </nav>

        <?php endif; ?>

    <?php endif; ?>

</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>