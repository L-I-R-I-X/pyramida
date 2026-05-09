<?php
require_once 'config.php';

function validateFileSignature($filePath) {
    $file = fopen($filePath, 'rb');
    $header = fread($file, 4);
    fclose($file);

    $signature = unpack('H*', $header)[1];

    $jpegSignatures = [
        'ffd8ffe0',
        'ffd8ffe1',
        'ffd8ffe2',
        'ffd8ffe3',
        'ffd8ffe8',
    ];

    foreach ($jpegSignatures as $sig) {
        if (strpos($signature, $sig) === 0) {
            return true;
        }
    }

    return false;
}

function generateUniqueFilename($extension) {
    return uniqid('work_', true) . '.' . $extension;
}

function createThumbnail($sourcePath, $destPath, $maxWidth = 800) {
    $imageInfo = getimagesize($sourcePath);

    if (!$imageInfo) {
        return false;
    }

    $originalWidth = $imageInfo[0];
    $originalHeight = $imageInfo[1];

    if ($originalWidth <= $maxWidth) {
        copy($sourcePath, $destPath);
        return true;
    }

    $ratio = $maxWidth / $originalWidth;
    $newWidth = $maxWidth;
    $newHeight = (int)($originalHeight * $ratio);

    $source = imagecreatefromjpeg($sourcePath);

    if (!$source) {
        return false;
    }

    $thumbnail = imagecreatetruecolor($newWidth, $newHeight);

    imagecopyresampled(
        $thumbnail,
        $source,
        0,
        0,
        0,
        0,
        $newWidth,
        $newHeight,
        $originalWidth,
        $originalHeight
    );

    imagejpeg($thumbnail, $destPath, 85);

    imagedestroy($source);
    imagedestroy($thumbnail);

    return true;
}

function sanitizeInput($data) {
    return trim($data);
}

function redirect($url, $message = '', $type = 'success') {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    if ($message) {
        $_SESSION['flash_message'] = $message;
        $_SESSION['flash_type'] = $type;
    }
    header('Location: ' . $url);
    exit;
}

function getSetting($key, $default = '0') {
    global $pdo;

    try {
        $stmt = $pdo->prepare("SELECT setting_value FROM settings WHERE setting_key = :key");
        $stmt->execute(['key' => $key]);
        $result = $stmt->fetch();

        if ($result) {
            return $result['setting_value'];
        } else {
            updateSetting($key, $default);
            return $default;
        }
    } catch (PDOException $e) {
        return $default;
    }
}

function updateSetting($key, $value) {
    global $pdo;

    try {
        $stmt = $pdo->prepare("SELECT id FROM settings WHERE setting_key = :key");
        $stmt->execute(['key' => $key]);
        $result = $stmt->fetch();

        if ($result) {
            $stmt = $pdo->prepare("UPDATE settings SET setting_value = :value, updated_at = NOW() WHERE setting_key = :key");
            return $stmt->execute(['value' => $value, 'key' => $key]);
        } else {
            $stmt = $pdo->prepare("INSERT INTO settings (setting_key, setting_value) VALUES (:key, :value)");
            return $stmt->execute(['key' => $key, 'value' => $value]);
        }
    } catch (PDOException $e) {
        error_log('updateSetting error: ' . $e->getMessage());
        return false;
    }
}

function validateImageDimensions($filePath, $maxWidth = 10000, $maxHeight = 10000) {
    if (!file_exists($filePath)) {
        error_log("validateImageDimensions: файл не существует: $filePath");
        return false;
    }
    
    if (!is_readable($filePath)) {
        error_log("validateImageDimensions: файл не читаем: $filePath");
        return false;
    }
    
    $imageInfo = @getimagesize($filePath);

    if (!$imageInfo) {
        error_log("validateImageDimensions: не удалось получить размеры изображения: $filePath");
        return false;
    }

    $width = $imageInfo[0];
    $height = $imageInfo[1];

    if ($width > $maxWidth || $height > $maxHeight) {
        error_log("validateImageDimensions: изображение слишком большое: {$width}x{$height} (макс: {$maxWidth}x{$maxHeight})");
        return false;
    }

    return true;
}

function getNominationName($code) {
    $names = [
        'arch_composition' => 'Архитектурная композиция',
        'art_graphics' => 'Художественно-проектная графика',
        'nature_drawing' => 'Рисунок с натуры',
        'photography' => 'Фотография'
    ];

    return $names[$code] ?? $code;
}

function getPlaceInNomination($pdo, $nomination, $section, $currentScore, $currentId) {
    try {
        $stmt = $pdo->prepare("
            SELECT id, jury_score, created_at
            FROM applications
            WHERE is_published = 1
            AND nomination = :nomination
            AND section = :section
            AND jury_score IS NOT NULL
            ORDER BY jury_score DESC, created_at ASC, id ASC
        ");
        $stmt->execute([
            'nomination' => $nomination,
            'section' => $section
        ]);
        $results = $stmt->fetchAll();

        if (empty($results)) {
            return 0;
        }

        // Группируем участников по баллам для определения мест
        // Все участники с одинаковым количеством баллов получают одно место
        $scoreGroups = [];
        foreach ($results as $row) {
            $score = $row['jury_score'];
            if (!isset($scoreGroups[$score])) {
                $scoreGroups[$score] = [];
            }
            $scoreGroups[$score][] = $row['id'];
        }

        // Сортируем группы по убыванию баллов
        krsort($scoreGroups);

        // Определяем место текущего участника
        $place = 0;
        $currentPlace = 1;
        foreach ($scoreGroups as $score => $ids) {
            if (in_array($currentId, $ids)) {
                $place = $currentPlace;
                break;
            }
            $currentPlace++;
        }

        return $place > 0 ? $place : 1;
    } catch (PDOException $e) {
        return 0;
    }
}

function getPlaceText($place) {
    $places = [
        1 => 'I (первое)',
        2 => 'II (второе)',
        3 => 'III (третье)'
    ];
    return $places[$place] ?? $place . '-е';
}
?>
