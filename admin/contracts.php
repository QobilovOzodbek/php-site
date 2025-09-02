<?php
require __DIR__.'/includes/auth.php';
require __DIR__.'/includes/db.php';
$pageTitle = "Shartnomalar";

$res = $conn->query("SELECT * FROM shartnomalar ORDER BY id DESC");
$rows = $res ? $res->fetch_all(MYSQLI_ASSOC) : [];
?>
<?php include __DIR__.'/includes/header.php'; ?>

<div class="card shadow">
    <div class="card-header py-3 d-flex justify-content-between align-items-center">
        <h6 class="m-0 fw-bold text-primary">Shartnomalar jadvali</h6>
        <a href="dashboard.php" class="btn btn-sm btn-outline-secondary"><i class="fas fa-arrow-left"></i> Dashboard</a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table id="contractsTable" class="table table-striped table-bordered" style="width:100%">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Ism</th>
                        <th>Familiya</th>
                        <th>Viloyat</th>
                        <th>Tuman</th>
                        <th>Telefon</th>
                        <th>Email</th>
                        <th>Sana</th>
                        <th>Amal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($rows as $r): ?>
                    <tr>
                        <td><?= (int)$r['id'] ?></td>
                        <td><?= htmlspecialchars($r['ism']) ?></td>
                        <td><?= htmlspecialchars($r['familiya']) ?></td>
                        <td><?= htmlspecialchars($r['viloyat']) ?></td>
                        <td><?= htmlspecialchars($r['tuman']) ?></td>
                        <td><?= htmlspecialchars($r['telefon']) ?></td>
                        <td><?= htmlspecialchars($r['email']) ?></td>
                        <td><?= htmlspecialchars($r['created_at']) ?></td>
                        <td>
                            <a class="btn btn-sm btn-danger" href="delete.php?id=<?= (int)$r['id'] ?>"
                                onclick="return confirm('Rostan o‘chirasizmi?')"><i class="fas fa-trash"></i></a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
$(function() {
    $('#contractsTable').DataTable({
        pageLength: 10,
        order: [
            [0, 'desc']
        ],
        dom: 'Bfrtip',
        buttons: [{
                extend: 'excelHtml5',
                title: 'shartnomalar'
            },
            {
                extend: 'pdfHtml5',
                title: 'shartnomalar',
                orientation: 'landscape',
                pageSize: 'A4'
            },
            {
                extend: 'print',
                title: 'Shartnomalar'
            }
        ],
        language: {
            url: 'https://cdn.datatables.net/plug-ins/1.13.8/i18n/uzbek.json'
        }
    });
});
</script>

<?php include __DIR__.'/includes/footer.php'; ?>