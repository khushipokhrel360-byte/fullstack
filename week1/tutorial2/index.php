
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Week 2 - Advanced PHP</title>
</head>
<body>

    <h1>Week 2 - Advanced PHP</h1>
    <p>Full Stack Web Development - Week 2 Tutorial</p>

    <?php

    // Exercise 1: Indexed Array

    echo "<h2>Exercise 1: Product Categories</h2>";

    $categories = ["Laptops", "Phones", "Accessories", "Audio"];

    foreach ($categories as $category) {
        echo $category . "<br>";
    }


    // Exercise 2: Associative Array

    echo "<h2>Exercise 2: Single Product</h2>";

    $product = [
        "name" => "Wireless Mouse",
        "price" => 850,
        "stock" => 12
    ];

    echo "Name: " . $product["name"] . "<br>";
    echo "Price: Rs. " . $product["price"] . "<br>";
    echo "Stock: " . $product["stock"] . "<br>";


    // Exercise 3: Multi-dimensional Array

    $products = [
        ["id"=>101, "name"=>"Wireless Mouse", "category"=>"Accessories", "price"=>850, "stock"=>12],
        ["id"=>102, "name"=>"USB-C Cable", "category"=>"Accessories", "price"=>350, "stock"=>25],
        ["id"=>103, "name"=>"Laptop", "category"=>"Electronics", "price"=>55000, "stock"=>5],
        ["id"=>104, "name"=>"Headphones", "category"=>"Audio", "price"=>1200, "stock"=>8],
        ["id"=>105, "name"=>"Keyboard", "category"=>"Accessories", "price"=>650, "stock"=>0]
    ];


    // Exercise 4: Display Product List

    echo "<h2>Exercise 4: Product Catalogue</h2>";

    foreach ($products as $item) {
        echo "Name: " . $item["name"] . "<br>";
        echo "Category: " . $item["category"] . "<br>";
        echo "Price: Rs. " . $item["price"] . "<br>";
        echo "Stock: " . $item["stock"] . "<br><br>";
    }


    // Exercise 5: Products with Price Greater Than 500

    echo "<h2>Exercise 5: Products Above Rs. 500</h2>";

    $expensiveProducts = array_filter($products, function($item) {
        return $item["price"] > 500;
    });

    foreach ($expensiveProducts as $item) {
        echo $item["name"] . " - Rs. " . $item["price"] . "<br>";
    }


    // Exercise 6: Products with Stock Below 10

    echo "<h2>Exercise 6: Products with Low Stock</h2>";

    $lowStock = array_filter($products, function($item) {
        return $item["stock"] < 10;
    });

    foreach ($lowStock as $item) {
        echo $item["name"] . " - Stock: " . $item["stock"] . "<br>";
    }


    // Exercise 7: Get Product Names Using array_map()

    echo "<h2>Exercise 7: Product Names</h2>";

    $productNames = array_map(function($item) {
        return $item["name"];
    }, $products);

    foreach ($productNames as $name) {
        echo $name . "<br>";
    }


    // Exercise 8: Product Display Strings

    echo "<h2>Exercise 8: Product Display Strings</h2>";

    $displayProducts = array_map(function($item) {
        return $item["name"] . " - Rs. " . $item["price"];
    }, $products);

    foreach ($displayProducts as $display) {
        echo $display . "<br>";
    }


    // Exercise 9: Total Value of Stock Using array_reduce()

    echo "<h2>Exercise 9: Total Stock Value</h2>";

    $totalValue = array_reduce($products, function($total, $item) {
        return $total + ($item["price"] * $item["stock"]);
    }, 0);

    echo "Total Stock Value: Rs. " . $totalValue . "<br>";


    // Exercise 10: Count Products with Stock Greater Than Zero

    echo "<h2>Exercise 10: Available Products</h2>";

    $availableCount = array_reduce($products, function($count, $item) {
        return $count + ($item["stock"] > 0 ? 1 : 0);
    }, 0);

    echo "Available Products: " . $availableCount . "<br>";


    // Exercise 11: Reverse Product Catalogue

    echo "<h2>Exercise 11: Reversed Catalogue</h2>";

    $reversedProducts = array_reverse($products);

    foreach ($reversedProducts as $item) {
        echo $item["name"] . "<br>";
    }


    // Exercise 12: formatPrice() Function

    function formatPrice($price) {
        return "Rs. " . $price;
    }

    echo "<h2>Exercise 12: Formatted Prices</h2>";

    foreach ($products as $item) {
        echo $item["name"] . " - " . formatPrice($item["price"]) . "<br>";
    }


    // Exercise 13: getProductsUnderPrice() Function

    function getProductsUnderPrice($products, $maxPrice) {
        return array_filter($products, function($item) use ($maxPrice) {
            return $item["price"] <= $maxPrice;
        });
    }

    echo "<h2>Exercise 13: Products Under Rs. 1000</h2>";

    $affordableProducts = getProductsUnderPrice($products, 1000);

    foreach ($affordableProducts as $item) {
        echo $item["name"] . " - " . formatPrice($item["price"]) . "<br>";
    }

    ?>

</body>
</html>
