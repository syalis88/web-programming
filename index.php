<html>
    <body>
        <h1>Hello, from Johny Jane S. Saavedra</h1>
    </body>
</html>

<?php
    echo "Hello, World!";
?>
<br>

<h3>My First PHP Program</h3>

<?php
    $x = 15;
    $y = 3;
    $sum = $x + $y;
    echo "The sum is $sum.";
?>
<br>

<h3>Simple Arithmetic Operations</h3>

<?php //difference
    $a = 18;
    $b = 15;
    $difference = $a - $b;
    echo "The difference of 18 - 15 is $difference.";
?>
<br>
<?php //product
    $c = 20;
    $d = 10;
    $product = $c * $d;
    echo "The product of 20 * 10 is $product.";
?>
<br>
<?php //quotient
    $e = 26;
    $f = 7;
    $division = $e / $f;
    echo "The quotient of 26 / 7 is $division.";
?>
<br>
<?php
    if ($x % $y == 0) {
        echo "$y is a factor of $x.";
    } else {
        echo "$y is not a factor of $x.";
    }
?>
<br>
<?php
    for($i = 1; $i <= 10; $i++) {
        echo "$i <br>";
    }
    ?>
<br>
<?php
    for($i = 1; $i <= 100; $i++) {
        if ($i % 3 == 0 || $i % 5 == 0) {
            echo "$i <br>";
        }
    }
?>
<br>

<h3>Arrays</h3>

<?php
    $products = array("Product A", "Product B", "Product C");
    var_dump($products);
?>
<br>
<?php
    $products = array("Product A", "Product B", "Product C");
    echo $products[0];
?> 
<br>
<?php
    $products = array("Product A", "Product B", "Product C");
    $products[1] = "Product D";
    var_dump($products);
?>
<br>
<?php
    $products = array("Product A", "Product B", "Product C");
    foreach ($products as $p) {
        echo "$p <br>";
    }
?>
<br>
<?php
    $products = array("name" =>"Product A", "price" => 10.50, "stock" => 12);
    echo $products["name"];
?>
<br>
<?php
    $products = array(
        array("name" => "Product A", "price" => 10.50, "stock" => 12),
        array("name" => "Product B", "price" => 5.60, "stock" => 7),
        array("name" => "Product C", "price" => 7.00, "stock" => 5)
    );
?>
<br>
<?php
    foreach ($products as $p) {
        echo $p["name"] . " is " . $p["price"] . "pesos <br>";
    }
?>