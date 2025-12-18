<?php
$json = '{
    "book": {
        "name": "Harry Potter and the Goblet of Fire",
        "author": "J. K. Rowling",
        "year": 2000,
        "characters": ["Harry Potter", "Hermione Granger", "Ron Weasley"],
        "genre": "Fantasy Fiction",
        "price": {
            "paperback": "$10.40",
            "hardcover": "$20.32",
            "kindle": "$4.11"
        }
    }
}';

$data = json_decode($json, true);
$book = $data['book'];

echo "Cím: " . $book['name'] . "\n";
echo "Szerző: " . $book['author'] . "\n";
echo "Év: " . $book['year'] . "\n";
echo "\nKarakterek:\n";
foreach ($book['characters'] as $char) {
    echo "- " . $char . "\n";
}
echo "\nÁrak:\n";
foreach ($book['price'] as $format => $price) {
    echo "$format - $price\n";
}

$data = json_decode($json);
echo $data->book->name;
?>
