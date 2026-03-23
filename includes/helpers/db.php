<?php

if (!function_exists("db_create")) {
    function db_create($table, array $data)
    {
        global $connect;
        $sql = "insert into " . $table;
        $columns = "";
        $values = "";
        foreach ($data as $key => $value) {
            $columns .= $key . ",";
            $values .= "'$value'" .  ",";
        };
        $columns = rtrim($columns, ",");
        $values = rtrim($values, ",");
        $sql .= " ($columns) values ($values)";
        mysqli_query($connect, $sql);
        $id = mysqli_insert_id($connect);
        $query = mysqli_query(
            $connect,
            "select * from " . $table . " where id = " . $id
        );
        return mysqli_fetch_assoc($query);
    }
}

if (!function_exists("db_update")) {
    function db_update($table, array $array, $id)
    {
        global $connect;
        $sql = "update " . $table . " set ";
        foreach ($array as $key => $value) {
            $sql .= "$key = '$value' ,";
        }
        $sql = rtrim($sql, ",");
        $sql .= "where id = $id";
        mysqli_query($connect, $sql);
        $query = mysqli_query(
            $connect,
            "select * from " . $table . " where id = " . $id
        );
        return mysqli_fetch_assoc($query);
    }
}

if (!function_exists("db_delete")) {
    function db_delete($table, $id)
    {
        global $connect;
        $sql = "select * from $table where id = $id";
        $query = mysqli_query($connect, $sql);
        $arr = mysqli_fetch_assoc($query);
        $sql = "delete from $table where id = $id";
        mysqli_query($connect, $sql);
        return $arr;
    }
}

if (!function_exists("db_find")) {
    function db_find(string $table, int $id)
    {
        global $connect;
        $sql = "select * from $table where id = $id";
        $query = mysqli_query($connect, $sql);
        return mysqli_fetch_assoc($query);
    }
}

if (!function_exists("db_search")) {
    function db_search(string $table, string $query)
    {
        global $connect;
        $sql = "select * from $table $query";
        return mysqli_fetch_assoc(
            mysqli_query($connect, $sql)
        );
    }
}


if (!function_exists("db_get")) {
    function db_get(string $table, string $query)
    {
        global $connect;
        $sql = "select * from $table $query";
        $data = mysqli_query($connect, $sql);
        $GLOBALS['global_query'] = $data;
        $arr = [];
        while ($row = mysqli_fetch_assoc($data)) {
            array_push($arr, $row);
        }
        return $arr;
    }
}

if (!function_exists("db_paginate")) {
    function db_paginate(string $table, string $query, int $limit, string $order)
    {
        global $connect;



        if (isset($_GET["page"]) && (bool)filter_var($_GET["page"], FILTER_VALIDATE_INT) && $_GET["page"] > 0) {
            $current_page = $_GET["page"];
        } else {
            $current_page = 1;
        }


        $rows_count = mysqli_query($connect, "select * from  $table")->num_rows;
        $page_count = ceil($rows_count / $limit);
        $current_page = ($page_count == 0) ? 1 : (($current_page > $page_count) ? $page_count : $current_page);
        $offset = ($current_page - 1) * $limit;
        $sql = "select * from $table order by id $order limit $limit offset $offset $query";
        $data = mysqli_query($connect, $sql);
        $GLOBALS['global_query'] = $data;
        $arr = [];
        while ($row = mysqli_fetch_assoc($data)) {
            array_push($arr, $row);
        }
        return ["data" => $arr, "count" => $page_count];
    }
}

if (!function_exists("render_paginate")) {
    function render_paginate($arr): string {
        $ul = "<ul> ";
        for ($i = 1; $i <= $arr["count"]; $i++) {
            $ul .= "<li><a href=/?page=$i> page $i </a></li>";
        }
        $ul .= "</ul>";
        return $ul;
    }
}



// $arr = db_paginate("users", "", 1, "asc");
// echo "<pre >";
// print_r(
//     $arr["data"]
// );
// echo "</pre>";


// echo render_paginate($arr);