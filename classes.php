<?php
abstract class User{
    public $id;
    public $name;
    public $email;
    public $phone;
    public $image;
    protected $password;
    public $created_at;
    public $updated_at;

    function __construct($id,$name,$email,$password,$phone,$image,$created_at,$updated_at)
    {
        $this->id=$id;    
        $this->name=$name;    
        $this->email=$email;    
        $this->password=$password;    
        $this->phone=$phone;    
        $this->image=$image;
        $this->created_at=$created_at;    
        $this->updated_at=$updated_at;    
    
        
    }

    public static function login($email,$password){
        $user=null;
        $qry ="SELECT * FROM users WHERE email='$email' AND password='$password'";
        require_once('config.php');
        $cn= mysqli_connect(DB_HOST,DB_USER_NAME,DB_USER_PASSWORD,DB_NAME);
        $rslt= mysqli_query($cn,$qry);
        if ($arr= mysqli_fetch_assoc($rslt)) {
            switch ($arr["role"]) {
                case 'subscriber':
                    $user = new Subscriber( $arr["id"], $arr["name"], $arr["email"], $arr["password"], $arr["phone"],$arr["image"], $arr["created_at"], $arr["updated_at"]);
                    break;
                case 'admin':
                    $user = new Admin( $arr["id"], $arr["name"], $arr["email"], $arr["password"], $arr["phone"],$arr["image"], $arr["created_at"], $arr["updated_at"]);
                    break;
            }
        }
        
        mysqli_close($cn);
        return $user;
    }
    public static function store_posts($title,$content,$imageName,$user_id){
        $qry= "INSERT  INTO posts (title,content,pimage,user_id) values ('$title','$content','$imageName','$user_id') ";
        require_once('config.php');
        $cn= mysqli_connect(DB_HOST,DB_USER_NAME,DB_USER_PASSWORD,DB_NAME);
        $rslt= mysqli_query($cn,$qry);
        mysqli_close($cn);
        return $rslt; 
    }
    public static function home_posts(){
        $qry="SELECT * FROM POSTS  ORDER BY created_at DESC limit 10";
        require_once('config.php');
        $cn= mysqli_connect(DB_HOST,DB_USER_NAME,DB_USER_PASSWORD,DB_NAME);
        $rslt= mysqli_query($cn,$qry);
        $data= mysqli_fetch_all($rslt,MYSQLI_ASSOC);
        mysqli_close($cn);
        return $data;   
    }
    public static function my_posts($user_id){
        $qry="SELECT * FROM POSTS WHERE user_id =$user_id ORDER BY created_at DESC";
        require_once('config.php');
        $cn= mysqli_connect(DB_HOST,DB_USER_NAME,DB_USER_PASSWORD,DB_NAME);
        $rslt= mysqli_query($cn,$qry);
        $data= mysqli_fetch_all($rslt,MYSQLI_ASSOC);
        mysqli_close($cn);
        return $data;   
    }
    public static function store_comment($comment,$post_id,$user_id){
        $qry= "INSERT  INTO comments (comment,post_id,user_id) values ('$comment','$post_id','$user_id')";
        require_once('config.php');
        $cn= mysqli_connect(DB_HOST,DB_USER_NAME,DB_USER_PASSWORD,DB_NAME);
        $rslt= mysqli_query($cn,$qry);
        mysqli_close($cn);
        return $rslt; 
    }
    public static function update_profile_pic($imagePath,$user_id){
        $qry= "UPDATE users SET image ='$imagePath' WHERE id=$user_id";
        require_once('config.php');
        $cn= mysqli_connect(DB_HOST,DB_USER_NAME,DB_USER_PASSWORD,DB_NAME);
        $rslt= mysqli_query($cn,$qry);
        mysqli_close($cn);
        return $rslt;   
    }
    public static function get_comments($post_id){
        $qry="SELECT * FROM comments join users on comments.user_id = users.id WHERE post_id =$post_id ORDER BY comments.created_at DESC";
        require_once('config.php');
        $cn= mysqli_connect(DB_HOST,DB_USER_NAME,DB_USER_PASSWORD,DB_NAME);
        $rslt= mysqli_query($cn,$qry);
        $data= mysqli_fetch_all($rslt,MYSQLI_ASSOC);
        mysqli_close($cn);
        return $data;   
    }
    

}
class Subscriber extends User{
    public $role="subscriber";
    public static function register($name, $email,$password,$phone){
        $qry= "INSERT INTO users (name , email, password, phone) VALUES('$name','$email','$password','$phone')";
        require_once('config.php');
        $cn= mysqli_connect(DB_HOST,DB_USER_NAME,DB_USER_PASSWORD,DB_NAME);
        $rslt= mysqli_query($cn,$qry);
        mysqli_close($cn);
        return $rslt;
    }

}
class Admin extends User{
    public $role="admin";
    function get_all_users(){
        $qry="SELECT * FROM users ORDER BY created_at";
        require_once('config.php');
        $cn= mysqli_connect(DB_HOST,DB_USER_NAME,DB_USER_PASSWORD,DB_NAME);
        $rslt= mysqli_query($cn,$qry);
        $data= mysqli_fetch_all($rslt,MYSQLI_ASSOC);
        mysqli_close($cn);
        return $data;
    }
    function delete_account($user_id){
        $qry="DELETE FROM users WHERE id=$user_id";
        require_once('config.php');
        $cn= mysqli_connect(DB_HOST,DB_USER_NAME,DB_USER_PASSWORD,DB_NAME);
        $rslt= mysqli_query($cn,$qry);
        mysqli_close($cn);
        return $rslt;
    }

}