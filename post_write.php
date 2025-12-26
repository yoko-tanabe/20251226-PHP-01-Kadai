<!-- //POSTを受け取る -->


<?php
//POSTの結果を受け取る
$received_product_name =$_POST['product_name'];
$received_url =$_POST['url'];
$received_category =$_POST['category'];
$received_brand = $_POST['brand'];

$data = $received_product_name.$received_url.$received_category.$received_brand;
// echo $data;

//ファイルに書き込む
$result =  file_put_contents('data/data2.txt', $data, FILE_APPEND);
// $result = file_put_contents(__DIR__ . '/datadata.txt', 'Hello');

// if ($result === false) {
//     echo '書き込み失敗';
// } else {
//     echo '書き込み成功';
// }

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
        <h1>以下で登録しました！</h1>
        <p id="received_product_name">製品名 : <?php echo $received_product_name
        ?></p>
        <p id="recived_url">URL : <?= $received_url ?></p>
        <p id="received_category"> カテゴリー <?= $received_category ?></p>
        <p id="received_brand"> ブランド   <?= $received_brand ?></p>
</body>
</html>

