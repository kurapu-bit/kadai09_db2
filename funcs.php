<?php
// funcs.php
ini_set("display_errors", 1);

/**
 * DB接続（PDO）を返す
 */
function db_conn(): PDO {
  $db_name = 'XXX'; 
  $db_host = 'XXX';  
  $db_id   = 'XXX';  
  $db_pw   = 'XXX';  

  try {
    $server_info = 'mysql:dbname=' . $db_name . ';charset=utf8;host=' . $db_host;
    $pdo = new PDO($server_info, $db_id, $db_pw);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    return $pdo;
  } catch (PDOException $e) {
    exit('DBConnectError!!:' . $e->getMessage());
  }
}

/**
 * SQL実行エラー表示
 */
function sql_error($stmt): void {
  $error = $stmt->errorInfo();
  exit("SQLError!!:" . $error[2]);
}

/**
 * リダイレクト
 */
function redirect(string $file): void {
  header("Location: " . $file);
  exit();
}

/**
 * XSS対策（出力用）
 */
function h($str): string {
  return htmlspecialchars((string)$str, ENT_QUOTES, 'UTF-8');
}
