<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Dynamic Table</title>
        <link rel="stylesheet" href="style.css">
    </head>
    <body>
        <div class="container">
        <h1><i><b>School Supplies Available</b></i></h1>
        <h3>Dynamic Table</h3>
    <?php
        $products = array(
            array("name"=>"Yellow Pad", "price"=> 56.5, "stock"=> 12),
            array("name"=>"Pilot G-TEC", "price"=>78.00, "stock"=> 7),
            array("name"=>"Highlighter Pen", "price"=> 64.50, "stock"=> 5),
            array("name"=>"Eraser", "price"=> 10.50, "stock"=> 6),
            array("name"=>"Mongol Pencil", "price"=> 5.25,  "stock"=> 9),
            array("name"=>"Correction Tape", "price"=> 8.00,  "stock"=> 14),
        );
    ?>
    <table border=1>
        <thead>
         <tr>
            <th>No. </th>
            <th>Product Name</th>
            <th>Price</th>
            <th>Stock</th>
        </tr>
    </thead>
    <tbody>
    <?php
        $no = 1;
        foreach($products as $p): ?>
        <tr class="<?= ($p["stock"] < 10) ? "low-stock" : "" ?>">
        <td><?= $no++ ?></td>
        <td><?= $p["name"] ?></td>
        <td><?= $p["price"] ?></td>
        <td><?= $p["stock"] ?></td>
    </tr>
    <?php endforeach; ?>
         </tbody>
         </table>
        </body>
    </html>
</div>