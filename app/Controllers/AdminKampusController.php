<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\ActiveIntern;
use App\Models\Application;
use App\Models\Internship;
use App\Models\Perusahaan;

class AdminKampusController extends Controller
{
    public function dashboard(): void
    {
        $this->requireRole('admin_kampus');
        $profile = $this->currentProfile();

        $applicationModel = new Application();
        $activeInternModel = new ActiveIntern();
        $perusahaanModel = new Perusahaan();
        $internshipModel = new Internship();

        $this->view('admin_kampus/dashboard', [
            'title'             => 'Dashboard Admin Universitas - NextIntern',
            'pageTitle'         => 'Dashboard Admin Universitas',
            'breadcrumbs'       => [
                ['label' => 'Dashboard', 'url' => '/admin-kampus/dashboard'],
                ['label' => 'Dashboard'],
            ],
            'profile'           => $profile,
            'total_verifikasi'  => $applicationModel->countByStatus('university_review'),
            'total_aktif'       => $activeInternModel->countByStatus('ongoing'),
            'total_mitra'       => $perusahaanModel->countVerified(1),
            'total_selesai'     => $activeInternModel->countByStatus('completed'),
            'mitra_menunggu'    => $perusahaanModel->countVerified(0),
            'lowongan_aktif'    => $internshipModel->countActive(),
            'recent_activities' => $applicationModel->getRecentGlobal(5),
        ]);
    }

    public function verifikasi(): void
    {
        $this->requireRole('admin_kampus');
        $profile = $this->currentProfile();

        $applicationModel = new Application();
        $applications = $applicationModel->getAllGlobal();

        $this->view('admin_kampus/verifikasi', [
            'title'        => 'Verifikasi Lamaran - NextIntern',
            'pageTitle'    => 'Verifikasi Lamaran Mahasiswa',
            'breadcrumbs'  => [
                ['label' => 'Dashboard', 'url' => '/admin-kampus/dashboard'],
                ['label' => 'Verifikasi Lamaran'],
            ],
            'profile'      => $profile,
            'applications' => $applications,
        ]);
    }

    public function decideVerifikasi(string $id): void
    {
        $this->requireRole('admin_kampus');
        $decision = $_POST['decision'] ?? '';

        if (in_array($decision, ['company_review', 'rejected'], true)) {
            $applicationModel = new Application();
            $applicationModel->updateStatus((int) $id, $decision);
        }

        $this->redirect('/admin-kampus/verifikasi');
    }

    public function monitoring(): void
    {
        $this->requireRole('admin_kampus');
        $profile = $this->currentProfile();

        $activeInternModel = new ActiveIntern();
        $interns = $activeInternModel->getAllWithDetails();

        $this->view('admin_kampus/monitoring', [
            'title'       => 'Monitor Magang - NextIntern',
            'pageTitle'   => 'Monitoring Magang Aktif',
            'breadcrumbs' => [
                ['label' => 'Dashboard', 'url' => '/admin-kampus/dashboard'],
                ['label' => 'Monitor Magang'],
            ],
            'profile'     => $profile,
            'interns'     => $interns,
        ]);
    }

    public function mitra(): void
    {
        $this->requireRole('admin_kampus');
        $profile = $this->currentProfile();

        $perusahaanModel = new Perusahaan();
        $companies = $perusahaanModel->all();

        $this->view('admin_kampus/mitra', [
            'title'       => 'Kelola Mitra - NextIntern',
            'pageTitle'   => 'Kelola Perusahaan Mitra',
            'breadcrumbs' => [
                ['label' => 'Dashboard', 'url' => '/admin-kampus/dashboard'],
                ['label' => 'Kelola Mitra'],
            ],
            'profile'     => $profile,
            'companies'   => $companies,
        ]);
    }

    public function toggleMitra(string $id): void
    {
        $this->requireRole('admin_kampus');
        (new Perusahaan())->toggleVerify((int) $id);
        $this->redirect('/admin-kampus/mitra');
    }

    public function laporan(): void
    {
        $this->requireRole('admin_kampus');
        $profile = $this->currentProfile();

        $applicationModel = new Application();
        $activeInternModel = new ActiveIntern();
        $perusahaanModel = new Perusahaan();

        $this->view('admin_kampus/laporan', [
            'title'       => 'Laporan Magang - NextIntern',
            'pageTitle'   => 'Laporan Program Magang',
            'breadcrumbs' => [
                ['label' => 'Dashboard', 'url' => '/admin-kampus/dashboard'],
                ['label' => 'Laporan'],
            ],
            'profile'     => $profile,
            'summary'     => [
                'total_lamaran'  => $applicationModel->countAll(),
                'menunggu_univ'  => $applicationModel->countByStatus('university_review'),
                'diterima'       => $applicationModel->countByStatus('accepted'),
                'ditolak'        => $applicationModel->countByStatus('rejected'),
                'magang_aktif'   => $activeInternModel->countByStatus('ongoing'),
                'magang_selesai' => $activeInternModel->countByStatus('completed'),
                'mitra_verified' => $perusahaanModel->countVerified(1),
            ],
        ]);
    }
}
