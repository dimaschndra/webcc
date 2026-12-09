<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\ActiveIntern;
use App\Models\Application;
use App\Models\Certificate;
use App\Models\Internship;

class MahasiswaController extends Controller
{
    public function dashboard(): void
    {
        $this->requireRole('mahasiswa');
        $profile = $this->currentProfile();
        $mahasiswaId = (int) $profile['id'];

        $internshipModel = new Internship();
        $applicationModel = new Application();
        $activeInternModel = new ActiveIntern();
        $certificateModel = new Certificate();

        $this->view('mahasiswa/dashboard', [
            'title'             => 'Dashboard Mahasiswa - NextIntern',
            'pageTitle'         => 'Dashboard Mahasiswa',
            'breadcrumbs'       => [['label' => 'Dashboard']],
            'profile'           => $profile,
            'total_lowongan'    => $internshipModel->countActive(),
            'total_lamaran'     => $applicationModel->countByMahasiswa($mahasiswaId),
            'total_aktif'       => $activeInternModel->countByMahasiswa($mahasiswaId, 'ongoing'),
            'total_sertifikat'  => $certificateModel->countByMahasiswa($mahasiswaId),
            'recent_activities' => $applicationModel->getRecentByMahasiswa($mahasiswaId, 5),
        ]);
    }

    public function search(): void
    {
        $this->requireRole('mahasiswa');
        $profile = $this->currentProfile();

        $keyword = trim($_GET['q'] ?? '');
        $location = trim($_GET['lokasi'] ?? '');

        $internshipModel = new Internship();
        $lowongan = $internshipModel->getActiveWithCompany($keyword, $location);

        $this->view('mahasiswa/search', [
            'title'       => 'Cari Lowongan - NextIntern',
            'pageTitle'   => 'Cari Lowongan Magang',
            'breadcrumbs' => [
                ['label' => 'Dashboard', 'url' => '/mahasiswa/dashboard'],
                ['label' => 'Cari Lowongan'],
            ],
            'profile'     => $profile,
            'lowongan'    => $lowongan,
            'keyword'     => $keyword,
            'location'    => $location,
        ]);
    }

    public function showApply(string $id): void
    {
        $this->requireRole('mahasiswa');
        $profile = $this->currentProfile();

        $internshipModel = new Internship();
        $job = $internshipModel->findWithCompany((int) $id);

        if (!$job) {
            http_response_code(404);
            exit('Lowongan tidak ditemukan.');
        }

        $this->view('mahasiswa/apply', [
            'title'       => 'Daftar Magang - NextIntern',
            'pageTitle'   => 'Daftar Magang',
            'breadcrumbs' => [
                ['label' => 'Dashboard', 'url' => '/mahasiswa/dashboard'],
                ['label' => 'Cari Lowongan', 'url' => '/mahasiswa/search'],
                ['label' => 'Daftar Magang'],
            ],
            'profile'     => $profile,
            'job'         => $job,
            'success'     => false,
        ]);
    }

    public function submitApply(string $id): void
    {
        $this->requireRole('mahasiswa');
        $profile = $this->currentProfile();

        $internshipModel = new Internship();
        $job = $internshipModel->findWithCompany((int) $id);

        if (!$job) {
            http_response_code(404);
            exit('Lowongan tidak ditemukan.');
        }

        $applicationModel = new Application();
        $applicationModel->create((int) $profile['id'], (int) $id);

        $this->view('mahasiswa/apply', [
            'title'       => 'Daftar Magang - NextIntern',
            'pageTitle'   => 'Daftar Magang',
            'breadcrumbs' => [
                ['label' => 'Dashboard', 'url' => '/mahasiswa/dashboard'],
                ['label' => 'Cari Lowongan', 'url' => '/mahasiswa/search'],
                ['label' => 'Daftar Magang'],
            ],
            'profile'     => $profile,
            'job'         => $job,
            'success'     => true,
        ]);
    }

    public function applications(): void
    {
        $this->requireRole('mahasiswa');
        $profile = $this->currentProfile();

        $applicationModel = new Application();
        $applications = $applicationModel->getAllByMahasiswa((int) $profile['id']);

        $this->view('mahasiswa/applications', [
            'title'        => 'Lamaran Saya - NextIntern',
            'pageTitle'    => 'Lamaran Saya',
            'breadcrumbs'  => [
                ['label' => 'Dashboard', 'url' => '/mahasiswa/dashboard'],
                ['label' => 'Lamaran Saya'],
            ],
            'profile'      => $profile,
            'applications' => $applications,
        ]);
    }

    public function alumni(): void
    {
        $this->requireRole('mahasiswa');
        $profile = $this->currentProfile();

        $activeInternModel = new ActiveIntern();
        $alumni = $activeInternModel->getAlumni();

        $this->view('mahasiswa/alumni', [
            'title'       => 'Alumni Network - NextIntern',
            'pageTitle'   => 'Alumni Network',
            'breadcrumbs' => [
                ['label' => 'Dashboard', 'url' => '/mahasiswa/dashboard'],
                ['label' => 'Alumni Network'],
            ],
            'profile'     => $profile,
            'alumni'      => $alumni,
        ]);
    }

    public function certificates(): void
    {
        $this->requireRole('mahasiswa');
        $profile = $this->currentProfile();

        $certificateModel = new Certificate();
        $certificates = $certificateModel->getByMahasiswa((int) $profile['id']);

        $this->view('mahasiswa/certificates', [
            'title'        => 'Sertifikat - NextIntern',
            'pageTitle'    => 'Sertifikat Magang',
            'breadcrumbs'  => [
                ['label' => 'Dashboard', 'url' => '/mahasiswa/dashboard'],
                ['label' => 'Sertifikat'],
            ],
            'profile'      => $profile,
            'certificates' => $certificates,
        ]);
    }
}
