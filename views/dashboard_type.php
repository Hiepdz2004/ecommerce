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
                        <li> <a href="index.php?action=quantri">Quản lý sản phẩm</a></li>
                    </ul>
                </div>
                <div class="menu12">
                    <ul>
                        <li><a href="index.php?action=themdanhmucsanpham">Thêm danh mục sản phẩm </a></li>
                    </ul>
                </div>
                <form action="" method="post">
                <label>Nhập tên loại sản phẩm</label><br>
                    <input type="text" name="them_tlsp" id=""><br>
                    <button type="submit" name="btthem_tlsp">Thêm mới</button>
                </form>
            </div>
                <div class="list_product">
                    <table>
                        <head>
                            <tr>
                                <th>STT</th>
                                <th>Ten Loai San Pham</th>
                                <th> Mo ta </th>
                                
                                
                            </tr>
                        </head>
                        <tbody>
                            <?php
                            $stt = 1;
                            foreach($data as $value){
                            ?>
                                <tr>
                                    <td> <?php echo $stt++; ?></td>
                                    <td><?php echo $value ['name_typepro']; ?></td>
                                    <td>
                                        <a href="">Them</a>
                                        <a href="">Xoa</a>
                                    </td>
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
        <div class="haha"></div>
    </div>
    
</body>
</html>