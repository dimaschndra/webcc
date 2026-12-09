<?php

namespace App\Controllers;

use App\Config\Database;
use App\Core\Controller;
use App\Models\User;
use PDOException;
use Throwable;

class AuthController extends Controller
{
    public function home(): void
    {
        if ($this->isAuthenticated()) {
            $this->redirectToDashboard($_SESSION['user']['role']);
        }
        $this->redirect('/login');
    }

    public function showLogin(): void
    {
        if ($this->isAuthenticated()) {
            $this->redirectToDashboard($_SESSION['user']['role']);
        }

        $msg = '';
        if (($_GET['msg'] ?? '') === 'db_success') {
            $msg = 'Database berhasil di-install/reset! Silakan login.';
        }

        $this->view('auth/login', [
            'title' => 'Masuk - NextIntern',
            'error' => get_flash('error') ?? '',
            'msg'   => $msg ?: (get_flash('success') ?? ''),
        ], 'auth');
    }

    public function login(): void
    {
        if ($this->isAuthenticated()) {
            $this->redirectToDashboard($_SESSION['user']['role']);
        }

        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        try {
            $userModel = new User();
            $user = $userModel->findByEmail($email);

            if ($user && password_verify($password, $user['password_hash'])) {
                $profile = $userModel->getProfileByRole((int) $user['id'], $user['role']);
                $_SESSION['user'] = [
                    'id'      => $user['id'],
                    'email'   => $user['email'],
                    'role'    => $user['role'],
                    'profile' => $profile,
                ];
                $this->redirectToDashboard($user['role']);
            }

            set_flash('error', 'Email atau password salah. Silakan coba lagi.');
        } catch (PDOException $e) {
            set_flash('error', 'Struktur database belum sesuai. Silakan klik tombol Update Database di bawah.');
        }

        $this->view('auth/login', [
            'title' => 'Masuk - NextIntern',
            'error' => get_flash('error') ?? '',
            'msg'   => '',
            'old_email' => $email,
        ], 'auth');
    }

    public function showRegister(): void
    {
        if ($this->isAuthenticated()) {
            $this->redirectToDashboard($_SESSION['user']['role']);
        }

        $this->view('auth/register', [
            'title' => 'Daftar - NextIntern',
            'error' => '',
            'msg'   => '',
        ], 'auth');
    }

    public function register(): void
    {
        if ($this->isAuthenticated()) {
            $this->redirectToDashboard($_SESSION['user']['role']);
        }

        $nama = trim($_POST['nama'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirm = $_POST['confirm'] ?? '';

        $error = '';
        $msg = '';

        if ($nama === '' || $email === '' || $password === '') {
            $error = 'Semua kolom wajib diisi!';
        } elseif ($password !== $confirm) {
            $error = 'Password dan Konfirmasi tidak cocok!';
        } else {
            $userModel = new User();
            if ($userModel->emailExists($email)) {
                $error = 'Email sudah terdaftar. Silakan gunakan email lain atau Masuk.';
            } else {
                try {
                    $userModel->registerMahasiswa($nama, $email, $password);
                    $msg = 'Akun Mahasiswa berhasil dibuat! Silakan Masuk.';
                } catch (Throwable $e) {
                    $error = 'Terjadi kesalahan sistem. Silakan coba lagi.';
                }
            }
        }

        $this->view('auth/register', [
            'title'    => 'Daftar - NextIntern',
            'error'    => $error,
            'msg'      => $msg,
            'old_nama' => $nama,
            'old_email'=> $email,
        ], 'auth');
    }

    public function logout(): void
    {
        session_unset();
        session_destroy();
        $this->redirect('/login');
    }

    public function setupDatabase(): void
    {
        try {
            $pdo = Database::getServerConnection();
            $sqlPath = dirname(__DIR__, 2) . '/database/database.sql';
            $sql = file_get_contents($sqlPath);
            $pdo->exec($sql);
            $this->redirect('/login?msg=db_success');
        } catch (PDOException $e) {
            http_response_code(500);
            echo '<h1>Gagal Menginstall Database</h1>';
            echo '<p>Error: ' . e($e->getMessage()) . '</p>';
            exit;
        }
    }
}
