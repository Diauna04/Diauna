<?php
header('Content-Type: application/json');

$conn = mysqli_connect("localhost", "root", "", "portfolio_db");

// CHECK CONNECTION
if(!$conn){
    echo json_encode(["error" => "Database connection failed"]);
    exit();
}

// PROJECTS
$projects = mysqli_query($conn, "SELECT * FROM gallery WHERE category='projects'");
$projectsData = mysqli_fetch_all($projects, MYSQLI_ASSOC);

// CERTS
$certs = mysqli_query($conn, "SELECT * FROM gallery WHERE category='certs'");
$certsData = mysqli_fetch_all($certs, MYSQLI_ASSOC);

// EXPERIENCE
$exps = mysqli_query($conn, "SELECT * FROM experience");
$expData = mysqli_fetch_all($exps, MYSQLI_ASSOC);

// CONTACT (WITH SOCIAL LINKS)
$contactQuery = mysqli_query($conn, "SELECT * FROM contact_info LIMIT 1");
$contactData = mysqli_fetch_assoc($contactQuery);

// SAFETY (para walang undefined)
if(!$contactData){
    $contactData = [
        "email" => "",
        "phone" => "",
        "facebook" => "",
        "github" => "",
        "linkedin" => "",
        "qr_code" => ""
    ];
}

// FINAL OUTPUT
$data = [
    "projects" => $projectsData,
    "certs" => $certsData,
    "exps" => $expData,
    "contact" => $contactData
];

echo json_encode($data);
?>