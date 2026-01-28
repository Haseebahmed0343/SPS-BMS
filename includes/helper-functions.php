<?php
function upload_file($file_input, $target_folder)
{
    $allowed_extensions = ['jpeg', 'jpg', 'png', 'webp', 'pdf'];
    $max_size = 8 * 1024 * 1024;

    $file_name = $_FILES[$file_input]['name'];
    $file_tmp = $_FILES[$file_input]['tmp_name'];
    $file_size = $_FILES[$file_input]['size'];
    $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

    if (!in_array($file_ext, $allowed_extensions)) {
        return false;
    }

    if ($file_size > $max_size) {
        return false;
    }
    // $target_path = $target_folder . basename($file_name);
    $new_name = uniqid('file_', true) . '.' . $file_ext;
    $target_path = $target_folder . $new_name;

    if (move_uploaded_file($file_tmp, $target_path)) {
        return $target_path;
    } else {
        return false;
    }
}

function insert_query($link, $table_name, $data)
{
    $columns = implode(", ", array_keys($data));

    $values = "'" . implode("', '", $data) . "'";

    $sql = "INSERT INTO $table_name ($columns) VALUES ($values)";
    return mysqli_query($link, $sql);
}

function fetch_query($link, $query)
{
    $result = mysqli_query($link, $query);

    $data = [];
    if ($result && mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            $data[] = $row;
        }
    }
    return $data;
}
function update_query($link, $table_name, $data, $where)
{
    $set = "";
    foreach ($data as $column => $value) {
        $set .= "$column = '$value', ";
    }
    $set = rtrim($set, ", ");

    $sql = "UPDATE $table_name SET $set WHERE $where";
    return mysqli_query($link, $sql);
}

?>