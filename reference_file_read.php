<?php
//ファイルを開く
// $data = file_get_contents('data/data.txt');

// nl2br ... textファイルの改行をHTMLの<br>に変換する関数
//echo $data; のままだとファイルでは改行されていてもHTMLではそのように判断されず改行されないので、改行を<br>に変換する
// echo nl2br($data);

// nl2br ... textファイルの改行をHTMLの<br>に変換する関数


//fileを配列に格納する
$filename = 'data/data.txt';
$options = FILE_IGNORE_NEW_LINES; // 改行コードを省略するフラグ
$lines = file($filename, $options);
// print_r($lines);

$data_array = []; // 最終的なデータを入れる配列

foreach ($lines as $line) {
    // trim()で前後の空白や改行文字を除去し、explode()でカンマ区切りで分割
    $data_array[] = explode(',', trim($line));
}

// 結果の確認
print_r($data_array);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <table id="myTable">
  <thead>
    <tr id="table_header">
      <th data-sort="product_name">製品名</th>
      <th data-sort="url">URL</th>
      <th data-sort="category">カテゴリー</th>
      <th data-sort="Brand">ブランド</th>
    </tr>
  </thead>
  <tbody id="table_body">
    <tr class="table_row_1">
      <td> <?=  $data_array[1][0] ?> </td>
      <td> <?=  $data_array[1][1] ?> </td>
      <td> <?=  $data_array[1][2] ?> </td>
      <td> <?=  $data_array[1][3] ?> </td>
    </tr>
  </tbody>


<script>






</script>

</table>
</body>
</html>
