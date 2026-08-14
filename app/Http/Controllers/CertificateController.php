<?php

namespace App\Http\Controllers;

use App\Models\Certificate;

class CertificateController extends Controller
{
    // Show 10 certificates per page
    public function index()
    {
        $certificates = Certificate::paginate(10);

        // Pass certificates to the view
        return view(
            'certificates.index',
            compact('certificates')
        );
    }

    // Show one certificate
    public function show(Certificate $certificate)
    {
        return view(
            'certificates.show',
            compact('certificate')
        );
    }

    // Delete the certificate
    public function destroy(Certificate $certificate)
    {
        $certificate->delete();

        return redirect()
            ->route('certificates.index')
            ->with(
                'success',
                'certificate deleted successfully'
            );
    }
}