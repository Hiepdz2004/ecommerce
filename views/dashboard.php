<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="css/dashboard.css">

</head>
<body>

    <div class="navarbar"> navarbar
        <a href="index.php">Quay lại trang chủ </a>
        
    </div>

    <div class="container">
        <div class="row1">
            <div class="menu"> Menu 
                <div>
                    <ul>
                        <li><a href="index.php?action=quantridanhmuc">Quản lý danh mục sản phẩm</a></li>
                    </ul>
                </div>
                <div class="menu12">
                    <ul>
                        <li><a href="index.php?action=themsanpham">Thêm sản phẩm </a></li>
                        <?php foreach ($data_type as $value){
                        ?>
                            <li><a href="index.php?action=quantri&id_loai=<?php echo $value['id_typepro'];?>"><?php echo $value ['name_typepro'];?></a></li>
                        <?php
                        }
                        ?>
                    </ul>
                </div>
            </div>
                <div class="list_product">
                    <table>
                        <head>
                            <tr>
                                <th>STT</th>
                                <th>Ten San Pham</th>
                                <th>Hinh anh</th>
                                <th>So luong</th>
                                <th>Gia ban</th>
                                <th>Loai san pham</th>
                                <th>Mo ta </th>

                            </tr>
                        </head>
                        <tbody>
                            <?php
                            $stt = 1;
                            foreach($data as $value){
                            ?>
                                <tr>
                                    <td> <?php echo $stt++; ?></td>
                                    <td><?php echo $value ['name_product']; ?></td>
                                    <td>
                                        <img src="<?=$value['img_product']; ?>" alt="">
                                    </td>
                                    <td><?php echo $value ['qly_product']; ?></td>
                                    <td><?php echo $value ['price_product']; ?></td>
                                    <td><?php echo $value ['id_typepro']; ?></td>
                                    <td><?php echo $value['detail_product']; ?></td>
                                </tr>
                            <?php
                            }
                            ?>
                            
                        </tbody>
                    </table>
                </div>

        </div>
    </div>
    <div class="row2">
        <div class="haha"> HAHA</div>
    </div>

</body>
</html>