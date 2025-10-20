<?php

require_once 'autoload.php';

echo "<h2>Automatikus osztálybetöltés (Autoload)</h2>";

echo "<h3>1. Manuális betöltés</h3>";
echo "<p>Normális esetben: require_once 'Book.php'; require_once 'Library.php';</p>";

echo "<h3>2. Automatikus betöltés (spl_autoload_register)</h3>";

// Az autoload.php-ban már regisztrált az autoloader
// Az új objektumok létrehozása automatikusan betölti az osztályokat

try {
    $library = new Library();
    echo "<p>Library objektum létrehozva: {$library}</p>";

    // Könyvek hozzáadása
    $book1 = new Book("A Gyűrűk Ura", "J.R.R. Tolkien", 1954);
    $book2 = new Book("Harry Potter", "J.K. Rowling", 1997);
    $book3 = new Book("Dune", "Frank Herbert", 1965);

    $library->addBook($book1);
    $library->addBook($book2);
    $library->addBook($book3);

    echo "<p><strong>Könyvek a könyvtárban:</strong></p>";
    echo "<ul>";
    foreach ($library->getBooks() as $book) {
        echo "<li>{$book}</li>";
    }
    echo "</ul>";

    echo "<p style='color: green;'><strong>Sikeres!</strong> Az autoload automatikusan betöltötte az osztályokat!</p>";

} catch (Exception $e) {
    echo "<p style='color: red;'><strong>Hiba:</strong> " . $e->getMessage() . "</p>";
}
