<?php
require_once dirname(__DIR__) . '/vendor/autoload.php';

use App\Authenticate;

$auth = new Authenticate();
$auth->redirectIfNotAuth();
$auth->logout();

$booksResult = (new \App\Operations())->ViewBooks();

?>

<!doctype html>
<html lang="en">

<head>
    <title>Home Page</title>
    <link rel="stylesheet" href="../resources/css/auth.css?v=20260424">
    <link rel="stylesheet" href="../resources/css/nav.css?v=20260424">
</head>

<body>
    <?php require_once '../layout/nav.php'; ?>

    <main class="home-page-wrap">
        <section class="home_PB">
            <h1>Welcome Back, <?php echo htmlspecialchars((string) ($_SESSION['userName'] ?? 'Reader')); ?></h1>
            <p>Your books are waiting for you!</p>
        </section>

        <section class="home-books-section container">
            <h2 class="home-books-title">Your Book Cards</h2>

            <div class="book-search-wrap">
                <label for="bookSearch" class="book-search-label">Search books:</label>
                <input
                    id="bookSearch"
                    class="book-search-input"
                    type="search"
                    placeholder="Type title or author to filter"
                >
            </div>

            <div class="home-cards-wrapper">
                <?php if ($booksResult && $booksResult->num_rows > 0): ?>
                    <div class="home-books-grid">
                        <?php foreach ($booksResult as $book): ?>
                            <article class="home-book-card">
                                <h3 class="home-book-heading">
                                    <?php echo htmlspecialchars((string) ($book['title'] ?? 'Untitled')); ?>
                                    <span>by <?php echo htmlspecialchars((string) ($book['author'] ?? 'Unknown')); ?></span>
                                </h3>

                                <div class="home-book-cover-wrap">
                                    <?php if (!empty($book['cover_image'])): ?>
                                        <img
                                            class="home-book-cover"
                                            src="../<?php echo htmlspecialchars((string) $book['cover_image']); ?>"
                                            alt="Cover for <?php echo htmlspecialchars((string) ($book['title'] ?? 'book')); ?>">
                                    <?php else: ?>
                                        <div class="home-book-cover home-book-cover-placeholder">No cover</div>
                                    <?php endif; ?>
                                </div>

                                <p class="home-book-note">
                                    <?php echo nl2br(htmlspecialchars((string) ($book['note'] ?? 'No note added yet.'))); ?>
                                </p>
                            </article>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <p class="home-no-books">You have not added any books yet. Add one and a card will appear here.</p>
                <?php endif; ?>
            </div>
        </section>
    </main>

    <script>
        (function () {
            var searchInput = document.getElementById('bookSearch');
            if (!searchInput) return;

            var cards = Array.prototype.slice.call(document.querySelectorAll('.home-book-card'));
            var noBooksMessage = document.querySelector('.home-no-books');
            var feedback = document.createElement('p');
            feedback.className = 'home-search-feedback';
            feedback.style.marginTop = '1rem';
            feedback.style.color = '#555';
            if (noBooksMessage) {
                noBooksMessage.parentNode.insertBefore(feedback, noBooksMessage.nextSibling);
            } else {
                document.querySelector('.home-books-section').appendChild(feedback);
            }

            function updateFeedback(count) {
                if (searchInput.value.trim() === '') {
                    feedback.textContent = '';
                    return;
                }

                feedback.textContent = count > 0
                    ? count + ' book' + (count === 1 ? '' : 's') + ' found.'
                    : 'No books match your search.';
            }

            function filterBooks() {
                var query = searchInput.value.trim().toLowerCase();
                var visibleCount = 0;

                cards.forEach(function (card) {
                    var title = card.querySelector('.home-book-heading');
                    var note = card.querySelector('.home-book-note');
                    var text = (title ? title.textContent : '') + ' ' + (note ? note.textContent : '');
                    var visible = query === '' || text.toLowerCase().indexOf(query) !== -1;

                    card.style.display = visible ? '' : 'none';
                    if (visible) {
                        visibleCount += 1;
                    }
                });

                if (noBooksMessage) {
                    noBooksMessage.style.display = cards.length === 0 ? '' : 'none';
                }
                updateFeedback(visibleCount);
            }

            searchInput.addEventListener('input', filterBooks);
        })();
    </script>
</body>

</html>