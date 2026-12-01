<footer class="site-footer">

    <div class="footer-content">

        <!-- BRANDING -->

        <div class="footer-brand">

            <a href="index.php" class="footer-logo">
                A+ <span>Library</span>
            </a>

            <p>
                Discover new worlds, explore inspiring stories
                and find your next favourite book.
            </p>

        </div>


        <!-- FOOTER NAVIGATION -->

        <nav class="footer-navigation" aria-label="Footer navigation">

            <h2>Quick Links</h2>

            <ul>

                <li>
                    <a href="index.php">Home</a>
                </li>

                <?php if (isset($_SESSION['username'])): ?>

                    <li>
                        <a href="books.php">Browse Books</a>
                    </li>

                    <li>
                        <a href="my_reservations.php">My Reservations</a>
                    </li>

                <?php else: ?>

                    <li>
                        <a href="login.php">Login</a>
                    </li>

                    <li>
                        <a href="register.php">Register</a>
                    </li>

                <?php endif; ?>

            </ul>

        </nav>


        <!-- ABOUT -->

        <div class="footer-about">

            <h2>About A+ Library</h2>

            <p>
                Your online destination to discover,
                explore and reserve books.
            </p>

        </div>

    </div>


    <!-- COPYRIGHT -->

    <div class="footer-bottom">

        <p>
            &copy; <?= date('Y') ?> A+ Library.
            All rights reserved.
        </p>

        <p>Discover. Explore. Read.</p>

    </div>

</footer>

</body>
</html>