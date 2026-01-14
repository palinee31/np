<?php
require 'db.php';

$start = $_GET['start'] ?? '';
$end   = $_GET['end'] ?? '';
$data  = [];

if ($start && $end) {
    $sql = "
    SELECT 
        ov.an, ov.hn, ov.pdx,
        ov.regdate AS admdate,
        ov.dchdate,
        dr.name AS drug_name,
        lo.lab_order_result,
        ipt.adjrw
    FROM an_stat ov
    LEFT JOIN ipt ipt ON ipt.an = ov.an
    LEFT JOIN opitemrece opi ON opi.an = ov.an
    LEFT JOIN drugitems dr ON dr.icode = opi.icode
    LEFT JOIN lab_head lh ON lh.hn = ov.hn
    LEFT JOIN lab_order lo ON lo.lab_order_number = lh.lab_order_number
    LEFT JOIN lab_items li ON li.lab_items_code = lo.lab_items_code
    WHERE ov.dchdate BETWEEN :start AND :end
      AND li.tmlt_code = '320026X'
      AND lo.lab_order_result >= 5.3
      AND dr.did IN ('102210466002450130781544')
      AND ov.pdx NOT LIKE 'e875%'
    GROUP BY ov.an
    ORDER BY ipt.adjrw DESC
    ";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':start' => $start,
        ':end'   => $end
    ]);
    $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>

<!doctype html>
<html lang="th">
<head>
<meta charset="utf-8">
<title>รายงาน NCD + LAB</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
<div class="container mt-4">

    <div class="card shadow">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">รายงานผู้ป่วย NCD + LAB</h5>
        </div>

        <div class="card-body">

            <!-- ฟอร์มเลือกวันที่ -->
            <form method="get" class="row g-3 mb-4">
                <div class="col-md-4">
                    <label class="form-label">วันที่ Discharge เริ่มต้น</label>
                    <input type="date" name="start" class="form-control" value="<?= htmlspecialchars($start) ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label">วันที่ Discharge สิ้นสุด</label>
                    <input type="date" name="end" class="form-control" value="<?= htmlspecialchars($end) ?>">
                </div>
                <div class="col-md-4 d-flex align-items-end">
                    <button class="btn btn-success w-100">
                        🔍 แสดงรายงาน
                    </button>
                </div>
            </form>

            <!-- ตาราง -->
            <?php if ($data): ?>
            <div class="table-responsive">
                <table class="table table-bordered table-striped table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>AN</th>
                            <th>HN</th>
                            <th>PDX</th>
                            <th>Admit</th>
                            <th>Discharge</th>
                            <th>ชื่อยา</th>
                            <th>ค่า LAB</th>
                            <th>AdjRW</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($data as $row): ?>
                        <tr>
                            <td><?= $row['an'] ?></td>
                            <td><?= $row['hn'] ?></td>
                            <td><?= $row['pdx'] ?></td>
                            <td><?= $row['admdate'] ?></td>
                            <td><?= $row['dchdate'] ?></td>
                            <td><?= $row['drug_name'] ?></td>
                            <td class="text-danger fw-bold">
                                <?= $row['lab_order_result'] ?>
                            </td>
                            <td><?= $row['adjrw'] ?></td>
                        </tr>
                        <?php endforeach ?>
                    </tbody>
                </table>
            </div>
            <?php else: ?>
                <div class="alert alert-info text-center">
                    กรุณาเลือกช่วงวันที่เพื่อแสดงรายงาน
                </div>
            <?php endif; ?>

        </div>
    </div>

</div>
</body>
</html>
