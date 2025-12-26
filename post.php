<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <div id="form">

        <!-- action 属性は、フォームのデータがどこに送信されるかを指定するために使います -->
        <form action="post_write.php" method="POST">
        <!-- 写真 : <input type="image" name="images">     -->
        商品名 : <input type="text" name="product_name">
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

</html>