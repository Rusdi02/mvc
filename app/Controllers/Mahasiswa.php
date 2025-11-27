<?php namespace Controllers;
    use Models\Model_mhs;
    class Mahasiswa
    {
        private $mhs;

        public function __construct()
        {
            $this->mhs = new Model_mhs();
        }

        public function index()
        {
            require_once 'app/Views/index.php';
        }

        function show_data()
        {
            if(!isset($_GET['i']))
            {
                //jika tidak ada parameter id yang dikirim, maka akan menampilkan semua data yang ada
                $rs = $this->mhs->lihatData();
                require_once('app/Views/mhsList.php');
            }
            else
            {
                //ada parameter id yang dikirim, tampilkan detail dari salah satu data yang dipilih
                $rs = $this->mhs->lihatDataDetail($_GET['i']);
                require_once('app/Views/mhsDetail.php');
            }
        }

        function save()
        {
            $nim =  $_POST['nim'];
            $nama = $_POST['nama'];

            //penyimpanan data ke model
            $this->mhs->simpanData($nim,$nama);
            $this->index(); //controller dikembalikan ke method index setelah selesai mengakses method ini.
        }

        // Method untuk menampilkan form edit data
        function edit()
        {
            if(isset($_GET['id']))
            {
                // Mengambil data berdasarkan ID untuk diisi ke form
                $rs = $this->mhs->lihatDataDetail($_GET['id']);
                require_once('app/Views/mhsEdit.php');
            }
            else
            {
                $this->index();
            }
        }

        // Method untuk proses update data
        function update()
        {
            $id = $_POST['id'];
            $nim = $_POST['nim'];
            $nama = $_POST['nama'];

            // Panggil model untuk update data
            $this->mhs->updateData($id, $nim, $nama);
            $this->index();
        }

        // Method untuk proses delete data
        function delete()
        {
            if(isset($_GET['id']))
            {
                $id = $_GET['id'];
                // Panggil model untuk delete data
                $this->mhs->deleteData($id);
            }
            $this->index();
        }
    }