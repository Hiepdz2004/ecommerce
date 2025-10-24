<?php
class model{
    private $host='localhost';
    private $user='root';
    private $pass='';
    private $db='hiepdz';
    private $connect=null;
    public function __construct()
    {
        $this->ketnoi();
    }
    public function ketnoi()
    {
        $this->connect= new mysqli($this->host, $this->user, $this->pass, $this->db);
        mysqli_set_charset($this->connect,'UTF8');
    }
    public function get_product(){
        $sql="select * from tbl_product";
        $this->result=$this->connect->query($sql);
        if($this->result->num_rows==0){
            $data=0;
        }else{
            while($row=$this->result->fetch_assoc()){
                $data[]=$row;
            }
        }
        return $data;
    }
   
    public function get_type_product(){
        $sql="select * from tbl_typepro";
        $this->result=$this->connect->query($sql);
        if($this->result->num_rows==0){
            $data=0;
        }else{
            while($row=$this->result->fetch_assoc()){
                $data[]=$row;
            }
        }
        return $data;
    }

    public function get_product_type($id_loai){
        $sql= "select * from tbl_product where id_typepro='".$id_loai."'" ;
        $this->result=$this->connect->query($sql);
        if($this->result->num_rows==0){
            $data=0;
        }else{
            while($row=$this->result->fetch_assoc()){
                $data[]=$row;
            }
        }
        return $data;
    }

    public function get_tbluser($ten,$matkhau){
        $sql="select * from tbl_user where user_name='".$ten."' and user_password='".$matkhau."'";
        $this->result=$this->connect->query($sql);
        if($this->result->num_rows==0){
            $data=0;
        }else{
            while($row=$this->result->fetch_assoc()){
                $data[]=$row;
            }
        }
        return $data;
    }
    public function check_login($ten,$matkhau){
        $sql="select * from tbl_user where user_name='".$ten."' and user_password='".$matkhau."'";
        $this->result=$this->connect->query($sql);
        if ($this->result->num_rows==0){
            $count=0;
        }else{
            $count=1;
        }
        return $count;
    }
    public function insert_product($tsp,$sl,$ha,$gsp,$lsp,$mt){
        $sql = "insert into tbl_product(img_product,name_product,detail_product,price_product,qly_product,id_typepro)
                            value ('".$ha."','".$tsp."','".$mt."','".$gsp."','".$sl."','".$lsp."')";
        $this->connect->query($sql);
    }
    public function insert_typeproduct($tlsp){
        $sql = "insert into tbl_typepro(name_typepro)
                            value ('".$tlsp."')";
        $this->connect->query($sql);
    }
}
?>

