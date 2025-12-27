<!-- //POSTを受け取る -->


<?php
$received_product_name =$_POST['product_name'];
$received_url =$_POST['url'];
$received_category =$_POST['category'];
$received_brand = $_POST['brand'];
$received_screen_shot = $_POST['screen_shot'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
        <p id="received_product_name">製品名 : <?php echo $received_product_name
        ?></p>
        
        <p id="recived_url">URL : <?= $received_url ?></p>
        <p id="received_category"> カテゴリー <?= $received_category ?></p>
        <p id="received_brand"> ブランド   <?= $received_brand ?></p>

</body>
</html>