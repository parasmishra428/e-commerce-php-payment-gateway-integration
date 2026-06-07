<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Grid</title>

    <style>
        *{
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body{
            background: #f4f4f4;
            padding: 20px;
        }

        .container{
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
        }

        .product{
            background: white;
            padding: 15px;
            border-radius: 10px;
            text-align: center;
            box-shadow: 0 2px 5px rgba(0,0,0,0.2);
        }

        .product img{
            width: 100%;
            height: 200px;
            object-fit: cover;
            border-radius: 10px;
        }

        .product h2{
            margin: 10px 0;
            font-size: 20px;
        }

        .price{
            color: green;
            font-size: 18px;
            font-weight: bold;
        }
    </style>
</head>
<body>

<?php

$products = [
    [
        "id" => 1,
        "title" => "Laptop",
        "price" => 500,
        "image" => "https://via.placeholder.com/300x200"
    ],
    [
        "id" => 2,
        "title" => "Mobile",
        "price" => 300,
        "image" => "https://via.placeholder.com/300x200"
    ],
    [
        "id" => 3,
        "title" => "Headphone",
        "price" => 100,
        "image" => "https://via.placeholder.com/300x200"
    ]
];

?>

<div class="container">

<?php
foreach($products as $product){
?>

    <div class="product">
        <img src="<?php echo $product['image']; ?>" alt="">
        
        <h2>
            <a href="req.php?id=<?php echo $product['id']; ?>
            &title=<?php echo urlencode($product['title']); ?>
            &price=<?php echo $product['price']; ?>">

            <?php echo $product['title']; ?>

            </a>
        </h2>

        <p class="price">
            <?php echo $product['price']; ?>
        </p>
    </div>

<?php
}
?>

</div>

</body>
</html>
