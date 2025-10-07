<?php
header("Content-Type: application/json");
//$cache=[];
$file = 'cache.json';
$cache = file_exists($file) ? json_decode(file_get_contents($file), true) : [];

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'POST') {

    // delete
    if (isset($_POST['parametre_key'])) {
        $delete_key = $_POST['parametre_key'];

        if (isset($cache[$delete_key])) {
            unset($cache[$delete_key]);
            file_put_contents($file, json_encode($cache, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
        }
        header("location:view.php");
        exit;
    }
    //update
    if(isset($_POST["method_update"])){
       $cache = file_exists($file) ? json_decode(file_get_contents($file), true) : [];
       $update_key= $_POST['parametre_key'];
       $dataJSON = json_decode(file_get_contents('php://input'), true);
    $key = $dataJSON['key'] ?? null;
    $value = $dataJSON['value'] ?? null;
    $ttl = $dataJSON['ttl'] ?? 60;

      if ($key && $value) {
        $cache[$key] = [
            'value' => $value,
            'ttl' => time() + $ttl
        ];
        // file_put_contents($file, json_encode($cache));
        file_put_contents($file, json_encode($cache, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

        echo json_encode(["message" => "Key $key updated to $value"]);
    } else {
        echo json_encode(["error" => "Key and value required"]);
    }
    }

    // ajout
    if (!empty($_POST)) {
        $key = $_POST['key'] ?? null;
        $value = $_POST['value'] ?? null;
        $ttl = $_POST['ttl'] ?? 60;
    } else {
        $dataJSON = json_decode(file_get_contents("php://input"), true);
        $key = $dataJSON['key'] ?? null;
        $value = $dataJSON['value'] ?? null;
        $ttl = $dataJSON['ttl'] ?? 60;
    }

    if ($key && $value) {
        $cache[$key] = [
            'value' => $value,
            'ttl' => time() + (int)$ttl
        ];
        file_put_contents($file, json_encode($cache, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE), LOCK_EX);
        header("location:view.php");
        exit;
    } else {
        echo json_encode(["error" => "Key and value required"]);
    }
}
}
// GET 
   if ($method === 'GET') {
    $key = $_GET['key'] ?? null;

    if ($key && isset($cache[$key])) {
        if (time() < $cache[$key]['ttl']) {
            // echo json_encode([
            //     "key" => $key,
            //     "value" => $cache[$key]['value']
            // ]);
            echo json_encode($cache,JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        } else {
            unset($cache[$key]);
            file_put_contents($file, json_encode($cache));
            echo json_encode(["error" => "Key expired"]);
        }
    } else {
        echo json_encode(["error" => "Key not found"]);
    }
}
//put
if ($method === 'PUT') {
    $cache = file_exists($file) ? json_decode(file_get_contents($file), true) : [];
    $dataJSON = json_decode(file_get_contents('php://input'), true);
    $key = $dataJSON['key'] ?? null;
    $value = $dataJSON['value'] ?? null;
    $ttl = $dataJSON['ttl'] ?? 60;

    if ($key && $value) {
        $cache[$key] = [
            'value' => $value,
            'ttl' => time() + $ttl
        ];
        file_put_contents($file, json_encode($cache));

        echo json_encode(["message" => "Key $key updated to $value"]);
    } else {
        echo json_encode(["error" => "Key and value required"]);
    }
}

?>