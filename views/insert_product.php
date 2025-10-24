<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="css/insert_product.css">
</head>
<body>
    <nav>
    <div class="container">
            <a href="index.php?action=quantri">Quay lại trang dashborad</a>
        </div>
    </nav>
    
        <div>
        <div class="container">
            <div class="content">
                <div class="menu">Menu</div>
                <div class="main-content">
                    <form action="" method="post">
                    <h2>Thêm sản phẩm</h2>
                        <div class="group-control">
                            <div class="label1">Tên sản phẩm</div>
                            <div>
                                <input type="text" name="tsp" placeholder="Tên sản phẩm" class="form-control">
                            </div>
                        </div>
                        <div class="group-control">
                            <div class="label1">Số lượng</div>
                            <div>
                                <input type="number" name="sl" min="0" class="form-control">
                            </div>
                        </div>
                        <div class="group-control">
                            <div class="label1">Hình ảnh</div>
                            <div>
                                <input type="file" name="ha" class="form-control">
                            </div>
                        </div>
                        <div class="group-control">
                            
                                <select name="lsp" id="" class="form-control">
                                    <?php
                                        foreach($data_type as $value){
                                    ?>
                                    <option value="<?=$value['name_typepro']?>"><?php echo $value['name_typepro'];?></option>
                                    <?php
                                        }
                                    ?>
                                </select>
                          </div>
                        <div class="group-control">
                            <div class="label1">Giá</div>
                            <div>
                                <input type="number" name="gsp" min="0" step="1000" class="form-control">
                            </div>
                        </div>
                        
                        <div class="group-control">
                            <div class="label1">Mô tả</div>
                            <div>
                                <input type="text" name="mt" placeholder="Mô tả" class="form-control">
                            </div>
                        </div>
                        <div class="group-control">
                            <button type="submit" name="nutthem" class="btn-them">Thêm mới</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        </div>
</body>
</html>