

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product List</title>
</head>
<body>

    <table border="1" cellpadding="8" cellspacing="0">
        <tr>
            <th>ID</th>
            <th> Name</th>
            <th> event</th>
            <th> Price</th>
            <th> Image</th>
            <th>Action</th>
        </tr>

        <?php
        while ($products = $result->fetch_assoc()) {
        ?>
            <tr>
                <td><?= $products['id'] ?></td>
                <td><?= $products['name'] ?></td>
                <td><?= $products['description'] ?></td>
                <td><?= $products['price'] ?></td>
                <td> 
                    <img src="uploads/<?= $products['image'] ?>" alt="" width="100">
                </td>
                <td>
                    <a href="edit_product.php?id=<?= $products['id'] ?>">Edit</a> |
                    <a href="delete_product.php?id=<?= $products['id'] ?>" onclick="return confirm('Yakin hapus produk ini?')">Delete</a>
                </td>
            </tr>
        <?php
        }
        ?>
    </table>

</body>
</html>
