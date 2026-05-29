<?php

include "db.php";

$data = json_decode(file_get_contents("php://input"), true);

$name = $data['name'];
$email = $data['email'];

$image = $data['image'];

$image = str_replace('data:image/png;base64,', '', $image);
$image = str_replace(' ', '+', $image);

$fileName = time() . ".png";

if(!is_dir("uploads")){
    mkdir("uploads");
}

file_put_contents(
    "uploads/".$fileName,
    base64_decode($image)
);

$stmt = $conn->prepare(
"INSERT INTO users(name,email,image)
VALUES(?,?,?)"
);

$stmt->bind_param(
"sss",
$name,
$email,
$fileName
);

$stmt->execute();

echo "Registration Successful";
?>