<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use LSNepomuceno\LaravelA1PdfSign\Sign\ManageCert;
use setasign\Fpdi\Fpdi;
use setasign\Fpdi\Tcpdf\Fpdi as FpdiTcpdf;
use setasign\Fpdi\PdfParser\StreamReader;
use Illuminate\Support\Facades\Storage;

use phpseclib\File\X509;

class TestController extends Controller
{
    public function __construct(){
        date_default_timezone_set('America/Argentina/Buenos_Aires');
    }
    public function test(){
        return "hola mundo";
    }

    public function verCertificado(Request $request){
        try {
            $cert = new ManageCert;
            $cert->fromUpload($request->file('pfxUploadedFile'), $request->password);
            dd($cert->getCert());
        } catch (\Throwable $th) {
            return $th->getMessage();
        }
    }


    public function firmarConImagen(Request $request)
    {

        $pdfPath = storage_path('app/'.$request->documentopdf->store('documents'));
        $signedPdfPath = storage_path('app/public/signed_img_document.pdf');

        $signatureImagePath = storage_path('app/'.$request->imgfirma->storeAs('firmas','mifirma.png'));
        // Ruta de la imagen de la firma

        // Crear una instancia de FPDI
        $pdf = new Fpdi();

        // Cargar el PDF existente
        $pageCount = $pdf->setSourceFile($pdfPath);

        // Importar todas las páginas del PDF
        for ($pageNo = 1; $pageNo <= $pageCount; $pageNo++) {
            $templateId = $pdf->importPage($pageNo);
            $pdf->AddPage();
            $pdf->useTemplate($templateId);

            // Agregar la firma en la última página

            if ($pageNo == $pageCount) {
                $pdf->Image($signatureImagePath, 10, 250, 50);
                // Ajusta las coordenadas y el tamaño según sea necesario
            }
        }
        // Guardar el PDF firmado
        $pdf->Output($signedPdfPath, 'F');
        return response()->download($signedPdfPath);
    }

    public function firmarDigitalmente(Request $request){
        //$pfxPath = storage_path('app/'.$request->pfxfile->storeAs('pfx','micertificado.pfx'));
        $keyPath = 'file://'.storage_path(str_replace('\\','/','app/'.$request->keyprivada->storeAs('keys','paravada.key')));
        $crtPath = 'file://'.storage_path(str_replace('\\','/','app/'.$request->certificadocrt->storeAs('crts','certificado.crt')));
        $pdfPath = 'file://'.storage_path(str_replace('\\','/','app/'.$request->documentopdf->store('documents')));
        $imgFirma = $request->file('imgfirma');
        $signedPdfPath = 'file://'.storage_path('app/public/signed_digitaly_document.pdf');
        $password = $request->password;
        $info = [
            'Location' => 'Mendoza',
            'Reason' => 'Testing'
            ];

        // Crear una instancia de FPDI
        $pdf = new FpdiTcpdf();
        // Desactiva la impresión del encabezado
        $pdf->setPrintHeader(false);

        // Cargar el PDF existente
        $pageCount = $pdf->setSourceFile($pdfPath);

        // Importar todas las páginas del PDF
        for ($pageNo = 1; $pageNo <= $pageCount; $pageNo++) {
            $templateId = $pdf->importPage($pageNo);
            $pdf->AddPage();
            $pdf->useTemplate($templateId);

            // Agregar la firma en la última página

            if ($pageNo == $pageCount) {
                $pdf->setSignature($crtPath,$keyPath,$password,'',2,$info);
                // Ajusta las coordenadas y el tamaño según sea necesario
                //$pdf->addEmptySignatureAppearance(250, 80, 15, 15);
                // create content for signature (image and/or text)
                /*$pdf->Image(storage_path('app/images/certificado.png'), 10, 220, 15, 15, 'PNG');
                $pdf->setXY(25,220);
                $pdf->Cell(50, 10, 'Firmado por Victor Ariel Perez Moya', 0, 1);
                $pdf->setXY(25,225);
                $pdf->Cell(50, 10, 'Fecha: '.date('d/m/Y H:i:s'), 0, 1);*/
                ////$pdf->Image($imgFirma, 10, 250, 50, 50,'PNG');
                // define active area for signature appearance
                $pdf->setSignatureAppearance(150, 220, 15, 15,-1,'Victor Perez');
            }
        }
        // Guardar el PDF firmado
        $pdf->Output($signedPdfPath, 'F');
        return response()->download($signedPdfPath);
    }

}
