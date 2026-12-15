<?php

declare(strict_types=1);

/**
 * Script upload code tuần tự 1 luồng lên InfinityFree FTP và kiểm tra chống lỗi file 0 B.
 *
 * Cách chạy trên PowerShell:
 *   $env:FTP_HOST="ftpupload.net"; $env:FTP_USER="if0_43402203"; $env:FTP_PASS="MAT_KHAU_FTP"; D:\xampp\php\php.exe scripts/ftp-upload.php
 *
 * Tùy chọn:
 *   --force   Upload đè lại toàn bộ file kể cả khi kích thước trên server đã khớp.
 */

$host = getenv('FTP_HOST') ?: ($argv[1] ?? '');
$user = getenv('FTP_USER') ?: ($argv[2] ?? '');
$pass = getenv('FTP_PASS') ?: ($argv[3] ?? '');
$force = in_array('--force', $argv, true);
$codeOnly = in_array('--code-only', $argv, true);
$fileListPath = null;
foreach ($argv as $arg) {
    if (str_starts_with($arg, '--file-list=')) {
        $fileListPath = substr($arg, strlen('--file-list='));
        break;
    }
}
$remoteRoot = '/htdocs';
$localRoot = dirname(__DIR__);

if ($host === '' || $user === '' || $pass === '') {
    fwrite(STDERR, "Thieu thong tin FTP! Hay dat bien moi truong FTP_HOST, FTP_USER, FTP_PASS.\n");
    exit(1);
}

$excludePrefixes = [
    '.git',
    '.github',
    'docs',
    'tests',
    'scripts',
    'database',
    'storage',
    'public/uploads/products',
];
if ($codeOnly) {
    $excludePrefixes[] = 'public/assets/images';
}
$excludeFiles = ['.env', '.env.example', '.gitignore', '.ftpignore'];

$conn = @ftp_connect($host, 21, 30);
if (!$conn) {
    fwrite(STDERR, "Khong the ket noi FTP toi {$host}:21\n");
    exit(1);
}
if (!@ftp_login($conn, $user, $pass)) {
    fwrite(STDERR, "Sai tai khoan hoac mat khau FTP.\n");
    ftp_close($conn);
    exit(1);
}
ftp_pasv($conn, true);

$createdDirs = [];
$ensureRemoteDir = static function ($conn, string $dir) use (&$createdDirs): void {
    $dir = rtrim($dir, '/');
    if ($dir === '' || isset($createdDirs[$dir])) {
        return;
    }
    $parts = explode('/', ltrim($dir, '/'));
    $path = '';
    foreach ($parts as $part) {
        $path .= '/' . $part;
        if (!isset($createdDirs[$path])) {
            @ftp_mkdir($conn, $path);
            $createdDirs[$path] = true;
        }
    }
};

$files = [];
$shouldSkip = static function (string $rel) use ($excludeFiles, $excludePrefixes): bool {
    if (in_array($rel, $excludeFiles, true) || str_starts_with(basename($rel), '.env')) {
        return true;
    }
    foreach ($excludePrefixes as $prefix) {
        if ($rel === $prefix || str_starts_with($rel, $prefix . '/')) {
            return true;
        }
    }
    return false;
};

if ($fileListPath !== null) {
    if (!is_file($fileListPath)) {
        fwrite(STDERR, "Khong tim thay file list: {$fileListPath}\n");
        exit(1);
    }
    $lines = file($fileListPath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) ?: [];
    foreach ($lines as $line) {
        $rel = ltrim(str_replace('\\', '/', trim($line)), '/');
        if ($rel === '' || $shouldSkip($rel)) {
            continue;
        }
        $fullPath = $localRoot . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $rel);
        if (is_file($fullPath)) {
            $files[] = [$fullPath, $rel, filesize($fullPath) ?: 0];
        }
    }
} else {
    $iterator = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($localRoot, FilesystemIterator::SKIP_DOTS)
    );

    foreach ($iterator as $fileInfo) {
        /** @var SplFileInfo $fileInfo */
        if (!$fileInfo->isFile()) {
            continue;
        }
        $rel = str_replace('\\', '/', substr($fileInfo->getPathname(), strlen($localRoot) + 1));
        if (!$shouldSkip($rel)) {
            $files[] = [$fileInfo->getPathname(), $rel, $fileInfo->getSize()];
        }
    }
}

$total = count($files);
if ($total === 0) {
    echo "Khong co file nao can upload.\n";
    if ($conn) {
        @ftp_close($conn);
    }
    exit(0);
}
$uploaded = 0;
$skipped = 0;
$failed = 0;

echo "Bat dau dong bo {$total} files len {$host}{$remoteRoot} (che do 1 luong chong 0B)...\n";

foreach ($files as $idx => [$localPath, $relPath, $localSize]) {
    if (!$conn) {
        $conn = @ftp_connect($host, 21, 30);
        if ($conn && @ftp_login($conn, $user, $pass)) {
            ftp_pasv($conn, true);
        } else {
            $conn = false;
        }
    }

    $remotePath = $remoteRoot . '/' . $relPath;
    if ($conn) {
        $ensureRemoteDir($conn, dirname($remotePath));
    }

    if (!$force) {
        $remoteSize = $conn ? @ftp_size($conn, $remotePath) : -1;
        if ($remoteSize === $localSize && $localSize > 0) {
            $skipped++;
            continue;
        }
    }

    $ok = false;
    for ($attempt = 1; $attempt <= 3; $attempt++) {
        if (!$conn) {
            $conn = @ftp_connect($host, 21, 30);
            if ($conn && @ftp_login($conn, $user, $pass)) {
                ftp_pasv($conn, true);
            } else {
                $conn = false;
            }
        }
        if ($conn && @ftp_put($conn, $remotePath, $localPath, FTP_BINARY)) {
            $verifySize = @ftp_size($conn, $remotePath);
            if ($verifySize === $localSize) {
                $ok = true;
                break;
            }
        }
        usleep(300000);
        // Reconnect neu server InfinityFree ngat ket noi giua chung
        if ($conn) {
            @ftp_close($conn);
        }
        $conn = @ftp_connect($host, 21, 30);
        if ($conn && @ftp_login($conn, $user, $pass)) {
            ftp_pasv($conn, true);
        } else {
            $conn = false;
        }
    }

    if ($ok) {
        $uploaded++;
        echo sprintf("[%d/%d] OK (%d B): %s\n", $idx + 1, $total, $localSize, $relPath);
    } else {
        $failed++;
        fwrite(STDERR, sprintf("[%d/%d] FAIL: %s\n", $idx + 1, $total, $relPath));
    }
}

if ($conn) {
    @ftp_close($conn);
}
echo "Hoan tat! Uploaded: {$uploaded} | Skipped (khop size): {$skipped} | Failed: {$failed}\n";
exit($failed > 0 ? 1 : 0);

