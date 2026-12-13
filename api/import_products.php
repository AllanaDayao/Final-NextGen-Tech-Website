<?php

require __DIR__ . "/../includes/db.php";   

// show the output as plain text instead of a web page
header("Content-Type: text/plain; charset=utf-8");

$categories = array(
    "smartphones" => "phones",
    "laptops"     => "laptops",
    "tablets"     => "tablets"
);

// $rows will hold every product we want to save (one array per product)
$rows = array();

//Get products from the DummyJSON API
foreach ($categories as $apiName => $ourName) {
    $url = "https://dummyjson.com/products/category/" . $apiName . "?limit=0";

    // downloads the text at that URL (the JSON), then turns it into a PHP array
    $text = file_get_contents($url);
    if ($text === false) {
        die("Could not download " . $apiName . " from DummyJSON. Nothing was imported.");
    }
    $data = json_decode($text, true);

    // each product in the API response becomes one row, with our column names
    foreach ($data["products"] as $p) {
        $brand = "Other";
        if (isset($p["brand"])) {
            $brand = $p["brand"];
        }
        $rows[] = array(
            "id"          => $p["id"],
            "name"        => $p["title"],
            "brand"       => $brand,
            "category"    => $ourName,
            "price"       => $p["price"],
            "description" => $p["description"],
            "image"       => $p["thumbnail"],
            "stock"       => $p["stock"]
        );
    }
}

// Get our own laptops and tablets from products.json
$text = file_get_contents(__DIR__ . "/../products.json");
$ours = json_decode($text, true);
foreach ($ours as $p) {
    $rows[] = $p;
}

// Save every product into the database
$counts = array();

foreach ($rows as $r) {
    // escape each text value so apostrophes can't break the SQL
    $id          = (int)$r["id"];
    $name        = $conn->real_escape_string($r["name"]);
    $brand       = $conn->real_escape_string($r["brand"]);
    $category    = $conn->real_escape_string($r["category"]);
    $price       = (float)$r["price"];
    $description = $conn->real_escape_string($r["description"]);
    $image       = $conn->real_escape_string($r["image"]);
    $stock       = (int)$r["stock"];

    $check = $conn->query("SELECT id FROM products WHERE id = $id");

    if ($check->num_rows > 0) {
        // update if so
        $sql = "UPDATE products SET name='$name', brand='$brand', category='$category',
                price=$price, description='$description', image='$image'
                WHERE id = $id";
    } else {
        // add it otherwise
        $sql = "INSERT INTO products (id, name, brand, category, price, description, image, stock)
                VALUES ($id, '$name', '$brand', '$category', $price, '$description', '$image', $stock)";
    }

    if (!$conn->query($sql)) {
        die("Failed on '" . $r["name"] . "': " . $conn->error);
    }

    if (!isset($counts[$r["category"]])) {
        $counts[$r["category"]] = 0;
    }
    $counts[$r["category"]]++;
}

//logs
echo "Import complete.\n";
foreach ($counts as $cat => $n) {
    echo "  " . $cat . ": " . $n . "\n";
}
echo "Total: " . count($rows) . " products\n";

$result = $conn->query("SELECT COUNT(*) AS n FROM products");
$row = $result->fetch_assoc();
echo "Rows now in products table: " . $row["n"] . "\n";

$conn->close();
