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

		// Your remaining PHP code will go here. 
		// Exercise 14 
		require_once "function.php";

		//Exercise 1

		$categories = ["Laptops", "Phones", "Accessories", "Audio"];

		echo "<h2>Exercise 1: Categories</h2>";
		echo "<ul>";
			foreach($categories as $category) {
				echo "<li>$category</li>";
			}
			echo"</ul>";

		//Exercise 2 
		$product = [
		"name" => "Wireless Mouse",
		"price" => 850,
		"stock" => 12
		];
		echo "<h2> Exercise 2: One product </h2>";
		echo "<p>Name: {$product ['name']}<br>";
		echo "Price : Rs. {$product['price']}<br>";
		echo "stock: {$product['stock']}</p>";

		//Exercise 3
		$products = [
			["id" => 101, "name" => "Wireless Mouse",          "category"
		        => "Accessories", "price" => 850, "stock" => 12],
		  ["id" => 102, "name" => "USB-C Cable",             "category"
		        => "Accessories", "price" => 350, "stock" => 25],
		  ["id" => 103, "name" => "Office Laptops",          "category"
		        => "Accessories", "price" => 85000, "stock" => 4],
		  ["id" => 104, "name" => "Bluetooth HeadPhones",     "category"
		        => "Accessories", "price" => 3200, "stock" => 8],
		  ["id" => 105, "name" => "SmartPhone",               "category"
		        => "Accessories", "price" => 42000, "stock" => 0],
		  ["id" => 106, "name" => "Portable Speaker",         "category"
		        => "Accessories", "price" => 2500, "stock" => 15]
		  ];


		  //Exercise 4
		  echo "<h2>Exercise 4: product list</h2>";
		  echo "<ul>";
		  foreach ($products as $product) {
		  	echo "<li>{$product['name']} | {$product['category']} | 
		  	Rs. {$product['price']} | Stock: {$product['stock']}
		  	</li>";

		  	}
		  	echo "</ul>";

		  	//Exercise 5
		  	$expensive =array_filter($products , fn ($product) => $product["price"] > 500);
		  	echo "<h2>Exercise 5 : Products over Rs. 500 </h2>";
		  	echo "<ul>";
		  	foreach ($expensive as $product) {
		  		echo "<li>{$product['name']} - Rs. {$product['price']}</li>";

		  	}
		  	echo "</ul>";

		  	//Exercise 6 
		  	$lowStock = array_filter($products , fn($product) => $product["stock"] <10 );

		  	echo "<h2>Exercise 6 : Low Stock (below 10 ) </h2>";
		  	echo "<ul>";
		  	foreach ($lowStock as $product) {
		  		echo "<li>{$product['name']}: {$product['stock']} left </li>";

		  	}
		  	echo "</ul>";

		  	//Exercise 7 
		  	$names = array_map(fn($product) => $product["name"], $products);
		  	echo "<h2>Exercise 7: Product names</h2>";
		  	echo "<ul>";
		  	foreach ($names as $name) {
		  		echo "<li>$name</li>";
		  	}
		  	echo "</ul>";

		  	// EXERCISE 8
		  	$labels = array_map(fn($product) => $product["name"] . " - Rs. " . $product["price"], $products);
		  	echo "<h2>Exercise 8: Display strings</h2>";
		  	echo "<ul>";
		  	foreach ($labels as $label) {
		  		echo "<li>$label</li>";
		  	}
		  	echo "</ul>";

		  	// EXERCISE 9
		  	$totalValue = array_reduce($products,
		  		fn($carry, $product) => $carry + $product["price"] * $product["stock"],
		  		0
		  	);
		  	echo "<h2>Exercise 9: Total stock value</h2>";
		  	echo "<p>Total value of stock: Rs. $totalValue</p>";

		  	// EXERCISE 10
		  	$inStockCount = array_reduce($products,
		  		fn($carry, $product) => $product["stock"] > 0 ? $carry + 1 : $carry,
		  		0
		  	);
		  	echo "<h2>Exercise 10: Products in stock</h2>";
		  	echo "<p>Products currently in stock: $inStockCount</p>";

		  	// EXERCISE 11
		  	$reversed = array_reverse($products);
		  	echo "<h2>Exercise 11: Reversed catalogue</h2>";
		  	echo "<ul>";
		  	foreach ($reversed as $product) {
		  		echo "<li>{$product['name']}</li>";
		  	}
		  	echo "</ul>";

		  	// EXERCISE 12
		  	echo "<h2>Exercise 12: Formatted prices</h2>";
		  	echo "<ul>";
		  	foreach ($products as $product) {
		  		echo "<li>" . $product['name'] . ": " .
		  		formatPrice($product['price']) .
		  		"</li>";
		  	}
		  	echo "</ul>";

		  	// EXERCISE 13
		  	$affordable = getProductsUnderPrice($products, 1000);
		  	echo "<h2>Exercise 13: Products at or below Rs. 1,000</h2>";
		  	echo "<ul>";
		  	foreach ($affordable as $product) {
		  		echo "<li>" . $product['name'] . " - " . formatPrice($product['price'])
		  		. "</li>";
		  	}
		  	echo "</ul>";
	?> 
</body>
</html>