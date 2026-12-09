<?php

declare(strict_types=1);

session_start();

require_once dirname(__DIR__) . '/app/Core/Helpers.php';

spl_autoload_register(function (string $class): void {
    $prefix = 'App\\';
    if (!str_starts_with($class, $prefix)) {
        return;
    }
    $relative = substr($class, strlen($prefix));
    $file = dirname(__DIR__) . '/app/' . str_replace('\\', '/', $relative) . '.php';
    if (file_exists($file)) {
        require_once $file;
    }
});

use App\Config\Env;
use App\Controllers\AdminKampusController;
use App\Controllers\AuthController;
use App\Controllers\MahasiswaController;
use App\Controllers\PerusahaanController;
use App\Controllers\SysadminController;
use App\Core\Router;

Env::load(dirname(__DIR__) . '/.env');

$router = new Router();

// Auth & Setup
$router->get('/', [AuthController::class, 'home']);
$router->get('/login', [AuthController::class, 'showLogin']);
$router->post('/login', [AuthController::class, 'login']);
$router->get('/register', [AuthController::class, 'showRegister']);
$router->post('/register', [AuthController::class, 'register']);
$router->get('/logout', [AuthController::class, 'logout']);
$router->get('/setup', [AuthController::class, 'setupDatabase']);

// Mahasiswa
$router->get('/mahasiswa/dashboard', [MahasiswaController::class, 'dashboard']);
$router->get('/mahasiswa/search', [MahasiswaController::class, 'search']);
$router->get('/mahasiswa/apply/{id}', [MahasiswaController::class, 'showApply']);
$router->post('/mahasiswa/apply/{id}', [MahasiswaController::class, 'submitApply']);
$router->get('/mahasiswa/applications', [MahasiswaController::class, 'applications']);
$router->get('/mahasiswa/alumni', [MahasiswaController::class, 'alumni']);
$router->get('/mahasiswa/certificates', [MahasiswaController::class, 'certificates']);

// Perusahaan
$router->get('/perusahaan/dashboard', [PerusahaanController::class, 'dashboard']);
$router->get('/perusahaan/postings', [PerusahaanController::class, 'postings']);
$router->get('/perusahaan/postings/create', [PerusahaanController::class, 'createPosting']);
$router->post('/perusahaan/postings/create', [PerusahaanController::class, 'storePosting']);
$router->get('/perusahaan/postings/{id}/edit', [PerusahaanController::class, 'editPosting']);
$router->post('/perusahaan/postings/{id}/edit', [PerusahaanController::class, 'updatePosting']);
$router->post('/perusahaan/postings/{id}/delete', [PerusahaanController::class, 'deletePosting']);
$router->get('/perusahaan/applications', [PerusahaanController::class, 'applications']);
$router->post('/perusahaan/applications/{id}/decide', [PerusahaanController::class, 'decideApplication']);
$router->get('/perusahaan/documents', [PerusahaanController::class, 'documents']);
$router->get('/perusahaan/selection', [PerusahaanController::class, 'selection']);

// Admin Kampus
$router->get('/admin-kampus/dashboard', [AdminKampusController::class, 'dashboard']);
$router->get('/admin-kampus/verifikasi', [AdminKampusController::class, 'verifikasi']);
$router->post('/admin-kampus/verifikasi/{id}/decide', [AdminKampusController::class, 'decideVerifikasi']);
$router->get('/admin-kampus/monitoring', [AdminKampusController::class, 'monitoring']);
$router->get('/admin-kampus/mitra', [AdminKampusController::class, 'mitra']);
$router->post('/admin-kampus/mitra/{id}/toggle', [AdminKampusController::class, 'toggleMitra']);
$router->get('/admin-kampus/laporan', [AdminKampusController::class, 'laporan']);

// Sysadmin
$router->get('/sysadmin/dashboard', [SysadminController::class, 'dashboard']);
$router->get('/sysadmin/users', [SysadminController::class, 'users']);
$router->post('/sysadmin/users/{id}/toggle', [SysadminController::class, 'toggleUser']);
$router->get('/sysadmin/companies', [SysadminController::class, 'companies']);
$router->get('/sysadmin/internships', [SysadminController::class, 'internships']);
$router->get('/sysadmin/applications', [SysadminController::class, 'applications']);
$router->get('/sysadmin/active-interns', [SysadminController::class, 'activeInterns']);
$router->get('/sysadmin/certificates', [SysadminController::class, 'certificates']);

$router->dispatch();
