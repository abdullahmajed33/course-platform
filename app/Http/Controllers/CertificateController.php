<?php
namespace App\Http\Controllers;
use App\Models\Certificate;

class CertificateController extends Controller{
    // Show 10 certificates per page
    public function index(){
        // Load student and course data
        $certificates = Certificate::with(['enrollment.student','enrollment.course'])->latest('issued_at')->paginate(10);

        // Pass certificates to the view
        return view(
            'certificates.index',
            compact('certificates')
        );
    }

    // Disable manual certificate creation
    public function create(){
        return redirect()
            ->route('certificates.index')
            ->with('error','certificates are created automatically');
    }

    // Disable manual certificate storage
    public function store()
    {
        return redirect()
            ->route('certificates.index')->with('error','certificates are created automatically');
    }

    // Show one certificate
    public function show(Certificate $certificate){
        // Load certificate details
        $certificate->load(['enrollment.student','enrollment.course.instructor']);

        return view(
            'certificates.show',
            compact('certificate')
        );
    }

    // Disable certificate editing
    public function edit(Certificate $certificate){
        return redirect()
            ->route('certificates.show',$certificate)
            ->with('error','certificates cannot be edited');
    }

    // Disable certificate updating
    public function update(Certificate $certificate){
        return redirect()
            ->route('certificates.show',$certificate)
            ->with('error','certificates cannot be edited');
    }

    // Delete a certificate
    public function destroy(Certificate $certificate){
        // Delete the certificate
        $certificate->delete();

        return redirect()
            ->route('certificates.index')
            ->with(
                'success',
                'certificate deleted successfully'
            );
    }
}