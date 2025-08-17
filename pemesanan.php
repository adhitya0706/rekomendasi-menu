<?php
include 'config/koneksi.php';
$menu = $koneksi->query("SELECT * FROM menu");
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>🛒 Pemesanan Menu Kafe Mahasiswa</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet" />
<style>
    body {
        background: linear-gradient(135deg, #FEEBC3, #F2994A);
        color: #5C3D2E;
        font-family: 'Poppins', sans-serif;
        min-height: 100vh;
        padding-top: 40px;
    }
    h2 {
        text-align: center;
        font-weight: 900;
        font-size: 2.5rem;
        margin-bottom: 2rem;
        text-shadow: 2px 2px 8px #D87C22;
    }
    table {
        background: #fff;
        border-radius: 15px;
        box-shadow: 0 10px 25px rgba(216,124,34,0.2);
        overflow: hidden;
        width: 100%;
        transition: box-shadow 0.3s ease;
    }
    table:hover {
        box-shadow: 0 12px 40px rgba(216,124,34,0.35);
    }
    thead th {
        background-color: #F2994A;
        color: #fff;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.1em;
        padding: 1rem 0.75rem;
        text-align: center;
    }
    tbody tr {
        transition: background-color 0.25s ease, transform 0.2s ease;
        cursor: pointer;
    }
    tbody tr:hover {
        background-color: #FFF2D8;
        transform: scale(1.02);
    }
    tbody td {
        padding: 1rem 0.75rem;
        vertical-align: middle;
        text-align: center;
        font-weight: 500;
    }
    tbody td.name-col {
        text-align: left;
        display: flex;
        align-items: center;
        gap: 12px;
    }
    tbody td.name-col i {
        color: #D87C22;
        font-size: 1.4rem;
    }
    input[type="checkbox"] {
        transform: scale(1.5);
        cursor: pointer;
    }
    /* Number input plus-minus */
    .qty-input {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 8px;
    }
    .qty-input button {
        background-color: #F2994A;
        border: none;
        color: white;
        font-weight: 700;
        font-size: 1.2rem;
        width: 32px;
        height: 32px;
        border-radius: 8px;
        cursor: pointer;
        transition: background-color 0.25s ease;
    }
    .qty-input button:hover {
        background-color: #D87C22;
    }
    .qty-input input[type="number"] {
        width: 60px;
        border: 2px solid #F2994A;
        border-radius: 8px;
        text-align: center;
        font-size: 1rem;
        font-weight: 600;
        color: #5C3D2E;
        -moz-appearance: textfield;
    }
    /* Remove arrows in number input on Chrome/Edge */
    input[type=number]::-webkit-inner-spin-button, 
    input[type=number]::-webkit-outer-spin-button { 
      -webkit-appearance: none; 
      margin: 0; 
    }
    button#submitOrder {
        display: block;
        margin: 2rem auto 0;
        background-color: #D87C22;
        border: none;
        color: #fff;
        font-weight: 800;
        padding: 14px 40px;
        border-radius: 20px;
        font-size: 1.3rem;
        box-shadow: 0 6px 12px rgba(216,124,34,0.5);
        cursor: pointer;
        transition: background-color 0.3s ease;
    }
    button#submitOrder:hover {
        background-color: #F2994A;
        box-shadow: 0 8px 18px rgba(216,124,34,0.7);
    }
    @media (max-width: 768px) {
        tbody td.name-col {
            font-size: 0.95rem;
        }
        .qty-input input[type="number"] {
            width: 50px;
        }
    }
</style>
</head>
<body>

<div class="container">
    <h2>🛒 Pemesanan Menu Kafe Mahasiswa</h2>
    <form id="orderForm" method="post" action="proses_pesan.php">
        <table>
            <thead>
                <tr>
                    <th>Pilih</th>
                    <th>Nama Menu</th>
                    <th>Harga</th>
                    <th>Jumlah</th>
                </tr>
            </thead>
            <tbody>
                <?php
                // Mapping sederhana icon berdasarkan kategori/keyword nama menu
                function getIcon($nama) {
                    $nama = strtolower($nama);
                    if (str_contains($nama, 'kopi')) return 'fa-mug-hot';
                    if (str_contains($nama, 'teh')) return 'fa-mug-tea';
                    if (str_contains($nama, 'jus')) return 'fa-glass-whiskey';
                    if (str_contains($nama, 'nasi')) return 'fa-bowl-rice';
                    if (str_contains($nama, 'mie')) return 'fa-bowl-food';
                    if (str_contains($nama, 'roti')) return 'fa-bread-slice';
                    if (str_contains($nama, 'kue') || str_contains($nama, 'cake')) return 'fa-birthday-cake';
                    if (str_contains($nama, 'es')) return 'fa-ice-cream';
                    return 'fa-utensils';
                }
                while($row = $menu->fetch_assoc()):
                    $iconClass = getIcon($row['nama']);
                ?>
                <tr>
                    <td>
                        <input type="checkbox" name="menu[]" value="<?= $row['id'] ?>" id="check_<?= $row['id'] ?>">
                    </td>
                    <td class="name-col">
                        <i class="fa-solid <?= $iconClass ?>"></i>
                        <?= htmlspecialchars($row['nama']) ?>
                    </td>
                    <td>Rp <?= number_format($row['harga'],0,',','.') ?></td>
                    <td>
                        <div class="qty-input">
                            <button type="button" class="btn-minus" data-target="qty_<?= $row['id'] ?>">−</button>
                            <input 
                                type="number" 
                                id="qty_<?= $row['id'] ?>" 
                                name="qty[<?= $row['id'] ?>]" 
                                value="1" min="1" disabled
                            >
                            <button type="button" class="btn-plus" data-target="qty_<?= $row['id'] ?>">+</button>
                        </div>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
        <button id="submitOrder" type="submit">Pesan Sekarang</button>
    </form>
</div>

<script>
    // Enable qty input only if checkbox checked
    document.querySelectorAll('input[type=checkbox][name="menu[]"]').forEach(cb => {
        cb.addEventListener('change', e => {
            const id = e.target.value;
            const qtyInput = document.getElementById('qty_' + id);
            qtyInput.disabled = !e.target.checked;
            if (!e.target.checked) qtyInput.value = 1;
        });
    });

    // Plus-minus buttons control
    document.querySelectorAll('.btn-plus').forEach(btn => {
        btn.addEventListener('click', e => {
            const targetId = e.currentTarget.getAttribute('data-target');
            const input = document.getElementById(targetId);
            if (!input.disabled) {
                input.value = parseInt(input.value) + 1;
            }
        });
    });
    document.querySelectorAll('.btn-minus').forEach(btn => {
        btn.addEventListener('click', e => {
            const targetId = e.currentTarget.getAttribute('data-target');
            const input = document.getElementById(targetId);
            if (!input.disabled && input.value > 1) {
                input.value = parseInt(input.value) - 1;
            }
        });
    });

    // Form validation on submit
    document.getElementById('orderForm').addEventListener('submit', e => {
        const checked = document.querySelectorAll('input[type=checkbox][name="menu[]"]:checked');
        if (checked.length === 0) {
            alert('Mohon pilih minimal satu menu untuk dipesan.');
            e.preventDefault();
        }
    });
</script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js"></script>
</body>
</html>
