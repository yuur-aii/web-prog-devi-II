<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Yönetici Paneli</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-light">

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
        <div class="container">
            <a class="navbar-brand" href="#">Okul İzin Sistemi</a>
            <div class="d-flex">
                <span class="navbar-text text-white me-3">Hoşgeldin, Yönetici</span>
                
                <a href="<?php echo site_url('auth/logout'); ?>" class="btn btn-outline-danger btn-sm">Çıkış Yap</a>
                
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="card shadow">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Öğrenci İzin Talepleri</h5>
            </div>
            <div class="card-body p-0">
                <table class="table table-striped table-hover mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th>Öğrenci Adı</th>
                            <th>İzin Tarihi</th>
                            <th>Neden</th>
                            <th>Durum</th>
                            <th class="text-end">İşlemler</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php if(!empty($leaves)): ?>
                        <?php foreach($leaves as $leave): ?>
                            <tr>
                                <td class="align-middle fw-bold"><?= $leave['student_name'] ?></td>
                                <td class="align-middle"><?= $leave['leave_date'] ?></td>
                                <td class="align-middle"><?= $leave['reason'] ?></td>
                                <td class="align-middle">
                                    <?php 
                                    $badgeClass = 'bg-secondary';
                                    if($leave['status'] == 'onaylandi') $badgeClass = 'bg-success';
                                    elseif($leave['status'] == 'reddedildi') $badgeClass = 'bg-danger';
                                    elseif($leave['status'] == 'bekliyor') $badgeClass = 'bg-warning text-dark';
                                    ?>
                                    <span class="badge <?= $badgeClass ?>"><?= ucfirst($leave['status']) ?></span>
                                </td>
                                <td class="align-middle text-end">
                                    <?php if($leave['status'] == 'bekliyor'): ?>
                                        <a href="<?php echo site_url('dashboard/update_status/' . $leave['id'] . '/onaylandi'); ?>" 
                                           class="btn btn-success btn-sm">Onayla</a>
                                        <a href="<?php echo site_url('dashboard/update_status/' . $leave['id'] . '/reddedildi'); ?>" 
                                           class="btn btn-danger btn-sm">Reddet</a>
                                    <?php else: ?>
                                        <span class="text-muted small">İşlem Yapıldı</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="5" class="text-center py-4">Henüz talep yok.</td></tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>