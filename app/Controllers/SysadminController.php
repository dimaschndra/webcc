<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\ActiveIntern;
use App\Models\Application;
use App\Models\Certificate;
use App\Models\Document;
use App\Models\Internship;
use App\Models\Perusahaan;
use App\Models\User;

class SysadminController extends Controller
{
    public function dashboard(): void
    {
        $this->requireRole('admin_sistem');
        $profile = $this->currentProfile();

        $userModel = new User();
        $perusahaanModel = new Perusahaan();
        $internshipModel = new Internship();
        $applicationModel = new Application();
        $activeInternModel = new ActiveIntern();
        $certificateModel = new Certificate();
        $documentModel = new Document();

        $stats = [
            'total_pengguna'   => $userModel->countActive(),
            'total_perusahaan' => $perusahaanModel->countAll(),
            'total_lowongan'   => $internshipModel->countAll(),
            'total_lamaran'    => $applicationModel->countAll(),
            'magang_aktif'     => $activeInternModel->countByStatus('ongoing'),
            'total_sertifikat' => $certificateModel->countAll(),
            'total_dokumen'    => $documentModel->countAll(),
        ];

        $this->view('sysadmin/dashboard', [
            'title'     => 'Dashboard Admin Sistem - NextIntern',
            'pageTitle' => 'Dashboard Admin Sistem',
            'subtitle'  => 'Kelola sistem dari sisi teknis dan operasional',
            'profile'   => $profile,
            'stats'     => $stats,
            'recent'    => $applicationModel->getRecentGlobal(5),
        ]);
    }

    public function users(): void
    {
        $this->requireRole('admin_sistem');
        $this->view('sysadmin/users', [
            'title'     => 'Data Pengguna - NextIntern',
            'pageTitle' => 'Data Pengguna',
            'subtitle'  => 'Kelola seluruh akun pengguna pada sistem',
            'profile'   => $this->currentProfile(),
            'users'     => (new User())->allWithProfile(),
        ]);
    }

    public function toggleUser(string $id): void
    {
        $this->requireRole('admin_sistem');
        (new User())->toggleStatus((int) $id);
        $this->redirect('/sysadmin/users');
    }

    public function companies(): void
    {
        $this->requireRole('admin_sistem');
        $this->view('sysadmin/companies', [
            'title'     => 'Data Perusahaan - NextIntern',
            'pageTitle' => 'Data Perusahaan',
            'subtitle'  => 'Daftar perusahaan mitra yang terdaftar',
            'profile'   => $this->currentProfile(),
            'companies' => (new Perusahaan())->all(),
        ]);
    }

    public function internships(): void
    {
        $this->requireRole('admin_sistem');
        $this->view('sysadmin/internships', [
            'title'       => 'Data Lowongan - NextIntern',
            'pageTitle'   => 'Data Lowongan',
            'subtitle'    => 'Seluruh lowongan magang yang dipublikasikan',
            'profile'     => $this->currentProfile(),
            'internships' => (new Internship())->allWithCompany(),
        ]);
    }

    public function applications(): void
    {
        $this->requireRole('admin_sistem');
        $this->view('sysadmin/applications', [
            'title'        => 'Data Lamaran - NextIntern',
            'pageTitle'    => 'Data Lamaran',
            'subtitle'     => 'Pantau seluruh lamaran magang mahasiswa',
            'profile'      => $this->currentProfile(),
            'applications' => (new Application())->getAllGlobal(),
        ]);
    }

    public function activeInterns(): void
    {
        $this->requireRole('admin_sistem');
        $this->view('sysadmin/active_interns', [
            'title'     => 'Magang Aktif - NextIntern',
            'pageTitle' => 'Magang Aktif',
            'subtitle'  => 'Daftar mahasiswa yang sedang menjalankan magang',
            'profile'   => $this->currentProfile(),
            'interns'   => (new ActiveIntern())->getAllWithDetails(),
        ]);
    }

    public function certificates(): void
    {
        $this->requireRole('admin_sistem');
        $this->view('sysadmin/certificates', [
            'title'        => 'Sertifikat - NextIntern',
            'pageTitle'    => 'Sertifikat Magang',
            'subtitle'     => 'Data sertifikat magang yang diterbitkan',
            'profile'      => $this->currentProfile(),
            'certificates' => (new Certificate())->getAllWithDetails(),
        ]);
    }
}
