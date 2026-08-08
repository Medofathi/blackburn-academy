<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Session;
use App\Services\CertificateService;

class CertificateController extends Controller
{
    public function show(): void
    {
        Auth::requireLogin();

        $certificateId = (int)($this->request->get('id') ?? 0);
        $certificate = (new CertificateService())->findForAuthorizedViewer(
            $certificateId,
            (int)Auth::id(),
            Auth::isAdmin()
        );

        if (!$certificate) {
            http_response_code(404);
            $this->view('certificates/not-found', [
                'title' => 'Certificate Not Found',
                'layout' => 'public-layout',
            ]);
            return;
        }

        $this->view('certificates/show', [
            'title' => 'Certificate ' . $certificate['certificate_no'],
            'layout' => 'certificate-layout',
            'certificate' => $certificate,
        ]);
    }

    public function verify(): void
    {
        $code = trim((string)($this->request->get('code') ?? ''));
        $certificate = $code !== '' ? (new CertificateService())->verify($code) : null;

        $this->view('certificates/verify', [
            'title' => 'Verify Certificate',
            'layout' => 'public-layout',
            'certificate' => $certificate,
            'code' => $code,
            'searched' => $code !== '',
        ]);
    }

    public function adminIndex(): void
    {
        Auth::requireAdmin();

        $this->view('admin/certificates', [
            'title' => 'Certificate Management',
            'layout' => 'admin-layout',
            'page' => 'certificates',
            'user' => Auth::user(),
            'certificates' => (new CertificateService())->allForAdministration(),
        ]);
    }

    public function revoke(): void
    {
        Auth::requireAdmin();

        $certificateId = (int)($this->request->post('certificate_id') ?? 0);
        $token = trim((string)($this->request->post('_csrf') ?? ''));
        if (!Session::verifyCsrf($token)) {
            Session::flash('error', 'Invalid CSRF token.');
            $this->redirect(BASE_URL . '/admin/certificates');
            return;
        }

        try {
            if ((new CertificateService())->revoke($certificateId, (int)Auth::id())) {
                Session::flash('success', 'Certificate revoked.');
            } else {
                Session::flash('error', 'Unable to revoke the certificate.');
            }
        } catch (\Throwable $exception) {
            Session::flash('error', $exception->getMessage());
        }

        $this->redirect(BASE_URL . '/admin/certificates');
    }

    public function restore(): void
    {
        Auth::requireAdmin();

        $certificateId = (int)($this->request->post('certificate_id') ?? 0);
        $token = trim((string)($this->request->post('_csrf') ?? ''));
        if (!Session::verifyCsrf($token)) {
            Session::flash('error', 'Invalid CSRF token.');
            $this->redirect(BASE_URL . '/admin/certificates');
            return;
        }

        try {
            if ((new CertificateService())->restore($certificateId)) {
                Session::flash('success', 'Certificate restored.');
            } else {
                Session::flash('error', 'Unable to restore the certificate.');
            }
        } catch (\Throwable $exception) {
            Session::flash('error', $exception->getMessage());
        }

        $this->redirect(BASE_URL . '/admin/certificates');
    }
}
