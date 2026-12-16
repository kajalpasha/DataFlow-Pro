<?php
/*
 * @version    0.1.0
 * @package    DataFlow Pro
 * @author     Nasim Kajal <nasimkajal@gmail.com>
 * @copyright  2026 Nasim Kajal
 * @license    GNU General Public License version 2 or later; see LICENSE.txt
 */

declare(strict_types=1);

// Run from CLI after importing schema.sql: php database/seed_demo.php
require dirname(__DIR__) . '/vendor/autoload.php';

$dotenv = Dotenv\Dotenv::createImmutable(dirname(__DIR__));
$dotenv->safeLoad();

$pdo = new PDO(
    'mysql:host=' . ($_ENV['DB_HOST'] ?? '127.0.0.1') . ';port=' . ($_ENV['DB_PORT'] ?? '3306') . ';dbname=' . ($_ENV['DB_DATABASE'] ?? 'dataflow_pro') . ';charset=utf8mb4',
    $_ENV['DB_USERNAME'] ?? 'root',
    $_ENV['DB_PASSWORD'] ?? '',
    [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
);

$pdo->beginTransaction();

try
{
    $pdo->exec("INSERT INTO tenants(name,slug,plan,status) VALUES ('Demo Workspace','demo-workspace','starter','active')");
    $tenantId = (int)$pdo->lastInsertId();
    $roleId = (int)$pdo->query("SELECT id FROM roles WHERE tenant_id IS NULL AND slug='owner' LIMIT 1")->fetchColumn();

    $email = 'demo@example.com';
    $stmt = $pdo->prepare("INSERT INTO users(name,email,password_hash,status) VALUES(?,?,?,'active')");
    $stmt->execute(['Demo User', $email, password_hash('ChangeMe123!', PASSWORD_DEFAULT)]);
    $userId = (int)$pdo->lastInsertId();

    $stmt = $pdo->prepare("INSERT INTO tenant_users(tenant_id,user_id,role_id,status) VALUES(?,?,?,'active')");
    $stmt->execute([$tenantId,$userId,$roleId]);

    $stmt = $pdo->prepare("INSERT INTO workflows(tenant_id,name,description,status,definition_json,created_by) VALUES(?,?,?,'draft',?,?)");
    $stmt->execute([$tenantId,'Daily customer sync','Demonstration workflow definition',json_encode(['steps'=>[]]),$userId]);

    $pdo->commit();
    echo "Demo tenant created.\nLogin: {$email}\nPassword: ChangeMe123!\nChange this password immediately and remove demo credentials before production.\n";
}
catch (Throwable $e)
{
    $pdo->rollBack();
    throw $e;
}
