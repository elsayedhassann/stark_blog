<?php
require_once __DIR__ . '/config.php';

/**
 * Escape a value for safe output inside HTML.
 */
function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * Validate and store an uploaded image.
 * Returns the stored path (relative to the calling script) or null.
 * - checks the upload really succeeded and is under 2 MB
 * - checks the content is a real image (not just a file extension)
 * - ignores the user-supplied file name and generates a random one
 */
function save_uploaded_image(array $file, string $targetDir): ?string
{
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
        return null;
    }
    if ($file['size'] > 2 * 1024 * 1024) {
        return null;
    }
    $info = @getimagesize($file['tmp_name']);
    $allowed = [
        IMAGETYPE_JPEG => 'jpg',
        IMAGETYPE_PNG  => 'png',
        IMAGETYPE_GIF  => 'gif',
        IMAGETYPE_WEBP => 'webp',
    ];
    if ($info === false || !isset($allowed[$info[2]])) {
        return null;
    }
    $name = bin2hex(random_bytes(16)) . '.' . $allowed[$info[2]];
    $path = rtrim($targetDir, '/') . '/' . $name;
    return move_uploaded_file($file['tmp_name'], $path) ? $path : null;
}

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

    /**
     * Run a prepared statement. User input is always bound as a parameter,
     * never concatenated into the SQL string.
     * Returns rows (array) for SELECT, or true/false for writes.
     */
    protected static function query(string $sql, string $types = '', array $params = [])
    {
        $cn = mysqli_connect(DB_HOST, DB_USER_NAME, DB_USER_PASSWORD, DB_NAME);
        mysqli_set_charset($cn, 'utf8mb4');
        $stmt = mysqli_prepare($cn, $sql);
        if ($types !== '') {
            mysqli_stmt_bind_param($stmt, $types, ...$params);
        }
        $ok = mysqli_stmt_execute($stmt);
        $res = mysqli_stmt_get_result($stmt);
        $out = ($res instanceof mysqli_result) ? mysqli_fetch_all($res, MYSQLI_ASSOC) : $ok;
        mysqli_stmt_close($stmt);
        mysqli_close($cn);
        return $out;
    }

    /**
     * $password is the plain password typed by the user.
     * Accounts created before the fix store an unsalted MD5 hash; they can
     * still log in once and are silently upgraded to password_hash().
     */
    public static function login($email,$password){
        $rows = self::query("SELECT * FROM users WHERE email = ?", 's', [$email]);
        $arr = $rows[0] ?? null;
        if (!$arr) {
            return null;
        }

        $stored = $arr["password"];
        $valid = false;
        $upgrade = false;
        if (password_verify($password, $stored)) {
            $valid = true;
            $upgrade = password_needs_rehash($stored, PASSWORD_DEFAULT);
        } elseif (preg_match('/^[a-f0-9]{32}$/i', $stored) && hash_equals(strtolower($stored), md5($password))) {
            $valid = true;
            $upgrade = true;
        }
        if (!$valid) {
            return null;
        }
        if ($upgrade) {
            $arr["password"] = password_hash($password, PASSWORD_DEFAULT);
            self::query("UPDATE users SET password = ? WHERE id = ?", 'si', [$arr["password"], (int) $arr["id"]]);
        }

        $user = null;
        switch ($arr["role"]) {
            case 'subscriber':
                $user = new Subscriber( $arr["id"], $arr["name"], $arr["email"], $arr["password"], $arr["phone"],$arr["image"], $arr["created_at"], $arr["updated_at"]);
                break;
            case 'admin':
                $user = new Admin( $arr["id"], $arr["name"], $arr["email"], $arr["password"], $arr["phone"],$arr["image"], $arr["created_at"], $arr["updated_at"]);
                break;
        }
        return $user;
    }
    public static function store_posts($title,$content,$imageName,$user_id){
        return self::query(
            "INSERT INTO posts (title,content,pimage,user_id) VALUES (?,?,?,?)",
            'sssi', [$title, $content, $imageName, (int) $user_id]
        );
    }
    public static function home_posts(){
        return self::query("SELECT * FROM posts ORDER BY created_at DESC LIMIT 10");
    }
    public static function my_posts($user_id){
        return self::query(
            "SELECT * FROM posts WHERE user_id = ? ORDER BY created_at DESC",
            'i', [(int) $user_id]
        );
    }
    public static function store_comment($comment,$post_id,$user_id){
        return self::query(
            "INSERT INTO comments (comment,post_id,user_id) VALUES (?,?,?)",
            'sii', [$comment, (int) $post_id, (int) $user_id]
        );
    }
    public static function update_profile_pic($imagePath,$user_id){
        return self::query(
            "UPDATE users SET image = ? WHERE id = ?",
            'si', [$imagePath, (int) $user_id]
        );
    }
    public static function get_comments($post_id){
        return self::query(
            "SELECT * FROM comments JOIN users ON comments.user_id = users.id WHERE post_id = ? ORDER BY comments.created_at DESC",
            'i', [(int) $post_id]
        );
    }

}
class Subscriber extends User{
    public $role="subscriber";
    /**
     * $password is the plain password; it is hashed here with password_hash().
     */
    public static function register($name, $email,$password,$phone){
        return self::query(
            "INSERT INTO users (name, email, password, phone) VALUES (?,?,?,?)",
            'ssss', [$name, $email, password_hash($password, PASSWORD_DEFAULT), $phone]
        );
    }

}
class Admin extends User{
    public $role="admin";
    function get_all_users(){
        return self::query("SELECT * FROM users ORDER BY created_at");
    }
    function delete_account($user_id){
        return self::query("DELETE FROM users WHERE id = ?", 'i', [(int) $user_id]);
    }

}
