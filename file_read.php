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
// print_r($data_array);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="css/style.css" rel="stylesheet">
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

<tbody class="table_body">
<?php foreach ($data_array as $index => $row): ?>
  <?php if ($index === 0) continue; ?>
  <tr>
    <td><?= $row[0] ?></td>
    <td><?= $row[1] ?></td>
    <td><?= $row[2] ?></td>
    <td><?= $row[3] ?></td>
  </tr>
<?php endforeach; ?>
</tbody>


</table>


<script src="https://code.jquery.com/jquery-3.2.1.min.js"></script>
<script>




//以下はJSとPHPの実行分担的にできない
// for (let i=1; i<3; i++){
//           const html = `
//     <tr class="table_row_1">
//       <td> <?=  $data_array[${i}][0] ?> </td>
//       <td> <?=  $data_array[${i}][1] ?> </td>
//       <td> <?=  $data_array[${i}][2] ?> </td>
//       <td> <?=  $data_array[${i}][3] ?> </td>
//     </tr>`


//       console.log(html);

//     $('.table_body').append(html);
//     console.log("動いている????")

// }
    //       const html = `
    // <tr class="table_row_1">
    //   <td> <?=  $data_array[1][0] ?> </td>
    //   <td> <?=  $data_array[1][1] ?> </td>
    //   <td> <?=  $data_array[1][2] ?> </td>
    //   <td> <?=  $data_array[1][3] ?> </td>
    // </tr>`

    // console.log(html);

    // $('.table_body').append(html);
    // console.log("動いている????")




</script>

</body>
</html>
