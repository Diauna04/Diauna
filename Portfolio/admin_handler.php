<?php
session_start();
$conn = mysqli_connect("localhost","root","","portfolio_db");

if($_SERVER['REQUEST_METHOD'] !== 'POST'){ exit(); }

// SIGNUP
if(isset($_POST['signup'])){
$user=$_POST['username'];
$pass=password_hash($_POST['password'],PASSWORD_DEFAULT);

mysqli_query($conn,"INSERT INTO admin_user(username,password) VALUES('$user','$pass')");
echo "success"; exit();
}

// LOGIN
if(isset($_POST['login'])){
$user=$_POST['username'];
$pass=$_POST['password'];

$q=mysqli_query($conn,"SELECT * FROM admin_user WHERE username='$user'");
$data=mysqli_fetch_assoc($q);

if($data && password_verify($pass,$data['password'])){
echo "success";
}else{
echo "error";
}
exit();
}

// PROJECT
if(isset($_POST['save_item'])){
$title=$_POST['title'];
$cat=$_POST['category'];

$name=$_FILES['image']['name'];
$tmp=$_FILES['image']['tmp_name'];

if(!is_dir("uploads")) mkdir("uploads");

$path="uploads/".time().$name;
move_uploaded_file($tmp,$path);

mysqli_query($conn,"INSERT INTO gallery(title,img_path,category) VALUES('$title','$path','$cat')");
exit();
}

// EXPERIENCE
if(isset($_POST['save_exp'])){
mysqli_query($conn,"INSERT INTO experience(role,duration,description)
VALUES('{$_POST['role']}','{$_POST['duration']}','{$_POST['description']}')");
exit();
}

// CONTACT + SOCIAL LINKS 
if(isset($_POST['save_contact'])){
$email=$_POST['email'];
$phone=$_POST['phone'];

$facebook = $_POST['facebook'];
$github = $_POST['github'];
$linkedin = $_POST['linkedin'];

$qr="";
if(!empty($_FILES['qr']['name'])){
    $n=$_FILES['qr']['name'];
    $t=$_FILES['qr']['tmp_name'];
    $qr="uploads/".time().$n;
    move_uploaded_file($t,$qr);
}

//  FIXED QUERY (INSERT OR UPDATE)
mysqli_query($conn,"
INSERT INTO contact_info (id,email,phone,facebook,github,linkedin,qr_code)
VALUES (1,'$email','$phone','$facebook','$github','$linkedin','$qr')
ON DUPLICATE KEY UPDATE
email='$email',
phone='$phone',
facebook='$facebook',
github='$github',
linkedin='$linkedin',
qr_code='$qr'
");

exit();
}