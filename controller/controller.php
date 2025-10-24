<?php
    session_start();
    require_once 'models/model.php';
    class controller{
        public $model;
        public function __construct()
        {
            $this->model = new model();
        }
        public function dieuhuong(){
            if (isset($_GET['action'])){
                switch ($_GET['action']) {  
                    case 'dangnhap':
                        include_once 'views/login.php';
                        if (isset($_POST['btn_dn'])){
                            $ten=$_POST['tdn'];
                            $matkhau=$_POST['mk'];
                            $check=$this->model->check_login($ten,$matkhau);
                            $data_user=$this->model->get_tbluser($ten,$matkhau);
                            if($check==1){
                                $_SESSION['ten']=$ten;
                                $_SESSION['quyen']=$data_user[0]['lv_user'];
                                header("Location:index.php");
                            }else {
                                echo 'Đăng nhập thất bại';
                            }
                        }
                        break;
                        
                   case'quantri':
                    $data_type=$this ->model -> get_type_product();
                    $data = $this -> model -> get_product();
                    if (isset($_GET['id_loai'])) {
                        $data = $this -> model -> get_product_type($_GET['id_loai']);
                    }
                    else{
                        $data = $this -> model -> get_product();
                    }
                    include_once 'views/dashboard.php';
                    break;


                    case 'themsanpham';
                        $data_type = $this->model->get_type_product();
                        include_once 'views/insert_product.php';
                        
                        if(isset($_POST['nutthem'])){
                            $tsp = $_POST['tsp'];
                            $sl = $_POST['sl'];
                            $ha = 'img/'.$_POST['ha'];
                            $gsp = $_POST['gsp'];
                            $lsp = $_POST['lsp'];
                            $mt = $_POST['mt'];
                            $this->model->insert_product($tsp,$sl,$ha,$gsp,$lsp,$mt);
                            header("location: index.php");
                        }
                        break;
                    case 'quantridanhmuc';
                    $data = $this -> model -> get_type_product();
                        include_once 'views/dashboard_type.php';
                        if(isset($_POST['btthem_tlsp'])){
                            $tlsp = $_POST['them_tlsp'];
                            $this->model->insert_typeproduct($tlsp);
                            header("location: dashboard_type.php");

                        }
                        
                    break;
                    case 'dangxuat':
                        session_destroy();
                        header('Location:index.php');
                        break;
                    default:
                        # code...
                        break;
                }
            }else{
            $data=$this->model->get_product();
            include_once 'views/home.php';  
            }
        }
    }
?>