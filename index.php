<?php 
    /**
     * Bootstrap page
     * Require file autoload dari vendor
     */
    require_once __DIR__ . '/vendor/autoload.php';
    use Controllers\Mahasiswa;

    /**
     * Buat objek dari kelas Mahasiswa
     */
    $controller = new Mahasiswa();
    
    // tentukan method/action yang akan di-run
    
    // Cek apakah ada action spesifik yang diminta melalui parameter 'action' (dari Views Edit/Delete)
    if(isset($_GET['action']))
    {
        switch($_GET['action'])
        {
            case 'edit' :
                $controller->edit();
                break;

            case 'update' :
                // Method ini dipanggil oleh form POST dari mhsEdit.php
                // Di sini, kita memanggil method update() di Controller
                $controller->update();
                break;

            case 'delete' :
                $controller->delete();
                break;
                
            default : 
                // Jika action tidak terdaftar, kembali ke halaman utama
                $controller->index();
                break;
        }
    }

    else if(isset($_GET['act']))
    {
        switch($_GET['act'])
        {
            case 'home' : 
                $controller->index();
                break;
            
            case 'simpan' :
                $controller->save();
                break;

            case 'tampil-data' :
                $controller->show_data();
                break;

            default : 
                $controller->index();
                break;
        }
    }
    else
    {
        // Default: jika tidak ada parameter 'action' atau 'act', tampilkan index
        $controller->index();
    }
?>