<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\ActiveIntern;
use App\Models\Application;
use App\Models\Document;
use App\Models\Internship;

class PerusahaanController extends Controller
{
    public function dashboard(): void
    {
        $this->requireRole('perusahaan');
        $profile = $this->currentProfile();
        $perusahaanId = (int) $profile['id'];

        $internshipModel = new Internship();
        $applicationModel = new Application();

        $this->view('perusahaan/dashboard', [
            'title'          => 'Dashboard Perusahaan - NextIntern',
            'pageTitle'      => 'Dashboard Perusahaan Mitra',
            'breadcrumbs'    => [['label' => 'Dashboard']],
            'profile'        => $profile,
            'total_lowongan' => $internshipModel->countByPerusahaan($perusahaanId, 'active'),
            'total_lamaran'  => $applicationModel->countByPerusahaan($perusahaanId, 'company_review'),
            'total_pelamar'  => $applicationModel->countByPerusahaan($perusahaanId),
            'total_diterima' => $applicationModel->countByPerusahaan($perusahaanId, 'accepted'),
            'recent_apps'    => $applicationModel->getRecentByPerusahaan($perusahaanId, 5),
        ]);
    }

    public function postings(): void
    {
        $this->requireRole('perusahaan');
        $profile = $this->currentProfile();

        $keyword = trim($_GET['q'] ?? '');
        $status = trim($_GET['status'] ?? '');

        $internshipModel = new Internship();
        $postings = $internshipModel->getByPerusahaan((int) $profile['id'], $keyword, $status);

        $this->view('perusahaan/postings', [
            'title'       => 'Membuka Lowongan - NextIntern',
            'pageTitle'   => 'Membuka Lowongan Magang',
            'breadcrumbs' => [
                ['label' => 'Dashboard', 'url' => '/perusahaan/dashboard'],
                ['label' => 'Membuka Lowongan'],
            ],
            'profile'     => $profile,
            'postings'    => $postings,
            'keyword'     => $keyword,
            'status'      => $status,
        ]);
    }

    public function createPosting(): void
    {
        $this->requireRole('perusahaan');
        $profile = $this->currentProfile();

        $this->view('perusahaan/create-posting', [
            'title'       => 'Form Lowongan - NextIntern',
            'pageTitle'   => 'Form Lowongan Magang',
            'breadcrumbs' => [
                ['label' => 'Dashboard', 'url' => '/perusahaan/dashboard'],
                ['label' => 'Form Lowongan'],
            ],
            'profile'     => $profile,
        ]);
    }

    public function storePosting(): void
    {
        $this->requireRole('perusahaan');
        $profile = $this->currentProfile();

        $internshipModel = new Internship();
        $internshipModel->create((int) $profile['id'], [
            'posisi'    => trim($_POST['posisi'] ?? ''),
            'lokasi'    => trim($_POST['lokasi'] ?? ''),
            'durasi'    => trim($_POST['durasi'] ?? ''),
            'kuota'     => (int) ($_POST['kuota'] ?? 1),
            'deadline'  => trim($_POST['deadline'] ?? ''),
            'deskripsi' => trim($_POST['deskripsi'] ?? ''),
        ]);

        $this->redirect('/perusahaan/postings');
    }

    public function editPosting(string $id): void
    {
        $this->requireRole('perusahaan');
        $profile = $this->currentProfile();

        $internshipModel = new Internship();
        $job = $internshipModel->findOwnedByPerusahaan((int) $id, (int) $profile['id']);

        if (!$job) {
            http_response_code(404);
            exit('Lowongan tidak ditemukan atau Anda tidak berhak mengeditnya.');
        }

        $this->view('perusahaan/edit-posting', [
            'title'       => 'Edit Lowongan - NextIntern',
            'pageTitle'   => 'Edit Lowongan Magang',
            'breadcrumbs' => [
                ['label' => 'Dashboard', 'url' => '/perusahaan/dashboard'],
                ['label' => 'Edit Lowongan'],
            ],
            'profile'     => $profile,
            'job'         => $job,
        ]);
    }

