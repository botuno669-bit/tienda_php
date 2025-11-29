<?php
// migrate.php — corrige tablas y claves foráneas dañadas relacionadas con facturas/detalle_factura
require_once __DIR__ . '/conexion.php';

function tableExists(PDO $pdo, string $name): bool {
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM INFORMATION_SCHEMA.TABLES WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = :t");
    $stmt->execute([':t' => $name]);
    return (int)$stmt->fetchColumn() > 0;
}

function columnExists(PDO $pdo, string $table, string $column): bool {
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = :t AND COLUMN_NAME = :c");
    $stmt->execute([':t' => $table, ':c' => $column]);
    return (int)$stmt->fetchColumn() > 0;
}

try {
    header('Content-Type: text/plain; charset=utf-8');

    // 1) Si existe tabla 'factura' (singular) y no existe 'facturas', renombrarla
    if (tableExists($pdo, 'factura') && !tableExists($pdo, 'facturas')) {
        $pdo->exec("RENAME TABLE `factura` TO `facturas`");
        echo "Tabla 'factura' renombrada a 'facturas'.\n";
    }

    // 2) Crear tabla facturas si no existe
    if (!tableExists($pdo, 'facturas')) {
        $pdo->exec("
            CREATE TABLE `facturas` (
              id INT AUTO_INCREMENT PRIMARY KEY,
              cliente_id INT NOT NULL,
              fecha DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
              total DECIMAL(12,2) NOT NULL DEFAULT 0
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8;
        ");
        echo "Tabla 'facturas' creada.\n";
    } else {
        // asegurar columna total
        if (!columnExists($pdo, 'facturas', 'total')) {
            $pdo->exec("ALTER TABLE `facturas` ADD COLUMN total DECIMAL(12,2) NOT NULL DEFAULT 0 AFTER fecha");
            echo "Columna 'total' añadida a 'facturas'.\n";
        }
    }

    // 3) Crear o asegurar detalle_factura con columnas correctas
    if (!tableExists($pdo, 'detalle_factura')) {
        $pdo->exec("
            CREATE TABLE `detalle_factura` (
              id INT AUTO_INCREMENT PRIMARY KEY,
              factura_id INT NOT NULL,
              producto_id INT NOT NULL,
              cantidad INT NOT NULL DEFAULT 1,
              precio_unitario DECIMAL(12,2) NOT NULL DEFAULT 0,
              total DECIMAL(12,2) NOT NULL DEFAULT 0
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8;
        ");
        echo "Tabla 'detalle_factura' creada.\n";
    } else {
        // asegurar columnas precio_unitario y total
        if (!columnExists($pdo, 'detalle_factura', 'precio_unitario')) {
            $pdo->exec("ALTER TABLE `detalle_factura` ADD COLUMN precio_unitario DECIMAL(12,2) NOT NULL DEFAULT 0 AFTER producto_id");
            echo "Columna 'precio_unitario' añadida a 'detalle_factura'.\n";
        }
        if (!columnExists($pdo, 'detalle_factura', 'total')) {
            $pdo->exec("ALTER TABLE `detalle_factura` ADD COLUMN total DECIMAL(12,2) NOT NULL DEFAULT 0 AFTER precio_unitario");
            echo "Columna 'total' añadida a 'detalle_factura'.\n";
        }
    }

    // 4) Corregir claves foráneas en detalle_factura que apunten a tabla equivocada
    // obtener constraints que afectan a detalle_factura.factura_id
    $fkStmt = $pdo->prepare("
        SELECT
            CONSTRAINT_NAME, REFERENCED_TABLE_NAME
        FROM INFORMATION_SCHEMA.KEY_COLUMN_USAGE
        WHERE TABLE_SCHEMA = DATABASE()
          AND TABLE_NAME = 'detalle_factura'
          AND COLUMN_NAME = 'factura_id'
          AND REFERENCED_TABLE_NAME IS NOT NULL
    ");
    $fkStmt->execute();
    $fks = $fkStmt->fetchAll(PDO::FETCH_ASSOC);

    $dropped = 0;
    foreach ($fks as $fk) {
        $cons = $fk['CONSTRAINT_NAME'];
        $refTable = $fk['REFERENCED_TABLE_NAME'];
        if (strtolower($refTable) !== 'facturas') {
            // Drop foreign key constraint
            try {
                $pdo->exec("ALTER TABLE `detalle_factura` DROP FOREIGN KEY `$cons`");
                echo "FK `$cons` que referenciaba '$refTable' eliminada.\n";
                $dropped++;
            } catch (PDOException $e) {
                echo "No se pudo eliminar FK `$cons`: " . $e->getMessage() . "\n";
            }
        }
    }

    // 5) Añadir FK correcta apuntando a facturas(id) si no existe ya
    // comprobar si ya existe FK que referencia facturas
    $checkFk = $pdo->prepare("
        SELECT COUNT(*) FROM INFORMATION_SCHEMA.KEY_COLUMN_USAGE
        WHERE TABLE_SCHEMA = DATABASE()
          AND TABLE_NAME = 'detalle_factura'
          AND COLUMN_NAME = 'factura_id'
          AND REFERENCED_TABLE_NAME = 'facturas'
    ");
    $checkFk->execute();
    $hasCorrectFk = (int)$checkFk->fetchColumn() > 0;

    if (!$hasCorrectFk) {
        // generar nombre único para la constraint
        $newFkName = 'detalle_factura_factura_id_fk';
        // si ya existe constraint con ese nombre, añadir sufijo
        $i = 1;
        $existsNameStmt = $pdo->prepare("SELECT COUNT(*) FROM INFORMATION_SCHEMA.TABLE_CONSTRAINTS WHERE CONSTRAINT_SCHEMA = DATABASE() AND CONSTRAINT_NAME = :n");
        while (true) {
            $existsNameStmt->execute([':n' => $newFkName]);
            if ((int)$existsNameStmt->fetchColumn() === 0) break;
            $i++;
            $newFkName = 'detalle_factura_factura_id_fk_' . $i;
        }

        try {
            $pdo->exec("ALTER TABLE `detalle_factura` ADD CONSTRAINT `$newFkName` FOREIGN KEY (`factura_id`) REFERENCES `facturas`(`id`) ON DELETE CASCADE ON UPDATE CASCADE");
            echo "FK correcta `$newFkName` añadida: detalle_factura.factura_id -> facturas.id\n";
        } catch (PDOException $e) {
            echo "No se pudo añadir la FK correcta: " . $e->getMessage() . "\n";
        }
    } else {
        echo "Ya existe FK correcta que referencia 'facturas'.\n";
    }

    echo "Migración/ajustes completados.\n";
} catch (PDOException $e) {
    header('Content-Type: text/plain; charset=utf-8');
    echo "Error durante migración: " . $e->getMessage() . "\n";
    exit;
}