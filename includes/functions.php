<?php

declare(strict_types=1);

// Escape output to prevent HTML injection
function e(string $value): string
{
    return htmlspecialchars(
        $value,
        ENT_QUOTES | ENT_SUBSTITUTE,
        'UTF-8'
    );
}

// Check whether a user is logged in
function isLoggedIn(): bool
{
    return isset($_SESSION['username']);
}

// Generate CSRF security token
function csrfToken(): string
{
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

// Verify CSRF security token
function verifyCsrfToken(string $token): bool
{
    return isset($_SESSION['csrf_token'])
        && hash_equals($_SESSION['csrf_token'], $token);
}

// Get the image filename for a book
// Get the image filename for a book
function bookCoverFilename(string $bookTitle): ?string
{
    $covers = [
        'Computers in Business' => 'computers-in-business.webp',
        'Exploring Peru' => 'exploring-peru.webp',
        'Business Strategy' => 'business-strategy.webp',
        'A Guide to Nutrition' => 'a-guide-to-nutrition.webp',
        'Cooking for Children' => 'cooking-for-children.webp',
        'Computers for Idiots' => 'computers-for-idiots.webp',
        'My Life in Pictures' => 'my-life-in-pictures.webp',
        'The Da Vinci Code' => 'the-da-vinci-code.webp',
        'Optimising Your Business' => 'optimising-your-business.webp',
        'Tara Road' => 'tara-road.webp',
        'How to Cook Italian Food' => 'how-to-cook-italian-food.webp',

        // Three additional books
        'My Ranch in Texas' => 'my-ranch-in-texas.webp',
        'My Life in Bits' => 'my-life-in-bits.webp',
        'Shooting History' => 'shooting-history.webp'
    ];

    return $covers[$bookTitle] ?? null;
}