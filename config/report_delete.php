<?php
$error = null;
if (isset($_POST['hapus'])) {
    try {
        require 'config/admin_form.php';
        $id = formInt('hapus');
        $conn->begin_transaction();
        $sale = $conn->prepare('SELECT id_transaksi FROM transaksi WHERE id_transaksi = ? FOR UPDATE');
        $sale->execute([$id]);

        if ($sale->get_result()->fetch_assoc()) {
            $details = $conn->prepare('SELECT id_barang, qty FROM detail_transaksi WHERE id_transaksi = ? ORDER BY id_barang FOR UPDATE');
            $details->execute([$id]);
            $rows = $details->get_result();
            $stock = $conn->prepare('UPDATE barang SET stok = stok + ? WHERE id_barang = ?');
            while ($row = $rows->fetch_assoc()) {
                $stock->execute([$row['qty'], $row['id_barang']]);
            }
            $conn->prepare('DELETE FROM detail_transaksi WHERE id_transaksi = ?')->execute([$id]);
            $conn->prepare('DELETE FROM transaksi WHERE id_transaksi = ?')->execute([$id]);
        }

        $conn->commit();
        header('Location: ' . basename($_SERVER['SCRIPT_NAME']));
        exit;
    } catch (DomainException $exception) {
        $conn->rollback();
        $error = $exception->getMessage();
    } catch (mysqli_sql_exception $exception) {
        $conn->rollback();
        error_log($exception->getMessage());
        $error = 'Transaksi gagal dihapus. Silakan coba lagi.';
    }
}
