<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>

<button onclick="location.href='file_read.php'">一覧を見る</button>

    <div id="form">

        <!-- action 属性は、フォームのデータがどこに送信されるかを指定するために使います -->
        <form action="post_write.php" method="POST">
        <!-- 写真 : <input type="image" name="images">     -->
        商品名 : <input type="text" name="product_name">
        <!-- スクリーンショット : <input type="image" name="screen_shot"> -->
            URL : <input type="text" name="url">
            Type : <select name="category" id="">
                <option value="cheek">Cheek</option>
                <option value="lip">Lip</option>
                <option value="eye_shadow">Eye Shadow</option>
            </select>
            Brand : <select name="brand" id="">
                <option value="suqqu">Suqqu</option>
                <option value="cosme_decorte">Cosme Decorte</option>
                <option value="Kanebo">Kanebo</option>
            </select>

            <!-- https://form.run/home/blog/contact/design/javascript -->
             <!-- 発火方法は３種類ある -->
            <input type="submit" value="送信">
        </form>



    </div>
</body>

 <style>
    body {
      font-family: "Helvetica Neue", Arial, sans-serif;
      background-color: #f5f6f8;
      margin: 0;
      padding: 40px;
    }

    /* 一覧ボタン */
    .top-button {
      margin-bottom: 20px;
    }

    .top-button button {
      padding: 10px 16px;
      background-color: #666;
      color: #fff;
      border: none;
      border-radius: 6px;
      cursor: pointer;
    }

    .top-button button:hover {
      background-color: #444;
    }

    /* フォーム全体 */
    #form {
      max-width: 480px;
      margin: 0 auto;
      background-color: #fff;
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.08);
    }

    #form h2 {
      margin-bottom: 20px;
      text-align: center;
    }

    /* フォーム項目 */
    form {
      display: flex;
      flex-direction: column;
      gap: 16px;
    }


</html>