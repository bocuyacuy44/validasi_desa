<?php
// Template untuk Surat Keterangan Tidak Mampu
function generateSuratTidakMampu($data, $kades_nama)
{
    $pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);

    // Set document information
    $pdf->SetCreator('Sistem Surat Desa');
    $pdf->SetAuthor('Kepala Desa');
    $pdf->SetTitle('Surat Keterangan Tidak Mampu');

    // Set default header data
    $pdf->SetHeaderData('', 0, 'PEMERINTAH DESA', 'SURAT KETERANGAN TIDAK MAMPU');

    // Set header and footer fonts
    $pdf->setHeaderFont(array(PDF_FONT_NAME_MAIN, '', PDF_FONT_SIZE_MAIN));
    $pdf->setFooterFont(array(PDF_FONT_NAME_DATA, '', PDF_FONT_SIZE_DATA));

    // Set default monospaced font
    $pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);

    // Set margins
    $pdf->SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);
    $pdf->SetHeaderMargin(PDF_MARGIN_HEADER);
    $pdf->SetFooterMargin(PDF_MARGIN_FOOTER);

    // Set auto page breaks
    $pdf->SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);

    // Set image scale factor
    $pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);

    // Add a page
    $pdf->AddPage();

    // Set font
    $pdf->SetFont('helvetica', '', 12);

    // Content
    $html = '
    <div style="text-align: center; margin-bottom: 20px;">
        <h2 style="margin: 0;">SURAT KETERANGAN TIDAK MAMPU</h2>
        <p style="margin: 5px 0;">Nomor: ' . $data['kode_pengajuan'] . '</p>
    </div>
    
    <div style="margin-bottom: 20px;">
        <p>Yang bertanda tangan di bawah ini:</p>
        <table style="margin-left: 20px;">
            <tr><td>Nama</td><td>: ' . $kades_nama . '</td></tr>
            <tr><td>Jabatan</td><td>: Kepala Desa</td></tr>
        </table>
    </div>
    
    <div style="margin-bottom: 20px;">
        <p>Dengan ini menerangkan bahwa:</p>
        <table style="margin-left: 20px;">
            <tr><td>Nama</td><td>: ' . $data['nama_lengkap'] . '</td></tr>
            <tr><td>NIK</td><td>: ' . $data['nik'] . '</td></tr>
            <tr><td>Alamat</td><td>: Desa (sesuai data KK)</td></tr>
        </table>
    </div>
    
    <div style="margin-bottom: 20px;">
        <p>Adalah benar-benar termasuk keluarga tidak mampu berdasarkan data yang ada di Desa kami.</p>
        <p>Surat keterangan ini dibuat untuk keperluan administrasi dan berlaku sampai dengan tanggal ' . date('d F Y', strtotime('+1 year')) . '.</p>
    </div>
    
    <div style="margin-bottom: 20px;">
        <p>Demikian surat keterangan ini dibuat untuk dapat dipergunakan sebagaimana mestinya.</p>
    </div>
    
    <div style="text-align: right; margin-top: 50px;">
        <p>Desa, ' . date('d F Y') . '</p>
        <p>Kepala Desa,</p>
        <br><br><br>
        <p><strong>' . $kades_nama . '</strong></p>
    </div>
    ';

    $pdf->writeHTML($html, true, false, true, false, '');

    return $pdf;
}