    public function updatePosting(string $id): void
    {
        $this->requireRole('perusahaan');
        $profile = $this->currentProfile();

        $internshipModel = new Internship();
        $job = $internshipModel->findOwnedByPerusahaan((int) $id, (int) $profile['id']);

        if (!$job) {
            http_response_code(404);
            exit('Lowongan tidak ditemukan atau Anda tidak berhak mengeditnya.');
        }

        $internshipModel->update((int) $id, (int) $profile['id'], [
            'posisi'    => trim($_POST['posisi'] ?? ''),
            'lokasi'    => trim($_POST['lokasi'] ?? ''),
            'durasi'    => trim($_POST['durasi'] ?? ''),
            'kuota'     => (int) ($_POST['kuota'] ?? 1),
            'deadline'  => trim($_POST['deadline'] ?? ''),
            'deskripsi' => trim($_POST['deskripsi'] ?? ''),
            'status'    => $_POST['status'] ?? 'active',
        ]);

        $this->redirect('/perusahaan/postings');
    }

    public function deletePosting(string $id): void
    {
        $this->requireRole('perusahaan');
        $profile = $this->currentProfile();

        $internshipModel = new Internship();
        $internshipModel->deleteOwned((int) $id, (int) $profile['id']);

        $this->redirect('/perusahaan/postings');
    }

    public function applications(): void
    {
        $this->requireRole('perusahaan');
        $profile = $this->currentProfile();

        $applicationModel = new Application();
        $applications = $applicationModel->getAllByPerusahaan((int) $profile['id']);

        $this->view('perusahaan/applications', [
            'title'        => 'Daftar Pelamar - NextIntern',
            'pageTitle'    => 'Daftar Pelamar',
            'breadcrumbs'  => [
                ['label' => 'Dashboard', 'url' => '/perusahaan/dashboard'],
                ['label' => 'Daftar Pelamar'],
            ],
            'profile'      => $profile,
            'applications' => $applications,
        ]);
    }

    public function decideApplication(string $id): void
    {
        $this->requireRole('perusahaan');
        $profile = $this->currentProfile();
        $perusahaanId = (int) $profile['id'];
        $decision = $_POST['decision'] ?? '';

        if (in_array($decision, ['accepted', 'rejected'], true)) {
            $applicationModel = new Application();
            $app = $applicationModel->findWithDetails((int) $id);
            if ($app && (int) $app['perusahaan_id'] === $perusahaanId) {
                $applicationModel->updateStatusByPerusahaan((int) $id, $perusahaanId, $decision);
                if ($decision === 'accepted') {
                    (new ActiveIntern())->createFromApplication($app);
                }
            }
        }

        $this->redirect('/perusahaan/applications');
    }

    public function documents(): void
    {
        $this->requireRole('perusahaan');
        $profile = $this->currentProfile();

        $documentModel = new Document();
        $documents = $documentModel->getByPerusahaan((int) $profile['id']);

        $this->view('perusahaan/documents', [
            'title'       => 'Dokumen Pelamar - NextIntern',
            'pageTitle'   => 'Dokumen Pelamar',
            'breadcrumbs' => [
                ['label' => 'Dashboard', 'url' => '/perusahaan/dashboard'],
                ['label' => 'Dokumen Pelamar'],
            ],
            'profile'     => $profile,
            'documents'   => $documents,
        ]);
    }

    public function selection(): void
    {
        $this->requireRole('perusahaan');
        $profile = $this->currentProfile();

        $applicationModel = new Application();
        $accepted = $applicationModel->getAllByPerusahaan((int) $profile['id'], 'accepted');
        $rejected = $applicationModel->getAllByPerusahaan((int) $profile['id'], 'rejected');

        $this->view('perusahaan/selection', [
            'title'       => 'Hasil Seleksi - NextIntern',
            'pageTitle'   => 'Hasil Seleksi Kandidat',
            'breadcrumbs' => [
                ['label' => 'Dashboard', 'url' => '/perusahaan/dashboard'],
                ['label' => 'Hasil Seleksi'],
            ],
            'profile'     => $profile,
            'results'     => array_merge($accepted, $rejected),
        ]);
    }
}
