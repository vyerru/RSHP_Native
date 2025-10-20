<?php
session_start();
require_once '../../../Class/pemilik.php';
require_once '../../../Class/pet.php';
require_once '../../../Class/ras-hewan.php'; // Diperlukan untuk daftar ras

class RegistrasiController
{
    public function registerPemilik()
    {
        $pemilik = new Pemilik();
        $pemilik->set_data_lengkap_pemilik(
            $_POST['nama'],
            $_POST['email'],
            $_POST['no_wa'],
            $_POST['alamat']
        );

        if ($pemilik->create_pemilik($_POST['password'])) {
            header("Location: view-registrasi-pemilik.php?status=sukses");
        } else {
            header("Location: view-registrasi-pemilik.php?status=gagal");
        }
        exit();
    }

    public function registerPet()
    {
        $pet = new Pet();

        // Cek jika idras_hewan kosong, ubah menjadi NULL
        $idras_hewan = !empty($_POST['idras_hewan']) ? $_POST['idras_hewan'] : null;

        if (
            $pet->create_pet(
                $_POST['nama'],
                $_POST['tanggal_lahir'],
                $_POST['warna_tanda'],
                $_POST['jenis_kelamin'],
                $_POST['idpemilik'],
                $idras_hewan // Gunakan variabel yang sudah divalidasi
            )
        ) {
            header("Location: view-registrasi-pet.php?status=sukses");
        } else {
            header("Location: view-registrasi-pet.php?status=gagal");
        }
        exit();
    }
}

// Router sederhana untuk menentukan aksi
if (isset($_POST['action'])) {
    $controller = new RegistrasiController();
    if ($_POST['action'] == 'register_pemilik') {
        $controller->registerPemilik();
    } elseif ($_POST['action'] == 'register_pet') {
        $controller->registerPet();
    }
}
?>